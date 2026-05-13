<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TravelerQuestionnaireTest extends TestCase
{
    use RefreshDatabase;

    public function test_traveler_can_update_questionnaire(): void
    {
        $traveler = User::factory()->create([
            'role' => UserRole::Traveler,
            'profile_completed' => false,
        ]);

        $response = $this->actingAs($traveler)->put(route('traveler.questionnaire.update'), [
            'travel_style' => 'balanced_mix',
            'interests' => ['culture_heritage', 'food_dining'],
        ]);

        $response->assertRedirect(route('traveler.dashboard'));

        $this->assertDatabaseHas('traveler_profiles', [
            'user_id' => $traveler->id,
            'personality_type' => 'Cultural Explorer',
            'travel_pace' => 'balanced',
        ]);

        $this->assertDatabaseHas('users', [
            'id' => $traveler->id,
            'profile_completed' => 1,
        ]);
    }
}
