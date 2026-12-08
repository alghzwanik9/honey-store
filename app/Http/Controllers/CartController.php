<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\RemoveFromCartRequest;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cart
    ) {}

    public function index(): View
    {
        return view('cart', [
            'cart' => $this->cart->all(),
            'total' => $this->cart->total(),
        ]);
    }

    public function add(AddToCartRequest $request, Product $product): RedirectResponse
    {
        $this->cart->add($product, (int) $request->validated('quantity'));

        return redirect()->back()->with('success', 'تم إضافة المنتج للسلة بنجاح!');
    }

    public function remove(RemoveFromCartRequest $request): RedirectResponse
    {
        $removed = $this->cart->remove((int) $request->validated('id'));

        return $removed
            ? redirect()->back()->with('success', 'تم حذف المنتج من السلة!')
            : redirect()->back();
    }
}
