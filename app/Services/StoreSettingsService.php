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
        $val = trim((string) ($this->all()['store_whatsapp'] ?? ''));
        $raw = $val !== '' ? $val : (string) config('store.whatsapp_number', '966500000000');
        $digits = preg_replace('/[^0-9]/', '', $raw);

        if ($digits === '') {
            return '966500000000';
        }

        if (str_starts_with($digits, '0')) {
            return '966'.substr($digits, 1);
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
        $val = trim((string) ($this->all()['store_tiktok_url'] ?? ''));

        if ($val === '') {
            $val = trim((string) config('store.tiktok_url', ''));
        }

        return $val !== '' ? $val : null;
    }
}
