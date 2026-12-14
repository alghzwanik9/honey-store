<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Services\AIService;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SecurityAndStockIntegrityTest extends TestCase
{
    use RefreshDatabase;

    public function test_chat_endpoint_is_rate_limited(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $response = $this->postJson(route('chat.send'), []);
            $response->assertStatus(422);
        }

        $this->postJson(route('chat.send'), ['message' => 'مرحبا'])
            ->assertStatus(429)
            ->assertJsonStructure(['reply']);
    }

    public function test_checkout_endpoint_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('checkout.store'), [])->assertStatus(302);
        }

        $this->post(route('checkout.store'), [])->assertStatus(429);
    }

    public function test_cart_add_endpoint_is_rate_limited(): void
    {
        $category = Category::create(['name' => 'سدر', 'slug' => 'sidr-rl']);
        $product = Product::create([
            'name' => 'عسل سدر',
            'slug' => 'sidr-rl-1',
            'price' => 100,
            'stock' => 100,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        for ($i = 0; $i < 30; $i++) {
            $this->post(route('cart.add', $product), ['quantity' => 1])->assertRedirect();
        }

        $this->post(route('cart.add', $product), ['quantity' => 1])->assertStatus(429);
    }

    public function test_cancelling_order_restores_stock_once_and_reactivation_re_deducts(): void
    {
        $category = Category::create(['name' => 'طلح', 'slug' => 'talh-stock']);
        $product = Product::create([
            'name' => 'عسل طلح',
            'slug' => 'talh-stock-1',
            'price' => 200,
            'stock' => 10,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $this->withSession([
            'cart' => [
                $product->id => [
                    'name' => $product->name,
                    'quantity' => 3,
                    'price' => 200,
                    'image_url' => null,
                    'slug' => $product->slug,
                ],
            ],
        ])->post(route('checkout.store'), [
            'customer_name' => 'سعد',
            'customer_phone' => '0551112222',
            'city' => 'الرياض',
            'address' => 'حي العليا',
        ])->assertRedirect();

        $order = Order::latest()->first();
        $this->assertSame(7, $product->fresh()->stock);

        // Cancel restores stock exactly once
        $order->update(['status' => 'cancelled']);
        $this->assertSame(10, $product->fresh()->stock);
        $this->assertTrue($order->fresh()->stock_restored);

        // Saving another attribute while cancelled does not double-restore
        $order->update(['city' => 'جدة']);
        $this->assertSame(10, $product->fresh()->stock);

        // Reactivating re-deducts stock
        $order->update(['status' => 'confirmed']);
        $this->assertSame(7, $product->fresh()->stock);
        $this->assertFalse($order->fresh()->stock_restored);

        // Cancel again, deplete stock externally, then attempt reactivation -> fails & stays cancelled
        $order->update(['status' => 'cancelled']);
        $this->assertSame(10, $product->fresh()->stock);

        $product->update(['stock' => 1]);

        try {
            $order->update(['status' => 'confirmed']);
            $this->fail('Expected ValidationException when reactivating with insufficient stock.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('status', $e->errors());
        }

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertTrue($order->fresh()->stock_restored);
        $this->assertSame(1, $product->fresh()->stock);
    }

    public function test_expire_pending_command_cancels_stale_whatsapp_orders_and_restores_stock(): void
    {
        $category = Category::create(['name' => 'مجرى', 'slug' => 'majra-exp']);
        $product = Product::create([
            'name' => 'عسل مجرى',
            'slug' => 'majra-exp-1',
            'price' => 400,
            'stock' => 5,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $staleOrder = Order::create([
            'customer_name' => 'قديم',
            'customer_phone' => '0550000001',
            'total_amount' => 800,
            'status' => 'pending',
            'payment_method' => 'whatsapp',
            'payment_status' => 'pending',
        ]);
        OrderItem::create([
            'order_id' => $staleOrder->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 400,
        ]);
        Order::query()->whereKey($staleOrder->id)->update([
            'created_at' => now()->subHours(72),
            'updated_at' => now()->subHours(72),
        ]);

        $recentOrder = Order::create([
            'customer_name' => 'حديث',
            'customer_phone' => '0550000002',
            'total_amount' => 400,
            'status' => 'pending',
            'payment_method' => 'whatsapp',
            'payment_status' => 'pending',
        ]);
        OrderItem::create([
            'order_id' => $recentOrder->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 400,
        ]);

        Artisan::call('orders:expire-pending', ['--hours' => 48]);

        $this->assertSame('cancelled', $staleOrder->fresh()->status);
        $this->assertTrue($staleOrder->fresh()->stock_restored);
        $this->assertSame('pending', $recentOrder->fresh()->status);
        $this->assertSame(7, $product->fresh()->stock);
    }

    public function test_foreign_keys_protect_order_history_and_null_deleted_user(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'سدر', 'slug' => 'sidr-fk']);
        $product = Product::create([
            'name' => 'عسل سدر',
            'slug' => 'sidr-fk-1',
            'price' => 150,
            'stock' => 5,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'customer_phone' => '0550000003',
            'total_amount' => 150,
            'status' => 'completed',
            'payment_method' => 'whatsapp',
            'payment_status' => 'pending',
        ]);
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 150,
        ]);

        // Deleting a category with products is restricted
        try {
            $category->delete();
            $this->fail('Expected QueryException when deleting category with products.');
        } catch (QueryException $e) {
            $this->assertNotNull(Category::find($category->id));
        }

        // Deleting a product referenced by an order item is restricted
        try {
            $product->delete();
            $this->fail('Expected QueryException when deleting product with order items.');
        } catch (QueryException $e) {
            $this->assertSame(1, OrderItem::where('order_id', $order->id)->count());
        }

        // Deleting a user nulls orders.user_id without deleting the order
        $user->delete();
        $this->assertNotNull($order->fresh());
        $this->assertNull($order->fresh()->user_id);
    }

    public function test_ai_service_does_not_leak_internal_exception_messages(): void
    {
        Http::fake(function () {
            throw new \RuntimeException('Secret API key sk_live_12345 failed');
        });

        $reply = app(AIService::class)->askAssistant('ما أفضل عسل؟');

        $this->assertStringNotContainsString('sk_live_12345', $reply);
        $this->assertStringNotContainsString('RuntimeException', $reply);
    }
}
