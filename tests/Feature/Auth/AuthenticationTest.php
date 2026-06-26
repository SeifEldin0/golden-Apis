<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->postJson('/api/Auth/login', [
            'username' => $user->email,
            'password' => 'password',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('isSuccess', true)
            ->assertJsonStructure([
                'data' => [
                    'token',
                    'tokenType',
                    'user',
                ],
            ]);
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/Auth/login', [
            'username' => $user->email,
            'password' => 'wrong-password',
        ])->assertUnprocessable();
    }

    public function test_users_can_logout(): void
    {
        /** @var User $user */
        $user = User::factory()->create();

        $token = $user->createToken('auth_token');

        $response = $this->withToken($token->plainTextToken)->postJson('/api/Auth/logout');

        $response
            ->assertOk()
            ->assertJsonPath('isSuccess', true);

        $this->assertDatabaseMissing('personal_access_tokens', [
            'id' => $token->accessToken->id,
        ]);
    }
}
