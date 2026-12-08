<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertViewIs('home');
        $response->assertViewHas('isFiltered', false);
    }

    public function test_empty_search_query_shows_all_active_in_stock_products_filtered_view(): void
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

        $response = $this->get('/?search=');

        $response->assertOk();
        $response->assertViewIs('home');
        $response->assertViewHas('isFiltered', true);
        $response->assertSee('عسل سدر ملكي');
    }

    public function test_product_show_returns_ok_for_active_and_not_found_for_inactive(): void
    {
        $category = Category::create(['name' => 'سدر', 'slug' => 'sidr']);
        $active = Product::create([
            'name' => 'عسل سدر نشط',
            'slug' => 'active-sidr',
            'description' => 'وصف',
            'price' => 200,
            'stock' => 4,
            'is_active' => true,
            'category_id' => $category->id,
        ]);
        $inactive = Product::create([
            'name' => 'عسل مخفي',
            'slug' => 'hidden-sidr',
            'description' => 'وصف',
            'price' => 200,
            'stock' => 4,
            'is_active' => false,
            'category_id' => $category->id,
        ]);

        $this->get(route('products.show', $active))
            ->assertOk()
            ->assertViewIs('products.show')
            ->assertViewHas('relatedProducts');

        $this->get(route('products.show', $inactive))
            ->assertNotFound();
    }

    public function test_sitemap_renders_valid_xml_with_only_active_products(): void
    {
        $category = Category::create(['name' => 'سدر', 'slug' => 'sidr']);
        Product::create([
            'name' => 'عسل سدر متاح',
            'slug' => 'visible-sidr',
            'description' => 'وصف',
            'price' => 200,
            'stock' => 4,
            'is_active' => true,
            'category_id' => $category->id,
        ]);
        Product::create([
            'name' => 'عسل غير متاح',
            'slug' => 'hidden-product',
            'description' => 'وصف',
            'price' => 200,
            'stock' => 4,
            'is_active' => false,
            'category_id' => $category->id,
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/xml; charset=UTF-8');
        $response->assertSee('<?xml version="1.0" encoding="UTF-8"?>', false);
        $response->assertSee(route('products.show', 'visible-sidr'), false);
        $response->assertDontSee('hidden-product', false);
    }
}
