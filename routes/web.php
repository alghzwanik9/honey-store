<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Support\Facades\Route;

// --- Public Storefront Routes ---

Route::get('/', function () {
    // Filtered / Search / All Products view
    if (request()->filled('search') || request()->filled('category') || request()->boolean('all')) {
        $query = Product::with('category')
            ->where('is_active', true)
            ->where('stock', '>', 0);

        if (request()->filled('search')) {
            // بحث ذكي: تكسير الجملة لكلمات وحذف "ال" التعريف
            $rawTerms = preg_split('/\s+/', trim((string) request('search')), -1, PREG_SPLIT_NO_EMPTY);
            $terms = array_filter(array_map(fn($t) => preg_replace('/^ال/', '', $t), $rawTerms));

            foreach ($terms as $term) {
                $query->where(function ($q) use ($term) {
                    $q->where('name', 'like', '%' . $term . '%')
                        ->orWhere('description', 'like', '%' . $term . '%')
                        ->orWhereHas('category', fn($c) => $c->where('name', 'like', '%' . $term . '%'));
                });
            }
        }

        if (request()->filled('category')) {
            $query->whereHas('category', function ($q) {
                $q->where('slug', request('category'));
            });
        }

        $products = $query->latest()->paginate(12)->withQueryString();

        return view('home', [
            'products' => $products,
            'isFiltered' => true,
        ]);
    }

    // Default Home Page view - Grouped by Category
    $categoriesWithProducts = Category::where('slug', '!=', 'honey')
        ->with(['products' => function ($q) {
            $q->where('is_active', true)->where('stock', '>', 0);
        }])->get()->filter(fn($category) => $category->products->count() > 0);

    $newProductsActive = Setting::where('key', 'new_products_active')->value('value') == '1';
    $newProducts = collect();
    if ($newProductsActive) {
        $count = (int) (Setting::where('key', 'new_products_count')->value('value') ?: 4);
        $newProducts = Product::with('category')
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->latest()
            ->take($count)
            ->get();
    }

    return view('home', [
        'isFiltered' => false,
        'categoriesWithProducts' => $categoriesWithProducts,
        'newProductsActive' => $newProductsActive,
        'newProducts' => $newProducts,
    ]);
})->name('home');

Route::get('/products/{product:slug}', function (Product $product) {
    $product->load('category');
    return view('products.show', ['product' => $product]);
})->name('products.show');

// AI Chat Route
Route::post('/chat', [ChatController::class, 'sendMessage'])
    ->middleware('throttle:20,1')
    ->name('chat.send');

// Sitemap
Route::get('/sitemap.xml', function () {
    $products = Product::where('is_active', true)->get();

    $content = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . view('sitemap', [
        'products' => $products,
    ])->render();

    return response($content)->header('Content-Type', 'text/xml');
});

// --- Cart Routes ---
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

// --- Authenticated Customer Routes ---
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/my-orders', [OrderController::class, 'index'])->name('orders.index');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/{order}/success', [CheckoutController::class, 'success'])->name('checkout.success');

    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/invoice', [OrderController::class, 'downloadInvoice'])->name('orders.invoice');
    Route::post('/orders/{order}/email-invoice', [OrderController::class, 'emailInvoice'])->name('orders.email_invoice');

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
