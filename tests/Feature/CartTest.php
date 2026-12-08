<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_adding_product_uses_sale_price_when_available(): void
    {
        $category = Category::create(['name' => 'سدر', 'slug' => 'sidr']);
        $product = Product::create([
            'name' => 'عسل سدر',
            'slug' => 'sidr-1',
            'price' => 200,
            'sale_price' => 150,
            'stock' => 5,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $this->post(route('cart.add', $product), ['quantity' => 2])->assertRedirect();

        $cart = session('cart');
        $this->assertSame(150.0, (float) $cart[$product->id]['price']);
        $this->assertSame(2, $cart[$product->id]['quantity']);
    }

    public function test_cumulative_cart_quantity_cannot_exceed_product_stock(): void
    {
        $category = Category::create(['name' => 'سدر', 'slug' => 'sidr']);
        $product = Product::create([
            'name' => 'عسل سدر',
            'slug' => 'sidr-2',
            'price' => 200,
            'stock' => 3,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $this->post(route('cart.add', $product), ['quantity' => 2])->assertRedirect();
        $this->post(route('cart.add', $product), ['quantity' => 2])->assertSessionHasErrors('quantity');

        $this->assertSame(2, session('cart')[$product->id]['quantity']);
    }

    public function test_product_can_be_removed_from_cart_via_delete(): void
    {
        $category = Category::create(['name' => 'سدر', 'slug' => 'sidr']);
        $product = Product::create([
            'name' => 'عسل سدر',
            'slug' => 'sidr-3',
            'price' => 200,
            'stock' => 5,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $this->post(route('cart.add', $product), ['quantity' => 1]);
        $this->delete(route('cart.remove'), ['id' => $product->id])->assertRedirect();

        $this->assertEmpty(session('cart'));
    }

    public function test_inactive_or_out_of_stock_product_cannot_be_added_to_cart(): void
    {
        $category = Category::create(['name' => 'سدر', 'slug' => 'sidr']);
        $inactive = Product::create([
            'name' => 'عسل غير نشط',
            'slug' => 'inactive-1',
            'price' => 200,
            'stock' => 5,
            'is_active' => false,
            'category_id' => $category->id,
        ]);
        $outOfStock = Product::create([
            'name' => 'عسل منتهي',
            'slug' => 'oos-1',
            'price' => 200,
            'stock' => 0,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $this->post(route('cart.add', $inactive), ['quantity' => 1])->assertSessionHasErrors('quantity');
        $this->post(route('cart.add', $outOfStock), ['quantity' => 1])->assertSessionHasErrors('quantity');

        $this->assertEmpty(session('cart'));
    }

    public function test_category_image_is_used_as_fallback_and_total_is_computed(): void
    {
        $category = Category::create(['name' => 'سدر', 'slug' => 'sidr', 'image' => 'categories/sidr.jpg']);
        $product = Product::create([
            'name' => 'عسل سدر',
            'slug' => 'sidr-4',
            'price' => 120,
            'stock' => 5,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $this->post(route('cart.add', $product), ['quantity' => 3])->assertRedirect();

        $cartService = app(CartService::class);
        $this->assertSame('categories/sidr.jpg', session('cart')[$product->id]['image_url']);
        $this->assertSame(360.0, $cartService->total());
        $this->assertFalse($cartService->isEmpty());

        $this->get(route('cart.index'))->assertOk()->assertSee('عسل سدر');

        $cartService->clear();
        $this->assertTrue($cartService->isEmpty());
        $this->assertSame(0.0, $cartService->total());
    }

    public function test_remove_validates_id_and_handles_missing_cart_item(): void
    {
        $this->delete(route('cart.remove'), [])->assertSessionHasErrors('id');
        $this->delete(route('cart.remove'), ['id' => 99999])->assertRedirect()->assertSessionMissing('success');
    }

    public function test_cart_service_guards_non_positive_quantity_and_clears_session_when_last_item_removed(): void
    {
        $category = Category::create(['name' => 'سدر', 'slug' => 'sidr']);
        $product = Product::create([
            'name' => 'عسل سدر',
            'slug' => 'sidr-5',
            'price' => 200,
            'sale_price' => 160,
            'stock' => 5,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $this->assertSame(160.0, $product->effectivePrice());

        $cartService = app(CartService::class);

        try {
            $cartService->add($product, 0);
            $this->fail('Expected ValidationException for non-positive quantity.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('quantity', $e->errors());
        }

        $cartService->add($product, 1);
        $this->assertTrue(session()->has('cart'));

        $this->assertTrue($cartService->remove($product->id));
        $this->assertFalse(session()->has('cart'));
    }
}
