# Riwaa Honey Store — Full Refactoring & WhatsApp Checkout Design Specification

**Date:** 2026-12-09  
**Target Architecture:** Clean Modular Laravel 12 Monolith (Blade SSR + Tailwind CSS v3 + Alpine.js + Filament v5)  
**Scope:** End-to-end backend refactoring, security hardening, schema cleanup, payment gateway sidelining, WhatsApp-based checkout flow (guest & authenticated), frontend component consolidation/bug fixes, and automated test recovery.

---

## 1. Goals & Business Constraints

1. **Replace Active Online Payments with WhatsApp Ordering:**
   - All online payment gateways (`Moyasar`, `Tamara`, `Tabby`) were linked to a previous owner/entity and must be **sidelined/disabled** until re-registered under the new official business entity.
   - Customers browse products, add items to the session cart, submit delivery details in checkout (**guest checkout allowed**; auto-links `user_id` if authenticated), persist the order in MySQL, and complete purchase confirmation via a pre-filled **WhatsApp** message to the store's official WhatsApp number.
2. **Preserve Brand & Deployment Model:**
   - Keep the existing **Laravel Monolith** architecture deployed via Docker/Nginx on Railway.
   - Preserve the **Riwaa Honey (متجر رِواء)** visual identity (`brand-navy`, `brand-gold`, `brand-cream`, `Cairo` font, RTL layout, and developer footer credit `KMG | AI`).
3. **Eliminate Security, Data Integrity, and Test Debt:**
   - Close CSRF, admin registration, IDOR, stock bypass, and unauthenticated payment callback vulnerabilities.
   - Align `orders` schema with Filament admin and order workflows without data loss on existing MySQL volumes.
   - Restore a 100% passing PHPUnit suite, clean Laravel Pint check, and clean Vite build.

---

## 2. Backend Architecture & Module Boundaries

### 2.1 Configuration (`config/store.php`)
Create `config/store.php` backed by `.env` and `Setting` overrides:
- `online_payments_enabled`: `env('ONLINE_PAYMENTS_ENABLED', false)` (boolean; strictly `false` by default).
- `whatsapp_number`: fallback `env('STORE_WHATSAPP_NUMBER', '966500000000')` (digits only, international format without `+`).
- `phone`: fallback `env('STORE_PHONE', '0500000000')`.
- `email`: fallback `env('STORE_EMAIL', 'info@riwaa.store')`.
- `tiktok_url`: fallback `env('STORE_TIKTOK_URL', null)`.

### 2.2 Domain Services (`app/Services/`)
1. **`StoreSettingsService`**:
   - Reads store settings from `App\Models\Setting` cached under key `'store_settings.all'` (TTL 3600s, invalidated via `Setting` model `saved`/`deleted` events and `ManageStoreSettings::save()`).
   - Exposes typed getters: `announcementActive(): bool`, `announcementText(): ?string`, `newProductsActive(): bool`, `newProductsCount(): int`, `whatsappNumber(): string`, `phone(): string`, `email(): string`, `tiktokUrl(): ?string`, and `onlinePaymentsEnabled(): bool`.
   - Note: `onlinePaymentsEnabled()` reads `config('store.online_payments_enabled', false)` so routes are deterministically controlled at boot/config level without DB dependency during route registration.
2. **`CatalogService`**:
   - `getNavigationCategories(): Collection` — cached (`catalog.nav_categories`) list of categories excluding `slug = 'honey'`, invalidated on `Category` `saved`/`deleted`.
   - `getHomeShowcaseData(): array` — returns `categoriesWithProducts` and `newProducts` (eager-loaded `category`, filtered `is_active = true` and `stock > 0`).
   - `filterProducts(?string $search, ?string $categorySlug, int $perPage = 12): LengthAwarePaginator` — Arabic search normalization (splitting whitespace, stripping leading `ال`) across `name`, `description`, and `category.name`.
   - `getRelatedProducts(Product $product, int $limit = 4): Collection` — active, in-stock products in the same category excluding `$product->id`.
3. **`CartService`**:
   - Manages session key `'cart'` cleanly (`all()`, `count()`, `total()`, `add(Product $product, int $quantity)`, `remove(int $productId)`, `clear()`).
   - **Stock Enforcement:** Checks cumulative quantity (`existingQty + requestedQty <= $product->stock`) and throws `Illuminate\Validation\ValidationException` on exceeding stock or inactive/out-of-stock products.
   - **Unit Price Calculation:** Uses `$product->sale_price > 0 ? (float) $product->sale_price : (float) $product->price`.
4. **`OrderService`**:
   - `createWhatsAppOrder(array $customerData, ?User $user = null): Order`
   - Validates cart is non-empty.
   - Executes inside `DB::transaction()`:
     - Loads all cart `Product` records with `lockForUpdate()`.
     - Verifies every product is `is_active` and `stock >= quantity`; computes authoritative `total_amount` from live DB prices (`sale_price > 0 ? sale_price : price`) rather than trusting session prices.
     - Creates `Order` (`user_id`, `customer_name`, `customer_phone`, `address`, `city`, `postal_code`, `latitude`, `longitude`, `payment_method = 'whatsapp'`, `payment_status = 'pending'`, `status = 'pending'`, `total_amount`).
     - Creates `OrderItem` rows and decrements `product.stock` atomically.
     - Clears cart via `CartService::clear()`.
5. **`WhatsAppOrderFormatter`**:
   - `buildPlainTextSummary(Order $order): string` — Arabic summary containing order `#id`, customer name, phone, city/address, Google Maps pin link (if `latitude`/`longitude` exist), itemized list (`name × qty = subtotal SAR`), and total.
   - `buildWhatsAppUrl(Order $order): string` — returns `https://wa.me/{sanitizedNumber}?text={rawurlencode(summary)}`.

### 2.3 Thin Controllers & Form Requests
- **Controllers:**
  - `HomeController@index` (replaces closure on `GET /`)
  - `ProductController@show` (replaces closure on `GET /products/{product:slug}`, passes `relatedProducts`)
  - `SitemapController@index` (replaces closure on `GET /sitemap.xml`)
  - `CartController` (`index`, `add`, `remove` — delegates to `CartService`)
  - `CheckoutController` (`index`, `store`, `success` — delegates to `OrderService` and `WhatsAppOrderFormatter`)
  - `OrderController` (`index`, `show`, `downloadInvoice`, `emailInvoice` — authenticated customer views; invoice uses `order->user ?? guest fallback`)
- **Form Requests (`app/Http/Requests/`):**
  - `AddToCartRequest` (`quantity`: `required|integer|min:1`)
  - `RemoveFromCartRequest` (`id`: `required|integer`)
  - `StoreOrderRequest` (`customer_name`: `required_without_all` or `required|string|max:255` prefilled for auth users, `customer_phone`: `required|string|max:20`, `city`: `required|string|max:100`, `address`: `required|string|max:500`, `postal_code`: `nullable|string|max:20`, `latitude`: `nullable|numeric|between:-90,90`, `longitude`: `nullable|numeric|between:-180,180`)

---

## 3. Security Hardening & Sidelined Payments

1. **CSRF Protection (`bootstrap/app.php`):**
   - Remove `'admin/*'` and `'livewire/*'` from `validateCsrfTokens(except: ...)`. Only external payment webhook endpoints remain excluded *and only* when `config('store.online_payments_enabled')` is `true` (or keep webhook paths out of route table altogether when disabled).
2. **Filament Admin Access (`app/Providers/Filament/AdminPanelProvider.php`):**
   - Remove `->registration()` so `/admin/register` is no longer exposed.
   - Keep `AdminRedirect` middleware and `User::canAccessPanel()` enforcing `is_admin` / explicit allowlisted admin emails.
3. **Payment Route Gating (`routes/web.php`):**
   - Wrap all `Moyasar`, `Tamara`, and `Tabby` routes (`PaymentController`, `TamaraController`, `TabbyController`, `checkout/{order}/payment`, `checkout/{order}/bnpl`, `checkout/callback`, `checkout/webhook`, `tamara/*`, `tabby/*`) inside:
     ```php
     if (config('store.online_payments_enabled')) { ... }
     ```
   - When disabled (default), Laravel does not register these routes at all — hitting `/tabby/{order}/success` or `/checkout/callback` returns `404`.
   - Keep `PaymentController`, `TamaraController`, `TabbyController`, and their views in place (sidelined) for future re-enablement once official merchant accounts are ready.
4. **Order Confirmation Protection (IDOR Prevention):**
   - `CheckoutController@store` redirects to `URL::signedRoute('checkout.success', ['order' => $order->id])`.
   - `GET /checkout/{order}/success` (`checkout.success`) is protected by Laravel's `'signed'` middleware (and/or authenticated owner check for `orders.show`). Guests cannot enumerate `/checkout/1/success`, `/checkout/2/success`, etc.

---

## 4. Database Schema & Migrations

Create a safe, reversible migration `database/migrations/2026_12_09_000000_refactor_orders_for_whatsapp_and_consistency.php`:
1. **`orders.user_id`:**
   - On MySQL/SQLite: convert `user_id` from `decimal(10, 2)` nullable to `unsignedBigInteger('user_id')->nullable()->change()` (preserving existing integer values such as `1.00` -> `1`), and add an index on `user_id`.
2. **`orders.status`:**
   - Change `status` from restricted `enum('pending', 'shipped', 'completed')` to `string('status', 32)->default('pending')->change()` so `'pending'`, `'confirmed'`, `'processing'`, `'shipped'`, `'completed'`, and `'cancelled'` work identically across MySQL and SQLite and match Filament `OrderForm` / `OrdersTable`.
3. **`orders.payment_method`:**
   - Keep `string` column (`default('whatsapp')` or allowed `'whatsapp'`, `'cod'`, `'card'`, `'tamara'`, `'tabby'`).
4. **Strict Model Compatibility (`User` & `UserFactory`):**
   - Ensure `UserFactory::definition()` sets `'phone' => null` (or fake phone) so `Model::shouldBeStrict(!app()->isProduction())` never raises `MissingAttributeException` on newly created `User` models.
   - Ensure `RegisteredUserController` initializes `'phone' => null` (or validates optional phone) when creating users so accessing `$user->phone` immediately after registration in non-production environments never throws `MissingAttributeException`.
5. **Filament Settings & Order UI:**
   - Extend `ManageStoreSettings` with a new section **"بيانات التواصل والواتساب"** (`store_whatsapp`, `store_phone`, `store_email`, `store_tiktok_url`).
   - Add `'processing' => 'قيد التجهيز'` and `'whatsapp' => 'طلب عبر واتساب'` labels to `OrderForm`, `OrdersTable`, and customer `orders/index.blade.php` / `orders/show.blade.php`.

---

## 5. Frontend Consolidation & Bug Fixes

1. **Build Tooling Cleanup (`package.json`):**
   - Remove unused `@tailwindcss/vite` (`^4.0.0`) from `devDependencies` so the project cleanly uses Tailwind CSS v3 (`tailwindcss`, `autoprefixer`, `postcss.config.js`, `tailwind.config.js`).
2. **Layout & Shared Views (`resources/views/components/layout.blade.php`):**
   - Inject `StoreSettingsService` and `CatalogService` cleanly (no raw DB queries inside Blade).
   - Fix Cart Sidebar Drawer remove form: use `action="{{ route('cart.remove') }}" method="POST"` with `@csrf`, `@method('DELETE')`, and `<input type="hidden" name="id" value="{{ $id }}">`.
   - Bind WhatsApp, phone, email, and optional TikTok links in footer & legal pages (`privacy-policy.blade.php`) to `StoreSettingsService`.
   - Add session flash toast/banner for `success` and `error` messages so Cart stock validation errors and confirmations are clearly visible to users.
3. **Reusable Product Card (`resources/views/components/product-card.blade.php`):**
   - Replace the 3 duplicated product card blocks in `resources/views/home.blade.php` (filtered grid, new products, category showcase) with `<x-product-card :product="$product" ... />`.
   - Also reuse `<x-product-card />` in `resources/views/products/show.blade.php` for the Related Products section (removing the dead placeholder).
4. **Currency Symbol (`resources/views/components/currency-symbol.blade.php`):**
   - Remove hardcoded `!text-black` so parent text color classes (`text-brand-gold`, `text-emerald-700`, `text-white`) apply properly on both light and dark backgrounds.
5. **Checkout & Confirmation Views:**
   - `resources/views/checkout/index.blade.php`: remove Card/Tamara/Tabby payment cards when `online_payments_enabled` is false; add `customer_name` input (prefilled with `Auth::user()?->name`), validation error display (`<x-input-error />`), `old(...)` value preservation on validation failure, and clear **"تأكيد الطلب والمتابعة عبر واتساب"** primary CTA.
   - `resources/views/checkout/success.blade.php`: fix extra closing `</div>` tags and invisible `text-brand-navy` label; display order number `#id`, order summary, prominent green WhatsApp CTA button (`href="{{ $whatsappUrl }}" target="_blank" rel="noopener"`), and a "نسخ ملخص الطلب" copy button via Alpine.js.
   - `resources/views/orders/index.blade.php` & `resources/views/orders/show.blade.php`: hide "إتمام الدفع" online gateway buttons when `online_payments_enabled` is false and show a "متابعة الطلب عبر واتساب" action instead.
6. **Navigation & Product Show Cleanup:**
   - Fix dead `href="#"` links in `resources/views/layouts/navigation.blade.php` to point to real category/home routes.
   - Replace `{!! $product->description !!}` in `resources/views/products/show.blade.php` with sanitized HTML output (`strip_tags($product->description, '<p><br><strong><em><ul><ol><li><h3><h4>')` or clean sanitizer helper).

---

## 6. Root Cleanup & Testing Strategy

1. **Repository Hygiene:**
   - Remove temporary maintenance scripts from repo root: `check_tables.php`, `create_admin_user.php`, `create_db.php`, `restore_data.php`, `read_old_data.php`, `read_old_data_v2.php`, `composer_log.txt`, `routes/web_backup.php`.
2. **Test Suite Recovery & Coverage:**
   - Fix `Tests\Feature\ExampleTest` (`RefreshDatabase`).
   - Align `Tests\Feature\Auth\AuthenticationTest` & `RegistrationTest` with `route('home')` redirect behavior.
   - Fix `Tests\Feature\ProfileTest` (`UserFactory` `phone` attribute).
   - Remove obsolete `Tests\Feature\MoyasarPaymentTest` and replace with:
     - `Tests\Feature\CartTest`: add to cart, cumulative stock enforcement, remove from cart (`DELETE /cart/remove`), sale price usage.
     - `Tests\Feature\WhatsAppCheckoutTest`: guest checkout creates order & decrements stock & redirects to signed URL; authenticated checkout links `user_id`; tampered/unsigned success URL returns `403`; DB price overrides stale session price; WhatsApp URL contains formatted items & total.
     - `Tests\Feature\PaymentFeatureFlagTest`: verifies `/tabby/{order}/success`, `/checkout/callback`, `/checkout/{order}/payment` return `404` when `online_payments_enabled` is `false`.
     - `Tests\Feature\AdminSecurityTest`: verifies `/admin/register` is `404`, non-admin cannot access `/admin`, and CSRF is active on admin/livewire routes.
3. **Final Verification Gates:**
   - `php artisan test` — 100% pass.
   - `./vendor/bin/pint --test` — exit 0.
   - `npm run build` — exit 0.
