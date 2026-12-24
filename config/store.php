<?php

return [
    'online_payments_enabled' => filter_var(env('ONLINE_PAYMENTS_ENABLED', false), FILTER_VALIDATE_BOOLEAN),
    'whatsapp_number' => env('STORE_WHATSAPP_NUMBER', '966500000000'),
    'phone' => env('STORE_PHONE', '0500000000'),
    'email' => env('STORE_EMAIL', 'info@riwaa.store'),
    'tiktok_url' => env('STORE_TIKTOK_URL'),
    'pending_whatsapp_expiry_hours' => (int) env('PENDING_WHATSAPP_EXPIRY_HOURS', 48),
    'admin_path' => trim((string) env('ADMIN_PATH', 'admin'), '/') ?: 'admin',
    'admin_mfa_required' => filter_var(env('ADMIN_MFA_REQUIRED', false), FILTER_VALIDATE_BOOLEAN),
];
