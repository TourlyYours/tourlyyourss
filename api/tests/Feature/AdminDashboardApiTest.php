<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Http\Middleware\AuthenticateJwt;
use App\Models\AgencyProfile;
use App\Models\Destination;
use App\Models\DestinationReview;
use App\Models\Itinerary;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_returns_live_stats_trends_and_recent_activity_from_database(): void
    {
        Carbon::setTestNow('2026-05-11 12:00:00');

        try {
            $oldTraveler = $this->createUser([
                'first_name' => 'Olive',
                'last_name' => 'Traveler',
                'name' => 'Olive Traveler',
                'email' => 'olive@example.com',
                'role' => UserRole::Traveler,
            ], '2025-10-15 09:00:00');

            $admin = $this->createUser([
                'first_name' => 'Ada',
                'last_name' => 'Admin',
                'name' => 'Ada Admin',
                'email' => 'ada@example.com',
                'role' => UserRole::Admin,
                'password' => 'password123',
            ], '2025-12-10 09:00:00');

            $pendingAgencyUser = $this->createUser([
                'first_name' => 'Noah',
                'last_name' => 'Agency',
                'name' => 'Noah Agency',
                'email' => 'noah@example.com',
                'role' => UserRole::TravelAgency,
            ], '2026-01-05 09:00:00');

            $approvedAgencyUser = $this->createUser([
                'first_name' => 'Lila',
                'last_name' => 'Agency',
                'name' => 'Lila Agency',
                'email' => 'lila@example.com',
                'role' => UserRole::TravelAgency,
            ], '2026-02-15 09:00:00');

            $destinationCreator = $this->createUser([
                'first_name' => 'Ava',
                'last_name' => 'Destination',
                'name' => 'Ava Destination',
                'email' => 'ava@example.com',
                'role' => UserRole::Traveler,
            ], '2026-04-10 09:00:00');

            $itineraryCreator = $this->createUser([
                'first_name' => 'Eli',
                'last_name' => 'Planner',
                'name' => 'Eli Planner',
                'email' => 'eli@example.com',
                'role' => UserRole::Traveler,
            ], '2026-04-20 09:00:00');

            $mayTraveler = $this->createUser([
                'first_name' => 'Mia',
                'last_name' => 'Traveler',
                'name' => 'Mia Traveler',
                'email' => 'mia@example.com',
                'role' => UserRole::Traveler,
            ], '2026-05-02 09:00:00');

            $pendingAgency = AgencyProfile::create([
                'user_id' => $pendingAgencyUser->id,
                'agency_name' => 'Queue Agency',
                'slug' => 'queue-agency',
                'province' => 'Rizal',
                'description' => 'Pending verification agency.',
                'verification_status' => 'pending',
                'verification_submitted_at' => now(),
            ]);
            $this->stamp($pendingAgency, '2026-05-09 08:00:00');

            $approvedAgency = AgencyProfile::create([
                'user_id' => $approvedAgencyUser->id,
                'agency_name' => 'Sunline Agency',
                'slug' => 'sunline-agency',
                'province' => 'Batangas',
                'description' => 'Approved agency.',
                'verification_status' => 'approved',
                'verified_at' => now(),
            ]);
            $this->stamp($approvedAgency, '2026-05-04 11:00:00');

            $novemberDestination = Destination::create([
                'created_by' => $oldTraveler->id,
                'name' => 'Heritage Coast',
                'slug' => 'heritage-coast',
                'category' => 'Beach',
                'region' => 'CALABARZON',
                'province' => 'Batangas',
                'city' => 'Nasugbu',
                'short_description' => 'A historic shoreline.',
                'description' => 'An older approved listing.',
                'moderation_status' => 'approved',
                'approved_at' => now(),
            ]);
            $this->stamp($novemberDestination, '2025-11-20 10:00:00');

            $marchPendingDestination = Destination::create([
                'created_by' => $oldTraveler->id,
                'name' => 'Lagoon Point',
                'slug' => 'lagoon-point',
                'category' => 'Nature',
                'region' => 'CALABARZON',
                'province' => 'Laguna',
                'city' => 'Calamba',
                'short_description' => 'Pending moderation.',
                'description' => 'A submission still awaiting review.',
                'moderation_status' => 'pending',
            ]);
            $this->stamp($marchPendingDestination, '2026-03-05 12:00:00');

            $mayDestinationOne = Destination::create([
                'created_by' => $destinationCreator->id,
                'name' => 'Kayangan Cove',
                'slug' => 'kayangan-cove',
                'category' => 'Beach',
                'region' => 'CALABARZON',
                'province' => 'Quezon',
                'city' => 'Infanta',
                'short_description' => 'A fresh approved listing.',
                'description' => 'Newest destination submission.',
                'moderation_status' => 'approved',
                'approved_at' => now(),
            ]);
            $this->stamp($mayDestinationOne, '2026-05-08 07:00:00');

            $mayDestinationTwo = Destination::create([
                'created_by' => $mayTraveler->id,
                'name' => 'Hidden Falls',
                'slug' => 'hidden-falls',
                'category' => 'Nature',
                'region' => 'CALABARZON',
                'province' => 'Rizal',
                'city' => 'Tanay',
                'short_description' => 'Another approved listing.',
                'description' => 'Another recent destination submission.',
                'moderation_status' => 'approved',
                'approved_at' => now(),
            ]);
            $this->stamp($mayDestinationTwo, '2026-05-07 06:00:00');

            $newestItinerary = Itinerary::create([
                'user_id' => $itineraryCreator->id,
                'title' => 'Weekend Loop',
                'summary' => 'Newest itinerary submission.',
                'destination_scope' => 'Rizal',
                'total_days' => 2,
                'travel_pace' => 'balanced',
                'visibility' => 'public',
                'source_type' => 'community_submission',
                'moderation_status' => 'approved',
            ]);
            $this->stamp($newestItinerary, '2026-05-10 09:00:00');

            $pendingItinerary = Itinerary::create([
                'user_id' => $mayTraveler->id,
                'title' => 'River Trail',
                'summary' => 'Pending itinerary submission.',
                'destination_scope' => 'Laguna',
                'total_days' => 3,
                'travel_pace' => 'relaxed',
                'visibility' => 'public',
                'source_type' => 'community_submission',
                'moderation_status' => 'pending',
            ]);
            $this->stamp($pendingItinerary, '2026-05-06 05:00:00');

            DestinationReview::create([
                'destination_id' => $mayDestinationOne->id,
                'user_id' => $mayTraveler->id,
                'rating' => 4,
                'review' => 'Needs moderation review.',
                'moderation_status' => 'pending',
            ]);

            DestinationReview::create([
                'destination_id' => $mayDestinationTwo->id,
                'user_id' => $destinationCreator->id,
                'rating' => 5,
                'review' => 'Already approved review.',
                'moderation_status' => 'approved',
            ]);

            $response = $this->withoutMiddleware(AuthenticateJwt::class)
                ->actingAs($admin)
                ->getJson('/api/v1/admin/dashboard');

            $response->assertOk()
                ->assertJsonPath('stats.travelers', 4)
                ->assertJsonPath('stats.registered_agencies', 2)
                ->assertJsonPath('stats.approved_destinations', 3)
                ->assertJsonPath('stats.pending_reviews', 2)
                ->assertJsonPath('stats.pending_agencies', 1)
                ->assertJsonPath('stats.pending_destinations', 1)
                ->assertJsonPath('stats.pending_itineraries', 1)
                ->assertJsonPath('stats.flagged_reviews', 1)
                ->assertJsonPath('stats.users', 7)
                ->assertExactJson([
                    'stats' => [
                        'travelers' => 4,
                        'registered_agencies' => 2,
                        'approved_destinations' => 3,
                        'pending_reviews' => 2,
                        'pending_agencies' => 1,
                        'pending_destinations' => 1,
                        'pending_itineraries' => 1,
                        'flagged_reviews' => 1,
                        'users' => 7,
                    ],
                    'user_growth' => [
                        'Nov' => 1,
                        'Dec' => 2,
                        'Jan' => 3,
                        'Feb' => 4,
                        'Mar' => 4,
                        'Apr' => 6,
                        'May' => 7,
                    ],
                    'destination_submissions' => [
                        'Nov' => 1,
                        'Dec' => 0,
                        'Jan' => 0,
                        'Feb' => 0,
                        'Mar' => 1,
                        'Apr' => 0,
                        'May' => 2,
                    ],
                    'recent_activity' => [
                        [
                            'text' => 'Eli Planner submitted itinerary Weekend Loop',
                            'time' => '2026-05-10T09:00:00.000000Z',
                        ],
                        [
                            'text' => 'Noah Agency requested verification Queue Agency',
                            'time' => '2026-05-09T08:00:00.000000Z',
                        ],
                        [
                            'text' => 'Ava Destination submitted Kayangan Cove',
                            'time' => '2026-05-08T07:00:00.000000Z',
                        ],
                        [
                            'text' => 'Mia Traveler submitted Hidden Falls',
                            'time' => '2026-05-07T06:00:00.000000Z',
                        ],
                        [
                            'text' => 'Mia Traveler submitted itinerary River Trail',
                            'time' => '2026-05-06T05:00:00.000000Z',
                        ],
                    ],
                ]);
        } finally {
            Carbon::setTestNow();
        }
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createUser(array $attributes, string $createdAt): User
    {
        $user = User::factory()->create($attributes);
        $this->stamp($user, $createdAt);

        return $user;
    }

    private function stamp(Model $model, string $timestamp): void
    {
        $model->forceFill([
            'created_at' => Carbon::parse($timestamp),
            'updated_at' => Carbon::parse($timestamp),
        ])->saveQuietly();
    }
}
