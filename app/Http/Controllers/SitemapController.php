<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $products = Product::query()
            ->where('is_active', true)
            ->select(['id', 'slug', 'created_at', 'updated_at'])
            ->get();

        $content = '<?xml version="1.0" encoding="UTF-8"?>'."\n".view('sitemap', [
            'products' => $products,
        ])->render();

        return response($content, 200, ['Content-Type' => 'text/xml']);
    }
}
