<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Validation\ValidationException;

class CartService
{
    private const SESSION_KEY = 'cart';

    public function all(): array
    {
        return session()->get(self::SESSION_KEY, []);
    }

    public function isEmpty(): bool
    {
        return empty($this->all());
    }

    public function total(): float
    {
        return (float) array_reduce($this->all(), function (float $carry, array $item): float {
            return $carry + ((float) $item['price'] * (int) $item['quantity']);
        }, 0.0);
    }

    public function add(Product $product, int $quantity): void
    {
        if ($quantity < 1) {
            throw ValidationException::withMessages([
                'quantity' => 'يجب أن تكون الكمية 1 على الأقل.',
            ]);
        }

        if (! $product->is_active || $product->stock <= 0) {
            throw ValidationException::withMessages([
                'quantity' => 'هذا المنتج غير متوفر حالياً.',
            ]);
        }

        $cart = $this->all();
        $existingQty = isset($cart[$product->id]) ? (int) $cart[$product->id]['quantity'] : 0;
        $newQty = $existingQty + $quantity;

        if ($newQty > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => "الكمية المطلوبة تتجاوز المخزون المتاح ({$product->stock}).",
            ]);
        }

        $unitPrice = $product->effectivePrice();

        $imageUrl = $product->image_url;
        if (! $imageUrl) {
            $product->loadMissing('category');
            $imageUrl = $product->category?->image;
        }

        $cart[$product->id] = [
            'name' => $product->name,
            'quantity' => $newQty,
            'price' => $unitPrice,
            'image_url' => $imageUrl,
            'slug' => $product->slug,
        ];

        session()->put(self::SESSION_KEY, $cart);
    }

    public function remove(int $productId): bool
    {
        $cart = $this->all();

        if (! isset($cart[$productId])) {
            return false;
        }

        unset($cart[$productId]);

        if (empty($cart)) {
            $this->clear();
        } else {
            session()->put(self::SESSION_KEY, $cart);
        }

        return true;
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }
}
