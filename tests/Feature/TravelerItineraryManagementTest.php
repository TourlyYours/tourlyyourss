<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Destination;
use App\Models\Itinerary;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TravelerItineraryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_traveler_can_update_own_itinerary(): void
    {
        $traveler = User::factory()->create([
            'role' => UserRole::Traveler,
        ]);

        $itinerary = Itinerary::create([
            'user_id' => $traveler->id,
            'title' => 'Original Plan',
            'destination_scope' => 'Laguna',
            'total_days' => 2,
            'budget_min' => 2000,
            'budget_max' => 6000,
            'travel_pace' => 'balanced',
            'ai_context' => ['preferences' => 'old'],
            'visibility' => 'private',
            'source_type' => 'ai_generated',
            'moderation_status' => 'draft',
        ]);

        Destination::create([
            'name' => 'Batangas Baywalk',
            'slug' => 'batangas-baywalk',
            'category' => 'Leisure',
            'region' => 'CALABARZON',
            'province' => 'Batangas',
            'city' => 'Batangas City',
            'short_description' => 'A sample destination for scope normalization.',
            'moderation_status' => 'approved',
            'source_type' => 'curated',
        ]);

        $response = $this->actingAs($traveler)->put(route('traveler.itineraries.update', $itinerary), [
            'title' => 'Updated Plan',
            'destination_scope' => 'batnas',
            'trip_start_date' => null,
            'trip_end_date' => null,
            'budget_min' => 3000,
            'budget_max' => 7000,
            'travel_pace' => 'relaxed',
            'preferences' => 'new preferences',
        ]);

        $response->assertRedirect(route('traveler.itineraries.show', $itinerary));

        $this->assertDatabaseHas('itineraries', [
            'id' => $itinerary->id,
            'title' => 'Updated Plan',
            'destination_scope' => 'Batangas',
            'budget_min' => 3000,
            'budget_max' => 7000,
            'travel_pace' => 'relaxed',
        ]);
    }

    public function test_traveler_can_delete_own_itinerary(): void
    {
        $traveler = User::factory()->create([
            'role' => UserRole::Traveler,
        ]);

        $itinerary = Itinerary::create([
            'user_id' => $traveler->id,
            'title' => 'Delete Me',
            'destination_scope' => 'Laguna',
            'total_days' => 2,
            'visibility' => 'private',
            'source_type' => 'ai_generated',
            'moderation_status' => 'draft',
        ]);

        $response = $this->actingAs($traveler)->delete(route('traveler.itineraries.destroy', $itinerary));

        $response->assertRedirect(route('traveler.itineraries.index'));
        $this->assertDatabaseMissing('itineraries', ['id' => $itinerary->id]);
    }

    public function test_traveler_cannot_modify_other_users_itinerary(): void
    {
        $owner = User::factory()->create(['role' => UserRole::Traveler]);
        $otherTraveler = User::factory()->create(['role' => UserRole::Traveler]);

        $itinerary = Itinerary::create([
            'user_id' => $owner->id,
            'title' => 'Owner Plan',
            'destination_scope' => 'Quezon',
            'total_days' => 2,
            'visibility' => 'private',
            'source_type' => 'ai_generated',
            'moderation_status' => 'draft',
        ]);

        $updateResponse = $this->actingAs($otherTraveler)->put(route('traveler.itineraries.update', $itinerary), [
            'title' => 'Hacked',
            'destination_scope' => 'Quezon',
            'trip_start_date' => null,
            'trip_end_date' => null,
            'budget_min' => 1000,
            'budget_max' => 2000,
            'travel_pace' => 'fast',
            'preferences' => null,
        ]);

        $deleteResponse = $this->actingAs($otherTraveler)->delete(route('traveler.itineraries.destroy', $itinerary));

        $updateResponse->assertStatus(302);
        $deleteResponse->assertNotFound();
        $this->assertDatabaseHas('itineraries', [
            'id' => $itinerary->id,
            'title' => 'Owner Plan',
        ]);
    }
}
