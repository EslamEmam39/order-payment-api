<?php

namespace Tests\Feature\Payments;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProcessPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_confirmed_order_can_be_paid(): void
    {
        $user = User::factory()->create();

        $token = auth('api')->login($user);

        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatus::Confirmed,
            'total' => 2500,
        ]);

        $response = $this
            ->withToken($token)
            ->postJson('/api/payments', [
                'order_id' => $order->id,
                'payment_method' => 'paypal',
            ]);

        $response
            ->assertCreated()
            ->assertJson([
                'success' => true,
                'message' => 'Payment processed successfully.',
            ]);

        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'payment_method' => 'paypal',
            'status' => 'successful',
        ]);
    }

    public function test_pending_order_cannot_be_paid(): void
    {
        $user = User::factory()->create();

        $token = auth('api')->login($user);

        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatus::Pending,
        ]);

        $response = $this
            ->withToken($token)
            ->postJson('/api/payments', [
                'order_id' => $order->id,
                'payment_method' => 'paypal',
            ]);

        $response
            ->assertConflict()
            ->assertJson([
                'success' => false,
                'message' => 'Payments can only be processed for confirmed orders.',
            ]);
    }
}
