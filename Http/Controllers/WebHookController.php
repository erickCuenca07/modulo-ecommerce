<?php

namespace Modules\Ecommerce\Http\Controllers;

use Stripe\Webhook;
use App\Models\Payment;
use Illuminate\Http\Request;
use App\Services\InvoiceService;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Modules\Ecommerce\Events\OrderCompleted;

class WebHookController extends Controller
{
    protected $invoiceService;

    public function __construct(InvoiceService $invoiceService)
    {
        $this->invoiceService = $invoiceService;
    }

    public function handle(Request $request)
    {
       $payload = $request->getContent();
       $signature = $request->header('Stripe-Signature');
       $webhookSecret = config('services.stripe.webhook_secret');

       try {
            $event = Webhook::constructEvent(
                $payload,
                $signature,
                $webhookSecret
            );

        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            Log::error('Stripe Webhook Signature Verification Failed', [
                'error' => $e->getMessage(),
                'signature_header' => $signature,
                'webhook_secret_set' => !empty($webhookSecret),
            ]);
            return response('Invalid signature', 400);
        } catch (\Exception $e) {
            Log::error('Stripe Webhook Error', [
                'error' => $e->getMessage(),
                'error_class' => get_class($e),
                'trace' => $e->getTraceAsString(),
            ]);
            return response('Webhook Error', 500);
        }

        switch ($event->type) {
            case 'checkout.session.completed':
                return $this->handleCheckoutSessionCompleted($event);
            case 'payment_intent.succeeded':
                return $this->handlePaymentIntentSucceeded($event);
            case 'payment_intent.payment_failed':
                return $this->handlePaymentIntentPaymentFailed($event);
            case 'payment_intent.canceled':
                return $this->handlePaymentIntentCanceled($event);
            case 'charge.refunded':
                return $this->handleChargeRefunded($event);
        }

       return response('Webhook handled', 200);
    }
   protected function handleCheckoutSessionCompleted(object $event)
   {
        $payment = Payment::where('session_id', $event->data->object->id)->first();

        if (!$payment) {
            Log::error('Payment not found', ['session_id' => $event->data->object->id]);
            return response('Payment not found', 404);
        }

        if ($payment->status === 'paid') {
            return response('Payment already paid', 200);
        }

        $shippingAddress = $event->data->object->customer_details ? [
            'name' => $event->data->object->customer_details->name ?? null,
            'email' => $event->data->object->customer_details->email ?? null,
            'line1' => $event->data->object->customer_details->address->line1 ?? null,
            'line2' => $event->data->object->customer_details->address->line2 ?? null,
            'city' => $event->data->object->customer_details->address->city ?? null,
            'postal_code' => $event->data->object->customer_details->address->postal_code ?? null,
            'country' => $event->data->object->customer_details->address->country ?? null,
            'state' => $event->data->object->customer_details->address->state ?? null,
            'phone' => $event->data->object->customer_details->phone ?? null,
        ] : null;

        $shippingMethodId = $payment->metadata['shipping_method_id'] ?? null;
        $shippingPrice = $payment->metadata['shipping_price'] ?? null;

        $payment->update([
            'status' => 'paid',
            'provider_payment_intent' => $event->data->object->payment_intent,
            'shipping_address' => $shippingAddress,
            'metadata' => [
                'event_id' => $event->id,
                'payment_intent' => $event->data->object->payment_intent,
                'mode' => $event->data->object->mode ?? null,
                'payment_status' => $event->data->object->payment_status ?? null,
                'status' => $event->data->object->status ?? null,
                'expires_at' => $event->data->object->expires_at ?? null,
                'created' => $event->data->object->created ?? null,
                'currency' => $event->data->object->currency ?? null,
                'amount_total' => $event->data->object->amount_total ?? null,
                'amount_subtotal' => $event->data->object->amount_subtotal ?? null,
                'amount_tax' => $event->data->object->total_details->amount_tax ?? null,
                'amount_shipping' => $event->data->object->total_details->amount_shipping ?? null,
                'amount_discount' => $event->data->object->total_details->amount_discount ?? null,
                'shipping_method_id' => $shippingMethodId,
                'shipping_price' => $shippingPrice,
            ],
        ]);

        $order = $payment->order;
        $order->update([
            'status' => 'paid',
            'address' => $shippingAddress,
            'phone' => $event->data->object->customer_details->phone ?? null,
        ]);

        try {
            $this->invoiceService->generateInvoice($order);
        } catch (\Exception $e) {
            Log::error('Error generating invoice in webhook', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);
        }

        event(new OrderCompleted($order));

        return response('Webhook handled', 200);
   }
   protected function handlePaymentIntentSucceeded(object $event)
   {
    Log::info('Payment Intent Succeeded', ['payload' => $event]);
    return response('Webhook handled', 200);
   }
   protected function handlePaymentIntentPaymentFailed(object $event)
   {
        Log::info('Payment Intent Payment Failed', ['payload' => $event]);

        $payment = Payment::where('session_id', $event->data->object->id)->first();
        if (!$payment) {
            Log::error('Payment not found', ['payment_intent_id' => $event->data->object->id]);
            return response('Payment not found', 404);
        }

        $payment->update([
            'status' => 'failed',
        ]);

        $order = $payment->order;
        $order->update([
            'status' => 'failed',
        ]);

        // event(new OrderFailed($order));

        return response('Webhook handled', 200);
   }

   protected function handlePaymentIntentCanceled(object $event)
   {
        Log::info('Payment Intent Canceled', ['payload' => $event]);

        $payment = Payment::where('session_id', $event->data->object->id)->first();
        if (!$payment) {
            Log::error('Payment not found', ['payment_intent_id' => $event->data->object->id]);
            return response('Payment not found', 404);
        }

        $payment->update([
            'status' => 'cancelled',
        ]);

        $order = $payment->order;
        $order->update([
            'status' => 'cancelled',
        ]);

        return response('Webhook handled', 200);
   }

   protected function handleChargeRefunded(object $event)
   {
        Log::info('Charge Refunded', ['payload' => $event]);

        $charge = $event->data->object;
        $sessionId = $charge->id;

        $payment = Payment::where('session_id', $sessionId)->first();
        if (!$payment) {
            Log::error('Payment not found for refund', ['session_id' => $sessionId]);
            return response('Payment not found', 404);
        }

        $refundAmount = $charge->amount_refunded / 100; // Convertir de centavos a euros
        $isFullRefund = $charge->amount_refunded === $charge->amount;

        $payment->update([
            'status' => $isFullRefund ? 'refunded' : 'partially_refunded',
            'refunded_amount' => $refundAmount,
        ]);

        $order = $payment->order;
        $order->update([
            'status' => $isFullRefund ? 'refunded' : 'partially_refunded',
        ]);

        // Aquí podrías devolver el stock de los productos si es necesario
        // event(new OrderRefunded($order, $refundAmount, $isFullRefund));

        return response('Webhook handled', 200);
   }
}
