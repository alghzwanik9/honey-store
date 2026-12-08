<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentFeatureFlagTest extends TestCase
{
    use RefreshDatabase;

    public function test_online_payment_routes_are_disabled_by_default(): void
    {
        $order = Order::create([
            'customer_name' => 'Test Customer',
            'customer_phone' => '0500000000',
            'total_amount' => 150,
            'status' => 'pending',
            'payment_method' => 'whatsapp',
            'payment_status' => 'pending',
        ]);

        $this->assertFalse(config('store.online_payments_enabled'));
        $this->get('/tabby/' . $order->id . '/success')->assertNotFound();
        $this->get('/tamara/' . $order->id . '/success')->assertNotFound();
        $this->get('/checkout/callback?id=123&status=paid')->assertNotFound();
        $this->post('/checkout/webhook', ['id' => '123', 'status' => 'paid'])->assertNotFound();
    }
}
