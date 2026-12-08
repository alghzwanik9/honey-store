<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\WhatsAppOrderFormatter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cart,
        private readonly OrderService $orders,
        private readonly WhatsAppOrderFormatter $whatsApp
    ) {}

    public function index(): View|RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'السلة فارغة!');
        }

        return view('checkout.index', [
            'cart' => $this->cart->all(),
            'total' => $this->cart->total(),
        ]);
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'السلة فارغة!');
        }

        $order = $this->orders->createWhatsAppOrder(
            $request->validated(),
            $request->user()
        );

        return redirect()->to(
            URL::signedRoute('checkout.success', ['order' => $order->id])
        );
    }

    public function success(Order $order): View
    {
        $order->load('items.product');

        return view('checkout.success', [
            'order' => $order,
            'whatsappUrl' => $this->whatsApp->buildWhatsAppUrl($order),
            'whatsappSummary' => $this->whatsApp->buildPlainTextSummary($order),
        ]);
    }
}
