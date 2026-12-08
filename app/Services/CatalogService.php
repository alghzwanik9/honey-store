<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class CatalogService
{
    public const NAV_CACHE_KEY = 'catalog.nav_categories';

    public function __construct(
        private readonly StoreSettingsService $settings
    ) {}

    public function clearCache(): void
    {
        Cache::forget(self::NAV_CACHE_KEY);
        Cache::forget('ai_product_context');
    }

    public function getNavigationCategories(): Collection
    {
        return Cache::remember(self::NAV_CACHE_KEY, 3600, function (): Collection {
            if (! Schema::hasTable('categories')) {
                return collect();
            }

            return Category::query()
                ->where('slug', '!=', 'honey')
                ->orderBy('name')
                ->get();
        });
    }

    public function getHomeShowcaseData(): array
    {
        $categoriesWithProducts = Category::query()
            ->where('slug', '!=', 'honey')
            ->with(['products' => function ($query) {
                $query->where('is_active', true)
                    ->where('stock', '>', 0)
                    ->with('category');
            }])
            ->get()
            ->filter(fn (Category $category) => $category->products->isNotEmpty());

        $newProductsActive = $this->settings->newProductsActive();
        $newProducts = collect();

        if ($newProductsActive) {
            $newProducts = Product::query()
                ->with('category')
                ->where('is_active', true)
                ->where('stock', '>', 0)
                ->latest()
                ->take($this->settings->newProductsCount())
                ->get();
        }

        return [
            'categoriesWithProducts' => $categoriesWithProducts,
            'newProductsActive' => $newProductsActive,
            'newProducts' => $newProducts,
        ];
    }

    public function filterProducts(?string $search, ?string $categorySlug, int $perPage = 12): LengthAwarePaginator
    {
        $query = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->where('stock', '>', 0);

        if ($search !== null && trim($search) !== '') {
            $rawTerms = preg_split('/\s+/', trim($search), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $terms = array_filter(array_map(fn (string $term) => preg_replace('/^ال/u', '', $term), $rawTerms));

            foreach ($terms as $term) {
                $query->where(function ($subQuery) use ($term) {
                    $subQuery->where('name', 'like', "%{$term}%")
                        ->orWhere('description', 'like', "%{$term}%")
                        ->orWhereHas('category', fn ($catQuery) => $catQuery->where('name', 'like', "%{$term}%"));
                });
            }
        }

        if ($categorySlug !== null && trim($categorySlug) !== '') {
            $query->whereHas('category', fn ($catQuery) => $catQuery->where('slug', $categorySlug));
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function getRelatedProducts(Product $product, int $limit = 4): Collection
    {
        return Product::query()
            ->with('category')
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->where('id', '!=', $product->id)
            ->when($product->category_id, fn ($q) => $q->where('category_id', $product->category_id))
            ->latest()
            ->take($limit)
            ->get();
    }
}
