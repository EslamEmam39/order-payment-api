<?php

namespace Tests\Feature\Orders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UpdateOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_update_order(): void
    {
        $user = User::factory()->create();

        $token = auth('api')->login($user);

        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);

        $response = $this
            ->withToken($token)
            ->putJson("/api/orders/{$order->id}", [

                'status' => 'confirmed',

                'items' => [
                    [
                        'product_name' => 'MacBook Pro',
                        'quantity' => 2,
                        'unit_price' => 1500,
                    ],
                ],
            ]);

        $response
            ->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Order updated successfully.',
            ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'confirmed',
            'total' => 3000,
        ]);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_name' => 'MacBook Pro',
        ]);
    }
}
