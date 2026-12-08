<?php

namespace App\Http\Controllers;

use App\Services\CatalogService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly CatalogService $catalog
    ) {}

    public function __invoke(Request $request): View
    {
        if ($request->filled('search') || $request->filled('category') || $request->has('search')) {
            $search = $request->query('search');
            $category = $request->query('category');

            return view('home', [
                'products' => $this->catalog->filterProducts(
                    is_string($search) ? $search : null,
                    is_string($category) ? $category : null
                ),
                'isFiltered' => true,
            ]);
        }

        return view('home', array_merge(
            ['isFiltered' => false],
            $this->catalog->getHomeShowcaseData()
        ));
    }
}
