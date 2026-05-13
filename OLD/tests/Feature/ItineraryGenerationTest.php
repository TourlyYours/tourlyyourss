<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Destination;
use App\Models\TravelerProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItineraryGenerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_traveler_can_generate_itinerary(): void
    {
        $traveler = User::factory()->create([
            'role' => UserRole::Traveler,
            'profile_completed' => true,
        ]);

        TravelerProfile::create([
            'user_id' => $traveler->id,
            'personality_type' => 'Balanced Explorer',
            'travel_pace' => 'balanced',
            'budget_preference' => 'mid-range',
            'trip_intensity' => 'moderate',
            'activity_preferences' => ['food_dining', 'culture_heritage'],
            'travel_styles' => ['balanced_mix'],
            'questionnaire_answers' => [
                'travel_style' => 'balanced_mix',
                'interests' => ['food_dining', 'culture_heritage'],
            ],
        ]);

        Destination::create([
            'name' => 'Lucban Food Walk',
            'slug' => 'lucban-food-walk',
            'category' => 'Food',
            'region' => 'CALABARZON',
            'province' => 'Quezon',
            'city' => 'Lucban',
            'short_description' => 'Food and heritage route.',
            'moderation_status' => 'approved',
            'source_type' => 'curated',
        ]);

        $response = $this->actingAs($traveler)->post(route('traveler.itineraries.store'), [
            'title' => 'Weekend Food Trip',
            'destination_scope' => 'CALABARZON',
            'total_days' => 2,
            'budget_min' => 3000,
            'budget_max' => 6000,
            'preferences' => 'Focus on local food and heritage.',
        ]);

        $itinerary = $traveler->itineraries()->first();

        $response->assertRedirect(route('traveler.itineraries.show', $itinerary));
        $this->assertNotNull($itinerary);
        $this->assertDatabaseCount('itinerary_days', 2);
        $this->assertDatabaseHas('itineraries', [
            'user_id' => $traveler->id,
            'title' => 'Weekend Food Trip',
            'source_type' => 'ai_generated',
        ]);
    }

    public function test_destination_scope_typo_is_normalized_to_known_location(): void
    {
        $traveler = User::factory()->create([
            'role' => UserRole::Traveler,
            'profile_completed' => true,
        ]);

        TravelerProfile::create([
            'user_id' => $traveler->id,
            'personality_type' => 'Balanced Explorer',
            'travel_pace' => 'balanced',
            'budget_preference' => 'mid-range',
            'trip_intensity' => 'moderate',
            'activity_preferences' => ['nature'],
            'travel_styles' => ['balanced_mix'],
            'questionnaire_answers' => [
                'travel_style' => 'balanced_mix',
                'interests' => ['nature'],
            ],
        ]);

        Destination::create([
            'name' => 'Taal Heritage Walk',
            'slug' => 'taal-heritage-walk',
            'category' => 'Culture',
            'region' => 'CALABARZON',
            'province' => 'Batangas',
            'city' => 'Taal',
            'short_description' => 'Heritage district route.',
            'moderation_status' => 'approved',
            'source_type' => 'curated',
        ]);

        $response = $this->actingAs($traveler)->post(route('traveler.itineraries.store'), [
            'title' => 'Typo Scope Trip',
            'destination_scope' => 'batnas',
            'total_days' => 2,
            'budget_min' => 2500,
            'budget_max' => 5000,
        ]);

        $itinerary = $traveler->itineraries()->latest()->first();

        $response->assertRedirect(route('traveler.itineraries.show', $itinerary));
        $this->assertNotNull($itinerary);
        $this->assertSame('Batangas', $itinerary->destination_scope);
    }
}
