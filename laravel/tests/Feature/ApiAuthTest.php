<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_ping_returns_expected_json_payload(): void
    {
        $this->getJson('/api/ping')
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('version', 'v1');
    }

    public function test_unknown_api_route_returns_json_not_html(): void
    {
        $this->get('/api/this-route-does-not-exist')
            ->assertNotFound()
            ->assertJsonStructure(['message']);
    }

    public function test_user_can_register_and_receive_token(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'API User',
            'email' => 'api-user@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'device_name' => 'iphone-15',
            'role' => UserRole::Traveler->value,
        ]);

        $response
            ->assertCreated()
            ->assertJsonStructure([
                'message',
                'token',
                'token_type',
                'user' => ['id', 'name', 'email', 'role'],
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'api-user@example.com',
            'role' => UserRole::Traveler->value,
        ]);
    }

    public function test_user_can_login_and_access_me_endpoint(): void
    {
        $user = User::factory()->create([
            'email' => 'login-user@example.com',
            'password' => 'password123',
            'role' => UserRole::Traveler,
            'account_status' => 'active',
        ]);

        $login = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'password123',
            'device_name' => 'pixel-9',
        ]);

        $login->assertOk()->assertJsonStructure(['token', 'user' => ['id', 'email']]);

        $token = $login->json('token');

        $me = $this->withHeader('Authorization', 'Bearer '.$token)->getJson('/api/v1/auth/me');

        $me
            ->assertOk()
            ->assertJsonPath('user.email', $user->email);
    }

    public function test_user_can_logout_current_token(): void
    {
        $user = User::factory()->create([
            'role' => UserRole::Traveler,
        ]);

        $token = $user->createToken('test-device')->plainTextToken;

        $logout = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/auth/logout');

        $logout->assertOk()->assertJsonPath('message', 'Logged out successfully.');

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}
