<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * @property int $id
 * @property int $user_id
 * @property string $status
 * @property float $total_amount
 * @property string|null $payment_method
 * @property string|null $payment_id
 * @property string|null $payment_status
 * @property string|null $address
 * @property string|null $city
 * @property string|null $postal_code
 * @property string|null $customer_name
 * @property string|null $customer_phone
 * @property float|null $latitude
 * @property float|null $longitude
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class Order extends Model
{
    use \App\Traits\HasZatcaQr;

    protected $guarded = [];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'whatsapp' => 'عبر الواتساب',
            'cod' => 'الدفع عند الاستلام',
            default => 'عبر الواتساب',
        };
    }

    public static function storeWhatsappNumber(): string
    {
        $raw = Cache::remember('store_whatsapp_number', 300, function () {
            try {
                return Setting::where('key', 'whatsapp_number')->value('value');
            } catch (\Throwable) {
                return null;
            }
        }) ?: config('services.whatsapp.number', '966500000000');

        $digits = preg_replace('/\D+/', '', (string) $raw);

        if (str_starts_with($digits, '05') && strlen($digits) === 10) {
            return '966' . substr($digits, 1);
        }

        return $digits ?: '966500000000';
    }

    public static function formatDisplayPhone(string $internationalDigits): string
    {
        if (str_starts_with($internationalDigits, '9665') && strlen($internationalDigits) === 12) {
            return '0' . substr($internationalDigits, 3);
        }

        return $internationalDigits;
    }

    public function whatsappUrl(?string $storeNumber = null): string
    {
        $number = $storeNumber ?: self::storeWhatsappNumber();
        $this->loadMissing('items.product');

        $lines = [
            'السلام عليكم، أرغب بتأكيد وإتمام دفع طلبي في متجر رِواء:',
            "رقم الطلب: #{$this->id}",
            "الاسم: {$this->customer_name}",
            "الجوال: {$this->customer_phone}",
            '',
            'المنتجات:',
        ];

        foreach ($this->items as $item) {
            $productName = $item->product?->name ?? 'منتج';
            $lineTotal = number_format($item->price * $item->quantity);
            $lines[] = "- {$productName} × {$item->quantity} ({$lineTotal} ر.س)";
        }

        $lines[] = '';
        $lines[] = 'الإجمالي: ' . number_format((float) $this->total_amount, 2) . ' ر.س';
        $lines[] = "المدينة: {$this->city}";
        $lines[] = "العنوان: {$this->address}";

        if ($this->latitude && $this->longitude) {
            $lines[] = "الموقع على الخريطة: https://www.google.com/maps/search/?api=1&query={$this->latitude},{$this->longitude}";
        }

        return 'https://wa.me/' . $number . '?text=' . rawurlencode(implode("\n", $lines));
    }
}
