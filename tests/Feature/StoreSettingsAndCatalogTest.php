<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageStoreSettings;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Services\CatalogService;
use App\Services\StoreSettingsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Livewire\Livewire;
use Tests\TestCase;

class StoreSettingsAndCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_settings_service_caches_and_invalidates_on_save(): void
    {
        $service = app(StoreSettingsService::class);
        $this->assertSame('966500000000', $service->whatsappNumber());

        Setting::updateOrCreate(['key' => 'store_whatsapp'], ['value' => '966551234567', 'type' => 'string']);

        $this->assertSame('966551234567', $service->whatsappNumber());
    }

    public function test_empty_store_whatsapp_db_row_falls_back_to_config(): void
    {
        config(['store.whatsapp_number' => '966551234567']);
        config(['store.phone' => '0551234567']);
        config(['store.email' => 'fallback@riwaa.test']);
        config(['store.tiktok_url' => 'https://tiktok.com/@fallback']);

        Setting::create(['key' => 'store_whatsapp', 'value' => '', 'type' => 'string']);
        Setting::create(['key' => 'store_phone', 'value' => '', 'type' => 'string']);
        Setting::create(['key' => 'store_email', 'value' => '', 'type' => 'string']);
        Setting::create(['key' => 'store_tiktok_url', 'value' => '', 'type' => 'string']);

        $service = app(StoreSettingsService::class);

        $this->assertSame('966551234567', $service->whatsappNumber());
        $this->assertSame('0551234567', $service->phone());
        $this->assertSame('fallback@riwaa.test', $service->email());
        $this->assertSame('https://tiktok.com/@fallback', $service->tiktokUrl());

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        Livewire::test(ManageStoreSettings::class)
            ->assertSet('data.store_whatsapp', '966551234567')
            ->assertSet('data.store_phone', '0551234567')
            ->assertSet('data.store_email', 'fallback@riwaa.test')
            ->assertSet('data.store_tiktok_url', 'https://tiktok.com/@fallback');
    }

    public function test_store_settings_service_normalizes_local_whatsapp_and_exposes_getters(): void
    {
        Setting::create(['key' => 'store_whatsapp', 'value' => '0551234567', 'type' => 'string']);
        Setting::create(['key' => 'store_phone', 'value' => '0501112233', 'type' => 'string']);
        Setting::create(['key' => 'store_email', 'value' => 'hello@riwaa.test', 'type' => 'string']);
        Setting::create(['key' => 'store_tiktok_url', 'value' => 'https://tiktok.com/@riwaa', 'type' => 'string']);
        Setting::create(['key' => 'announcement_active', 'value' => '1', 'type' => 'boolean']);
        Setting::create(['key' => 'announcement_text', 'value' => 'شحن مجاني', 'type' => 'string']);
        Setting::create(['key' => 'new_products_active', 'value' => '1', 'type' => 'boolean']);
        Setting::create(['key' => 'new_products_count', 'value' => '6', 'type' => 'integer']);

        $service = app(StoreSettingsService::class);

        $this->assertSame('966551234567', $service->whatsappNumber());
        $this->assertSame('0501112233', $service->phone());
        $this->assertSame('hello@riwaa.test', $service->email());
        $this->assertSame('https://tiktok.com/@riwaa', $service->tiktokUrl());
        $this->assertTrue($service->announcementActive());
        $this->assertSame('شحن مجاني', $service->announcementText());
        $this->assertTrue($service->newProductsActive());
        $this->assertSame(6, $service->newProductsCount());
        $this->assertFalse($service->onlinePaymentsEnabled());
    }

    public function test_catalog_service_normalizes_arabic_definite_article_in_search(): void
    {
        $category = Category::create(['name' => 'سدر', 'slug' => 'sidr']);
        Product::create([
            'name' => 'عسل سدر ملكي',
            'slug' => 'royal-sidr',
            'description' => 'عسل طبيعي',
            'price' => 250,
            'stock' => 5,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        $results = app(CatalogService::class)->filterProducts('السدر', null);

        $this->assertSame(1, $results->total());
        $this->assertSame('royal-sidr', $results->first()->slug);
    }

    public function test_catalog_service_caches_navigation_categories_and_flushes_on_model_events(): void
    {
        Category::create(['name' => 'عسل عام', 'slug' => 'honey']);
        $sidr = Category::create(['name' => 'سدر', 'slug' => 'sidr']);

        $catalog = app(CatalogService::class);
        $categories = $catalog->getNavigationCategories();

        $this->assertCount(1, $categories);
        $this->assertSame('sidr', $categories->first()->slug);
        $this->assertTrue(Cache::has(CatalogService::NAV_CACHE_KEY));

        $talh = Category::create(['name' => 'طلح', 'slug' => 'talh']);
        $this->assertFalse(Cache::has(CatalogService::NAV_CACHE_KEY));

        $categoriesAfter = $catalog->getNavigationCategories();
        $this->assertCount(2, $categoriesAfter);

        Cache::put('ai_product_context', 'cached', 60);
        $product = Product::create([
            'name' => 'عسل طلح',
            'slug' => 'talh-honey',
            'description' => 'وصف',
            'price' => 180,
            'stock' => 3,
            'is_active' => true,
            'category_id' => $talh->id,
        ]);
        $this->assertFalse(Cache::has(CatalogService::NAV_CACHE_KEY));
        $this->assertFalse(Cache::has('ai_product_context'));

        $product->delete();
        $this->assertFalse(Cache::has(CatalogService::NAV_CACHE_KEY));

        $sidr->delete();
        $this->assertFalse(Cache::has(CatalogService::NAV_CACHE_KEY));
    }

    public function test_filament_manage_store_settings_and_orders_pages_render_and_save(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);

        Order::create([
            'customer_name' => 'أحمد',
            'customer_phone' => '0550001111',
            'total_amount' => 150,
            'status' => 'confirmed',
            'payment_status' => 'pending',
            'payment_method' => 'whatsapp',
        ]);

        $this->get('/admin/manage-store-settings')->assertOk();
        $this->get('/admin/orders')->assertOk();
        $order = Order::firstOrFail();
        $this->get("/admin/orders/{$order->id}/edit")->assertOk();

        Livewire::test(ManageStoreSettings::class)
            ->fillForm([
                'announcement_active' => true,
                'announcement_text' => 'عرض خاص',
                'new_products_active' => true,
                'new_products_count' => 8,
                'store_whatsapp' => '0559998888',
                'store_phone' => '0559998888',
                'store_email' => 'care@riwaa.sa',
                'store_tiktok_url' => 'https://tiktok.com/@riwaa_honey',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $service = app(StoreSettingsService::class);
        $this->assertSame('966559998888', $service->whatsappNumber());
        $this->assertSame('0559998888', $service->phone());
        $this->assertSame('care@riwaa.sa', $service->email());
        $this->assertSame('https://tiktok.com/@riwaa_honey', $service->tiktokUrl());
    }

    public function test_catalog_service_returns_home_showcase_and_related_products(): void
    {
        $category = Category::create(['name' => 'سدر', 'slug' => 'sidr']);
        $first = Product::create([
            'name' => 'عسل سدر 1',
            'slug' => 'sidr-1',
            'description' => 'وصف',
            'price' => 200,
            'stock' => 4,
            'is_active' => true,
            'category_id' => $category->id,
        ]);
        $second = Product::create([
            'name' => 'عسل سدر 2',
            'slug' => 'sidr-2',
            'description' => 'وصف',
            'price' => 220,
            'stock' => 2,
            'is_active' => true,
            'category_id' => $category->id,
        ]);
        Product::create([
            'name' => 'عسل منتهي',
            'slug' => 'sidr-out',
            'description' => 'وصف',
            'price' => 190,
            'stock' => 0,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        Setting::create(['key' => 'new_products_active', 'value' => '1', 'type' => 'boolean']);
        Setting::create(['key' => 'new_products_count', 'value' => '1', 'type' => 'integer']);

        $catalog = app(CatalogService::class);
        $showcase = $catalog->getHomeShowcaseData();

        $this->assertCount(1, $showcase['categoriesWithProducts']);
        $this->assertCount(2, $showcase['categoriesWithProducts']->first()->products);
        $this->assertTrue($showcase['newProductsActive']);
        $this->assertCount(1, $showcase['newProducts']);

        $related = $catalog->getRelatedProducts($first);
        $this->assertCount(1, $related);
        $this->assertSame($second->id, $related->first()->id);
    }
}
