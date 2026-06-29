<?php

namespace Tests\Feature\Orders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GetOrdersTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_get_orders(): void
    {
        $user = User::factory()->create();

        $token = auth('api')->login($user);

        Order::factory()->count(3)->create([
            'user_id' => $user->id,
        ]);

        $response = $this
            ->withToken($token)
            ->getJson('/api/orders');

        $response
            ->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Order retrieved successfully.',
            ])
            ->assertJsonStructure([
                'success',
                'message',
                'data',
                'meta' => [
                    'current_page',
                    'last_page',
                    'per_page',
                    'total',
                ],
                'links' => [
                    'first',
                    'last',
                    'prev',
                    'next',
                ],
            ]);

        $this->assertCount(3, $response->json('data'));
    }

    public function test_orders_can_be_filtered_by_status(): void
    {
        $user = User::factory()->create();

        $token = auth('api')->login($user);

        Order::factory()->create([
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        Order::factory()->create([
            'user_id' => $user->id,
            'status' => 'confirmed',
        ]);

        $response = $this
            ->withToken($token)
            ->getJson('/api/orders?status=confirmed');

        $response
            ->assertOk()
            ->assertJson([
                'success' => true,
            ]);

        $orders = $response->json('data');

        $this->assertCount(1, $orders);

        $this->assertEquals(
            'confirmed',
            $orders[0]['status']
        );
    }
}
