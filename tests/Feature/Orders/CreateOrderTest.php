<?php

namespace Tests\Feature\Orders;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_order(): void
    {
        $user = User::factory()->create();

        $token = auth('api')->login($user);

        $response = $this
            ->withToken($token)
            ->postJson('/api/orders', [

                'items' => [

                    [
                        'product_name' => 'iPhone 16',

                        'quantity' => 2,

                        'unit_price' => 500,
                    ],

                    [
                        'product_name' => 'AirPods',

                        'quantity' => 1,

                        'unit_price' => 200,
                    ],
                ],
            ]);

        $response
            ->assertCreated()
            ->assertJson([
                'success' => true,
                'message' => 'Order created successfully.',
            ]);

        $this->assertDatabaseHas('orders', [
            'status' => 'pending',
            'user_id' => $user->id,
            'total' => 1200,
        ]);

        $this->assertDatabaseCount('order_items', 2);
    }

    public function test_create_order_validation(): void
    {
        $user = User::factory()->create();

        $token = auth('api')->login($user);

        $response = $this
            ->withToken($token)
            ->postJson('/api/orders', []);

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors([
            'items',
        ]);
    }
}
