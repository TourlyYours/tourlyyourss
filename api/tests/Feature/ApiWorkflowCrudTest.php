<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\AgencyPackage;
use App\Models\AgencyProfile;
use App\Models\Destination;
use App\Models\Itinerary;
use App\Models\ItineraryDay;
use App\Models\TravelerProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ApiWorkflowCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_manage_profile_and_delete_account(): void
    {
        $user = User::factory()->create([
            'email' => 'profile-owner@example.com',
            'password' => 'password123',
            'role' => UserRole::Traveler,
            'account_status' => 'active',
            'profile_completed' => true,
        ]);
        TravelerProfile::create([
            'user_id' => $user->id,
            'personality_type' => 'balanced explorer',
            'travel_pace' => 'moderate',
            'budget_preference' => 'mid-range',
            'trip_intensity' => 'steady',
            'activity_preferences' => ['culture_heritage', 'food_dining'],
            'travel_styles' => ['balanced_mix'],
            'questionnaire_answers' => [
                'travel_style' => 'balanced_mix',
                'interests' => ['culture_heritage', 'food_dining'],
            ],
        ]);

        $headers = $this->authHeaders($user, 'password123');

        $this->withHeaders($headers)
            ->getJson('/api/v1/profile')
            ->assertOk()
            ->assertJsonPath('user.email', $user->email)
            ->assertJsonPath('member_since', $user->created_at?->toJSON())
            ->assertJsonPath('traveler_profile.questionnaire_answers.travel_style', 'balanced_mix')
            ->assertJsonPath('traveler_profile.activity_preferences.0', 'culture_heritage');

        $this->withHeaders($headers)
            ->patchJson('/api/v1/profile', [
                'first_name' => 'Updated',
                'last_name' => 'Profile Owner',
                'email' => 'updated-profile-owner@example.com',
            ])
            ->assertOk()
            ->assertJsonPath('user.first_name', 'Updated')
            ->assertJsonPath('user.last_name', 'Profile Owner')
            ->assertJsonPath('user.name', 'Updated Profile Owner')
            ->assertJsonPath('user.email', 'updated-profile-owner@example.com');

        $this->withHeaders($headers)
            ->deleteJson('/api/v1/profile', [
                'password' => 'password123',
            ])
            ->assertOk()
            ->assertJsonPath('message', 'Account deleted successfully.');

        $this->assertDatabaseMissing('users', [
            'id' => $user->id,
        ]);
    }

    public function test_incomplete_traveler_can_complete_questionnaire_and_manage_itineraries(): void
    {
        $traveler = User::factory()->create([
            'role' => UserRole::Traveler,
            'account_status' => 'active',
            'profile_completed' => false,
            'password' => 'password123',
        ]);

        $destination = $this->createApprovedDestination([
            'province' => 'Batangas',
            'city' => 'Nasugbu',
            'tags' => null,
        ]);
        $replacementDestination = $this->createApprovedDestination([
            'name' => 'Fortune Island',
            'slug' => 'fortune-island',
            'province' => 'Batangas',
            'city' => 'Nasugbu',
            'short_description' => 'Island stop for day trips and scenic viewpoints.',
            'tags' => ['island', 'beach'],
        ]);
        $outOfScopeDestination = $this->createApprovedDestination([
            'name' => 'Pagsanjan Falls',
            'slug' => 'pagsanjan-falls',
            'province' => 'Laguna',
            'city' => 'Pagsanjan',
        ]);

        $headers = $this->authHeaders($traveler, 'password123');

        $this->withHeaders($headers)
            ->getJson('/api/v1/traveler/questionnaire')
            ->assertOk()
            ->assertJsonStructure(['profile', 'travel_styles', 'interests']);

        $this->withHeaders($headers)
            ->putJson('/api/v1/traveler/questionnaire', [
                'travel_style' => 'balanced_mix',
                'interests' => ['beaches_islands', 'food_dining'],
            ])
            ->assertOk()
            ->assertJsonPath('message', 'Questionnaire updated successfully.')
            ->assertJsonPath('user.profile_completed', true)
            ->assertJsonPath('profile.questionnaire_answers.travel_style', 'balanced_mix');

        $this->withHeaders($headers)
            ->getJson('/api/v1/traveler/itineraries/form-meta')
            ->assertOk()
            ->assertJsonPath('scope_options.0', 'Batangas');

        $create = $this->withHeaders($headers)
            ->postJson('/api/v1/traveler/itineraries', [
                'title' => 'Weekend Escape',
                'destination_scope' => 'Batangas',
                'trip_start_date' => '2026-05-01',
                'trip_end_date' => '2026-05-02',
                'total_days' => 2,
                'budget_min' => 2000,
                'budget_max' => 6000,
                'preferences' => 'Beach and food trip',
            ]);

        $create
            ->assertCreated()
            ->assertJsonPath('message', 'Itinerary generated successfully.')
            ->assertJsonPath('itinerary.destination_scope', 'Batangas');

        $itineraryId = $create->json('itinerary.id');

        $agencyOwner = User::factory()->create([
            'role' => UserRole::TravelAgency,
            'account_status' => 'active',
        ]);

        $agencyProfile = AgencyProfile::create([
            'user_id' => $agencyOwner->id,
            'agency_name' => 'Batangas Hiking Guides',
            'slug' => 'batangas-hiking-guides',
            'province' => 'Batangas',
            'description' => 'Guided hikes and ridge tours around Batangas.',
            'verification_status' => 'approved',
            'contact_link' => 'https://example.com/batangas-hike',
        ]);

        AgencyPackage::create([
            'agency_profile_id' => $agencyProfile->id,
            'title' => 'Batangas Ridge Trek',
            'slug' => 'batangas-ridge-trek',
            'description' => 'Hiking-focused package for active travelers.',
            'package_type' => 'Balanced Mix Tour',
            'price_from' => 3200,
            'price_to' => 5800,
            'duration_days' => 2,
            'destination_coverage' => ['Nasugbu', 'Batangas'],
            'feature_tags' => ['beaches islands', 'food dining', 'balanced mix'],
            'contact_link' => 'https://example.com/batangas-hike',
            'visibility_status' => 'published',
            'moderation_status' => 'approved',
        ]);

        $this->assertDatabaseHas('itineraries', [
            'id' => $itineraryId,
            'user_id' => $traveler->id,
            'title' => 'Weekend Escape',
        ]);

        $itinerary = Itinerary::query()->with('days.stops')->findOrFail($itineraryId);
        $itinerary->days->first()?->stops->first()?->update([
            'title' => 'Batangas',
            'destination_id' => $destination->id,
        ]);

        $this->withHeaders($headers)
            ->getJson('/api/v1/traveler/itineraries')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('filters.status', 'all');

        $itineraryResponse = $this->withHeaders($headers)
            ->getJson("/api/v1/traveler/itineraries/{$itineraryId}")
            ->assertOk()
            ->assertJsonPath('itinerary.days.0.stops.0.title', 'Batangas');

        $this->assertGreaterThanOrEqual(0, $itineraryResponse->json('recommendations.0.match_percent'));
        $this->assertLessThanOrEqual(100, $itineraryResponse->json('recommendations.0.match_percent'));
        $this->assertSame(
            $itineraryResponse->json('recommendations.0.match_percent'),
            $itineraryResponse->json('recommendations.0.match_score')
        );
        $this->assertGreaterThanOrEqual(50, $itineraryResponse->json('recommendations.0.overlap_percent'));
        $this->assertSame('within_budget', $itineraryResponse->json('recommendations.0.budget_fit'));
        $this->assertGreaterThan(0, $itineraryResponse->json('recommendations.0.cosine_similarity'));

        $agenciesResponse = $this->withHeaders($headers)
            ->getJson('/api/v1/traveler/agencies')
            ->assertOk()
            ->assertJsonPath('data.0.agency_name', 'Batangas Hiking Guides');

        $this->assertGreaterThanOrEqual(0, $agenciesResponse->json('data.0.match_percent'));
        $this->assertLessThanOrEqual(100, $agenciesResponse->json('data.0.match_percent'));
        $this->assertGreaterThanOrEqual(50, $agenciesResponse->json('data.0.overlap_percent'));
        $this->assertSame('within_budget', $agenciesResponse->json('data.0.budget_fit'));

        $itineraryBeforeUpdate = Itinerary::query()->with('days.stops.destination')->findOrFail($itineraryId);
        $firstDay = $itineraryBeforeUpdate->days->first();
        $firstStop = $firstDay?->stops->first();

        $updatedItinerary = $this->withHeaders($headers)
            ->putJson("/api/v1/traveler/itineraries/{$itineraryId}", [
                'title' => 'Weekend Escape Updated',
                'destination_scope' => 'Batangas',
                'days' => [
                    [
                        'id' => $firstDay?->id,
                        'stops' => [
                            [
                                'id' => $firstStop?->id,
                                'destination_id' => $replacementDestination->id,
                                'start_time' => '09:45',
                            ],
                        ],
                    ],
                ],
                'trip_start_date' => '2026-05-03',
                'trip_end_date' => '2026-05-04',
                'budget_min' => 2500,
                'budget_max' => 7000,
                'travel_pace' => 'balanced',
                'preferences' => 'More local food stops',
            ])
            ->assertOk()
            ->assertJsonPath('itinerary.title', 'Weekend Escape Updated')
            ->assertJsonPath('itinerary.ai_context.preferences', 'More local food stops');

        $updatedStops = collect($updatedItinerary->json('itinerary.days'))
            ->flatMap(fn (array $day) => $day['stops'] ?? [])
            ->values();

        $this->assertTrue(
            $updatedStops->contains(fn (array $stop): bool => (int) ($stop['destination']['id'] ?? 0) === $replacementDestination->id && $stop['title'] === 'Fortune Island')
        );
        $this->assertSame($replacementDestination->id, $updatedItinerary->json('itinerary.days.0.stops.0.destination.id'));
        $this->assertSame('Fortune Island', $updatedItinerary->json('itinerary.days.0.stops.0.title'));
        $this->assertSame('09:45', $updatedItinerary->json('itinerary.days.0.stops.0.start_time'));

        $this->withHeaders($headers)
            ->putJson("/api/v1/traveler/itineraries/{$itineraryId}", [
                'title' => 'Weekend Escape Updated',
                'destination_scope' => 'Batangas',
                'days' => [
                    [
                        'id' => $firstDay?->id,
                        'stops' => [
                            [
                                'id' => $firstStop?->id,
                                'destination_id' => $outOfScopeDestination->id,
                                'start_time' => '10:00',
                            ],
                        ],
                    ],
                ],
                'trip_start_date' => '2026-05-03',
                'trip_end_date' => '2026-05-04',
                'budget_min' => 2500,
                'budget_max' => 7000,
                'travel_pace' => 'balanced',
                'preferences' => 'More local food stops',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['days']);

        $this->withHeaders($headers)
            ->deleteJson("/api/v1/traveler/itineraries/{$itineraryId}")
            ->assertOk()
            ->assertJsonPath('message', 'Itinerary deleted successfully.');

        $this->assertDatabaseMissing('itineraries', [
            'id' => $itineraryId,
        ]);

        $this->assertDatabaseHas('destinations', [
            'id' => $destination->id,
        ]);
    }

    public function test_agency_can_manage_profile_and_packages(): void
    {
        $agencyUser = User::factory()->create([
            'role' => UserRole::TravelAgency,
            'account_status' => 'active',
            'password' => 'password123',
        ]);

        $agencyProfile = AgencyProfile::create([
            'user_id' => $agencyUser->id,
            'agency_name' => 'Tourly Agency',
            'slug' => 'tourly-agency-'.$agencyUser->id,
            'description' => 'Original agency profile',
            'verification_status' => 'approved',
            'contact_link' => 'https://example.com/book',
            'province' => 'Laguna',
        ]);

        $headers = $this->authHeaders($agencyUser, 'password123');

        $this->withHeaders($headers)
            ->getJson('/api/v1/agency/profile')
            ->assertOk()
            ->assertJsonPath('agency.id', $agencyProfile->id)
            ->assertJsonPath('user.email', $agencyUser->email)
            ->assertJsonPath('member_since', $agencyUser->created_at?->toJSON());

        $this->withHeaders($headers)
            ->patchJson('/api/v1/agency/profile', [
                'agency_name' => 'Tourly Agency Plus',
                'description' => 'Updated agency profile',
                'province' => 'Batangas',
                'phone' => '09171234567',
                'contact_link' => 'https://example.com/contact',
                'facebook_url' => 'https://facebook.com/tourly',
                'instagram_url' => 'https://instagram.com/tourly',
                'website' => 'https://tourly.example.com',
            ])
            ->assertOk()
            ->assertJsonPath('agency.agency_name', 'Tourly Agency Plus');

        $this->withHeaders($headers)
            ->getJson('/api/v1/agency/packages')
            ->assertOk()
            ->assertJsonCount(0, 'data')
            ->assertJsonPath('agency_state.verification_status', 'approved');

        $create = $this->withHeaders($headers)
            ->postJson('/api/v1/agency/packages', [
                'title' => 'Calabarzon Adventure',
                'description' => 'A guided weekend package.',
                'package_type' => 'Weekend tour',
                'price_from' => 3500,
                'price_to' => 6500,
                'duration_days' => 3,
                'destination_coverage' => 'Laguna, Batangas',
                'feature_tags' => 'hotel, transport, meals',
                'contact_link' => 'https://tourly.example.com/book',
                'visibility_status' => 'published',
            ]);

        $create
            ->assertCreated()
            ->assertJsonPath('message', 'Package saved successfully.')
            ->assertJsonPath('package.title', 'Calabarzon Adventure')
            ->assertJsonPath('package.destination_coverage.0', 'Laguna');

        $packageId = $create->json('package.id');

        $this->withHeaders($headers)
            ->getJson("/api/v1/agency/packages/{$packageId}")
            ->assertOk()
            ->assertJsonPath('package.history_entries.0.event_type', 'created');

        $this->withHeaders($headers)
            ->putJson("/api/v1/agency/packages/{$packageId}", [
                'title' => 'Calabarzon Adventure Plus',
                'description' => 'Expanded package itinerary.',
                'package_type' => 'Premium tour',
                'price_from' => 4500,
                'price_to' => 8500,
                'duration_days' => 4,
                'destination_coverage' => 'Batangas, Cavite',
                'feature_tags' => 'transport, meals, guide',
                'contact_link' => 'https://tourly.example.com/premium-book',
                'visibility_status' => 'draft',
            ])
            ->assertOk()
            ->assertJsonPath('package.title', 'Calabarzon Adventure Plus')
            ->assertJsonPath('package.moderation_status', 'pending');

        $this->assertDatabaseHas('agency_packages', [
            'id' => $packageId,
            'title' => 'Calabarzon Adventure Plus',
            'moderation_status' => 'pending',
        ]);
    }

    public function test_generated_itinerary_keeps_far_apart_destinations_on_separate_days(): void
    {
        $traveler = User::factory()->create([
            'role' => UserRole::Traveler,
            'account_status' => 'active',
            'profile_completed' => true,
            'password' => 'password123',
        ]);

        TravelerProfile::create([
            'user_id' => $traveler->id,
            'personality_type' => 'balanced explorer',
            'travel_pace' => 'moderate',
            'budget_preference' => 'mid-range',
            'trip_intensity' => 'steady',
            'activity_preferences' => ['culture_heritage', 'food_dining'],
            'travel_styles' => ['balanced_mix'],
            'questionnaire_answers' => [
                'travel_style' => 'balanced_mix',
                'interests' => ['culture_heritage', 'food_dining'],
            ],
        ]);

        Destination::create([
            'name' => 'Taal Heritage Town',
            'slug' => 'taal-heritage-town',
            'category' => 'Culture',
            'region' => 'CALABARZON',
            'province' => 'Batangas',
            'city' => 'Taal',
            'short_description' => 'A heritage town with ancestral houses and basilica visits.',
            'description' => 'A heritage town with ancestral houses and basilica visits.',
            'tags' => ['culture heritage', 'food dining', 'history'],
            'visit_duration_hours' => 5,
            'moderation_status' => 'approved',
            'approved_at' => now(),
        ]);

        Destination::create([
            'name' => 'Laiya Beach',
            'slug' => 'laiya-beach',
            'category' => 'Beach',
            'region' => 'CALABARZON',
            'province' => 'Batangas',
            'city' => 'San Juan',
            'short_description' => 'A classic Batangas beach strip with resorts and day-use cottages.',
            'description' => 'A classic Batangas beach strip with resorts and day-use cottages.',
            'tags' => ['beaches islands', 'relaxation spa', 'food dining'],
            'visit_duration_hours' => 8,
            'moderation_status' => 'approved',
            'approved_at' => now(),
        ]);

        $agencyOwner = User::factory()->create([
            'role' => UserRole::TravelAgency,
            'account_status' => 'active',
        ]);

        $agencyProfile = AgencyProfile::create([
            'user_id' => $agencyOwner->id,
            'agency_name' => 'Batangas Heritage Routes',
            'slug' => 'batangas-heritage-routes',
            'province' => 'Batangas',
            'description' => 'Curated heritage and food routes in Batangas.',
            'verification_status' => 'approved',
            'contact_link' => 'https://example.com/batangas-routes',
        ]);

        AgencyPackage::create([
            'agency_profile_id' => $agencyProfile->id,
            'title' => 'Batangas Split Route',
            'slug' => 'batangas-split-route',
            'description' => 'A package that mentions both Taal and Laiya, but they should not be same-day anchors.',
            'package_type' => 'Balanced Mix Tour',
            'price_from' => 3200,
            'price_to' => 5800,
            'duration_days' => 2,
            'destination_coverage' => ['Taal Heritage Town', 'Laiya Beach'],
            'feature_tags' => ['culture heritage', 'food dining', 'beaches islands'],
            'contact_link' => 'https://example.com/batangas-routes',
            'visibility_status' => 'published',
            'moderation_status' => 'approved',
        ]);

        $headers = $this->authHeaders($traveler, 'password123');

        $response = $this->withHeaders($headers)
            ->postJson('/api/v1/traveler/itineraries', [
                'title' => 'Batangas Route Sanity Check',
                'destination_scope' => 'Batangas',
                'trip_start_date' => '2026-05-10',
                'trip_end_date' => '2026-05-11',
                'total_days' => 2,
                'budget_min' => 2500,
                'budget_max' => 6500,
                'preferences' => 'Culture and food trip without long transfers in one day.',
            ])
            ->assertCreated()
            ->assertJsonPath('itinerary.destination_scope', 'Batangas');

        $days = collect($response->json('itinerary.days'));

        $containsFarPair = $days->contains(function (array $day): bool {
            $names = collect($day['stops'] ?? [])
                ->pluck('destination_name')
                ->filter()
                ->values();

            return $names->contains('Taal Heritage Town') && $names->contains('Laiya Beach');
        });

        $this->assertFalse($containsFarPair, 'Generated itinerary paired Taal Heritage Town and Laiya Beach on the same day.');
    }

    public function test_admin_can_moderate_destinations_itineraries_and_packages(): void
    {
        $admin = User::factory()->create([
            'role' => UserRole::Admin,
            'account_status' => 'active',
            'password' => 'password123',
        ]);

        $traveler = User::factory()->create([
            'role' => UserRole::Traveler,
            'account_status' => 'active',
            'profile_completed' => true,
        ]);

        $agencyUser = User::factory()->create([
            'role' => UserRole::TravelAgency,
            'account_status' => 'active',
        ]);

        $agencyProfile = AgencyProfile::create([
            'user_id' => $agencyUser->id,
            'agency_name' => 'Moderator Agency',
            'slug' => 'moderator-agency',
            'verification_status' => 'approved',
        ]);

        $destination = $this->createApprovedDestination([
            'moderation_status' => 'pending',
            'approved_by' => null,
            'approved_at' => null,
        ]);

        $itinerary = Itinerary::create([
            'user_id' => $traveler->id,
            'title' => 'Pending Community Itinerary',
            'destination_scope' => 'CALABARZON',
            'total_days' => 2,
            'travel_pace' => 'balanced',
            'visibility' => 'public',
            'source_type' => 'community_submission',
            'moderation_status' => 'pending',
        ]);

        ItineraryDay::create([
            'itinerary_id' => $itinerary->id,
            'day_number' => 1,
            'title' => 'First day',
        ]);

        $package = AgencyPackage::create([
            'agency_profile_id' => $agencyProfile->id,
            'title' => 'Pending Package',
            'slug' => 'pending-package',
            'description' => 'Awaiting admin approval',
            'visibility_status' => 'published',
            'moderation_status' => 'pending',
        ]);

        $headers = $this->authHeaders($admin, 'password123');

        $this->withHeaders($headers)
            ->getJson('/api/v1/admin/moderation/destinations')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('filters.status', 'pending')
            ->assertJsonPath('meta.per_page', 10)
            ->assertJsonPath('summary.pending', 1);

        $this->withHeaders($headers)
            ->getJson('/api/v1/admin/moderation/destinations?status=all')
            ->assertOk()
            ->assertJsonPath('filters.status', 'all')
            ->assertJsonPath('meta.per_page', 10)
            ->assertJsonPath('summary.pending', 1);

        $this->withHeaders($headers)
            ->getJson("/api/v1/admin/moderation/destinations/{$destination->id}")
            ->assertOk()
            ->assertJsonPath('destination.id', $destination->id);

        $this->withHeaders($headers)
            ->patchJson("/api/v1/admin/moderation/destinations/{$destination->id}", [
                'status' => 'approved',
            ])
            ->assertOk()
            ->assertJsonPath('destination.moderation_status', 'approved');

        $this->withHeaders($headers)
            ->getJson('/api/v1/admin/moderation/itineraries')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('meta.per_page', 10)
            ->assertJsonPath('summary.pending', 1);

        $this->withHeaders($headers)
            ->getJson("/api/v1/admin/moderation/itineraries/{$itinerary->id}")
            ->assertOk()
            ->assertJsonPath('itinerary.id', $itinerary->id);

        $this->withHeaders($headers)
            ->patchJson("/api/v1/admin/moderation/itineraries/{$itinerary->id}", [
                'status' => 'approved',
            ])
            ->assertOk()
            ->assertJsonPath('itinerary.moderation_status', 'approved');

        $this->withHeaders($headers)
            ->getJson('/api/v1/admin/moderation/packages')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('meta.per_page', 10)
            ->assertJsonPath('summary.pending', 1);

        $this->withHeaders($headers)
            ->getJson("/api/v1/admin/moderation/packages/{$package->id}")
            ->assertOk()
            ->assertJsonPath('package.id', $package->id);

        $this->withHeaders($headers)
            ->patchJson("/api/v1/admin/moderation/packages/{$package->id}", [
                'status' => 'approved',
            ])
            ->assertOk()
            ->assertJsonPath('package.moderation_status', 'approved');

        $this->assertDatabaseHas('agency_package_histories', [
            'agency_package_id' => $package->id,
            'event_type' => 'moderated_by_admin',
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
            'device_name' => 'feature-test-device',
        ]);

        $login->assertOk();

        return [
            'Authorization' => 'Bearer '.$login->json('token'),
        ];
    }

    private function createApprovedDestination(array $attributes = []): Destination
    {
        return Destination::create(array_merge([
            'name' => 'Test Destination '.Str::random(6),
            'slug' => 'test-destination-'.Str::random(8),
            'category' => 'nature',
            'region' => 'CALABARZON',
            'province' => 'Laguna',
            'city' => 'Calamba',
            'short_description' => 'A test destination for API workflows.',
            'description' => 'Detailed destination description for testing.',
            'moderation_status' => 'approved',
            'approved_at' => now(),
        ], $attributes));
    }
}
