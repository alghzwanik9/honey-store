# Handoff

## 1) Goal
Harden, refactor, and test the **Riwaa Honey (متجر رِواء)** monolithic Laravel 12 e-commerce platform (`PHP 8.2.12`) on branch `refactor/whatsapp-checkout`, pivoting checkout to a clean guest-capable WhatsApp order flow (with online gateways gated behind `STORE_ONLINE_PAYMENTS_ENABLED`), unifying UI components, resolving all audit findings, and preparing for Railway production deployment.

---

## 2) Current State
- **Architecture & Branch:** Monolithic Full-Stack Laravel 12 application (`PHP 8.2.12`) on branch `refactor/whatsapp-checkout`, refactored from `acfcd16` across Tasks 1–8. Public/customer routes live in `routes/web.php` using Blade SSR, Tailwind CSS + Alpine.js bundled via Vite (`vite v7.3.1`), and Filament v5 / Livewire at `/admin`.
- **Verification Status (All Green):**
  - `php artisan test`: **55 passed** (228 assertions, `0` failures).
  - `./vendor/bin/pint --test`: **PASS** (142 files, exit code `0`).
  - `npm run build`: **PASS** (54 modules transformed, outputs `public/build/manifest.json`, `public/build/assets/app-Cq7rp5kh.css`, `public/build/assets/app-NmDuvWbt.js`).
  - `php artisan route:list --except-vendor`: **49** application routes verified cleanly; online payment routes (`moyasar`, `tabby`, `tamara`) are gated behind `config('store.online_payments_enabled')` (`false` by default).
- **Security & Data Integrity:**
  - CSRF exceptions for `admin/*` and `livewire/*` removed in `bootstrap/app.php`.
  - Filament `/admin` self-registration (`->registration()`) removed in `app/Providers/Filament/AdminPanelProvider.php`.
  - Orders schema normalized (`database/migrations/2026_12_09_000001_refactor_orders_for_whatsapp_and_consistency.php`): `orders.user_id` converted to nullable `unsignedBigInteger` for guest checkout, `orders.status` aligned (`pending`, `confirmed`, `processing`, `shipped`, `completed`, `cancelled`), plus `customer_name` / `whatsapp_sent_at` support.
  - `OrderService::placeWhatsAppOrder()` enforces `DB::transaction()` with `lockForUpdate()`, authoritative DB pricing (`effective_price`), and atomic stock decrement; `checkout.success` uses signed URLs (`URL::signedRoute`).
- **Railway Deployment (Paused by User — Billing Blocker):**
  - Railway CLI (`5.74.0`) installed globally and authenticated as `alghzwanyk7@gmail.com` (workspace `alghzwanik9's Projects`, ID `334fb56e-cf74-4424-b3ed-aa6308cffe70`).
  - Existing project **`practical-harmony`** (`014622c1-168a-460c-b189-331c19b273f5`, environment `production` `a45df733-0cea-4a65-8a65-3573a88016c7`) contains:
    - Service `honey-store` (`2d06f219-6b7d-40b3-bb17-511a5db4043a`) — domain `https://honey-store-production.up.railway.app`, 72 environment variables configured, and `honey-store-volume` (`50.69 MB` mounted at `/var/www/storage/app/public`). `APP_NAME` on this service was updated to `Riwaa Honey | متجر رِواء`.
    - Service `MySQL` (`de1e614e-f9dd-4e93-b8f7-09692081ab2c`) — `mysql-volume` (`158.6 MB` mounted at `/var/lib/mysql`), previous deployment `REMOVED`.
  - Deployment remains blocked until a paid Railway plan is selected (`Your trial has expired. Please select a plan to continue using Railway.`).

---

## 3) Active Files
- **Core Routing, Bootstrap & Config:**
  - `routes/web.php`, `routes/auth.php`, `bootstrap/app.php`
  - `config/store.php`, `.env.example`
  - `app/Providers/AppServiceProvider.php`, `app/Providers/Filament/AdminPanelProvider.php`
- **Controllers, Requests & Services:**
  - `app/Http/Controllers/HomeController.php`, `app/Http/Controllers/ProductController.php`, `app/Http/Controllers/SitemapController.php`
  - `app/Http/Controllers/CartController.php`, `app/Http/Controllers/CheckoutController.php`, `app/Http/Controllers/OrderController.php`
  - `app/Http/Requests/AddToCartRequest.php`, `app/Http/Requests/RemoveFromCartRequest.php`, `app/Http/Requests/StoreOrderRequest.php`
  - `app/Services/CartService.php`, `app/Services/OrderService.php`, `app/Services/WhatsAppOrderFormatter.php`
  - `app/Services/StoreSettingsService.php`, `app/Services/CatalogService.php`
- **Models & Migrations:**
  - `app/Models/Order.php`, `app/Models/Product.php`, `app/Models/Category.php`, `app/Models/Setting.php`, `app/Models/User.php`
  - `database/migrations/2026_12_09_000001_refactor_orders_for_whatsapp_and_consistency.php`, `database/factories/UserFactory.php`
- **Filament Admin:**
  - `app/Filament/Pages/ManageStoreSettings.php`
  - `app/Filament/Resources/Orders/Schemas/OrderForm.php`, `app/Filament/Resources/Orders/Tables/OrdersTable.php`
- **Frontend Views & Assets:**
  - `resources/views/components/layout.blade.php`, `resources/views/components/product-card.blade.php`, `resources/views/components/currency-symbol.blade.php`
  - `resources/views/home.blade.php`, `resources/views/products/show.blade.php`, `resources/views/layouts/navigation.blade.php`
  - `resources/views/checkout/index.blade.php`, `resources/views/checkout/success.blade.php`
  - `resources/views/orders/index.blade.php`, `resources/views/orders/show.blade.php`, `resources/views/privacy-policy.blade.php`
  - `package.json`, `vite.config.js`
- **Tests:**
  - `tests/Unit/ExampleTest.php`, `tests/Feature/ExampleTest.php`
  - `tests/Feature/AdminSecurityTest.php`, `tests/Feature/PaymentFeatureFlagTest.php`
  - `tests/Feature/CartTest.php`, `tests/Feature/WhatsAppCheckoutTest.php`
  - `tests/Feature/StoreSettingsAndCatalogTest.php`, `tests/Feature/FrontendViewsTest.php`
  - `tests/Feature/ProfileTest.php`, `tests/Feature/Auth/*`

---

## 4) Changes Made
1. **Security Hardening (`7dbb11d`):**
   - Removed `'admin/*'` and `'livewire/*'` CSRF exemptions from `bootstrap/app.php`.
   - Removed `->registration()` from `AdminPanelProvider`.
   - Gated online payment routes (`PaymentController`, `TabbyController`, `TamaraController`) behind `config('store.online_payments_enabled')` (`STORE_ONLINE_PAYMENTS_ENABLED=false` default) and added `AdminSecurityTest` + `PaymentFeatureFlagTest`.
2. **Schema & User Model Consistency (`1439520`):**
   - Added migration `2026_12_09_000001_refactor_orders_for_whatsapp_and_consistency.php` normalizing `orders.user_id` (`unsignedBigInteger`, nullable), `orders.status`, `customer_name`, and `whatsapp_sent_at`.
   - Aligned `UserFactory` and `RegisteredUserController` with `User::$phone` under strict Eloquent mode.
3. **Cached Store Settings & Catalog Services (`6b55876`):**
   - Added `StoreSettingsService` and `CatalogService` with cache invalidation on `Setting`, `Category`, and `Product` model events, removing per-view uncached queries from `AppServiceProvider` and `layout.blade.php`.
   - Extended `ManageStoreSettings` Filament page with WhatsApp and store contact fields.
4. **Cart Service & Validation (`207e59d`):**
   - Extracted `CartService`, `AddToCartRequest`, and `RemoveFromCartRequest` with cumulative stock validation, active-product checks, and sale-price support.
5. **Guest-Capable WhatsApp Checkout (`48b5340`):**
   - Implemented `OrderService`, `WhatsAppOrderFormatter`, and `StoreOrderRequest` with atomic stock checks (`lockForUpdate`), authoritative DB pricing, signed confirmation URLs (`checkout.success`), and updated Filament order forms/tables.
6. **Controller Extraction & Test Recovery (`ddb6eff`):**
   - Extracted `HomeController`, `ProductController`, and `SitemapController`.
   - Replaced legacy `MoyasarPaymentTest` with `WhatsAppCheckoutTest` and aligned `ExampleTest`, `AuthenticationTest`, `RegistrationTest`, `ProfileTest`, `CartTest`, and `StoreSettingsAndCatalogTest`.
7. **Unified UI & Frontend Fixes (`c28bf71`):**
   - Extracted reusable `resources/views/components/product-card.blade.php` for home and related products.
   - Fixed cart drawer delete form (`@method('DELETE')` + hidden `id`), removed `!text-black` override in `currency-symbol.blade.php`, removed `#` placeholder navigation links, bound store settings in footer/privacy policy, and implemented WhatsApp checkout & success views.
   - Cleaned up `package.json` Tailwind version overlap.
8. **Root Cleanup, Pint Formatting & Verification (Current Commit):**
   - Removed 8 obsolete legacy root/backup files (`check_tables.php`, `create_admin_user.php`, `create_db.php`, `restore_data.php`, `read_old_data.php`, `read_old_data_v2.php`, `composer_log.txt`, `routes/web_backup.php`).
   - Formatted PHP codebase with `./vendor/bin/pint` and verified `./vendor/bin/pint --test` exits `0` across 142 files.

---

## 5) Failed Attempts -> Resolved
- **Audit Test Failures (5 failures in prior baseline):**
  - `ExampleTest` (`no such table: categories`) -> Resolved with `RefreshDatabase` and controller extraction.
  - `AuthenticationTest` & `RegistrationTest` (redirect mismatch `/dashboard` vs `/`) -> Resolved in test assertions aligned with app redirect behavior.
  - `ProfileTest` (`MissingAttributeException` on `User::$phone` under `Model::shouldBeStrict()`) -> Resolved in `UserFactory` and `RegisteredUserController`.
  - `MoyasarPaymentTest` (legacy simulation expectations & validation failure) -> Replaced with `PaymentFeatureFlagTest` and `WhatsAppCheckoutTest`.
- **Code Style Drift (`./vendor/bin/pint --test` exit `1`):**
  - Resolved by running `./vendor/bin/pint` across the codebase (`61 style issues fixed`, now `PASS` across 142 files).
- **Railway Redeploy / Upload (Still Blocked by Billing):**
  - `railway redeploy` on `MySQL` (`No deployment found for service`) and `railway up` on `honey-store` both failed with `Your trial has expired. Please select a plan to continue using Railway.`

---

## 6) Next Steps
1. **Merge Branch:** Merge `refactor/whatsapp-checkout` into `main` when ready for release.
2. **Deploy on Railway (once billing is active):**
   - Activate a paid plan in Railway Billing: `https://railway.com/workspace/billing` (project `https://railway.com/project/014622c1-168a-460c-b189-331c19b273f5`).
   - Start/redeploy the `MySQL` service (`de1e614e-f9dd-4e93-b8f7-09692081ab2c`) in `practical-harmony` (`production` `a45df733-0cea-4a65-8a65-3573a88016c7`) so the `158.6 MB` DB volume is online.
   - Configure `STORE_WHATSAPP_NUMBER` (and verify `STORE_ONLINE_PAYMENTS_ENABLED=false`) on service `honey-store` (`2d06f219-6b7d-40b3-bb17-511a5db4043a`), then deploy via:
     `railway up -p 014622c1-168a-460c-b189-331c19b273f5 -e a45df733-0cea-4a65-8a65-3573a88016c7 -s 2d06f219-6b7d-40b3-bb17-511a5db4043a --detach --json`
   - Confirm `php artisan migrate --force` applies `2026_12_09_000001_refactor_orders_for_whatsapp_and_consistency` cleanly on production, clear caches (`php artisan optimize:clear`), and verify store WhatsApp/contact settings in `/admin/manage-store-settings`.
   - Update `public/robots.txt` and Railway `APP_URL` if moving from `honey-store-production.up.railway.app` to `https://riwaa.store`.
