# Handoff

## 1) Goal
Operate and harden **Riwaa Honey (متجر رِواء)** — monolithic Laravel 12 (`PHP 8.4` Docker) e-commerce app on `main` (guest WhatsApp checkout, `ONLINE_PAYMENTS_ENABLED=false`, Filament v5 `/admin`, Groq AI assistant, Railway hosting).

## 2) Current State
- **Branch / Latest Code Commit:** `main` @ `04de6ed` (auto-deployed & verified on Railway: deploy `6da7224a-fa8a-4e05-8abd-4162e08afccd` `SUCCESS`).
- **Checks (All Green):**
  - `php artisan test`: **85 passed** (436 assertions).
  - `./vendor/bin/pint --test`: **PASS** (149 files).
  - `pnpm run build`: **PASS** (built Vite assets cleanly).
- **Prior Baseline (from `d185afc`):** `composer audit --locked` had 0 advisories (6 abandoned notices); `pnpm audit --prod` had 0 vulnerabilities.
- **Railway Production:**
  - Project **`practical-harmony`** (`014622c1-168a-460c-b189-331c19b273f5`, env `production` `a45df733-0cea-4a65-8a65-3573a88016c7`) has 2 services:
    - `honey-store` (`2d06f219-6b7d-40b3-bb17-511a5db4043a`) -> `https://honey-store-production.up.railway.app`
    - `MySQL` (`de1e614e-f9dd-4e93-b8f7-09692081ab2c`)
  - **Duplicate Project Cleaned:** Deleted the unused `honey-store` service (`0acc63a0-06b3-4d76-936e-3044a9e9835a`) from `respectful-spontaneity` (`6c7626f1-26c2-4b7e-a388-2a4ac0f47594`); now **0 services**.
- **Production DB `users` (3 rows):** `alghzwanyk7@gmail.com` (`is_admin = 1`), `alghzwanyk6@gmail.com` (`is_admin = 0`), `asii70.k@gmail.com` (`is_admin = 0`).

## 3) Exact Stopping Point (Resume Here)
**All code, migration, Railway cleanup, and Brevo email setup are live and verified (`04de6ed`):**
- `LOG_STACK=single,stderr` enabled in Railway (`honey-store`).
- `BREVO_API_KEY` set with restricted `xkeysib-...` key (`Transactional email: All`, other permissions `None`).
- Brevo IP blocking deactivated for **API keys only** (`SMTP keys` restriction kept `Activated`).
- Verified live on `/admin/password-reset/request` (`alghzwanyk7@gmail.com`): `368.38ms DONE` (0 errors).
- Duplicate Railway service in `respectful-spontaneity` deleted (`0 services`).
- Production migration verified: `2026_12_24_000000_add_multi_factor_authentication_columns_to_users_table  89.86ms DONE`.
- All 4 Supervisor processes (`php-fpm`, `nginx`, `laravel-queue`, `laravel-scheduler`) confirmed `RUNNING` with 0 errors.
- **Resume Next Session With These Pending Steps:**
  1. Confirm reset email receipt in `alghzwanyk7@gmail.com` (Inbox/Spam) and admin login.
  2. Log in to **`/admin/profile`** and enroll MFA (**Authenticator App TOTP + save recovery codes** and/or **Email code** via Brevo).
  3. *(After MFA is enrolled)* Optionally set **`ADMIN_MFA_REQUIRED=true`** in Railway (`practical-harmony` → `honey-store` → `Variables`) to enforce MFA for all admins.
  4. *(Optional)* Set a custom **`ADMIN_PATH=<secret-slug>`** in Railway Variables to obscure the default `/admin` URL.
  5. *(Optional)* Delete legacy `db_setup.sql` / `create_sessions.sql` (unreferenced; `db_setup.sql` has an old `users` insert and isn't in `.dockerignore`).
  6. *(Optional)* Domain cutover to `riwaa.store`: update `APP_URL` in Railway, `public/robots.txt`, and authenticate domain (DKIM/DMARC) in Brevo.

## 4) Done This Session
1. **Brevo HTTPS Mailer Activated & Verified Live:**
   - Added `LOG_STACK=single,stderr` in Railway (`honey-store`) so Laravel exceptions stream to Railway logs.
   - Resolved `401 Key not found` (replaced `xsmtpsib-...` with restricted `xkeysib-...`, `Transactional email: All`) and `401 unrecognised IP address 162.220.234.140` (deactivated IP blocking for API keys only in Brevo).
   - Verified `/admin/password-reset/request` completed (`368.38ms DONE`, 0 errors).
2. **Railway Cleanup:**
   - Deleted duplicate unused `honey-store` service (`0acc63a0-06b3-4d76-936e-3044a9e9835a`) in `respectful-spontaneity` and confirmed `0 services`.
3. **Admin Panel Security Hardening (Configurable `ADMIN_PATH` & Filament v5 MFA):**
   - Added `store.admin_path` (`ADMIN_PATH`, default `admin`) and `store.admin_mfa_required` (`ADMIN_MFA_REQUIRED`, default `false`) in `config/store.php` and documented in `.env.example`.
   - Updated `AdminPanelProvider` with dynamic `->path(config('store.admin_path', 'admin'))`, `->profile()`, and `->multiFactorAuthentication([AppAuthentication::make()->recoverable()->brandName('Riwaa Honey'), EmailAuthentication::make()], isRequired: (bool) config('store.admin_mfa_required', false))`.
   - Added migration `2026_12_24_000000_add_multi_factor_authentication_columns_to_users_table.php` (`app_authentication_secret`, `app_authentication_recovery_codes`, `has_email_authentication`).
   - Implemented `HasAppAuthentication`, `HasAppAuthenticationRecovery`, `HasEmailAuthentication` on `App\Models\User` with defaults in `$attributes` for strict Eloquent mode (`Model::shouldBeStrict()`).
   - Updated `layout.blade.php` and `welcome.blade.php` to use `config('store.admin_path', 'admin')` and hide the admin link from non-admin users on `welcome.blade.php`.
   - Added 2 feature tests in `tests/Feature/AdminSecurityTest.php` (`85 passed`, `436 assertions`, Pint `149 files` PASS).

## 5) Earlier Completed Milestones (Compact)
- `8e4797a` / `b8b5a17`: Fixed Livewire 404 in `.docker/nginx.conf`, added `password-input.blade.php`, added zero-dependency `BrevoTransport.php` + 4 tests.
- `505b801`: Security updates (Laravel `12.77.0`, Filament `5.12.5`, Livewire `4.4.12`, DomPDF `3.1.6`), `php:8.4-fpm` Docker, removed hardcoded email whitelist (`is_admin === true` only).
- `03b665e` / `73aac03`: Rate limits (`chat`/`checkout`/`cart`), sanitized errors, `stock_restored` tracking + hourly `orders:expire-pending`, FK hardening migration (`2026_12_14_000000`), Supervisor (`php-fpm`, `nginx`, `queue:work`, `schedule:work`).
- `92804e5` / `d185afc`: Enabled Filament `passwordReset()` & `revealablePasswords()`, published Filament assets, removed `is_admin` from `User::$fillable`, `Password::defaults()` (`min(10)->mixedCase()->numbers()`), auth throttling/audit logs, global `SecurityHeaders`, `sanitizeHtml()`.

## 6) Follow-Ups (Optional)
- Enroll admin MFA on `/admin/profile`, then optionally enable `ADMIN_MFA_REQUIRED=true` in Railway.
- Optionally set a custom `ADMIN_PATH` in Railway Variables.
- Domain cutover when ready for `riwaa.store`: update `APP_URL` in Railway, `public/robots.txt`, and authenticate domain (DKIM/DMARC) in Brevo.
- Optional cleanup: delete legacy `db_setup.sql` / `create_sessions.sql` (neither is referenced anywhere; `db_setup.sql` contains an old `users` insert and isn't in `.dockerignore`).
