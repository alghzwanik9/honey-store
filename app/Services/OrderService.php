<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(
        private readonly CartService $cart
    ) {}

    public function createWhatsAppOrder(array $customerData, ?User $user = null): Order
    {
        $cartItems = $this->cart->all();

        if (empty($cartItems)) {
            throw ValidationException::withMessages([
                'cart' => 'السلة فارغة!',
            ]);
        }

        $order = DB::transaction(function () use ($cartItems, $customerData, $user): Order {
            $productIds = array_keys($cartItems);
            $products = Product::query()
                ->whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $totalAmount = 0.0;
            $lineItems = [];

            foreach ($cartItems as $productId => $details) {
                $product = $products->get((int) $productId);
                $quantity = max(1, (int) ($details['quantity'] ?? 1));

                if (! $product || ! $product->is_active || $product->stock < $quantity) {
                    $name = $product?->name ?? ($details['name'] ?? 'المنتج');
                    throw ValidationException::withMessages([
                        'cart' => "الكمية المطلوبة من ({$name}) غير متوفرة حالياً في المخزون.",
                    ]);
                }

                $unitPrice = $product->effectivePrice();
                $totalAmount += $unitPrice * $quantity;

                $lineItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'price' => $unitPrice,
                ];
            }

            $order = Order::create([
                'customer_name' => $customerData['customer_name'],
                'customer_phone' => $customerData['customer_phone'],
                'user_id' => $user?->id,
                'total_amount' => round($totalAmount, 2),
                'status' => 'pending',
                'address' => $customerData['address'],
                'city' => $customerData['city'],
                'postal_code' => $customerData['postal_code'] ?? null,
                'payment_method' => 'whatsapp',
                'payment_status' => 'pending',
                'latitude' => $customerData['latitude'] ?? null,
                'longitude' => $customerData['longitude'] ?? null,
            ]);

            foreach ($lineItems as $line) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $line['product']->id,
                    'quantity' => $line['quantity'],
                    'price' => $line['price'],
                ]);

                $line['product']->decrement('stock', $line['quantity']);
            }

            return $order;
        });

        $this->cart->clear();
        Cache::forget('ai_product_context');

        return $order->load('items.product');
    }

    public function restoreStockForCancelledOrder(Order $order): void
    {
        $restored = DB::transaction(function () use ($order): bool {
            $claimed = Order::query()
                ->whereKey($order->id)
                ->where('stock_restored', false)
                ->update(['stock_restored' => true]);

            if ($claimed !== 1) {
                return false;
            }

            $items = OrderItem::query()
                ->where('order_id', $order->id)
                ->get(['product_id', 'quantity']);

            if ($items->isEmpty()) {
                return true;
            }

            $products = Product::query()
                ->whereIn('id', $items->pluck('product_id')->unique()->all())
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($items as $item) {
                $product = $products->get($item->product_id);
                if ($product) {
                    $product->increment('stock', (int) $item->quantity);
                }
            }

            return true;
        });

        if ($restored) {
            $order->setAttribute('stock_restored', true);
            $order->syncOriginalAttribute('stock_restored');
            Cache::forget('ai_product_context');
        }
    }

    public function deductStockForReactivatedOrder(Order $order): void
    {
        try {
            $deducted = DB::transaction(function () use ($order): bool {
                $claimed = Order::query()
                    ->whereKey($order->id)
                    ->where('stock_restored', true)
                    ->update(['stock_restored' => false]);

                if ($claimed !== 1) {
                    return false;
                }

                $items = OrderItem::query()
                    ->where('order_id', $order->id)
                    ->get(['product_id', 'quantity']);

                if ($items->isEmpty()) {
                    return true;
                }

                $products = Product::query()
                    ->whereIn('id', $items->pluck('product_id')->unique()->all())
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($items as $item) {
                    $product = $products->get($item->product_id);
                    $qty = (int) $item->quantity;

                    if (! $product || $product->stock < $qty) {
                        $name = $product?->name ?? 'المنتج';

                        throw ValidationException::withMessages([
                            'status' => "لا يمكن إعادة تفعيل الطلب لأن مخزون ({$name}) غير كافٍ.",
                        ]);
                    }

                    $product->decrement('stock', $qty);
                }

                return true;
            });
        } catch (ValidationException $e) {
            Order::query()->whereKey($order->id)->update([
                'status' => 'cancelled',
                'stock_restored' => true,
            ]);
            $order->setAttribute('status', 'cancelled');
            $order->setAttribute('stock_restored', true);
            $order->syncOriginalAttributes(['status', 'stock_restored']);

            throw $e;
        }

        if ($deducted) {
            $order->setAttribute('stock_restored', false);
            $order->syncOriginalAttribute('stock_restored');
            Cache::forget('ai_product_context');
        }
    }

    public function expirePendingWhatsAppOrders(?int $hours = null): int
    {
        $hours ??= (int) config('store.pending_whatsapp_expiry_hours', 48);

        if ($hours <= 0) {
            return 0;
        }

        $cutoff = now()->subHours($hours);
        $expiredCount = 0;

        Order::query()
            ->where('payment_method', 'whatsapp')
            ->where('status', 'pending')
            ->where('created_at', '<=', $cutoff)
            ->orderBy('id')
            ->chunkById(50, function ($orders) use (&$expiredCount): void {
                foreach ($orders as $order) {
                    $order->update(['status' => 'cancelled']);
                    $expiredCount++;
                }
            });

        return $expiredCount;
    }
}
