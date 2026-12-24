<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhatsAppCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_creates_whatsapp_order_and_renders_whatsapp_confirmation(): void
    {
        $user = User::factory()->create(['name' => 'أحمد']);
        $category = Category::create(['name' => 'عسل سدر', 'slug' => 'sidr']);
        $product = Product::create([
            'name' => 'عسل سدر بلدي',
            'slug' => 'sidr-baladi',
            'price' => 250,
            'stock' => 10,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $response = $this->actingAs($user)
            ->withSession([
                'cart' => [
                    $product->id => [
                        'name' => $product->name,
                        'quantity' => 2,
                        'price' => 250,
                        'image_url' => null,
                        'slug' => $product->slug,
                    ],
                ],
            ])
            ->post(route('checkout.store'), [
                'customer_phone' => '0551234567',
                'city' => 'الرياض',
                'postal_code' => '12345',
                'address' => 'حي النرجس، شارع ريحانة',
            ]);

        $order = Order::firstOrFail();

        $response->assertRedirect(route('checkout.success', $order->id));
        $this->assertEquals('whatsapp', $order->payment_method);
        $this->assertEquals('pending', $order->payment_status);
        $this->assertEquals(500, $order->total_amount);

        $successResponse = $this->actingAs($user)->get(route('checkout.success', $order->id));
        $successResponse->assertOk();
        $successResponse->assertSee('https://wa.me/', false);
        $successResponse->assertSee('إرسال الطلب وإتمام الدفع عبر واتساب');
    }

    public function test_other_users_cannot_view_another_users_checkout_success_page(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $order = Order::create([
            'user_id' => $owner->id,
            'customer_name' => $owner->name,
            'customer_phone' => '0551234567',
            'total_amount' => 150,
            'status' => 'pending',
            'payment_method' => 'whatsapp',
            'payment_status' => 'pending',
            'city' => 'جدة',
            'address' => 'حي الشاطئ',
        ]);

        $this->get(route('checkout.success', $order->id))
            ->assertRedirect(route('login'));

        $this->actingAs($otherUser)
            ->get(route('checkout.success', $order->id))
            ->assertForbidden();
    }

    public function test_product_description_is_sanitized_against_xss(): void
    {
        $category = Category::create(['name' => 'عسل طلح', 'slug' => 'talh']);
        $product = Product::create([
            'name' => 'عسل طلح طبيعي',
            'slug' => 'talh-natural',
            'description' => '<p>وصف آمن</p><script>alert("xss")</script><img src=x onerror=alert(1)>',
            'price' => 180,
            'stock' => 5,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $response = $this->get(route('products.show', $product->slug));
        $response->assertOk();
        $response->assertSee('وصف آمن');
        $response->assertDontSee('alert("xss")', false);
        $response->assertDontSee('onerror=', false);
    }

    public function test_guest_layout_title_and_all_products_filter_work(): void
    {
        $category = Category::create(['name' => 'عسل سدر', 'slug' => 'sidr']);
        Product::create([
            'name' => 'عسل سدر فاخر',
            'slug' => 'sidr-premium',
            'price' => 300,
            'stock' => 4,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('<title>تسجيل الدخول</title>', false);

        $this->get(route('home', ['all' => 1]))
            ->assertOk()
            ->assertSee('جميع المنتجات')
            ->assertSee('عسل سدر فاخر');
    }
}
