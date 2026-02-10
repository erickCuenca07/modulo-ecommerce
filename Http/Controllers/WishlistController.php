<?php

namespace Modules\Ecommerce\Http\Controllers;

use Inertia\Inertia;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function getWishlist()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Usuario no autenticado'], 401);
        }

        $wishlist = Wishlist::with(['product' => function($query) {
                $query->select('id', 'name', 'slug', 'price', 'image', 'brand_id', 'category_id', 'color_id');
            }, 'product.brand:id,name', 'product.category:id,name', 'product.tags' => fn ($q) => $q->withAllTranslations(), 'product.color:id,name'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($wishlist);
    }

    public function addToWishlist(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Usuario no autenticado'], 401);
        }

        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $existing = Wishlist::where('user_id', $user->id)
            ->where('product_id', $request->product_id)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => true,
                'message' => 'Producto ya está en la lista de deseos',
                'wishlist_item' => $existing->load(['product.brand', 'product.category', 'product.tags' => fn ($q) => $q->withAllTranslations(), 'product.color'])
            ]);
        }

        $wishlist = Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $request->product_id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Producto añadido a la lista de deseos',
            'wishlist_item' => $wishlist->load(['product.brand', 'product.category', 'product.tags' => fn ($q) => $q->withAllTranslations(), 'product.color'])
        ]);
    }

    public function removeFromWishlist($productId)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Usuario no autenticado'], 401);
        }

        $wishlist = Wishlist::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->first();

        if (!$wishlist) {
            return response()->json(['error' => 'Producto no encontrado en la lista de deseos'], 404);
        }

        $wishlist->delete();

        return response()->json([
            'success' => true,
            'message' => 'Producto removido de la lista de deseos'
        ]);
    }

    public function clearWishlist()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Usuario no autenticado'], 401);
        }

        Wishlist::where('user_id', $user->id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Lista de deseos limpiada'
        ]);
    }
}
