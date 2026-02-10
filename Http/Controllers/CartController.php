<?php

namespace Modules\Ecommerce\Http\Controllers;

use App\Models\Cart;
use Inertia\Inertia;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function getCart(Request $request)
    {
        return Inertia::render('Ecommerce::Cart');
    }

    public function index(): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $cart = Cart::with(['items.product' => function ($query) {
            $query->select('id', 'name', 'slug', 'price', 'image');
        }])
            ->where('user_id', $user->id)
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json(['items' => []]);
        }

        $items = $cart->items->map(function (CartItem $item) {
            return [
                'product' => $item->product,
                'quantity' => $item->quantity,
            ];
        });

        return response()->json(['items' => $items->values()->all()]);
    }

    public function sync(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::firstOrCreate(
            ['user_id' => $user->id],
            ['user_id' => $user->id]
        );

        foreach ($request->items as $row) {
            $cart->items()->updateOrCreate([
                'product_id' => $row['product_id'],
            ], [
                'quantity' => $row['quantity'],
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Cart synced']);
    }
}
