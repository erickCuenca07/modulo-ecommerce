<?php

namespace Modules\Ecommerce\Http\Controllers;

use Stripe\Stripe;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ShippingMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Stripe\Checkout\Session as StripeSession;

class PaymentsController extends Controller
{
    public function getShippingMethods(Request $request)
    {
        $request->validate([
            'cart_total' => 'required|numeric|min:0',
        ]);

        $cartTotal = (float) $request->cart_total;
        $shippingMethods = ShippingMethod::all()->map(function ($method) use ($cartTotal) {
            $shippingPrice = $method->calculateShippingPrice($cartTotal);
            $isFree = $shippingPrice == 0;

            return [
                'id' => $method->id,
                'name' => $method->name,
                'price' => (float) $method->price,
                'calculated_price' => $shippingPrice,
                'is_free' => $isFree,
                'estimated_delivery_days' => $method->estimated_delivery_days,
                'free_shipping_threshold' => (float) $method->free_shipping_threshold ?? null,
            ];
        });

        return response()->json([
            'shipping_methods' => $shippingMethods,
        ]);
    }

    public function createCheckoutSession(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.successUrl' => 'required',
            'items.*.cancelUrl' => 'required',
            'items.*.locale' => 'nullable|string|in:es,en,de',
            'shipping_method_id' => 'required|exists:shipping_methods,id',
        ]);

        try {
            $shippingMethod = ShippingMethod::findOrFail($request->shipping_method_id);

            $cartTotal = 0;
            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);
                $cartTotal += $product->price * $item['quantity'];
            }

            $shippingPrice = $shippingMethod->calculateShippingPrice($cartTotal);
            $orderTotal = $cartTotal + $shippingPrice;

            $lineItems = $this->prepareLineItems($request->items, $shippingMethod, $shippingPrice);

            $order = $this->createPendingOrder($user, $request->items, $shippingMethod->id, $shippingPrice, $orderTotal);

            Stripe::setApiKey(config('services.stripe.secret'));

            $checkout = StripeSession::create([
                'success_url' => route('ecommerce.payments.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('ecommerce.payments.cancel') . '?session_id={CHECKOUT_SESSION_ID}',
                'metadata' => [
                    'order_id' => $order->id,
                    'user_id' => $user->id,
                ],
                'mode' => 'payment',
                'payment_method_types' => ['card'],
                'billing_address_collection' => 'required',
                'shipping_address_collection' => [
                    'allowed_countries' => ['ES', 'FR', 'DE', 'IT', 'PT'],
                ],
                'line_items' => $lineItems,
                'customer_email' => $user->email,
                'locale' => 'auto',
            ]);

            $order->payment()->update([
                'session_id' => $checkout->id,
                'provider_payment_intent' => $checkout->payment_intent,
            ]);

            return response()->json([
                'sessionId' => $checkout->id,
                'url' => $checkout->url
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
    protected function prepareLineItems(array $items, ShippingMethod $shippingMethod, float $shippingPrice)
    {
        $lineItems = [];

        foreach ($items as $item) {
            $product = Product::find($item['product_id']);

            $lineItems[] = [
                'price_data' => [
                    'currency' => 'eur',
                    'unit_amount' => (int)($product->price * 100), // Stripe usa centimos
                    'product_data' => [
                        'name' => $product->name,
                        'images' => [$product->image],
                        'metadata' => [
                            'product_id' => $product->id,
                            'is_unitary' => $product->is_unitary,
                        ],
                    ],
                ],
                'quantity' => $item['quantity'],
            ];
        }

            $lineItems[] = [
                'price_data' => [
                    'currency' => 'eur',
                    'unit_amount' => (int)($shippingPrice * 100),
                    'product_data' => [
                        'name' => 'Envío: ' . $shippingMethod->name,
                        'metadata' => [
                            'shipping_method_id' => $shippingMethod->id,
                            'type' => 'shipping',
                        ],
                    ],
                ],
                'quantity' => 1,
            ];


        return $lineItems;
    }

    protected function createPendingOrder($user, array $items, int $shippingMethodId, float $shippingPrice, float $orderTotal)
    {
        return DB::transaction(function () use ($user, $items, $shippingMethodId, $shippingPrice, $orderTotal) {
            $locale = $items[0]['locale'] ?? 'es';

            $order = Order::create([
                'user_id' => $user->id,
                'status' => 'pending',
                'total' => $orderTotal,
                'currency' => 'eur',
                'locale' => $locale,
            ]);

            foreach ($items as $item) {
                $product = Product::find($item['product_id']);

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'subtotal' => $product->price * $item['quantity'],
                ]);
            }

            $order->payment()->create([
                'order_id' => $order->id,
                'user_id' => $user->id,
                'amount' => $orderTotal,
                'status' => 'pending',
                'type' => 'one-time',
                'metadata' => [
                    'shipping_method_id' => $shippingMethodId,
                    'shipping_price' => $shippingPrice,
                ],
            ]);

            return $order;
        });
    }

    public function success(Request $request)
    {
        $sessionId = $request->get('session_id');

        $payment = Payment::where('session_id', $sessionId)->first();

        if (!$payment) {
            return redirect()->route('home')->with('error', 'Orden no encontrada');
        }

        return redirect()->route('cart.getCart',[
            'payment_success' => 'true',
            'order_id' => $payment->order->id,
            'total' => $payment->order->total,
        ]);
    }

    public function cancel(Request $request)
    {
        $sessionId = $request->get('session_id');

        $payment = Payment::where('session_id', $sessionId)->first();

        if (!$payment) {
            return redirect()->route('home')->with('error', 'Pago no encontrado');
        }
        $payment->update([
            'status' => 'cancelled',
        ]);

        $payment->order->update([
            'status' => 'cancelled',
        ]);

        return redirect()->route('cart.getCart',[
            'payment_cancelled' => 'true',
        ]);
    }
}
