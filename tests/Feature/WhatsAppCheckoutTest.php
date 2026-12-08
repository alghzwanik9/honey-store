<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhatsAppCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_place_whatsapp_order_using_authoritative_db_prices_and_stock(): void
    {
        Setting::updateOrCreate(['key' => 'store_whatsapp'], ['value' => '966551112222', 'type' => 'string']);

        $category = Category::create(['name' => 'سدر', 'slug' => 'sidr']);
        $product = Product::create([
            'name' => 'عسل سدر بلدي',
            'slug' => 'sidr-local',
            'price' => 300,
            'sale_price' => 250,
            'stock' => 5,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        // Tampered session price (1 SAR) should be ignored in favor of DB sale_price (250 SAR)
        $tamperedCart = [
            $product->id => [
                'name' => $product->name,
                'quantity' => 2,
                'price' => 1,
                'image_url' => null,
                'slug' => $product->slug,
            ],
        ];

        $response = $this->withSession(['cart' => $tamperedCart])
            ->post(route('checkout.store'), [
                'customer_name' => 'محمد العتيبي',
                'customer_phone' => '0551112222',
                'city' => 'الرياض',
                'address' => 'حي النرجس، شارع 10',
                'postal_code' => '12345',
            ]);

        $order = Order::latest()->first();
        $this->assertNotNull($order);
        $this->assertNull($order->user_id);
        $this->assertSame('whatsapp', $order->payment_method);
        $this->assertSame('pending', $order->status);
        $this->assertSame('500.00', (string) $order->total_amount);

        $product->refresh();
        $this->assertSame(3, $product->stock);

        $response->assertRedirect();
        $response->assertSessionMissing('cart');

        $location = $response->headers->get('Location');
        $this->get($location)
            ->assertOk()
            ->assertSee('https://wa.me/966551112222?text=', false)
            ->assertSee('#'.$order->id);
    }

    public function test_unsigned_checkout_success_url_returns_forbidden(): void
    {
        $order = Order::create([
            'customer_name' => 'Guest',
            'customer_phone' => '0500000000',
            'total_amount' => 100,
            'status' => 'pending',
            'payment_method' => 'whatsapp',
            'payment_status' => 'pending',
        ]);

        $this->get('/checkout/'.$order->id.'/success')->assertForbidden();
    }

    public function test_authenticated_user_order_links_user_id(): void
    {
        $user = User::factory()->create(['name' => 'خالد']);
        $category = Category::create(['name' => 'طلح', 'slug' => 'talh']);
        $product = Product::create([
            'name' => 'عسل طلح',
            'slug' => 'talh-1',
            'price' => 180,
            'stock' => 4,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $this->actingAs($user)
            ->withSession(['cart' => [
                $product->id => ['name' => $product->name, 'quantity' => 1, 'price' => 180, 'image_url' => null, 'slug' => $product->slug],
            ]])
            ->post(route('checkout.store'), [
                'customer_name' => 'خالد',
                'customer_phone' => '0550001111',
                'city' => 'جدة',
                'address' => 'حي الروضة',
            ])
            ->assertRedirect();

        $order = Order::latest()->first();
        $this->assertSame($user->id, $order->user_id);
    }
}
