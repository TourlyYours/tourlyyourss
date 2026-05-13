<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\AgencyPackage;
use App\Models\AgencyProfile;
use App\Models\Destination;
use App\Models\Itinerary;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminModerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_approve_destination(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $traveler = User::factory()->create(['role' => UserRole::Traveler]);

        $destination = Destination::create([
            'created_by' => $traveler->id,
            'name' => 'Pending Test Destination',
            'slug' => 'pending-test-destination',
            'category' => 'Nature',
            'region' => 'CALABARZON',
            'province' => 'Laguna',
            'moderation_status' => 'pending',
            'source_type' => 'community_submission',
        ]);

        $response = $this->actingAs($admin)->patch(
            route('admin.moderation.destinations.update-status', $destination),
            ['status' => 'approved']
        );

        $response->assertRedirect();
        $this->assertDatabaseHas('destinations', [
            'id' => $destination->id,
            'moderation_status' => 'approved',
            'approved_by' => $admin->id,
        ]);
    }

    public function test_admin_can_reject_itinerary(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $traveler = User::factory()->create(['role' => UserRole::Traveler]);

        $itinerary = Itinerary::create([
            'user_id' => $traveler->id,
            'title' => 'Pending Itinerary',
            'destination_scope' => 'CALABARZON',
            'total_days' => 2,
            'moderation_status' => 'pending',
            'source_type' => 'ai_generated',
        ]);

        $response = $this->actingAs($admin)->patch(
            route('admin.moderation.itineraries.update-status', $itinerary),
            ['status' => 'rejected']
        );

        $response->assertRedirect();
        $this->assertDatabaseHas('itineraries', [
            'id' => $itinerary->id,
            'moderation_status' => 'rejected',
            'approved_by' => null,
        ]);
    }

    public function test_admin_can_approve_agency_package(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $agencyUser = User::factory()->create(['role' => UserRole::TravelAgency]);

        $agency = AgencyProfile::create([
            'user_id' => $agencyUser->id,
            'agency_name' => 'Pending Agency',
            'slug' => 'pending-agency',
        ]);

        $package = AgencyPackage::create([
            'agency_profile_id' => $agency->id,
            'title' => 'Pending Package',
            'slug' => 'pending-package',
            'visibility_status' => 'published',
            'moderation_status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->patch(
            route('admin.moderation.packages.update-status', $package),
            ['status' => 'approved']
        );

        $response->assertRedirect();
        $this->assertDatabaseHas('agency_packages', [
            'id' => $package->id,
            'moderation_status' => 'approved',
            'visibility_status' => 'published',
        ]);

        $this->assertDatabaseHas('agency_package_histories', [
            'agency_package_id' => $package->id,
            'changed_by' => $admin->id,
            'event_type' => 'moderated_by_admin',
        ]);
    }

    public function test_admin_can_open_review_pages(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $traveler = User::factory()->create(['role' => UserRole::Traveler]);
        $agencyUser = User::factory()->create(['role' => UserRole::TravelAgency]);

        $destination = Destination::create([
            'created_by' => $traveler->id,
            'name' => 'Reviewable Destination',
            'slug' => 'reviewable-destination',
            'category' => 'Culture',
            'region' => 'CALABARZON',
            'province' => 'Quezon',
            'moderation_status' => 'pending',
            'source_type' => 'community_submission',
        ]);

        $itinerary = Itinerary::create([
            'user_id' => $traveler->id,
            'title' => 'Reviewable Itinerary',
            'destination_scope' => 'CALABARZON',
            'total_days' => 2,
            'moderation_status' => 'pending',
            'source_type' => 'ai_generated',
        ]);

        $agency = AgencyProfile::create([
            'user_id' => $agencyUser->id,
            'agency_name' => 'Review Agency',
            'slug' => 'review-agency',
        ]);

        $package = AgencyPackage::create([
            'agency_profile_id' => $agency->id,
            'title' => 'Reviewable Package',
            'slug' => 'reviewable-package',
            'moderation_status' => 'pending',
        ]);

        $this->actingAs($admin)->get(route('admin.moderation.destinations.show', $destination))->assertOk();
        $this->actingAs($admin)->get(route('admin.moderation.itineraries.show', $itinerary))->assertOk();
        $this->actingAs($admin)->get(route('admin.moderation.packages.show', $package))->assertOk();
    }
}
