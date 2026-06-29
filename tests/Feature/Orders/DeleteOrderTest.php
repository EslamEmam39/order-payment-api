<?php

namespace Tests\Feature\Orders;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeleteOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_delete_order_without_payments(): void
    {
        $user = User::factory()->create();

        $token = auth('api')->login($user);

        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatus::Pending,
        ]);

        $response = $this
            ->withToken($token)
            ->deleteJson("/api/orders/{$order->id}");

        $response
            ->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Order deleted successfully.',
            ]);

        $this->assertDatabaseMissing('orders', [
            'id' => $order->id,
        ]);
    }

    public function test_order_cannot_be_deleted_if_it_has_payments(): void
    {
        $user = User::factory()->create();

        $token = auth('api')->login($user);

        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status' => OrderStatus::Confirmed,
        ]);

        Payment::factory()->create([
            'order_id' => $order->id,
            'amount' => $order->total,
        ]);

        $response = $this
            ->withToken($token)
            ->deleteJson("/api/orders/{$order->id}");

        $response
            ->assertStatus(409)
            ->assertJson([
                'success' => false,
                'message' => 'Cannot delete an order with associated payments.',
            ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
        ]);
    }
}
