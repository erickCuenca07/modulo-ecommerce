<?php

namespace Modules\Ecommerce\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserController extends Controller
{

    public function user(Request $request)
    {
        $user = $request->user();

        $userData = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'email_verified_at' => $user->email_verified_at,
        ];

        return response()->json([
            'success' => true,
            'user' => $userData
        ]);
    }

    public function updateUser(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // Si el email cambió, enviar nueva verificación
        if ($user->wasChanged('email')) {
            $user->email_verified_at = null;
            $user->save();
            $user->sendEmailVerificationNotification();
        }

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'email_verified_at' => $user->email_verified_at,
            ],
            'message' => 'Usuario actualizado correctamente'
        ]);
    }

    public function dashboard(Request $request)
    {
        $user = $request->user();

        $totalOrders = $user->orders()->count();
        $totalSpent = $user->orders()->sum('total');
        $wishlistCount = $user->wishlists()->count();

        $recentOrders = $user->orders()
            ->with(['items.product:id,name,slug,image'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'order_number' => '#' . str_pad($order->id, 6, '0', STR_PAD_LEFT),
                    'total' => number_format($order->total, 2, '.', ''),
                    'status' => $order->status,
                    'created_at' => $order->created_at->toISOString(),
                    'items_count' => $order->items->count(),
                    'items' => $order->items->take(3)->map(function ($item) {
                        return [
                            'id' => $item->id,
                            'quantity' => $item->quantity,
                            'price' => number_format($item->price, 2, '.', ''),
                            'product' => [
                                'id' => $item->product->id,
                                'name' => $item->product->name,
                                'slug' => $item->product->slug,
                                'image' => $item->product->image,
                            ]
                        ];
                    })
                ];
            });

        return Inertia::render('Ecommerce::User/Dashboard', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'email_verified_at' => $user->email_verified_at,
                'created_at' => $user->created_at->toISOString(),
            ],
            'stats' => [
                'total_orders' => $totalOrders,
                'total_spent' => number_format($totalSpent, 2, '.', ''),
                'wishlist_count' => $wishlistCount,
            ],
            'recentOrders' => $recentOrders,
        ]);
    }

    public function personalData(Request $request)
    {
        $user = $request->user();
        return Inertia::render('Ecommerce::User/PersonalData', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'email_verified_at' => $user->email_verified_at,
            ]
        ]);
    }

    public function addresses(Request $request)
    {
        $user = $request->user();
        $addresses = $user->addresses()->orderBy('created_at', 'desc')->get();

        return Inertia::render('Ecommerce::User/Addresses', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'addresses' => $addresses
        ]);
    }

    public function storeAddress(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'full_name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'postal_code' => 'required|string|max:20',
            'country' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
        ]);

        $address = $user->addresses()->create($request->only([
            'full_name',
            'address',
            'city',
            'postal_code',
            'country',
            'phone',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Dirección creada correctamente',
            'address' => $address
        ]);
    }

    public function updateAddress(Request $request, $id)
    {
        $user = $request->user();
        $address = $user->addresses()->findOrFail($id);

        $request->validate([
            'full_name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'postal_code' => 'required|string|max:20',
            'country' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
        ]);

        $address->update($request->only([
            'full_name',
            'address',
            'city',
            'postal_code',
            'country',
            'phone',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Dirección actualizada correctamente',
            'address' => $address
        ]);
    }

    public function deleteAddress(Request $request, $id)
    {
        $user = $request->user();
        $address = $user->addresses()->findOrFail($id);
        $address->delete();

        return response()->json([
            'success' => true,
            'message' => 'Dirección eliminada correctamente'
        ]);
    }

    public function orders(Request $request)
    {
        $user = $request->user();
        return Inertia::render('Ecommerce::User/Orders', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ]
        ]);
    }

    public function wishlist(Request $request)
    {
        $user = $request->user();
        return Inertia::render('Ecommerce::User/Wishlist', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ]
        ]);
    }

    public function paymentMethods(Request $request)
    {
        $user = $request->user();
        return Inertia::render('Ecommerce::User/PaymentMethods', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ]
        ]);
    }

    public function coupons(Request $request)
    {
        $user = $request->user();
        return Inertia::render('Ecommerce::User/Coupons', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ]
        ]);
    }

    public function settings(Request $request)
    {
        $user = $request->user();
        return Inertia::render('Ecommerce::User/Settings', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ]
        ]);
    }
}
