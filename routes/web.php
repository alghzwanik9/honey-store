<?php

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// --- Public Routes ---

Route::get('/', HomeController::class)->name('home');

Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');

// AI Chat Route (Public)
Route::post('/chat', [\App\Http\Controllers\ChatController::class, 'sendMessage'])->name('chat.send');

// Sitemap
Route::get('/sitemap.xml', SitemapController::class);

// --- Cart Routes ---
Route::get('/cart', [\App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [\App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/remove', [\App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');

// --- Checkout Routes (Public: Guest & Authenticated) ---
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/{order}/success', [CheckoutController::class, 'success'])
    ->middleware('signed')
    ->name('checkout.success');

if (config('store.online_payments_enabled')) {
    // --- Payment Routes (Public to handle callbacks/redirects) ---
    Route::get('/checkout/callback', [\App\Http\Controllers\PaymentController::class, 'callback'])->name('checkout.callback');
    Route::get('/payment/success/{order}', [\App\Http\Controllers\PaymentController::class, 'success'])->name('payment.success');

    // --- Tamara Routes ---
    Route::prefix('tamara')->name('tamara.')->group(function () {
        Route::get('/{order}/success', [\App\Http\Controllers\TamaraController::class, 'success'])->name('success');
        Route::get('/{order}/failure', [\App\Http\Controllers\TamaraController::class, 'failure'])->name('failure');
        Route::get('/{order}/cancel', [\App\Http\Controllers\TamaraController::class, 'cancel'])->name('cancel');
        Route::post('/notification', [\App\Http\Controllers\TamaraController::class, 'notification'])->name('notification');
    });

    // --- Tabby Routes ---
    Route::prefix('tabby')->name('tabby.')->group(function () {
        Route::post('/checkout', [\App\Http\Controllers\TabbyController::class, 'initiateTabbyCheckoutLocal'])->name('checkout');
        Route::get('/{order}/success', [\App\Http\Controllers\TabbyController::class, 'success'])->name('success');
        Route::get('/{order}/cancel', [\App\Http\Controllers\TabbyController::class, 'cancel'])->name('cancel');
        Route::get('/{order}/failure', [\App\Http\Controllers\TabbyController::class, 'failure'])->name('failure');
    });

    // --- Webhooks (No Auth Required) ---
    Route::post('/checkout/webhook', [\App\Http\Controllers\PaymentController::class, 'webhook'])->name('checkout.webhook');
}

// --- Authenticated Customer Routes ---

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/my-orders', [\App\Http\Controllers\OrderController::class, 'index'])->name('orders.index');

    if (config('store.online_payments_enabled')) {
        Route::get('/checkout/{order}/payment', [\App\Http\Controllers\PaymentController::class, 'show'])->name('checkout.payment');
        Route::get('/checkout/{order}/bnpl', [\App\Http\Controllers\PaymentController::class, 'bnpl'])->name('checkout.bnpl');
        Route::post('/checkout/{order}/tamara-init', [\App\Http\Controllers\TamaraController::class, 'initTamara'])->name('tamara.init');
        Route::post('/checkout/{order}/tabby-init', [\App\Http\Controllers\TabbyController::class, 'initTabby'])->name('tabby.init');
    }

    Route::get('/orders/{order}', [\App\Http\Controllers\OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/invoice', [\App\Http\Controllers\OrderController::class, 'downloadInvoice'])->name('orders.invoice');
    Route::post('/orders/{order}/email-invoice', [\App\Http\Controllers\OrderController::class, 'emailInvoice'])->name('orders.email_invoice');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



// --- Legal Pages ---
Route::view('/privacy-policy', 'privacy-policy')->name('privacy-policy');
Route::view('/refund-policy', 'refund-policy')->name('refund-policy');
Route::view('/terms', 'terms')->name('terms');

// --- Auth Routes (Breeze) ---
require __DIR__ . '/auth.php';
