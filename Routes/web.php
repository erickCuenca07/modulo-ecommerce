<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Ecommerce\Http\Controllers\AuthController;
use Modules\Ecommerce\Http\Controllers\CartController;
use Modules\Ecommerce\Http\Controllers\OrderController;
use Modules\Ecommerce\Http\Controllers\CategoryController;
use Modules\Ecommerce\Http\Controllers\PaymentsController;
use Modules\Ecommerce\Http\Controllers\EcommerceController;
use Modules\Ecommerce\Http\Controllers\ProductReviewController;
use Modules\Ecommerce\Http\Controllers\ProductSearchController;
use Modules\Ecommerce\Http\Controllers\UserController;

Route::get('/', [EcommerceController::class, 'home'])->name('home');
Route::get('/about', [EcommerceController::class, 'about'])->name('about');

Route::get('/category/{slug}', [CategoryController::class, 'categoryPage'])->name('ecommerce.category.index');

Route::get('/product/{slug}', [ProductSearchController::class, 'productPage'])->name('ecommerce.product.show');
Route::get('/search', [ProductSearchController::class, 'searchResultsPage'])->name('ecommerce.search.results.index');


Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');
Route::get('/reset-password', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', [UserController::class, 'user'])->name('auth.user');
    Route::put('/user', [UserController::class, 'updateUser'])->name('auth.user.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');
    Route::post('/send-verification-email', [AuthController::class, 'sendVerificationEmail'])->name('auth.send.verification.email');
});

Route::middleware(['auth:sanctum'])->prefix('/user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/personal-data', [UserController::class, 'personalData'])->name('personal-data');
    Route::get('/addresses', [UserController::class, 'addresses'])->name('addresses');
    Route::post('/addresses', [UserController::class, 'storeAddress'])->name('addresses.store');
    Route::put('/addresses/{id}', [UserController::class, 'updateAddress'])->name('addresses.update');
    Route::delete('/addresses/{id}', [UserController::class, 'deleteAddress'])->name('addresses.delete');
    Route::get('/orders', [UserController::class, 'orders'])->name('orders');
    Route::get('/wishlist', [UserController::class, 'wishlist'])->name('wishlist');
    Route::get('/payment-methods', [UserController::class, 'paymentMethods'])->name('payment-methods');
    Route::get('/coupons', [UserController::class, 'coupons'])->name('coupons');
    Route::get('/settings', [UserController::class, 'settings'])->name('settings');
    Route::get('/orders/{id}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');
});

Route::prefix('/cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'getCart'])->name('getCart');
});

Route::middleware(['web'])->group(function () {
    Route::get('/payments/success', [PaymentsController::class, 'success'])->name('ecommerce.payments.success');
    Route::get('/payments/cancel', [PaymentsController::class, 'cancel'])->name('ecommerce.payments.cancel');
});

Route::get('/email/verify/{id}/{hash}', function (Request $request) {
    $user = \App\Models\User::find($request->route('id'));

    if (!$user || !hash_equals(sha1($user->getEmailForVerification()), $request->route('hash'))) {
        return redirect('/?verification=invalid');
    }

    if ($user->hasVerifiedEmail()) {
        return redirect('/?verification=already-verified');
    }

    $user->markEmailAsVerified();

    return redirect('/?verification=success');
})->name('verification.verify');
