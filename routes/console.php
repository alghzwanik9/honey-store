<?php

use App\Services\OrderService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('orders:expire-pending {--hours= : Override expiry hours}', function (OrderService $orders) {
    $hours = $this->option('hours') !== null ? (int) $this->option('hours') : null;
    $count = $orders->expirePendingWhatsAppOrders($hours);

    $this->info("Cancelled {$count} expired pending WhatsApp order(s).");
})->purpose('Cancel stale pending WhatsApp orders and restore product stock');

Schedule::command('orders:expire-pending')->hourly();
