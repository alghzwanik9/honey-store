# Handoff

## 1) Goal
Operate and harden **Riwaa Honey (متجر رِواء)** — monolithic Laravel 12 (`PHP 8.4` Docker) e-commerce app on `main` (guest WhatsApp checkout, `ONLINE_PAYMENTS_ENABLED=false`, Filament v5 `/admin`, Groq AI assistant, Railway hosting).

## 2) Current State
- **Branch / Latest Code Commit:** `main` @ `b8b5a17` (all previous commits pushed & auto-deployed to Railway).
- **Checks (All Green):**
  - `php artisan test`: **83 passed** (421 assertions).
  - `./vendor/bin/pint --test`: **PASS** (148 files).
  - `pnpm run build`: **PASS** (built Vite assets cleanly in `8e4797a`; no frontend edits in `b8b5a17`).
- **Prior Baseline (from `d185afc`):** `composer audit --locked` had 0 advisories (6 abandoned notices); `pnpm audit --prod` had 0 vulnerabilities.
- **Railway Production:**
  - Project **`practical-harmony`** (`014622c1-168a-460c-b189-331c19b273f5`, env `production` `a45df733-0cea-4a65-8a65-3573a88016c7`) has 2 services:
    - `honey-store` (`2d06f219-6b7d-40b3-bb17-511a5db4043a`) -> `https://honey-store-production.up.railway.app`
    - `MySQL` (`de1e614e-f9dd-4e93-b8f7-09692081ab2c`)
  - Note: User's Railway dashboard also shows a separate unrelated project `respectful-spontaneity` (`1/1 online`, GitHub only, no MySQL). All honey-store changes belong in `practical-harmony`.
- **Production DB `users` (3 rows):** `alghzwanyk7@gmail.com` (`is_admin = 1`), `alghzwanyk6@gmail.com` (`is_admin = 0`), `asii70.k@gmail.com` (`is_admin = 0`).

## 3) Exact Stopping Point (Resume Here)
**Brevo HTTPS mailer is deployed (`b8b5a17`), waiting on user to set API key & env vars in Railway:**
- **Done by user in Brevo:** Sender **`alghzwanyk7@gmail.com`** is **Verified** (green dot — use this, NOT `alghzwanyk6@gmail.com`).
- **Pending user action:**
  1. Open Brevo **API Keys** (`https://app.brevo.com/settings/keys/api`) — user was last on **SMTP Keys** tab (`xsmtpsib-...`), NOT API Keys (`xkeysib-...`). Generate a new API key (starts with `xkeysib-`).
  2. In Railway (`practical-harmony` → `honey-store` → `Variables`), set:
     - `MAIL_MAILER=brevo`
     - `BREVO_API_KEY=<xkeysib-...>`
     - `MAIL_FROM_ADDRESS=alghzwanyk7@gmail.com`
     - `MAIL_FROM_NAME=Riwaa Honey` *(was literal `${APP_NAME}`, which Railway does not expand)*
  3. Wait for auto-redeploy, then test `/admin/password-reset/request` with `alghzwanyk7@gmail.com` (also check Spam).
  4. If `failed_jobs` mentions unauthorized IP, disable IP restriction in Brevo `Authorised IPs` (Railway egress IP is dynamic).

## 4) Done This Session
1. **Livewire 404 & Password Reveal Fix (`8e4797a`) — Verified Live:**
   - Root cause: `.docker/nginx.conf` static regex served `/livewire-*/livewire.min.js` from disk only → `404` → broke Filament `/admin/login` eye toggle and `/admin/password-reset/request` submit.
   - Fix: added `try_files $uri /index.php?$query_string;` (+ `woff2?` and `X-Content-Type-Options: nosniff`) to `.docker/nginx.conf`; made `config/session.php` `secure` env-driven (`env('SESSION_SECURE_COOKIE', env('APP_ENV') === 'production')`).
   - Added accessible `resources/views/components/password-input.blade.php` (`aria-pressed`, `aria-label`), `[x-cloak]` in `resources/css/app.css`, enabled eye toggle on `/login`, `/register`, `/reset-password` (Arabic-localized with 10-char password hint), improved contrast & back link on `/forgot-password` and `auth-session-status` (`role="status"`).
   - Verified on live `https://honey-store-production.up.railway.app`: 0 console errors, eye toggle works on `/admin/login` and `/login`, Livewire loads on `/admin/password-reset/request`.
2. **SMTP Failure Root Cause Proven (via Railway MySQL Query UI):**
   - `password_reset_tokens`: `alghzwanyk7@gmail.com` created ✅.
   - `jobs`: `0` rows (`queue:work` via Supervisor is running) ✅.
   - `failed_jobs` rows `11`/`12` (+ older `8–10`): `Unable to connect to smtp.gmail.com:587 (Connection timed out)` → Railway blocks outbound SMTP (`25`/`465`/`587`) on Free/Trial/Hobby plans.
3. **Brevo HTTPS API Mailer (`b8b5a17`) — Pushed:**
   - Added zero-dependency `app/Mail/Transports/BrevoTransport.php` (`POST https://api.brevo.com/v3/smtp/email`, 15s timeout, supports `cc`/`bcc`/`replyTo`/HTML/text/base64 attachments incl. PDF invoices).
   - Registered via `Mail::extend('brevo', ...)` in `app/Providers/AppServiceProvider.php`; updated `config/services.php`, `config/mail.php`, `.env.example`.
   - Added `tests/Feature/BrevoMailTransportTest.php` (4 tests).

## 5) Earlier Completed Milestones (Compact)
- `505b801`: Security updates (Laravel `12.77.0`, Filament `5.12.5`, Livewire `4.4.12`, DomPDF `3.1.6`), `php:8.4-fpm` Docker, removed hardcoded email whitelist (`is_admin === true` only).
- `03b665e` / `73aac03`: Rate limits (`chat`/`checkout`/`cart`), sanitized errors, `stock_restored` tracking + hourly `orders:expire-pending`, FK hardening migration (`2026_12_14_000000`), Supervisor (`php-fpm`, `nginx`, `queue:work`, `schedule:work`).
- `92804e5` / `d185afc`: Enabled Filament `passwordReset()` & `revealablePasswords()`, published Filament assets, removed `is_admin` from `User::$fillable`, `Password::defaults()` (`min(10)->mixedCase()->numbers()`), auth throttling/audit logs, global `SecurityHeaders`, `sanitizeHtml()`.

## 6) Follow-Ups (Optional, After Brevo Verified)
- Confirm `/admin/password-reset/request` email arrives & admin login works.
- Domain cutover when ready for `riwaa.store`: update `APP_URL` in Railway, `public/robots.txt`, and authenticate domain (DKIM/DMARC) in Brevo.
- Verify whether Railway project `respectful-spontaneity` is needed or duplicate.
- Optional cleanup: delete legacy `db_setup.sql` / `create_sessions.sql`; consider Filament MFA or configurable `ADMIN_PATH`.
