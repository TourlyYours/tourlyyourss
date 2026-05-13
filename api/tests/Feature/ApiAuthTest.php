<?php

namespace Tests\Feature;

use App\Models\AgencyProfile;
use App\Models\TravelerProfile;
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

    public function test_user_can_register_and_receive_jwt(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'first_name' => 'API',
            'last_name' => 'User',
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
                'expires_in',
                'user' => ['id', 'name', 'first_name', 'last_name', 'email', 'role'],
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

        $login->assertOk()->assertJsonStructure(['token', 'expires_in', 'user' => ['id', 'email']]);

        $token = $login->json('token');

        $me = $this->withHeader('Authorization', 'Bearer '.$token)->getJson('/api/v1/auth/me');

        $me
            ->assertOk()
            ->assertJsonPath('user.email', $user->email);
    }

    public function test_user_can_logout_and_invalidate_current_token(): void
    {
        $user = User::factory()->create([
            'account_status' => 'active',
            'role' => UserRole::Traveler,
        ]);

        $login = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'password',
            'device_name' => 'test-device',
        ]);

        $token = $login->json('token');

        $logout = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/auth/logout');

        $logout->assertOk()->assertJsonPath('message', 'Logged out successfully.');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/auth/me')
            ->assertUnauthorized();
    }

    public function test_user_can_refresh_token(): void
    {
        $user = User::factory()->create([
            'email' => 'refresh-user@example.com',
            'password' => 'password123',
            'role' => UserRole::Traveler,
            'account_status' => 'active',
        ]);

        $login = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $refresh = $this->withHeader('Authorization', 'Bearer '.$login->json('token'))
            ->postJson('/api/v1/auth/refresh');

        $refresh
            ->assertOk()
            ->assertJsonStructure(['message', 'token', 'token_type', 'expires_in']);
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => UserRole::Admin,
            'account_status' => 'active',
        ]);

        $login = $this->postJson('/api/v1/auth/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $this->withHeader('Authorization', 'Bearer '.$login->json('token'))
            ->getJson('/api/v1/admin/dashboard')
            ->assertOk()
            ->assertJsonStructure(['stats', 'user_growth', 'destination_submissions', 'recent_activity']);
    }

    public function test_traveler_can_access_traveler_dashboard(): void
    {
        $traveler = User::factory()->create([
            'role' => UserRole::Traveler,
            'account_status' => 'active',
            'profile_completed' => true,
        ]);

        TravelerProfile::create([
            'user_id' => $traveler->id,
            'questionnaire_answers' => [],
        ]);

        $login = $this->postJson('/api/v1/auth/login', [
            'email' => $traveler->email,
            'password' => 'password',
        ]);

        $this->withHeader('Authorization', 'Bearer '.$login->json('token'))
            ->getJson('/api/v1/traveler/dashboard')
            ->assertOk()
            ->assertJsonStructure(['user', 'stats', 'recent_itineraries', 'trending_destinations', 'notifications']);
    }

    public function test_agency_can_access_agency_dashboard(): void
    {
        $agencyUser = User::factory()->create([
            'role' => UserRole::TravelAgency,
            'account_status' => 'active',
        ]);

        AgencyProfile::create([
            'user_id' => $agencyUser->id,
            'agency_name' => 'Tourly Agency',
            'slug' => 'tourly-agency-'.$agencyUser->id,
            'verification_status' => 'approved',
        ]);

        $login = $this->postJson('/api/v1/auth/login', [
            'email' => $agencyUser->email,
            'password' => 'password',
        ]);

        $this->withHeader('Authorization', 'Bearer '.$login->json('token'))
            ->getJson('/api/v1/agency/dashboard')
            ->assertOk()
            ->assertJsonStructure(['state', 'agency_profile', 'stats', 'monthly_referrals']);
    }
}
