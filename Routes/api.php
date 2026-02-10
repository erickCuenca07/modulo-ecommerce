<?php

use Illuminate\Support\Facades\Route;
use Modules\Ecommerce\Http\Controllers\CartController;
use Modules\Ecommerce\Http\Controllers\OrderController;
use Modules\Ecommerce\Http\Controllers\WebHookController;
use Modules\Ecommerce\Http\Controllers\PaymentsController;
use Modules\Ecommerce\Http\Controllers\WishlistController;
use Modules\Ecommerce\Http\Controllers\EcommerceController;
use Modules\Ecommerce\Http\Controllers\ProductReviewController;
use Modules\Ecommerce\Http\Controllers\ProductSearchController;

Route::get('/categories', [EcommerceController::class, 'getCategories']);

Route::get('/products/search', [ProductSearchController::class, 'searchProducts']);


Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'getWishlist'])->name('ecommerce.wishlist.get');
    Route::post('/wishlist', [WishlistController::class, 'addToWishlist'])->name('ecommerce.wishlist.add');
    Route::delete('/wishlist/{productId}', [WishlistController::class, 'removeFromWishlist'])->name('ecommerce.wishlist.remove');
    Route::delete('/wishlist/clear', [WishlistController::class, 'clearWishlist'])->name('ecommerce.wishlist.clear');
});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('ecommerce.orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('ecommerce.orders.show');
});

Route::get('/product/{product}/reviews', [ProductReviewController::class, 'index'])->name('ecommerce.product.reviews.index');

Route::middleware(['auth:sanctum'])->group(function(){
    Route::post('/product/{product}/reviews', [ProductReviewController::class, 'store'])->name('ecommerce.product.reviews.store');
    Route::put('/reviews/{review}', [ProductReviewController::class, 'update'])->name('ecommerce.product.reviews.update');
    Route::delete('/reviews/{review}', [ProductReviewController::class, 'destroy'])->name('ecommerce.product.reviews.destroy');
});

Route::prefix('v1')->group(function () {
    Route::get('shipping-methods', [PaymentsController::class, 'getShippingMethods'])->name('ecommerce.shipping-methods.get');
});

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::get('cart', [CartController::class, 'index'])->name('ecommerce.cart.index');
    Route::post('cart/sync', [CartController::class, 'sync'])->name('ecommerce.cart.sync');
    Route::post('create-checkout-session', [PaymentsController::class, 'createCheckoutSession'])->name('ecommerce.payments.create-checkout-session');
});

Route::prefix('webhook')->group(function () {
    Route::post('stripe', [WebHookController::class, 'handle'])->name('ecommerce.webhook.stripe');
});
