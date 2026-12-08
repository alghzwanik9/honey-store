<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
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
        $this->get('/tabby/'.$order->id.'/success')->assertNotFound();
        $this->get('/tamara/'.$order->id.'/success')->assertNotFound();
        $this->get('/checkout/callback?id=123&status=paid')->assertNotFound();
        $this->post('/checkout/webhook', ['id' => '123', 'status' => 'paid'])->assertNotFound();
    }

    public function test_authenticated_online_payment_routes_return_404_when_disabled(): void
    {
        $user = User::factory()->create();
        $order = Order::create([
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'customer_phone' => '0500000000',
            'total_amount' => 150,
            'status' => 'pending',
            'payment_method' => 'whatsapp',
            'payment_status' => 'pending',
        ]);

        $this->assertFalse(config('store.online_payments_enabled'));

        $this->actingAs($user)
            ->get('/checkout/'.$order->id.'/payment')
            ->assertNotFound();

        $this->actingAs($user)
            ->get('/checkout/'.$order->id.'/bnpl')
            ->assertNotFound();

        $this->actingAs($user)
            ->post('/checkout/'.$order->id.'/tamara-init')
            ->assertNotFound();

        $this->actingAs($user)
            ->post('/checkout/'.$order->id.'/tabby-init')
            ->assertNotFound();
    }
}
