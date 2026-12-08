# Riwaa Honey Store Refactoring & WhatsApp Checkout Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Refactor the Riwaa Honey Laravel 12 monolith into a clean, secure, well-tested codebase by sidelining online payment gateways behind a feature flag, implementing guest-capable WhatsApp checkout with atomic DB stock/price integrity, fixing frontend bugs/duplication, and restoring a 100% passing test suite.

**Architecture:** Modular Laravel 12 Monolith using thin controllers, `FormRequest` validation, focused domain services (`StoreSettingsService`, `CatalogService`, `CartService`, `OrderService`, `WhatsAppOrderFormatter`), Filament v5 admin panel, and Blade + Tailwind CSS v3 + Alpine.js bundled via Vite. Payment gateway controllers/views (`Moyasar`, `Tamara`, `Tabby`) remain sidelined and non-routable unless `config('store.online_payments_enabled')` is explicitly enabled.

**Tech Stack:** PHP 8.2, Laravel 12, Filament 5.2, Livewire, MySQL (production) / SQLite `:memory:` (tests), Blade, Tailwind CSS 3, Alpine.js 3, Vite 7, PHPUnit 11, Laravel Pint.

## Global Constraints

- Preserve the **Riwaa Honey (متجر رِواء)** visual identity (`brand-navy`, `brand-gold`, `brand-cream`, `Cairo` font, RTL direction, and `KMG | AI` footer credit).
- Online payments (`Moyasar`, `Tamara`, `Tabby`) must be disabled by default via `ONLINE_PAYMENTS_ENABLED=false` and return `404` when disabled; do not delete their controller/view files so they can be re-enabled later after proper verification hardening.
- Guest checkout is allowed without mandatory login; authenticated users auto-link `user_id`.
- Order confirmation URLs for guests/users must use Laravel signed URLs (`URL::signedRoute`) to prevent IDOR enumeration.
- All prices and stock checks during checkout must come from database records inside `DB::transaction()` with row locking (`lockForUpdate()`), never trusting session cart prices.
- Migrations must execute cleanly on both MySQL and SQLite `:memory:`.

---

### Task 1: Store Configuration, Security Hardening, and Payment Route Flag

**Files:**
- Create: `config/store.php`
- Modify: `.env.example`
- Modify: `bootstrap/app.php:31-37`
- Modify: `app/Providers/Filament/AdminPanelProvider.php:24-34`
- Modify: `routes/web.php:92-141`
- Test: `tests/Feature/AdminSecurityTest.php`
- Test: `tests/Feature/PaymentFeatureFlagTest.php`

**Interfaces:**
- Produces: `config('store.online_payments_enabled')` (bool), `config('store.whatsapp_number')` (string), `config('store.phone')` (string), `config('store.email')` (string), `config('store.tiktok_url')` (?string).

- [ ] **Step 1: Write failing security and feature-flag tests**

Create `tests/Feature/PaymentFeatureFlagTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentFeatureFlagTest extends TestCase
{
    use RefreshDatabase;

    public function test_online_payment_routes_are_disabled_by_default(): void
    {
        $order = Order::create([
            'customer_name' => 'Test Customer',
            'customer_phone' => '0500000000',
            'total_amount' => 150,
            'status' => 'pending',
            'payment_method' => 'whatsapp',
            'payment_status' => 'pending',
        ]);

        $this->assertFalse(config('store.online_payments_enabled'));
        $this->get('/tabby/' . $order->id . '/success')->assertNotFound();
        $this->get('/tamara/' . $order->id . '/success')->assertNotFound();
        $this->get('/checkout/callback?id=123&status=paid')->assertNotFound();
        $this->post('/checkout/webhook', ['id' => '123', 'status' => 'paid'])->assertNotFound();
    }
}
```

Create `tests/Feature/AdminSecurityTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_registration_route_is_disabled(): void
    {
        $this->get('/admin/register')->assertNotFound();
    }

    public function test_non_admin_user_is_redirected_from_admin_panel(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)
            ->get('/admin')
            ->assertRedirect('/');
    }

    public function test_csrf_is_not_disabled_on_admin_or_livewire(): void
    {
        $bootstrap = file_get_contents(base_path('bootstrap/app.php'));

        $this->assertStringNotContainsString("'admin/*'", $bootstrap);
        $this->assertStringNotContainsString("'livewire/*'", $bootstrap);
    }
}
```

- [ ] **Step 2: Run tests to verify they fail**

Run: `php artisan test tests/Feature/PaymentFeatureFlagTest.php tests/Feature/AdminSecurityTest.php`
Expected: FAIL (`config('store.online_payments_enabled')` is null, `/tabby/{id}/success` returns 302 instead of 404, `/admin/register` returns 200, and `bootstrap/app.php` contains `'admin/*'`).

- [ ] **Step 3: Create `config/store.php` and update `.env.example`**

Create `config/store.php`:

```php
<?php

return [
    'online_payments_enabled' => filter_var(env('ONLINE_PAYMENTS_ENABLED', false), FILTER_VALIDATE_BOOLEAN),
    'whatsapp_number' => env('STORE_WHATSAPP_NUMBER', '966500000000'),
    'phone' => env('STORE_PHONE', '0500000000'),
    'email' => env('STORE_EMAIL', 'info@riwaa.store'),
    'tiktok_url' => env('STORE_TIKTOK_URL'),
];
```

Append to `.env.example`:

```dotenv

# Storefront & WhatsApp Checkout
ONLINE_PAYMENTS_ENABLED=false
STORE_WHATSAPP_NUMBER=966500000000
STORE_PHONE=0500000000
STORE_EMAIL=info@riwaa.store
STORE_TIKTOK_URL=
```

- [ ] **Step 4: Restore CSRF on admin/livewire, disable admin registration, and gate payment routes**

In `bootstrap/app.php:31-37`, replace `validateCsrfTokens`:

```php
        $middleware->validateCsrfTokens(except: array_filter([
            config('store.online_payments_enabled') ? 'checkout/webhook' : null,
            config('store.online_payments_enabled') ? 'checkout/callback' : null,
            config('store.online_payments_enabled') ? 'tamara/notification' : null,
        ]));
```

In `app/Providers/Filament/AdminPanelProvider.php:30-32`, remove `->registration()`:

```php
            ->login()
            ->colors([
```

In `routes/web.php:92-141`, guard Moyasar, Tamara, and Tabby routes inside `if (config('store.online_payments_enabled')) { ... }`, keeping `checkout.success` outside (it will be moved under `CheckoutController@success` in Task 5).

- [ ] **Step 5: Run tests to verify pass**

Run: `php artisan test tests/Feature/PaymentFeatureFlagTest.php tests/Feature/AdminSecurityTest.php`
Expected: PASS (all 4 tests pass).

- [ ] **Step 6: Commit**

```bash
git add config/store.php .env.example bootstrap/app.php app/Providers/Filament/AdminPanelProvider.php routes/web.php tests/Feature/PaymentFeatureFlagTest.php tests/Feature/AdminSecurityTest.php
git commit -m "security: enforce CSRF on admin/livewire, disable admin registration, and gate payment routes"
```

---

### Task 2: Database Migration & Strict Model/Factory Alignment

**Files:**
- Create: `database/migrations/2026_12_09_000000_refactor_orders_for_whatsapp_and_consistency.php`
- Modify: `database/factories/UserFactory.php:24-33`
- Modify: `app/Http/Controllers/Auth/RegisteredUserController.php:38-42`
- Modify: `app/Models/Order.php:1-37`
- Test: `tests/Feature/ProfileTest.php`

**Interfaces:**
- Produces: `orders.user_id` as `unsignedBigInteger|null`, `orders.status` as `string(32)` default `'pending'`, `User::$phone` always present on created/factory `User` instances.

- [ ] **Step 1: Run `ProfileTest` to confirm strict attribute failure**

Run: `php artisan test tests/Feature/ProfileTest.php`
Expected: FAIL on `test_profile_page_is_displayed` with `MissingAttributeException: The attribute [phone] either does not exist or was not retrieved for model [App\Models\User]`.

- [ ] **Step 2: Create migration `2026_12_09_000000_refactor_orders_for_whatsapp_and_consistency.php`**

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE orders MODIFY COLUMN user_id BIGINT UNSIGNED NULL');
            DB::statement("ALTER TABLE orders MODIFY COLUMN status VARCHAR(32) NOT NULL DEFAULT 'pending'");
        } else {
            Schema::table('orders', function (Blueprint $table) {
                $table->unsignedBigInteger('user_id')->nullable()->change();
                $table->string('status', 32)->default('pending')->change();
            });
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->index('user_id', 'orders_user_id_index');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_user_id_index');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE orders MODIFY COLUMN user_id DECIMAL(10, 2) NULL');
            DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending', 'shipped', 'completed') NOT NULL DEFAULT 'pending'");
        } else {
            Schema::table('orders', function (Blueprint $table) {
                $table->decimal('user_id', 10, 2)->nullable()->change();
                $table->enum('status', ['pending', 'shipped', 'completed'])->default('pending')->change();
            });
        }
    }
};
```

- [ ] **Step 3: Update `UserFactory.php`, `RegisteredUserController.php`, and `Order.php`**

In `database/factories/UserFactory.php:26-32`, add `'phone' => null,`:

```php
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => null,
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
```

In `app/Http/Controllers/Auth/RegisteredUserController.php:38-42`, initialize `'phone' => null,`:

```php
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => null,
            'password' => Hash::make($request->password),
        ]);
```

In `app/Models/Order.php`, add proper casts and `payment_method_label` / `status_label` accessors:

```php
<?php

namespace App\Models;

use App\Traits\HasZatcaQr;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasZatcaQr;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'total_amount' => 'decimal:2',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'whatsapp' => 'طلب عبر واتساب',
            'cod' => 'الدفع عند الاستلام',
            'card' => 'بطاقة مدى / ائتمان',
            'tamara' => 'تمارا',
            'tabby' => 'تابي',
            default => (string) ($this->payment_method ?? 'طلب عبر واتساب'),
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'قيد الانتظار',
            'confirmed' => 'تم التأكيد',
            'processing' => 'جاري التجهيز',
            'shipped' => 'تم الشحن',
            'completed' => 'مكتمل',
            'cancelled' => 'ملغي',
            default => (string) $this->status,
        };
    }
}
```

- [ ] **Step 4: Run `ProfileTest` and verify pass**

Run: `php artisan test tests/Feature/ProfileTest.php`
Expected: PASS (all 5 tests in `ProfileTest` pass).

- [ ] **Step 5: Commit**

```bash
git add database/migrations/2026_12_09_000000_refactor_orders_for_whatsapp_and_consistency.php database/factories/UserFactory.php app/Http/Controllers/Auth/RegisteredUserController.php app/Models/Order.php
git commit -m "db: normalize orders user_id and status columns and align User phone attribute"
```

---

### Task 3: Domain Settings & Catalog Caching + Filament Admin Alignment

**Files:**
- Create: `app/Services/StoreSettingsService.php`
- Create: `app/Services/CatalogService.php`
- Modify: `app/Models/Category.php`
- Modify: `app/Models/Product.php`
- Modify: `app/Models/Setting.php`
- Modify: `app/Providers/AppServiceProvider.php`
- Modify: `app/Filament/Pages/ManageStoreSettings.php`
- Modify: `app/Filament/Resources/Orders/Schemas/OrderForm.php`
- Modify: `app/Filament/Resources/Orders/Tables/OrdersTable.php`
- Test: `tests/Feature/StoreSettingsAndCatalogTest.php`

**Interfaces:**
- Produces:
  - `StoreSettingsService::whatsappNumber(): string`
  - `StoreSettingsService::phone(): string`
  - `StoreSettingsService::email(): string`
  - `StoreSettingsService::tiktokUrl(): ?string`
  - `StoreSettingsService::announcementActive(): bool`
  - `StoreSettingsService::announcementText(): ?string`
  - `StoreSettingsService::newProductsActive(): bool`
  - `StoreSettingsService::newProductsCount(): int`
  - `StoreSettingsService::onlinePaymentsEnabled(): bool`
  - `CatalogService::getNavigationCategories(): Collection`
  - `CatalogService::getHomeShowcaseData(): array`
  - `CatalogService::filterProducts(?string $search, ?string $categorySlug, int $perPage = 12): LengthAwarePaginator`
  - `CatalogService::getRelatedProducts(Product $product, int $limit = 4): Collection`

- [ ] **Step 1: Write failing test for settings caching, invalidation, and Arabic search**

Create `tests/Feature/StoreSettingsAndCatalogTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Services\CatalogService;
use App\Services\StoreSettingsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreSettingsAndCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_settings_service_caches_and_invalidates_on_save(): void
    {
        $service = app(StoreSettingsService::class);
        $this->assertSame('966500000000', $service->whatsappNumber());

        Setting::updateOrCreate(['key' => 'store_whatsapp'], ['value' => '966551234567', 'type' => 'string']);

        $this->assertSame('966551234567', $service->whatsappNumber());
    }

    public function test_catalog_service_normalizes_arabic_definite_article_in_search(): void
    {
        $category = Category::create(['name' => 'سدر', 'slug' => 'sidr']);
        Product::create([
            'name' => 'عسل سدر ملكي',
            'slug' => 'royal-sidr',
            'description' => 'عسل طبيعي',
            'price' => 250,
            'stock' => 5,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $results = app(CatalogService::class)->filterProducts('السدر', null);

        $this->assertSame(1, $results->total());
        $this->assertSame('royal-sidr', $results->first()->slug);
    }
}
```

- [ ] **Step 2: Run test to verify failure**

Run: `php artisan test tests/Feature/StoreSettingsAndCatalogTest.php`
Expected: FAIL (`Class "App\Services\StoreSettingsService" not found`).

- [ ] **Step 3: Implement `StoreSettingsService`, `CatalogService`, and model cache invalidation**

Create `app/Services/StoreSettingsService.php`:

```php
<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class StoreSettingsService
{
    public const CACHE_KEY = 'store_settings.all';

    public function all(): array
    {
        return Cache::remember(self::CACHE_KEY, 3600, function (): array {
            if (! Schema::hasTable('settings')) {
                return [];
            }

            return Setting::query()->pluck('value', 'key')->all();
        });
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public function onlinePaymentsEnabled(): bool
    {
        return (bool) config('store.online_payments_enabled', false);
    }

    public function announcementActive(): bool
    {
        return ($this->all()['announcement_active'] ?? '0') === '1';
    }

    public function announcementText(): ?string
    {
        $text = $this->all()['announcement_text'] ?? null;

        return $text !== '' ? $text : null;
    }

    public function newProductsActive(): bool
    {
        return ($this->all()['new_products_active'] ?? '0') === '1';
    }

    public function newProductsCount(): int
    {
        $count = (int) ($this->all()['new_products_count'] ?? 4);

        return max(1, min(24, $count));
    }

    public function whatsappNumber(): string
    {
        $raw = $this->all()['store_whatsapp'] ?? config('store.whatsapp_number', '966500000000');
        $digits = preg_replace('/[^0-9]/', '', (string) $raw);

        if ($digits === '') {
            return '966500000000';
        }

        if (str_starts_with($digits, '0')) {
            return '966' . substr($digits, 1);
        }

        return $digits;
    }

    public function phone(): string
    {
        $val = trim((string) ($this->all()['store_phone'] ?? ''));

        return $val !== '' ? $val : (string) config('store.phone', '0500000000');
    }

    public function email(): string
    {
        $val = trim((string) ($this->all()['store_email'] ?? ''));

        return $val !== '' ? $val : (string) config('store.email', 'info@riwaa.store');
    }

    public function tiktokUrl(): ?string
    {
        $val = trim((string) ($this->all()['store_tiktok_url'] ?? config('store.tiktok_url', '')));

        return $val !== '' ? $val : null;
    }
}
```

Create `app/Services/CatalogService.php`:

```php
<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class CatalogService
{
    public const NAV_CACHE_KEY = 'catalog.nav_categories';

    public function __construct(
        private readonly StoreSettingsService $settings
    ) {}

    public function clearCache(): void
    {
        Cache::forget(self::NAV_CACHE_KEY);
        Cache::forget('ai_product_context');
    }

    public function getNavigationCategories(): Collection
    {
        return Cache::remember(self::NAV_CACHE_KEY, 3600, function (): Collection {
            if (! Schema::hasTable('categories')) {
                return collect();
            }

            return Category::query()
                ->where('slug', '!=', 'honey')
                ->orderBy('name')
                ->get();
        });
    }

    public function getHomeShowcaseData(): array
    {
        $categoriesWithProducts = Category::query()
            ->where('slug', '!=', 'honey')
            ->with(['products' => function ($query) {
                $query->where('is_active', true)
                    ->where('stock', '>', 0)
                    ->with('category');
            }])
            ->get()
            ->filter(fn (Category $category) => $category->products->isNotEmpty());

        $newProductsActive = $this->settings->newProductsActive();
        $newProducts = collect();

        if ($newProductsActive) {
            $newProducts = Product::query()
                ->with('category')
                ->where('is_active', true)
                ->where('stock', '>', 0)
                ->latest()
                ->take($this->settings->newProductsCount())
                ->get();
        }

        return [
            'categoriesWithProducts' => $categoriesWithProducts,
            'newProductsActive' => $newProductsActive,
            'newProducts' => $newProducts,
        ];
    }

    public function filterProducts(?string $search, ?string $categorySlug, int $perPage = 12): LengthAwarePaginator
    {
        $query = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->where('stock', '>', 0);

        if ($search !== null && trim($search) !== '') {
            $rawTerms = preg_split('/\s+/', trim($search), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $terms = array_filter(array_map(fn (string $term) => preg_replace('/^ال/u', '', $term), $rawTerms));

            foreach ($terms as $term) {
                $query->where(function ($subQuery) use ($term) {
                    $subQuery->where('name', 'like', "%{$term}%")
                        ->orWhere('description', 'like', "%{$term}%")
                        ->orWhereHas('category', fn ($catQuery) => $catQuery->where('name', 'like', "%{$term}%"));
                });
            }
        }

        if ($categorySlug !== null && trim($categorySlug) !== '') {
            $query->whereHas('category', fn ($catQuery) => $catQuery->where('slug', $categorySlug));
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function getRelatedProducts(Product $product, int $limit = 4): Collection
    {
        return Product::query()
            ->with('category')
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->where('id', '!=', $product->id)
            ->when($product->category_id, fn ($q) => $q->where('category_id', $product->category_id))
            ->latest()
            ->take($limit)
            ->get();
    }
}
```

Update `app/Models/Setting.php`:

```php
<?php

namespace App\Models;

use App\Services\StoreSettingsService;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'type'];

    protected static function booted(): void
    {
        $flush = fn () => app(StoreSettingsService::class)->clearCache();
        static::saved($flush);
        static::deleted($flush);
    }
}
```

Update `app/Models/Category.php`:

```php
<?php

namespace App\Models;

use App\Services\CatalogService;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $guarded = [];

    protected static function booted(): void
    {
        $flush = fn () => app(CatalogService::class)->clearCache();
        static::saved($flush);
        static::deleted($flush);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
```

In `app/Models/Product.php`, also flush `CatalogService::clearCache()` on `saved` and `deleted`.

- [ ] **Step 4: Scope `AppServiceProvider` View Composer & Update Filament Settings/Orders**

Update `app/Providers/AppServiceProvider.php:29-39`:

```php
        View::composer(['components.layout', 'layouts.navigation', 'privacy-policy'], function ($view) {
            $view->with('honeyCategories', app(\App\Services\CatalogService::class)->getNavigationCategories());
            $view->with('storeSettings', app(\App\Services\StoreSettingsService::class));
        });
```

Update `app/Filament/Pages/ManageStoreSettings.php` to include `store_whatsapp`, `store_phone`, `store_email`, `store_tiktok_url` fields and clear cache on save.
Update `app/Filament/Resources/Orders/Schemas/OrderForm.php` and `OrdersTable.php` to include `'confirmed' => 'تم التأكيد'`, `'processing' => 'جاري التجهيز'`, and display `payment_method` (`'whatsapp' => 'طلب عبر واتساب'`).

- [ ] **Step 5: Run tests to verify pass**

Run: `php artisan test tests/Feature/StoreSettingsAndCatalogTest.php`
Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add app/Services/StoreSettingsService.php app/Services/CatalogService.php app/Models/Setting.php app/Models/Category.php app/Models/Product.php app/Providers/AppServiceProvider.php app/Filament/Pages/ManageStoreSettings.php app/Filament/Resources/Orders/Schemas/OrderForm.php app/Filament/Resources/Orders/Tables/OrdersTable.php tests/Feature/StoreSettingsAndCatalogTest.php
git commit -m "feat: add cached StoreSettingsService and CatalogService with Filament WhatsApp settings"
```

---

### Task 4: Cart Service, FormRequests, and CartController Refactoring

**Files:**
- Create: `app/Services/CartService.php`
- Create: `app/Http/Requests/AddToCartRequest.php`
- Create: `app/Http/Requests/RemoveFromCartRequest.php`
- Modify: `app/Http/Controllers/CartController.php`
- Test: `tests/Feature/CartTest.php`

**Interfaces:**
- Produces:
  - `CartService::all(): array`
  - `CartService::total(): float`
  - `CartService::add(Product $product, int $quantity): void`
  - `CartService::remove(int $productId): bool`
  - `CartService::clear(): void`

- [ ] **Step 1: Write failing `CartTest`**

Create `tests/Feature/CartTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_adding_product_uses_sale_price_when_available(): void
    {
        $category = Category::create(['name' => 'سدر', 'slug' => 'sidr']);
        $product = Product::create([
            'name' => 'عسل سدر',
            'slug' => 'sidr-1',
            'price' => 200,
            'sale_price' => 150,
            'stock' => 5,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $this->post(route('cart.add', $product), ['quantity' => 2])->assertRedirect();

        $cart = session('cart');
        $this->assertSame(150.0, (float) $cart[$product->id]['price']);
        $this->assertSame(2, $cart[$product->id]['quantity']);
    }

    public function test_cumulative_cart_quantity_cannot_exceed_product_stock(): void
    {
        $category = Category::create(['name' => 'سدر', 'slug' => 'sidr']);
        $product = Product::create([
            'name' => 'عسل سدر',
            'slug' => 'sidr-2',
            'price' => 200,
            'stock' => 3,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $this->post(route('cart.add', $product), ['quantity' => 2])->assertRedirect();
        $this->post(route('cart.add', $product), ['quantity' => 2])->assertSessionHasErrors('quantity');

        $this->assertSame(2, session('cart')[$product->id]['quantity']);
    }

    public function test_product_can_be_removed_from_cart_via_delete(): void
    {
        $category = Category::create(['name' => 'سدر', 'slug' => 'sidr']);
        $product = Product::create([
            'name' => 'عسل سدر',
            'slug' => 'sidr-3',
            'price' => 200,
            'stock' => 5,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $this->post(route('cart.add', $product), ['quantity' => 1]);
        $this->delete(route('cart.remove'), ['id' => $product->id])->assertRedirect();

        $this->assertEmpty(session('cart'));
    }
}
```

- [ ] **Step 2: Run test to verify failure**

Run: `php artisan test tests/Feature/CartTest.php`
Expected: FAIL (`test_cumulative_cart_quantity_cannot_exceed_product_stock` fails because `CartController::add` allows exceeding stock).

- [ ] **Step 3: Implement `CartService`, `AddToCartRequest`, `RemoveFromCartRequest`, and `CartController`**

Create `app/Services/CartService.php`:

```php
<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Validation\ValidationException;

class CartService
{
    private const SESSION_KEY = 'cart';

    public function all(): array
    {
        return session()->get(self::SESSION_KEY, []);
    }

    public function isEmpty(): bool
    {
        return empty($this->all());
    }

    public function total(): float
    {
        return (float) array_reduce($this->all(), function (float $carry, array $item): float {
            return $carry + ((float) $item['price'] * (int) $item['quantity']);
        }, 0.0);
    }

    public function add(Product $product, int $quantity): void
    {
        if (! $product->is_active || $product->stock <= 0) {
            throw ValidationException::withMessages([
                'quantity' => 'هذا المنتج غير متوفر حالياً.',
            ]);
        }

        $cart = $this->all();
        $existingQty = isset($cart[$product->id]) ? (int) $cart[$product->id]['quantity'] : 0;
        $newQty = $existingQty + $quantity;

        if ($newQty > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => "الكمية المطلوبة تتجاوز المخزون المتاح ({$product->stock}).",
            ]);
        }

        $unitPrice = $product->sale_price > 0 ? (float) $product->sale_price : (float) $product->price;

        $cart[$product->id] = [
            'name' => $product->name,
            'quantity' => $newQty,
            'price' => $unitPrice,
            'image_url' => $product->image_url ?: ($product->category?->image),
            'slug' => $product->slug,
        ];

        session()->put(self::SESSION_KEY, $cart);
    }

    public function remove(int $productId): bool
    {
        $cart = $this->all();

        if (! isset($cart[$productId])) {
            return false;
        }

        unset($cart[$productId]);
        session()->put(self::SESSION_KEY, $cart);

        return true;
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }
}
```

Create `app/Http/Requests/AddToCartRequest.php`:

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddToCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'quantity' => ['required', 'integer', 'min:1'],
        ];
    }
}
```

Create `app/Http/Requests/RemoveFromCartRequest.php`:

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RemoveFromCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => ['required', 'integer'],
        ];
    }
}
```

Update `app/Http/Controllers/CartController.php`:

```php
<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\RemoveFromCartRequest;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cart
    ) {}

    public function index(): View
    {
        return view('cart', [
            'cart' => $this->cart->all(),
            'total' => $this->cart->total(),
        ]);
    }

    public function add(AddToCartRequest $request, Product $product): RedirectResponse
    {
        $this->cart->add($product, (int) $request->validated('quantity'));

        return redirect()->back()->with('success', 'تم إضافة المنتج للسلة بنجاح!');
    }

    public function remove(RemoveFromCartRequest $request): RedirectResponse
    {
        $removed = $this->cart->remove((int) $request->validated('id'));

        return $removed
            ? redirect()->back()->with('success', 'تم حذف المنتج من السلة!')
            : redirect()->back();
    }
}
```

- [ ] **Step 4: Run `CartTest` to verify pass**

Run: `php artisan test tests/Feature/CartTest.php`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add app/Services/CartService.php app/Http/Requests/AddToCartRequest.php app/Http/Requests/RemoveFromCartRequest.php app/Http/Controllers/CartController.php tests/Feature/CartTest.php
git commit -m "refactor: extract CartService and FormRequests with cumulative stock validation"
```

---

### Task 5: WhatsApp Order Flow, OrderService, Signed Success URL, and Checkout Refactoring

**Files:**
- Create: `app/Services/OrderService.php`
- Create: `app/Services/WhatsAppOrderFormatter.php`
- Create: `app/Http/Requests/StoreOrderRequest.php`
- Modify: `app/Http/Controllers/CheckoutController.php`
- Modify: `app/Http/Controllers/OrderController.php`
- Modify: `routes/web.php`
- Delete: `tests/Feature/MoyasarPaymentTest.php`
- Create: `tests/Feature/WhatsAppCheckoutTest.php`

**Interfaces:**
- Produces:
  - `OrderService::createWhatsAppOrder(array $customerData, ?User $user = null): Order`
  - `WhatsAppOrderFormatter::buildPlainTextSummary(Order $order): string`
  - `WhatsAppOrderFormatter::buildWhatsAppUrl(Order $order): string`
  - Routes: `GET /checkout` (`checkout.index`, public), `POST /checkout` (`checkout.store`, public), `GET /checkout/{order}/success` (`checkout.success`, middleware `signed`).

- [ ] **Step 1: Write failing `WhatsAppCheckoutTest`**

Create `tests/Feature/WhatsAppCheckoutTest.php`:

```php
<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhatsAppCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_place_whatsapp_order_using_authoritative_db_prices_and_stock(): void
    {
        Setting::updateOrCreate(['key' => 'store_whatsapp'], ['value' => '966551112222', 'type' => 'string']);

        $category = Category::create(['name' => 'سدر', 'slug' => 'sidr']);
        $product = Product::create([
            'name' => 'عسل سدر بلدي',
            'slug' => 'sidr-local',
            'price' => 300,
            'sale_price' => 250,
            'stock' => 5,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        // Tampered session price (1 SAR) should be ignored in favor of DB sale_price (250 SAR)
        $tamperedCart = [
            $product->id => [
                'name' => $product->name,
                'quantity' => 2,
                'price' => 1,
                'image_url' => null,
                'slug' => $product->slug,
            ],
        ];

        $response = $this->withSession(['cart' => $tamperedCart])
            ->post(route('checkout.store'), [
                'customer_name' => 'محمد العتيبي',
                'customer_phone' => '0551112222',
                'city' => 'الرياض',
                'address' => 'حي النرجس، شارع 10',
                'postal_code' => '12345',
            ]);

        $order = Order::latest()->first();
        $this->assertNotNull($order);
        $this->assertNull($order->user_id);
        $this->assertSame('whatsapp', $order->payment_method);
        $this->assertSame('pending', $order->status);
        $this->assertSame('500.00', (string) $order->total_amount);

        $product->refresh();
        $this->assertSame(3, $product->stock);

        $response->assertRedirect();
        $response->assertSessionMissing('cart');

        $location = $response->headers->get('Location');
        $this->get($location)
            ->assertOk()
            ->assertSee('https://wa.me/966551112222?text=', false)
            ->assertSee('#'.$order->id);
    }

    public function test_unsigned_checkout_success_url_returns_forbidden(): void
    {
        $order = Order::create([
            'customer_name' => 'Guest',
            'customer_phone' => '0500000000',
            'total_amount' => 100,
            'status' => 'pending',
            'payment_method' => 'whatsapp',
            'payment_status' => 'pending',
        ]);

        $this->get('/checkout/'.$order->id.'/success')->assertForbidden();
    }

    public function test_authenticated_user_order_links_user_id(): void
    {
        $user = User::factory()->create(['name' => 'خالد']);
        $category = Category::create(['name' => 'طلح', 'slug' => 'talh']);
        $product = Product::create([
            'name' => 'عسل طلح',
            'slug' => 'talh-1',
            'price' => 180,
            'stock' => 4,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $this->actingAs($user)
            ->withSession(['cart' => [
                $product->id => ['name' => $product->name, 'quantity' => 1, 'price' => 180, 'image_url' => null, 'slug' => $product->slug],
            ]])
            ->post(route('checkout.store'), [
                'customer_name' => 'خالد',
                'customer_phone' => '0550001111',
                'city' => 'جدة',
                'address' => 'حي الروضة',
            ])
            ->assertRedirect();

        $order = Order::latest()->first();
        $this->assertSame($user->id, $order->user_id);
    }
}
```

- [ ] **Step 2: Run test to verify failure**

Run: `php artisan test tests/Feature/WhatsAppCheckoutTest.php`
Expected: FAIL (`checkout.index`/`checkout.store` still require `auth` and expect `payment_method`).

- [ ] **Step 3: Implement `OrderService`, `WhatsAppOrderFormatter`, `StoreOrderRequest`, and update `CheckoutController` & `routes/web.php`**

Create `app/Services/OrderService.php`:

```php
<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(
        private readonly CartService $cart
    ) {}

    public function createWhatsAppOrder(array $customerData, ?User $user = null): Order
    {
        $cartItems = $this->cart->all();

        if (empty($cartItems)) {
            throw ValidationException::withMessages([
                'cart' => 'السلة فارغة!',
            ]);
        }

        $order = DB::transaction(function () use ($cartItems, $customerData, $user): Order {
            $productIds = array_keys($cartItems);
            $products = Product::query()
                ->whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $totalAmount = 0.0;
            $lineItems = [];

            foreach ($cartItems as $productId => $details) {
                $product = $products->get((int) $productId);
                $quantity = max(1, (int) ($details['quantity'] ?? 1));

                if (! $product || ! $product->is_active || $product->stock < $quantity) {
                    $name = $product?->name ?? ($details['name'] ?? 'المنتج');
                    throw ValidationException::withMessages([
                        'cart' => "الكمية المطلوبة من ({$name}) غير متوفرة حالياً في المخزون.",
                    ]);
                }

                $unitPrice = $product->sale_price > 0 ? (float) $product->sale_price : (float) $product->price;
                $totalAmount += $unitPrice * $quantity;

                $lineItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'price' => $unitPrice,
                ];
            }

            $order = Order::create([
                'customer_name' => $customerData['customer_name'],
                'customer_phone' => $customerData['customer_phone'],
                'user_id' => $user?->id,
                'total_amount' => round($totalAmount, 2),
                'status' => 'pending',
                'address' => $customerData['address'],
                'city' => $customerData['city'],
                'postal_code' => $customerData['postal_code'] ?? null,
                'payment_method' => 'whatsapp',
                'payment_status' => 'pending',
                'latitude' => $customerData['latitude'] ?? null,
                'longitude' => $customerData['longitude'] ?? null,
            ]);

            foreach ($lineItems as $line) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $line['product']->id,
                    'quantity' => $line['quantity'],
                    'price' => $line['price'],
                ]);

                $line['product']->decrement('stock', $line['quantity']);
            }

            return $order;
        });

        $this->cart->clear();

        return $order->load('items.product');
    }
}
```

Create `app/Services/WhatsAppOrderFormatter.php`:

```php
<?php

namespace App\Services;

use App\Models\Order;

class WhatsAppOrderFormatter
{
    public function __construct(
        private readonly StoreSettingsService $settings
    ) {}

    public function buildPlainTextSummary(Order $order): string
    {
        $order->loadMissing('items.product');

        $lines = [
            "السلام عليكم، أرغب في تأكيد طلبي من متجر رِواء 🍯",
            "رقم الطلب: #{$order->id}",
            "الاسم: {$order->customer_name}",
            "الجوال: {$order->customer_phone}",
            "المدينة: {$order->city}",
            "العنوان: {$order->address}",
        ];

        if ($order->latitude && $order->longitude) {
            $lines[] = "الموقع: https://www.google.com/maps?q={$order->latitude},{$order->longitude}";
        }

        $lines[] = '';
        $lines[] = 'المنتجات:';

        foreach ($order->items as $item) {
            $name = $item->product?->name ?? 'منتج';
            $subtotal = number_format((float) $item->price * (int) $item->quantity, 2);
            $lines[] = "- {$name} × {$item->quantity} = {$subtotal} ر.س";
        }

        $lines[] = '';
        $lines[] = 'الإجمالي: '.number_format((float) $order->total_amount, 2).' ر.س';

        return implode("\n", $lines);
    }

    public function buildWhatsAppUrl(Order $order): string
    {
        $number = $this->settings->whatsappNumber();
        $message = rawurlencode($this->buildPlainTextSummary($order));

        return "https://wa.me/{$number}?text={$message}";
    }
}
```

Create `app/Http/Requests/StoreOrderRequest.php`:

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (! $this->filled('customer_name') && $this->user()) {
            $this->merge(['customer_name' => $this->user()->name]);
        }
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:500'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ];
    }
}
```

Update `app/Http/Controllers/CheckoutController.php`:

```php
<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\WhatsAppOrderFormatter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cart,
        private readonly OrderService $orders,
        private readonly WhatsAppOrderFormatter $whatsApp
    ) {}

    public function index(): View|RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'السلة فارغة!');
        }

        return view('checkout.index', [
            'cart' => $this->cart->all(),
            'total' => $this->cart->total(),
        ]);
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'السلة فارغة!');
        }

        $order = $this->orders->createWhatsAppOrder(
            $request->validated(),
            $request->user()
        );

        return redirect()->to(
            URL::signedRoute('checkout.success', ['order' => $order->id])
        );
    }

    public function success(Order $order): View
    {
        $order->load('items.product');

        return view('checkout.success', [
            'order' => $order,
            'whatsappUrl' => $this->whatsApp->buildWhatsAppUrl($order),
            'whatsappSummary' => $this->whatsApp->buildPlainTextSummary($order),
        ]);
    }
}
```

In `routes/web.php`: move `GET /checkout`, `POST /checkout`, and `GET /checkout/{order}/success` (`->middleware('signed')`) to public checkout routes (no mandatory `auth`), and keep `my-orders` / `orders/{order}` / `profile` inside `auth` middleware. Also update `OrderController@show` to pass `$whatsappUrl` from `WhatsAppOrderFormatter`.

- [ ] **Step 4: Remove obsolete `MoyasarPaymentTest.php` and run `WhatsAppCheckoutTest`**

Remove `tests/Feature/MoyasarPaymentTest.php`, then run:
`php artisan test tests/Feature/WhatsAppCheckoutTest.php`
Expected: PASS (3 tests pass).

- [ ] **Step 5: Commit**

```bash
git rm tests/Feature/MoyasarPaymentTest.php
git add app/Services/OrderService.php app/Services/WhatsAppOrderFormatter.php app/Http/Requests/StoreOrderRequest.php app/Http/Controllers/CheckoutController.php app/Http/Controllers/OrderController.php routes/web.php tests/Feature/WhatsAppCheckoutTest.php
git commit -m "feat: implement guest-capable WhatsApp checkout with atomic stock/price checks and signed confirmation URLs"
```

---

### Task 6: Thin Read Controllers (`HomeController`, `ProductController`, `SitemapController`) & Auth/Example Test Recovery

**Files:**
- Create: `app/Http/Controllers/HomeController.php`
- Create: `app/Http/Controllers/ProductController.php`
- Create: `app/Http/Controllers/SitemapController.php`
- Modify: `routes/web.php`
- Modify: `tests/Feature/ExampleTest.php`
- Modify: `tests/Feature/Auth/AuthenticationTest.php`
- Modify: `tests/Feature/Auth/RegistrationTest.php`

- [ ] **Step 1: Create `HomeController`, `ProductController`, `SitemapController` and replace route closures in `routes/web.php`**

Create `app/Http/Controllers/HomeController.php`:

```php
<?php

namespace App\Http\Controllers;

use App\Services\CatalogService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly CatalogService $catalog
    ) {}

    public function __invoke(Request $request): View
    {
        if ($request->filled('search') || $request->filled('category') || $request->has('search')) {
            return view('home', [
                'products' => $this->catalog->filterProducts(
                    $request->query('search'),
                    $request->query('category')
                ),
                'isFiltered' => true,
            ]);
        }

        return view('home', array_merge(
            ['isFiltered' => false],
            $this->catalog->getHomeShowcaseData()
        ));
    }
}
```

Create `app/Http/Controllers/ProductController.php`:

```php
<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CatalogService;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly CatalogService $catalog
    ) {}

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load('category');

        return view('products.show', [
            'product' => $product,
            'relatedProducts' => $this->catalog->getRelatedProducts($product),
        ]);
    }
}
```

Create `app/Http/Controllers/SitemapController.php`:

```php
<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $products = Product::query()->where('is_active', true)->get();

        $content = '<?xml version="1.0" encoding="UTF-8"?>'."\n".view('sitemap', [
            'products' => $products,
        ])->render();

        return response($content, 200, ['Content-Type' => 'text/xml']);
    }
}
```

Update `routes/web.php` to invoke `[HomeController::class]`, `[ProductController::class, 'show']`, `[SitemapController::class]`.

- [ ] **Step 2: Fix `ExampleTest`, `AuthenticationTest`, and `RegistrationTest`**

In `tests/Feature/ExampleTest.php`, add `use RefreshDatabase;`.
In `tests/Feature/Auth/AuthenticationTest.php:30` and `tests/Feature/Auth/RegistrationTest.php:29`, update `assertRedirect(route('dashboard', absolute: false))` to `assertRedirect(route('home', absolute: false))` (matching `AuthenticatedSessionController` and `RegisteredUserController`).

- [ ] **Step 3: Run full test suite**

Run: `php artisan test`
Expected: PASS (all tests green).

- [ ] **Step 4: Commit**

```bash
git add app/Http/Controllers/HomeController.php app/Http/Controllers/ProductController.php app/Http/Controllers/SitemapController.php routes/web.php tests/Feature/ExampleTest.php tests/Feature/Auth/AuthenticationTest.php tests/Feature/Auth/RegistrationTest.php
git commit -m "refactor: extract Home/Product/Sitemap controllers and align feature test suite"
```

---

### Task 7: Frontend Cleanup, Blade Component Consolidation & UI Bug Fixes

**Files:**
- Modify: `package.json`
- Create: `resources/views/components/product-card.blade.php`
- Modify: `resources/views/home.blade.php`
- Modify: `resources/views/components/layout.blade.php`
- Modify: `resources/views/components/currency-symbol.blade.php`
- Modify: `resources/views/products/show.blade.php`
- Modify: `resources/views/checkout/index.blade.php`
- Modify: `resources/views/checkout/success.blade.php`
- Modify: `resources/views/orders/index.blade.php`
- Modify: `resources/views/orders/show.blade.php`
- Modify: `resources/views/layouts/navigation.blade.php`
- Modify: `resources/views/privacy-policy.blade.php`

- [ ] **Step 1: Clean up `package.json` Tailwind dependency**

Remove `"@tailwindcss/vite": "^4.0.0",` from `package.json` (project uses `tailwindcss` v3 via `postcss.config.js` and `tailwind.config.js`).

- [ ] **Step 2: Create reusable `<x-product-card />` and simplify `home.blade.php` + `products/show.blade.php`**

Extract the shared card into `resources/views/components/product-card.blade.php` (handling `$product`, `$index`, `$badgeText = null`, `$showCategory = true`, category-aware weight badge styles, sale price vs normal price, low stock badge, and `cart.add` form).
Replace all 3 duplicated product card blocks in `resources/views/home.blade.php` with `<x-product-card />`.
In `resources/views/products/show.blade.php`:
- Sanitize description output (`{!! strip_tags($product->description ?? '', '<p><br><strong><em><ul><ol><li><h3><h4>') !!}`).
- Render `<x-product-card />` inside the `@if (isset($relatedProducts) && $relatedProducts->count() > 0)` grid.

- [ ] **Step 3: Fix `currency-symbol.blade.php`, `layout.blade.php`, `navigation.blade.php`, `privacy-policy.blade.php`**

- `resources/views/components/currency-symbol.blade.php`:
```blade
<span {{ $attributes->merge(['class' => 'mr-1 font-sans text-xl font-bold']) }} style="line-height: inherit;">
    ر.س
</span>
```
- `resources/views/components/layout.blade.php`:
  - Remove inline `\App\Models\Setting::where(...)` PHP block; read `$storeSettings` injected by `AppServiceProvider` view composer (with safe `app(\App\Services\StoreSettingsService::class)` fallback).
  - Fix Cart Sidebar Drawer delete form (`lines 551-555`):
    ```blade
    <form action="{{ route('cart.remove') }}" method="POST">
        @csrf
        @method('DELETE')
        <input type="hidden" name="id" value="{{ $id }}">
        <button type="submit" class="text-red-400 hover:text-red-600 transition-colors">إزالة</button>
    </form>
    ```
  - Render dynamic flash messages (`session('success')`, `session('error')`, `$errors->any()`) cleanly below `<nav>`.
  - Use `$storeSettings->whatsappNumber()`, `$storeSettings->phone()`, `$storeSettings->email()`, and conditional `$storeSettings->tiktokUrl()` in footer and `privacy-policy.blade.php`.
- `resources/views/layouts/navigation.blade.php`: replace `#` links in responsive menu with real routes (`/?category=offers`, `/?category=beeswax`, and `$honeyCategories`).

- [ ] **Step 4: Update `checkout/index.blade.php`, `checkout/success.blade.php`, `orders/index.blade.php`, `orders/show.blade.php`**

- `resources/views/checkout/index.blade.php`:
  - Greeting works for both guests (`أهلاً بك في متجر رِواء`) and logged-in users (`أهلاً بك، {{ Auth::user()->name }}`).
  - Add `customer_name` field (`:value="old('customer_name', Auth::user()?->name)"`), preserve `old(...)` on all inputs, display `<x-input-error />` messages.
  - Replace online payment cards with a clear **"طريقة إتمام الطلب: تأكيد الطلب عبر واتساب"** info card (and only show Card/Tamara/Tabby if `config('store.online_payments_enabled')` is true).
  - Primary submit button: **"تأكيد الطلب والمتابعة عبر واتساب"**.
- `resources/views/checkout/success.blade.php`:
  - Fix extra closing `</div>` tags and remove invisible `text-brand-navy` `المبلغ المدفوع:` span.
  - Add primary WhatsApp CTA (`href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"`) + Alpine copy-to-clipboard button for `$whatsappSummary`.
  - Only show `route('orders.index')` / `route('orders.invoice', $order)` when `@auth`.
- `resources/views/orders/index.blade.php` & `resources/views/orders/show.blade.php`:
  - Display `$order->payment_method_label` and `$order->status_label`.
  - When `config('store.online_payments_enabled')` is `false`, hide broken/disabled `checkout.payment` / `checkout.bnpl` links and show **"متابعة الطلب عبر واتساب"** linking to WhatsApp.

- [ ] **Step 5: Verify Vite build and PHP/Blade tests**

Run: `npm run build`
Expected: `vite build` succeeds with exit code 0.

Run: `php artisan test`
Expected: PASS.

- [ ] **Step 6: Commit**

```bash
git add package.json resources/views/
git commit -m "refactor(ui): unify product card, fix cart drawer delete, currency color, and WhatsApp checkout views"
```

---

### Task 8: Root Cleanup, Code Formatting (Pint), and Final Verification

**Files:**
- Delete: `check_tables.php`, `create_admin_user.php`, `create_db.php`, `restore_data.php`, `read_old_data.php`, `read_old_data_v2.php`, `composer_log.txt`, `routes/web_backup.php`
- Modify: `handoff.md` (update Current State & Changes Made once done)

- [ ] **Step 1: Remove obsolete root/backup maintenance scripts**

Run:
```powershell
git rm check_tables.php create_admin_user.php create_db.php restore_data.php read_old_data.php read_old_data_v2.php composer_log.txt routes/web_backup.php
```

- [ ] **Step 2: Run Laravel Pint to format modified PHP files**

Run: `./vendor/bin/pint`
Run: `./vendor/bin/pint --test`
Expected: Exit code 0 (`PASS`).

- [ ] **Step 3: Run final full verification suite**

Run:
- `php artisan route:list --except-vendor`
- `php artisan test`
- `npm run build`
Expected: All routes clean, 100% tests passing, Vite production build clean.

- [ ] **Step 4: Commit final cleanup & update `handoff.md`**

```bash
git add -A
git commit -m "chore: remove legacy root scripts, format codebase with Pint, and verify build/tests"
```
