<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_profile(): void
    {
        $user = User::factory()->create();

        $token = auth('api')->login($user);

        $response = $this->withHeader(
            'Authorization',
            "Bearer {$token}"
        )->getJson('/api/auth/me');

        $response
            ->assertOk()
            ->assertJson([
                'success' => true,
            ]);
    }
}
