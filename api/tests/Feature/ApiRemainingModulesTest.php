<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\AgencyPackage;
use App\Models\AgencyPackageHistory;
use App\Models\AgencyProfile;
use App\Models\Destination;
use App\Models\DestinationReview;
use App\Models\Itinerary;
use App\Models\ItineraryDay;
use App\Models\ItineraryStop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class ApiRemainingModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_traveler_can_browse_destinations_submit_reviews_and_manage_community_itineraries(): void
    {
        $traveler = User::factory()->create([
            'role' => UserRole::Traveler,
            'account_status' => 'active',
            'profile_completed' => true,
            'password' => 'password123',
        ]);

        $destination = Destination::create([
            'name' => 'Nasugbu Shores',
            'slug' => 'nasugbu-shores',
            'category' => 'Beach',
            'region' => 'CALABARZON',
            'province' => 'Batangas',
            'city' => 'Nasugbu',
            'short_description' => 'A beach destination.',
            'description' => 'Popular for beach escapes.',
            'moderation_status' => 'approved',
            'approved_at' => now(),
        ]);

        $secondDestination = Destination::create([
            'name' => 'Pililla Wind View Deck',
            'slug' => 'pililla-wind-view-deck',
            'category' => 'Nature',
            'region' => 'CALABARZON',
            'province' => 'Rizal',
            'city' => 'Pililla',
            'short_description' => 'A ridge destination with wind farm views.',
            'description' => 'Popular for scenic overlooks and sunset photos.',
            'moderation_status' => 'approved',
            'approved_at' => now(),
        ]);

        $communityAuthor = User::factory()->create([
            'role' => UserRole::Traveler,
            'account_status' => 'active',
            'profile_completed' => true,
        ]);

        $itinerary = Itinerary::create([
            'user_id' => $communityAuthor->id,
            'title' => 'Public Beach Route',
            'summary' => 'A community itinerary.',
            'destination_scope' => 'Batangas',
            'total_days' => 2,
            'budget_min' => 2500,
            'budget_max' => 5000,
            'travel_pace' => 'balanced',
            'visibility' => 'public',
            'source_type' => 'community_submission',
            'moderation_status' => 'approved',
        ]);

        $day = ItineraryDay::create([
            'itinerary_id' => $itinerary->id,
            'day_number' => 1,
            'title' => 'Beach day',
        ]);

        ItineraryStop::create([
            'itinerary_day_id' => $day->id,
            'destination_id' => $destination->id,
            'stop_order' => 1,
            'title' => 'Sunrise visit',
            'stop_type' => 'destination',
        ]);

        $headers = $this->authHeaders($traveler, 'password123');

        $this->withHeaders($headers)
            ->getJson('/api/v1/traveler/destinations?province=Batangas&category=beach')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('filters.province', 'Batangas');

        $this->withHeaders($headers)
            ->getJson("/api/v1/traveler/destinations/{$destination->id}")
            ->assertOk()
            ->assertJsonPath('destination.name', 'Nasugbu Shores')
            ->assertJsonPath('review_summary.review_count', 0);

        $this->withHeaders($headers)
            ->postJson("/api/v1/traveler/destinations/{$destination->id}/reviews", [
                'rating' => 5,
                'review' => 'Excellent stop for a weekend trip.',
            ])
            ->assertOk()
            ->assertJsonPath('review.rating', 5);

        $secondReview = $this->withHeaders($headers)
            ->postJson("/api/v1/traveler/destinations/{$secondDestination->id}/reviews", [
                'rating' => 3,
                'review' => 'Good view, but better during sunset.',
            ]);

        $secondReview
            ->assertOk()
            ->assertJsonPath('review.rating', 3);

        $this->assertDatabaseHas('destination_reviews', [
            'destination_id' => $destination->id,
            'user_id' => $traveler->id,
            'rating' => 5,
        ]);

        $reviewsIndex = $this->withHeaders($headers)
            ->getJson('/api/v1/traveler/reviews')
            ->assertOk()
            ->assertJsonPath('summary.review_count', 2)
            ->assertJsonPath('summary.average_rating', 4)
            ->assertJsonPath('summary.with_text_count', 2)
            ->assertJsonFragment([
                'name' => 'Nasugbu Shores',
            ])
            ->assertJsonFragment([
                'name' => 'Pililla Wind View Deck',
            ]);

        $reviewIds = collect($reviewsIndex->json('data'))->pluck('id')->all();

        $this->withHeaders($headers)
            ->deleteJson('/api/v1/traveler/reviews', ['ids' => [$reviewIds[0]]])
            ->assertOk()
            ->assertJsonPath('deleted_count', 1);

        $this->assertDatabaseMissing('destination_reviews', [
            'id' => $reviewIds[0],
        ]);

        $this->withHeaders($headers)
            ->getJson('/api/v1/traveler/reviews')
            ->assertOk()
            ->assertJsonPath('summary.review_count', 1);

        $this->withHeaders($headers)
            ->getJson('/api/v1/traveler/community-itineraries?theme=beach')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('filters.theme', 'beach');

        $this->withHeaders($headers)
            ->getJson("/api/v1/traveler/community-itineraries/{$itinerary->id}")
            ->assertOk()
            ->assertJsonPath('itinerary.title', 'Public Beach Route')
            ->assertJsonPath('can_save', true);

        $save = $this->withHeaders($headers)
            ->postJson("/api/v1/traveler/community-itineraries/{$itinerary->id}/save");

        $save
            ->assertCreated()
            ->assertJsonPath('itinerary.title', 'Public Beach Route (Saved Copy)')
            ->assertJsonPath('itinerary.visibility', 'private');

        $savedId = $save->json('itinerary.id');
        $savedDraftItinerary = Itinerary::findOrFail($savedId);
        $savedDraftItinerary->created_at = now()->addMinute();
        $savedDraftItinerary->save();

        $this->assertDatabaseHas('itineraries', [
            'id' => $savedId,
            'user_id' => $traveler->id,
            'source_type' => 'community_submission',
            'moderation_status' => 'pending',
        ]);

        Itinerary::create([
            'user_id' => $traveler->id,
            'title' => 'Draft Traveler Itinerary',
            'summary' => 'A draft itinerary created from the traveler flow.',
            'destination_scope' => 'Laguna',
            'total_days' => 2,
            'travel_pace' => 'balanced',
            'visibility' => 'private',
            'source_type' => 'ai_generated',
            'moderation_status' => 'draft',
            'created_at' => now()->addMinutes(2),
        ]);

        Destination::create([
            'created_by' => $traveler->id,
            'name' => 'Pending Traveler Destination',
            'slug' => 'pending-traveler-destination',
            'category' => 'Culture',
            'region' => 'CALABARZON',
            'province' => 'Laguna',
            'moderation_status' => 'pending',
        ]);

        Destination::create([
            'created_by' => $traveler->id,
            'approved_by' => $communityAuthor->id,
            'name' => 'Approved Traveler Destination',
            'slug' => 'approved-traveler-destination',
            'category' => 'Beach',
            'region' => 'CALABARZON',
            'province' => 'Batangas',
            'moderation_status' => 'approved',
            'approved_at' => now(),
        ]);

        $this->withHeaders($headers)
            ->getJson('/api/v1/traveler/submission-status')
            ->assertOk()
            ->assertJsonPath('summary.draft', 1)
            ->assertJsonPath('summary.pending', 2)
            ->assertJsonPath('summary.approved', 1)
            ->assertJsonFragment([
                'title' => 'Draft Traveler Itinerary',
                'status' => 'draft',
                'source_type' => 'ai_generated',
                'source_label' => 'AI-generated itinerary',
            ])
            ->assertJsonFragment([
                'title' => 'Pending Traveler Destination',
                'source_label' => 'User-submitted destination',
            ]);

        $this->withHeaders($headers)
            ->getJson('/api/v1/traveler/submission-status?status=draft')
            ->assertOk()
            ->assertJsonPath('filters.status', 'draft')
            ->assertJsonCount(1, 'items')
            ->assertJsonPath('items.0.status', 'draft')
            ->assertJsonPath('items.0.source_label', 'AI-generated itinerary')
            ->assertJsonPath('summary.draft', 1)
            ->assertJsonPath('summary.pending', 2)
            ->assertJsonPath('summary.approved', 1);

        $this->withHeaders($headers)
            ->getJson('/api/v1/traveler/submission-status?status=pending')
            ->assertOk()
            ->assertJsonPath('filters.status', 'pending')
            ->assertJsonCount(2, 'items')
            ->assertJsonFragment([
                'title' => 'Pending Traveler Destination',
                'status' => 'pending',
                'source_label' => 'User-submitted destination',
            ])
            ->assertJsonFragment([
                'title' => 'Public Beach Route (Saved Copy)',
                'status' => 'pending',
                'source_type' => 'community_submission',
                'source_label' => 'Shared itinerary',
            ])
            ->assertJsonPath('summary.draft', 1)
            ->assertJsonPath('summary.pending', 2)
            ->assertJsonPath('summary.approved', 1);

        $agencyOwner = User::factory()->create([
            'role' => UserRole::TravelAgency,
            'account_status' => 'active',
        ]);

        $agencyProfile = AgencyProfile::create([
            'user_id' => $agencyOwner->id,
            'agency_name' => 'Traveler Match Agency',
            'slug' => 'traveler-match-agency',
            'province' => 'Batangas',
            'description' => 'Beach packages for travelers.',
            'verification_status' => 'approved',
            'contact_link' => 'https://example.com/contact-agency',
        ]);

        $agencyPackage = AgencyPackage::create([
            'agency_profile_id' => $agencyProfile->id,
            'title' => 'Beach Escape Package',
            'slug' => 'beach-escape-package',
            'feature_tags' => ['beaches islands', 'food dining'],
            'contact_link' => 'https://example.com/package-contact',
            'visibility_status' => 'published',
            'moderation_status' => 'approved',
        ]);

        $this->withHeaders($headers)
            ->getJson('/api/v1/traveler/agencies')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->withHeaders($headers)
            ->getJson("/api/v1/traveler/agencies/{$agencyProfile->id}")
            ->assertOk()
            ->assertJsonPath('agency.agency_name', 'Traveler Match Agency');

        $this->withHeaders($headers)
            ->postJson("/api/v1/traveler/agencies/{$agencyProfile->id}/contact", [
                'target' => 'package',
                'package_id' => $agencyPackage->id,
            ])
            ->assertOk()
            ->assertJsonPath('redirect_url', 'https://example.com/package-contact');

        $this->assertDatabaseHas('referrals', [
            'traveler_id' => $traveler->id,
            'agency_profile_id' => $agencyProfile->id,
            'agency_package_id' => $agencyPackage->id,
        ]);
    }

    public function test_agency_can_submit_verification_request(): void
    {
        Storage::fake('public');

        $agencyUser = User::factory()->create([
            'role' => UserRole::TravelAgency,
            'account_status' => 'active',
            'password' => 'password123',
        ]);

        AgencyProfile::create([
            'user_id' => $agencyUser->id,
            'agency_name' => 'Pending Agency',
            'slug' => 'pending-agency',
            'verification_status' => 'pending',
        ]);

        $headers = $this->authHeaders($agencyUser, 'password123');

        $this->withHeaders($headers)
            ->getJson('/api/v1/agency/verification')
            ->assertOk()
            ->assertJsonPath('state', 'registration_required');

        $response = $this->withHeaders($headers)
            ->post('/api/v1/agency/verification', [
                'business_license' => UploadedFile::fake()->create('license.pdf', 120, 'application/pdf'),
                'description' => 'A regional travel agency.',
                'province' => 'Batangas',
                'business_address' => 'Batangas City',
                'contact_1' => 'https://facebook.com/pending-agency',
                'contact_2' => 'https://instagram.com/pending-agency',
            ], [
                'Accept' => 'application/json',
            ]);

        $response
            ->assertOk()
            ->assertJsonPath('state', 'verifying')
            ->assertJsonPath('agency.verification_status', 'pending');

        $agency = AgencyProfile::firstOrFail();

        $this->assertNotNull($agency->business_license_path);
        Storage::disk('public')->assertExists($agency->business_license_path);
    }

    public function test_admin_can_manage_agency_verification_users_and_reports(): void
    {
        $admin = User::factory()->create([
            'role' => UserRole::Admin,
            'account_status' => 'active',
            'password' => 'password123',
        ]);

        $traveler = User::factory()->create([
            'role' => UserRole::Traveler,
            'account_status' => 'active',
        ]);

        $agencyUser = User::factory()->create([
            'role' => UserRole::TravelAgency,
            'account_status' => 'active',
        ]);

        $agencyProfile = AgencyProfile::create([
            'user_id' => $agencyUser->id,
            'agency_name' => 'Approval Queue Agency',
            'slug' => 'approval-queue-agency',
            'verification_status' => 'pending',
            'verification_submitted_at' => now(),
        ]);

        $destination = Destination::create([
            'created_by' => $traveler->id,
            'approved_by' => $admin->id,
            'name' => 'Approved Spot',
            'slug' => 'approved-spot',
            'category' => 'Beach',
            'region' => 'CALABARZON',
            'province' => 'Batangas',
            'moderation_status' => 'approved',
            'approved_at' => now(),
        ]);

        $itinerary = Itinerary::create([
            'user_id' => $traveler->id,
            'approved_by' => $admin->id,
            'title' => 'Approved Route',
            'destination_scope' => 'Batangas',
            'total_days' => 2,
            'visibility' => 'public',
            'source_type' => 'community_submission',
            'moderation_status' => 'approved',
            'approved_at' => now(),
        ]);

        $package = AgencyPackage::create([
            'agency_profile_id' => $agencyProfile->id,
            'title' => 'Moderated Package',
            'slug' => 'moderated-package',
            'visibility_status' => 'published',
            'moderation_status' => 'approved',
        ]);

        AgencyPackageHistory::create([
            'agency_package_id' => $package->id,
            'changed_by' => $admin->id,
            'event_type' => 'moderated_by_admin',
            'before' => ['moderation_status' => 'pending'],
            'after' => ['moderation_status' => 'approved'],
        ]);

        $headers = $this->authHeaders($admin, 'password123');

        $this->withHeaders($headers)
            ->getJson('/api/v1/admin/moderate-content')
            ->assertOk()
            ->assertJsonPath('stats.agencies.pending', 1);

        $this->withHeaders($headers)
            ->getJson('/api/v1/admin/agency-verification')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('meta.per_page', 10);

        $this->withHeaders($headers)
            ->getJson("/api/v1/admin/agency-verification/{$agencyProfile->id}")
            ->assertOk()
            ->assertJsonPath('agency.agency_name', 'Approval Queue Agency');

        $this->withHeaders($headers)
            ->patchJson("/api/v1/admin/agency-verification/{$agencyProfile->id}", [
                'status' => 'approved',
            ])
            ->assertOk()
            ->assertJsonPath('agency.verification_status', 'approved');

        $this->withHeaders($headers)
            ->getJson('/api/v1/admin/user-management?role=traveler')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('meta.per_page', 10);

        $this->withHeaders($headers)
            ->patchJson("/api/v1/admin/user-management/{$traveler->id}", [
                'account_status' => 'suspended',
            ])
            ->assertOk()
            ->assertJsonPath('user.account_status', 'suspended');

        $this->withHeaders($headers)
            ->getJson('/api/v1/admin/reports-logs?status=approved')
            ->assertOk()
            ->assertJsonPath('meta.per_page', 10)
            ->assertJsonPath('summary.approvals', 4)
            ->assertJsonPath('summary.suspensions', 1);

        $this->assertDatabaseHas('destinations', [
            'id' => $destination->id,
        ]);
        $this->assertDatabaseHas('itineraries', [
            'id' => $itinerary->id,
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function authHeaders(User $user, string $password = 'password'): array
    {
        $login = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => $password,
            'device_name' => 'remaining-modules-test',
        ]);

        $login->assertOk();

        return [
            'Authorization' => 'Bearer '.$login->json('token'),
        ];
    }
}
