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
            'السلام عليكم، أرغب في تأكيد طلبي من متجر رِواء 🍯',
            "رقم الطلب: #{$order->id}",
            "الاسم: {$order->customer_name}",
            "الجوال: {$order->customer_phone}",
            "المدينة: {$order->city}",
            "العنوان: {$order->address}",
        ];

        if ($order->latitude !== null && $order->longitude !== null) {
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
