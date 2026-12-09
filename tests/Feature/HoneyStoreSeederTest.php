<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Database\Seeders\HoneyStoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HoneyStoreSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_honey_store_seeder_is_idempotent_and_seeds_exact_catalog(): void
    {
        $this->seed(HoneyStoreSeeder::class);
        $this->seed(HoneyStoreSeeder::class);

        $expectedCategorySlugs = [
            'aasl-alsdr',
            'aasl-alsmr',
            'aasl-altlh',
            'aasl-almgr',
            'aasl-alslam',
            'aasl-aldhyan',
            'aasl-alzhor',
            'hbob-allkah',
            'ghthaaa-mlkat-alnhl',
            'beeswax',
            'offers',
        ];

        $this->assertSame(11, Category::count());
        foreach ($expectedCategorySlugs as $slug) {
            $this->assertDatabaseHas('categories', ['slug' => $slug]);
        }

        $this->assertDatabaseHas('categories', ['slug' => 'aasl-alsdr', 'image' => '/images/products/sidr-salam.jpeg']);
        $this->assertDatabaseHas('categories', ['slug' => 'aasl-altlh', 'image' => '/images/products/talh-samra.jpeg']);
        $this->assertDatabaseHas('categories', ['slug' => 'aasl-almgr', 'image' => '/images/products/majra.jpeg']);
        $this->assertDatabaseHas('categories', ['slug' => 'aasl-aldhyan', 'image' => '/images/products/dahyana.jpeg']);
        $this->assertDatabaseHas('categories', ['slug' => 'aasl-alzhor', 'image' => '/images/products/moringa.jpeg']);

        $offersCategory = Category::where('slug', 'offers')->firstOrFail();
        $this->assertSame(20, Product::where('category_id', $offersCategory->id)->count());
        $this->assertSame(25, Product::where('category_id', '!=', $offersCategory->id)->count());
        $this->assertSame(45, Product::count());

        $this->assertDatabaseHas('products', ['slug' => 'sidr-1kg', 'price' => 350.00]);
        $this->assertDatabaseHas('products', ['slug' => 'samra-250g', 'price' => 62.50]);
        $this->assertDatabaseHas('products', ['slug' => 'majra-1kg', 'price' => 800.00]);
        $this->assertDatabaseHas('products', ['slug' => 'bee-pollen-250g', 'price' => 50.00]);
        $this->assertDatabaseHas('products', ['slug' => 'bundle-1kg-sidr-talh-gift', 'price' => 600.00]);
        $this->assertDatabaseHas('products', ['slug' => 'bundle-triple-1kg-sidr-talh-samra', 'price' => 750.00]);
    }

    public function test_honey_knowledge_config_uses_riwaa_brand_and_includes_bundles(): void
    {
        $knowledge = implode("\n", [
            config('honey_knowledge.general_info'),
            config('honey_knowledge.catalog_pricing'),
            config('honey_knowledge.policies'),
        ]);

        $this->assertStringContainsString('متجر رِواء', $knowledge);
        $this->assertStringContainsString('باقة كيلو سدر + كيلو طلح + كيلو سمرة', $knowledge);
        $this->assertStringNotContainsString('وادي الجرفة', $knowledge);
    }
}
