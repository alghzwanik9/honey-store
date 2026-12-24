# Handoff

## 1) Goal
Operate and harden **Riwaa Honey (متجر رِواء)** — monolithic Laravel 12 (`PHP 8.4` Docker) e-commerce app on `main` (guest WhatsApp checkout, `ONLINE_PAYMENTS_ENABLED=false`, Filament v5 `/admin`, Groq AI assistant, Railway hosting).

## 2) Current State
- **Branch / Baseline:** `main` @ `41fa825` (code at `b8b5a17`; all previous commits pushed & auto-deployed to Railway).
- **Checks (All Green):**
  - `php artisan test`: **83 passed** (421 assertions).
  - `./vendor/bin/pint --test`: **PASS** (148 files).
  - `pnpm run build`: **PASS** (built Vite assets cleanly in `8e4797a`; no frontend edits in `b8b5a17`).
- **Prior Baseline (from `d185afc`):** `composer audit --locked` had 0 advisories (6 abandoned notices); `pnpm audit --prod` had 0 vulnerabilities.
- **Railway Production:**
  - Project **`practical-harmony`** (`014622c1-168a-460c-b189-331c19b273f5`, env `production` `a45df733-0cea-4a65-8a65-3573a88016c7`) has 2 services:
    - `honey-store` (`2d06f219-6b7d-40b3-bb17-511a5db4043a`) -> `https://honey-store-production.up.railway.app` (deploy `1d892c3e-8887-426c-bde9-059c3dd18c4e` `SUCCESS`)
    - `MySQL` (`de1e614e-f9dd-4e93-b8f7-09692081ab2c`) (`SUCCESS`)
  - **Duplicate Unused Project:** `respectful-spontaneity` (`6c7626f1-26c2-4b7e-a388-2a4ac0f47594`, service `honey-store` `0acc63a0-06b3-4d76-936e-3044a9e9835a`) auto-deploys from `alghzwanik9/honey-store` `main` with **0 variables, no domains, no volumes, no MySQL**. Pending user confirmation to delete.
- **Production DB `users` (3 rows):** `alghzwanyk7@gmail.com` (`is_admin = 1`), `alghzwanyk6@gmail.com` (`is_admin = 0`), `asii70.k@gmail.com` (`is_admin = 0`).

## 3) Exact Stopping Point (Resume Here)
**Brevo HTTPS mailer is 100% live and verified on production:**
- `LOG_STACK=single,stderr` enabled and deployed on `honey-store` (`814304ad-71f5-484c-a988-0e6f22a18d6b` `SUCCESS`).
- `BREVO_API_KEY` configured with restricted `xkeysib-...` key (`Transactional email: All`, all other permissions `None`) and deployed (`1d892c3e-8887-426c-bde9-059c3dd18c4e` `SUCCESS`).
- Brevo IP blocking deactivated for **API keys only** (`SMTP keys` restriction kept `Activated`).
- Verified live on `https://honey-store-production.up.railway.app/admin/password-reset/request` for `alghzwanyk7@gmail.com`:
  - `2026-12-24 20:12:11 Filament\Auth\Notifications\ResetPassword  368.38ms DONE` (0 errors in Railway logs).
- **Pending user confirmation / next choices:**
  1. Confirm email receipt in `alghzwanyk7@gmail.com` (check Inbox/Spam) and admin password reset/login.
  2. Decide whether to delete duplicate unused Railway project `respectful-spontaneity`.
  3. Decide whether to proceed with domain cutover to `riwaa.store` (+ DKIM/DMARC in Brevo), legacy SQL cleanup (`db_setup.sql`, `create_sessions.sql`), or security enhancements (Filament MFA / configurable `ADMIN_PATH`).

## 4) Done This Session
1. **Brevo HTTPS Mailer Activated & Verified Live:**
   - Added `LOG_STACK=single,stderr` in Railway (`honey-store`) so Laravel exceptions stream directly into Railway logs (`supervisord.conf` already routes stderr to `/dev/stderr`).
   - Diagnosed and resolved `401 Key not found` (old SMTP key `xsmtpsib-...` replaced with restricted API key `xkeysib-...`, `Transactional email: All`).
   - Diagnosed and resolved `401 unrecognised IP address 162.220.234.140` (deactivated IP blocking for API keys only in Brevo; kept SMTP keys restricted).
   - Re-tested `/admin/password-reset/request` via browser and verified queue worker completed cleanly (`368.38ms DONE`, 0 errors).
2. **Duplicate Railway Project Audited:**
   - Confirmed `respectful-spontaneity` has 0 variables, no domain, no volume, no MySQL, and auto-deploys `main` on every push.
3. **Prior Session (Verified Live in `8e4797a` & `b8b5a17`):**
   - Fixed Livewire 404 in `.docker/nginx.conf` (`try_files $uri /index.php?$query_string;`), added accessible `resources/views/components/password-input.blade.php`, env-driven `config/session.php` `secure`.
   - Proved Railway blocks outbound SMTP (`25`/`465`/`587`), added zero-dependency `app/Mail/Transports/BrevoTransport.php`, `Mail::extend('brevo', ...)`, and 4 tests in `tests/Feature/BrevoMailTransportTest.php`.

## 5) Earlier Completed Milestones (Compact)
- `505b801`: Security updates (Laravel `12.77.0`, Filament `5.12.5`, Livewire `4.4.12`, DomPDF `3.1.6`), `php:8.4-fpm` Docker, removed hardcoded email whitelist (`is_admin === true` only).
- `03b665e` / `73aac03`: Rate limits (`chat`/`checkout`/`cart`), sanitized errors, `stock_restored` tracking + hourly `orders:expire-pending`, FK hardening migration (`2026_12_14_000000`), Supervisor (`php-fpm`, `nginx`, `queue:work`, `schedule:work`).
- `92804e5` / `d185afc`: Enabled Filament `passwordReset()` & `revealablePasswords()`, published Filament assets, removed `is_admin` from `User::$fillable`, `Password::defaults()` (`min(10)->mixedCase()->numbers()`), auth throttling/audit logs, global `SecurityHeaders`, `sanitizeHtml()`.

## 6) Follow-Ups (Optional)
- Confirm `/admin/password-reset/request` email arrives & admin login works.
- Delete unused duplicate Railway project `respectful-spontaneity` (after user confirmation).
- Domain cutover when ready for `riwaa.store`: update `APP_URL` in Railway, `public/robots.txt`, and authenticate domain (DKIM/DMARC) in Brevo.
- Optional cleanup: delete legacy `db_setup.sql` / `create_sessions.sql` (neither is referenced anywhere; `db_setup.sql` contains an old `users` insert and isn't in `.dockerignore`).
- Optional hardening: Filament MFA or configurable `ADMIN_PATH`.
