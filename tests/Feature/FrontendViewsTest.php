<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use ArPHP\I18N\Arabic;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class FrontendViewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_cart_page_renders_and_cart_drawer_delete_form_uses_delete_method_with_hidden_id(): void
    {
        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('سلتك بانتظار عسلنا الفاخر');

        $category = Category::create(['name' => 'سدر', 'slug' => 'sidr']);
        $product = Product::create([
            'name' => 'عسل سدر ملكي',
            'slug' => 'royal-sidr',
            'price' => 250,
            'stock' => 5,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $response = $this->withSession([
            'cart' => [
                $product->id => [
                    'name' => $product->name,
                    'quantity' => 1,
                    'price' => 250,
                    'image_url' => null,
                    'slug' => $product->slug,
                ],
            ],
        ])->get(route('cart.index'));

        $response->assertOk()->assertSee($product->name);

        $html = $response->getContent();
        $expectedAction = route('cart.remove');
        $wrongAction = route('cart.remove', $product->id);

        $this->assertStringNotContainsString($wrongAction, $html);
        $this->assertMatchesRegularExpression(
            '/<form\s+action="'.preg_quote($expectedAction, '/').'"\s+method="POST">.*?name="_method"\s+value="DELETE".*?name="id"\s+value="'.$product->id.'"/s',
            $html
        );
    }

    public function test_checkout_renders_for_guest_with_customer_name_and_whatsapp_summary(): void
    {
        config(['store.online_payments_enabled' => false]);

        $category = Category::create(['name' => 'سدر', 'slug' => 'sidr']);
        $product = Product::create([
            'name' => 'عسل سدر',
            'slug' => 'sidr-guest',
            'price' => 200,
            'stock' => 5,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $response = $this->withSession([
            'cart' => [
                $product->id => [
                    'name' => $product->name,
                    'quantity' => 1,
                    'price' => 200,
                    'image_url' => null,
                    'slug' => $product->slug,
                ],
            ],
        ])->get(route('checkout.index'));

        $response->assertOk()
            ->assertSee('أهلاً بك في متجر رِواء')
            ->assertSee('name="customer_name"', false)
            ->assertSee('طريقة إتمام الطلب: تأكيد الطلب عبر واتساب')
            ->assertSee('تأكيد الطلب والمتابعة عبر واتساب')
            ->assertDontSee('بطاقة مدى / ائتمان')
            ->assertDontSee('تمارا (3 دفعات)');
    }

    public function test_checkout_renders_for_authenticated_user_and_preserves_old_inputs_on_validation_error(): void
    {
        $user = User::factory()->create(['name' => 'خالد العتيبي']);
        $category = Category::create(['name' => 'طلح', 'slug' => 'talh']);
        $product = Product::create([
            'name' => 'عسل طلح',
            'slug' => 'talh-auth',
            'price' => 180,
            'stock' => 5,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $cart = [
            $product->id => [
                'name' => $product->name,
                'quantity' => 1,
                'price' => 180,
                'image_url' => null,
                'slug' => $product->slug,
            ],
        ];

        $this->actingAs($user)
            ->withSession(['cart' => $cart])
            ->get(route('checkout.index'))
            ->assertOk()
            ->assertSee('أهلاً بك، خالد العتيبي')
            ->assertSee('value="خالد العتيبي"', false);

        $this->followingRedirects()
            ->withSession(['cart' => $cart])
            ->from(route('checkout.index'))
            ->post(route('checkout.store'), [
                'customer_name' => 'سعد الحربي',
                'customer_phone' => '',
                'city' => 'الرياض',
                'address' => 'حي الملقا',
            ])
            ->assertOk()
            ->assertSee('value="سعد الحربي"', false)
            ->assertSee('value="الرياض"', false)
            ->assertSee('حي الملقا');
    }

    public function test_my_orders_and_order_show_render_cleanly_when_online_payments_disabled(): void
    {
        config(['store.online_payments_enabled' => false]);
        Setting::updateOrCreate(['key' => 'store_whatsapp'], ['value' => '966551112222', 'type' => 'string']);

        $user = User::factory()->create(['name' => 'نورة']);
        $category = Category::create(['name' => 'سدر', 'slug' => 'sidr']);
        $product = Product::create([
            'name' => 'عسل سدر جبلي',
            'slug' => 'sidr-mountain',
            'price' => 320,
            'stock' => 5,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'customer_name' => 'نورة',
            'customer_phone' => '0551112222',
            'city' => 'جدة',
            'address' => 'حي الشاطئ',
            'total_amount' => 320,
            'status' => 'pending',
            'payment_method' => 'whatsapp',
            'payment_status' => 'pending',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 320,
        ]);

        $this->actingAs($user)
            ->get(route('orders.index'))
            ->assertOk()
            ->assertSee($order->payment_method_label)
            ->assertSee($order->status_label)
            ->assertSee('متابعة الطلب عبر واتساب')
            ->assertSee('https://wa.me/966551112222?text=', false);

        $this->actingAs($user)
            ->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee($order->payment_method_label)
            ->assertSee($order->status_label)
            ->assertSee('متابعة الطلب عبر واتساب')
            ->assertSee('https://wa.me/966551112222?text=', false);
    }

    public function test_checkout_success_renders_whatsapp_cta_copy_button_and_auth_guards(): void
    {
        Setting::updateOrCreate(['key' => 'store_whatsapp'], ['value' => '966551112222', 'type' => 'string']);

        $category = Category::create(['name' => 'سدر', 'slug' => 'sidr']);
        $product = Product::create([
            'name' => 'عسل سدر',
            'slug' => 'sidr-success',
            'price' => 250,
            'stock' => 5,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $guestOrder = Order::create([
            'customer_name' => 'زائر',
            'customer_phone' => '0550000001',
            'city' => 'الدمام',
            'address' => 'حي الفيصلية',
            'total_amount' => 250,
            'status' => 'pending',
            'payment_method' => 'whatsapp',
            'payment_status' => 'paid',
        ]);

        OrderItem::create([
            'order_id' => $guestOrder->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 250,
        ]);

        $guestSignedUrl = URL::signedRoute('checkout.success', ['order' => $guestOrder->id]);

        $this->get($guestSignedUrl)
            ->assertOk()
            ->assertSee('https://wa.me/966551112222?text=', false)
            ->assertSee('نسخ تفاصيل الطلب')
            ->assertDontSee('text-brand-navy">المبلغ المدفوع:', false)
            ->assertDontSee('عرض طلباتي')
            ->assertDontSee('تحميل الفاتورة PDF');

        $user = User::factory()->create();
        $authOrder = Order::create([
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'customer_phone' => '0550000002',
            'city' => 'الرياض',
            'address' => 'حي العليا',
            'total_amount' => 250,
            'status' => 'completed',
            'payment_method' => 'whatsapp',
            'payment_status' => 'paid',
        ]);

        $authSignedUrl = URL::signedRoute('checkout.success', ['order' => $authOrder->id]);

        $this->actingAs($user)
            ->get($authSignedUrl)
            ->assertOk()
            ->assertSee('عرض طلباتي')
            ->assertSee('تحميل الفاتورة PDF');
    }

    public function test_home_and_product_show_use_product_card_sanitize_description_and_render_related_products(): void
    {
        $category = Category::create(['name' => 'سدر', 'slug' => 'sidr']);
        $mainProduct = Product::create([
            'name' => 'عسل سدر طبيعي',
            'slug' => 'sidr-main',
            'description' => '<p>عسل <strong>طبيعي</strong> صافي</p><script>alert("xss")</script>',
            'price' => 300,
            'sale_price' => 240,
            'weight' => '500 جرام',
            'stock' => 3,
            'is_active' => true,
            'category_id' => $category->id,
        ]);
        $relatedProduct = Product::create([
            'name' => 'عسل سدر احتياطي',
            'slug' => 'sidr-related',
            'description' => '<p>عسل فاخر</p>',
            'price' => 220,
            'weight' => '250 جرام',
            'stock' => 10,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($mainProduct->name)
            ->assertSee($relatedProduct->name)
            ->assertDontSee('!text-black');

        $this->get(route('products.show', $mainProduct))
            ->assertOk()
            ->assertSee('<p>عسل <strong>طبيعي</strong> صافي</p>', false)
            ->assertDontSee('<script>alert("xss")</script>', false)
            ->assertSee($relatedProduct->name)
            ->assertDontSee('!text-black');
    }

    public function test_layout_footer_privacy_policy_and_flash_messages_bind_store_settings(): void
    {
        Setting::updateOrCreate(['key' => 'store_whatsapp'], ['value' => '0559997777', 'type' => 'string']);
        Setting::updateOrCreate(['key' => 'store_phone'], ['value' => '0558886666', 'type' => 'string']);
        Setting::updateOrCreate(['key' => 'store_email'], ['value' => 'support@riwaa.sa', 'type' => 'string']);
        Setting::updateOrCreate(['key' => 'store_tiktok_url'], ['value' => 'https://tiktok.com/@riwaa_sa', 'type' => 'string']);

        $this->withSession(['success' => 'تم تحديث السلة بنجاح'])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('تم تحديث السلة بنجاح')
            ->assertSee('https://wa.me/966559997777', false)
            ->assertSee('0558886666')
            ->assertSee('support@riwaa.sa')
            ->assertSee('https://tiktok.com/@riwaa_sa', false)
            ->assertSee('KMG | AI');

        $this->get(route('privacy-policy'))
            ->assertOk()
            ->assertSee('support@riwaa.sa')
            ->assertSee('966559997777');
    }

    public function test_dashboard_navigation_renders_real_category_routes_without_placeholder_hash_links(): void
    {
        Category::create(['name' => 'عسل سدر', 'slug' => 'sidr']);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('/?category=offers', false)
            ->assertSee('/?category=beeswax', false)
            ->assertSee('/?category=sidr', false)
            ->assertDontSee('href="#"', false);
    }

    public function test_checkout_does_not_render_unwired_payment_radios_even_if_online_payments_enabled(): void
    {
        config(['store.online_payments_enabled' => true]);

        $category = Category::create(['name' => 'سدر', 'slug' => 'sidr']);
        $product = Product::create([
            'name' => 'عسل سدر',
            'slug' => 'sidr-no-radios',
            'price' => 200,
            'stock' => 5,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $this->withSession([
            'cart' => [
                $product->id => [
                    'name' => $product->name,
                    'quantity' => 1,
                    'price' => 200,
                    'image_url' => null,
                    'slug' => $product->slug,
                ],
            ],
        ])->get(route('checkout.index'))
            ->assertOk()
            ->assertSee('طريقة إتمام الطلب: تأكيد الطلب عبر واتساب')
            ->assertDontSee('name="payment_method"', false)
            ->assertDontSee('الدفع عند الاستلام')
            ->assertDontSee('بطاقة مدى / ائتمان')
            ->assertDontSee('تمارا (3 دفعات)');
    }

    public function test_invoice_view_renders_guest_customer_name_safely_and_order_controller_eager_loads(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::create(['name' => 'سدر', 'slug' => 'sidr']);
        $product = Product::create([
            'name' => 'عسل سدر فاتورة',
            'slug' => 'sidr-invoice',
            'price' => 150,
            'stock' => 5,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $guestOrder = Order::create([
            'user_id' => null,
            'customer_name' => 'عميل ضيف مميز',
            'customer_phone' => '0551234567',
            'city' => 'الرياض',
            'address' => 'حي العليا',
            'total_amount' => 150,
            'status' => 'completed',
            'payment_method' => 'whatsapp',
            'payment_status' => 'paid',
        ]);

        OrderItem::create([
            'order_id' => $guestOrder->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 150,
        ]);

        $html = view('invoices.order', $guestOrder->getInvoiceData())->render();
        $this->assertStringContainsString('#'.$guestOrder->id, $html);

        $glyphs = new Arabic;
        $expectedName = $glyphs->utf8Glyphs('عميل ضيف مميز');
        $this->assertStringContainsString($expectedName, $html);

        $this->actingAs($admin)
            ->get(route('orders.invoice', $guestOrder))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
}
