<?php

namespace App\Models;

use App\Services\OrderService;
use App\Traits\HasZatcaQr;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasZatcaQr;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'total_amount' => 'decimal:2',
            'latitude' => 'float',
            'longitude' => 'float',
            'stock_restored' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::updated(function (Order $order): void {
            if (! $order->wasChanged('status')) {
                return;
            }

            $previousStatus = $order->getOriginal('status');

            if ($order->status === 'cancelled' && $previousStatus !== 'cancelled') {
                app(OrderService::class)->restoreStockForCancelledOrder($order);
            } elseif ($previousStatus === 'cancelled' && $order->status !== 'cancelled') {
                app(OrderService::class)->deductStockForReactivatedOrder($order);
            }
        });
    }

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
            'whatsapp' => 'طلب عبر واتساب',
            'cod' => 'الدفع عند الاستلام',
            'card' => 'بطاقة مدى / ائتمان',
            'tamara' => 'تمارا',
            'tabby' => 'تابي',
            default => (string) ($this->payment_method ?? 'طلب عبر واتساب'),
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'قيد الانتظار',
            'confirmed' => 'تم التأكيد',
            'processing' => 'جاري التجهيز',
            'shipped' => 'تم الشحن',
            'completed' => 'مكتمل',
            'cancelled' => 'ملغي',
            default => (string) $this->status,
        };
    }
}
