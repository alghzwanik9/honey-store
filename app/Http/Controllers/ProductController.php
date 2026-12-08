<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CatalogService;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly CatalogService $catalog
    ) {}

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load('category');

        return view('products.show', [
            'product' => $product,
            'relatedProducts' => $this->catalog->getRelatedProducts($product),
        ]);
    }
}
