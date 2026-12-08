<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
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

                $unitPrice = $product->sale_price > 0 ? (float) $product->sale_price : (float) $product->price;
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

        return $order->load('items.product');
    }
}
