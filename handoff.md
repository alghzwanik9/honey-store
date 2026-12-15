# Handoff

## 1) Goal
Maintain, harden, and operate the **Riwaa Honey (متجر رِواء)** monolithic Laravel 12 e-commerce platform (`PHP 8.4` in Docker) on branch `main`, running a guest-capable WhatsApp checkout flow (with online payment gateways gated behind `ONLINE_PAYMENTS_ENABLED=false`), Filament v5 admin panel at `/admin`, AI honey assistant via Groq, and Railway production hosting.

---

## 2) Current State
- **Architecture & Branch:** Monolithic Full-Stack Laravel 12 (`v12.77.0`) application on `main` (latest code commit `d185afc`), using Blade SSR + Tailwind CSS v3 + Alpine.js bundled via Vite 7 (`pnpm`), Filament v5 (`v5.12.5`) / Livewire v4 (`v4.4.12`) at `/admin`, and Docker (`php:8.4-fpm` + Nginx + Supervisor).
- **Verification Status (All Green as of `d185afc`):**
  - `php artisan test`: **77 passed** (403 assertions, `0` failures).
  - `./vendor/bin/pint --test`: **PASS** (146 files, exit code `0`).
  - `pnpm run build`: **PASS** (outputs `public/build/manifest.json`, `app-DJIgJMHl.css`, `app-dqGDJCo9.js`).
  - `composer audit --locked`: **0 security vulnerability advisories** (6 abandoned-package notices only, incl. `moyasar/moyasar`, `dragon-code/*`, `laravel-lang/native-*`).
  - `pnpm audit --prod`: **No known vulnerabilities found**.
- **Railway Production Deployment (Live & Verified):**
  - Railway billing plan is **active**. Project **`practical-harmony`** (`014622c1-168a-460c-b189-331c19b273f5`, environment `production` `a45df733-0cea-4a65-8a65-3573a88016c7`) auto-deploys from `origin/main`:
    - Service `honey-store` (`2d06f219-6b7d-40b3-bb17-511a5db4043a`) — live at `https://honey-store-production.up.railway.app` with volume `honey-store-volume` (`/var/www/storage/app/public`).
    - Service `MySQL` (`de1e614e-f9dd-4e93-b8f7-09692081ab2c`) — online with `mysql-volume` (`/var/lib/mysql`).
  - Live HTTP verification on `https://honey-store-production.up.railway.app` confirmed:
    - `/`, `/up`, `/cart`, `/sitemap.xml`, `/privacy-policy`, `/admin/login` return `200`; `/admin` returns `302` to `/admin/login`; `/.env` returns `403`; unknown routes return clean `404` (`APP_DEBUG=false`, zero stack trace leaks).
    - Filament asset `/js/filament/forms/components/text-input/password-reveal.js?v=5.12.5.0` returns `200`.
    - Security headers active (`Strict-Transport-Security`, `Permissions-Policy`, `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `X-Powered-By` hidden) and session cookies set `secure; httponly; samesite=lax`.
- **Production Database Admin State (Verified via Railway Query UI):**
  - Default `admin@admin.com` account was deleted (`1 row affected`).
  - `users` table has 3 rows: `alghzwanyk7@gmail.com` (`is_admin = 1`), `alghzwanyk6@gmail.com` (`is_admin = 0`), `asii70.k@gmail.com` (`is_admin = 0`).
  - Note: Previous code had a hardcoded typo `alghzwany7@gmail.com` (missing `k`); email-whitelist bypasses were completely removed.

---

## 3) Active Files (Updated / Security-Hardened)
- **Routing, Bootstrap & Config:**
  - `routes/web.php`, `routes/auth.php`, `routes/console.php`, `bootstrap/app.php`
  - `config/store.php`, `config/database.php`, `config/session.php`, `.env.example`
  - `app/Providers/AppServiceProvider.php`, `app/Providers/Filament/AdminPanelProvider.php`
- **Middleware, Models & Services:**
  - `app/Http/Middleware/AdminRedirect.php`, `app/Http/Middleware/SecurityHeaders.php`
  - `app/Models/User.php`, `app/Models/Order.php`, `app/Models/Product.php`, `app/Models/Category.php`, `app/Models/Setting.php`
  - `app/Services/OrderService.php`, `app/Services/CartService.php`, `app/Services/CatalogService.php`, `app/Services/StoreSettingsService.php`, `app/Services/AIService.php`, `app/Services/WhatsAppOrderFormatter.php`
- **Controllers & Views:**
  - `app/Http/Controllers/OrderController.php`, `app/Http/Controllers/CheckoutController.php`, `app/Http/Controllers/CartController.php`, `app/Http/Controllers/ChatController.php`
  - `resources/views/products/show.blade.php`, `resources/views/components/chat-widget.blade.php`
- **Database & Docker/Infra:**
  - `database/migrations/2026_12_14_000000_harden_foreign_keys_and_order_stock_tracking.php`
  - `database/factories/UserFactory.php`, `database/seeders/DatabaseSeeder.php`
  - `Dockerfile`, `start.sh`, `.docker/nginx.conf`, `.docker/php.ini`, `.docker/supervisord.conf`, `composer.json`
- **Tests:**
  - `tests/Feature/AdminSecurityTest.php`, `tests/Feature/SecurityAndStockIntegrityTest.php`
  - `tests/Feature/WhatsAppCheckoutTest.php`, `tests/Feature/CartTest.php`, `tests/Feature/FrontendViewsTest.php`, `tests/Feature/StoreSettingsAndCatalogTest.php`, `tests/Feature/PaymentFeatureFlagTest.php`, `tests/Feature/Auth/*`

---

## 4) Changes Made (Since `3fabcbf`)
1. **Security Updates, PHP 8.4 & Admin Auth Fix (`505b801`):**
   - Updated Composer dependencies (`laravel/framework` `12.56.0 -> 12.77.0`, `filament/filament` `5.5.2 -> 5.12.5`, `livewire/livewire` `4.2.4 -> 4.4.12`, `dompdf/dompdf` `3.1.5 -> 3.1.6`, `guzzlehttp/guzzle`, `league/commonmark`, `symfony/*`), resolving all 147 prior security advisories.
   - Upgraded `Dockerfile` base image from `php:8.2-fpm` to `php:8.4-fpm` (PHP 8.2 EOL is 2026-12-31).
   - Removed the hardcoded email whitelist (`alghzwany7@gmail.com`, `info@riwaa.store`) from `User::canAccessPanel()` and `AdminRedirect::handle()`, enforcing `is_admin === true` exclusively.
2. **Rate Limiting, Stock Lifecycle, FK Integrity & Supervisor (`03b665e`, merged in `73aac03`):**
   - Added named rate limiters in `AppServiceProvider` & `routes/web.php`: `chat` (10/min JSON 429), `checkout` (5/min), `cart` (30/min); updated `chat-widget.blade.php` to send `Accept: application/json` and handle `429`/error states cleanly.
   - Sanitized error responses in `AIService::askAssistant()` and `OrderController::emailInvoice()` (logged internally, generic Arabic messages shown to users).
   - Added atomic `stock_restored` tracking on `orders`, `OrderService::restoreStockForCancelledOrder()`, `OrderService::deductStockForReactivatedOrder()` (with rollback if insufficient stock), `Order::booted()` status hooks, and hourly `orders:expire-pending` scheduler (`PENDING_WHATSAPP_EXPIRY_HOURS=48`).
   - Added migration `2026_12_14_000000_harden_foreign_keys_and_order_stock_tracking.php`: `orders.stock_restored`, `orders.user_id` FK (`nullOnDelete` after orphan cleanup), and switched `products.category_id` & `order_items.product_id` FKs from `cascadeOnDelete` to `restrictOnDelete`.
   - Guarded `DatabaseSeeder` against running test-user creation in production and removed `is_admin => true`.
   - Hardened hosting stack: `.docker/php.ini` (`20M` upload / `25M` post / `expose_php = Off`), `.docker/nginx.conf` (`client_max_body_size 20M`, `gzip`, `fastcgi_hide_header X-Powered-By`, `Referrer-Policy`), and `.docker/supervisord.conf` managing `php-fpm`, `nginx`, `queue:work`, and `schedule:work`.
3. **Filament Admin Password Reset (`92804e5`):**
   - Enabled `->passwordReset()` in `AdminPanelProvider` so `/admin/login` includes `/admin/password-reset/request`, restricted by Filament to `canAccessPanel()` users (`is_admin === true`).
4. **Backend Hardening & Password Reveal Asset Fix (`d185afc`):**
   - Published Filament 5.12.5 assets (`php artisan filament:assets`) fixing missing `password-reveal.js` (`404 -> 200`), enabled `->revealablePasswords()` in `AdminPanelProvider`, and automated `filament:assets` in `composer.json` (`post-autoload-dump`) and `Dockerfile`.
   - Removed `'is_admin'` from `User::$fillable` (added `$attributes = ['is_admin' => false]` and `UserFactory::admin()`).
   - Hardened `Password::defaults()` (`min(10)->mixedCase()->numbers()`), throttled `register` (5/min), `login` (10/min IP + 5-attempt lockout), and `password-reset` (5/min), added auth audit logging (`Failed`, `Lockout`, admin `Login`), added global `SecurityHeaders` middleware (HSTS, `Permissions-Policy`, `X-Permitted-Cross-Domain-Policies`, etc.), and replaced `strip_tags()` with `str()->sanitizeHtml()` in `resources/views/products/show.blade.php`.

---

## 5) Failed Attempts -> Resolved
- **Docker Build Inside Sandbox VM (`curl error 60`):** `php:8.4-fpm` apt/extension compilation succeeded, while `composer install` inside Docker hit sandbox proxy SSL inspection inside the container (`unable to get local issuer certificate`); Railway builds succeeded directly from `main`.
- **Missing Filament `password-reveal.js` (`404`):** `public/js/filament/` held stale 5.5.2 assets after Composer updated Filament to 5.12.5 -> fixed by running `php artisan filament:assets` and wiring it into `composer.json` and `Dockerfile`.
- **Strict Eloquent `MissingAttributeException` on `User::$is_admin`:** Removing `is_admin` from `$fillable` left newly created `User` models without hydrated `is_admin` -> fixed with `protected $attributes = ['is_admin' => false]` on `User` and `UserFactory::admin()`.

---

## 6) Next Steps (Optional / User Verification)
1. **Confirm Admin Login & Store Settings:** Log in once at `https://honey-store-production.up.railway.app/admin/login` as `alghzwanyk7@gmail.com` (using `/admin/password-reset/request` if needed) and verify WhatsApp/contact details in `/admin/manage-store-settings`.
2. **Domain Cutover (When Ready for `riwaa.store`):** Update `APP_URL` in Railway `honey-store` Variables and `public/robots.txt` sitemap URL from `honey-store-production.up.railway.app` to `https://riwaa.store`.
3. **Optional Cleanup / Further Hardening:**
   - Remove legacy root SQL files (`db_setup.sql`, `create_sessions.sql`) if no longer needed.
   - Optionally make Filament panel path configurable via `ADMIN_PATH` env var or enable Filament App/Email MFA.
   - If the user has a local copy on their personal computer, run `git pull origin main` to sync.
