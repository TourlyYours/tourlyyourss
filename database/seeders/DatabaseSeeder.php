<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\AgencyPackage;
use App\Models\AgencyPackageHistory;
use App\Models\AgencyProfile;
use App\Models\Destination;
use App\Models\DestinationReview;
use App\Models\Itinerary;
use App\Models\ItineraryDay;
use App\Models\ItineraryStop;
use App\Models\Referral;
use App\Models\TravelerProfile;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@tourlyyours.test'],
            [
                'name' => 'TourlyYours Admin',
                'role' => UserRole::Admin,
                'account_status' => 'active',
                'profile_completed' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]
        );

        $traveler = User::updateOrCreate(
            ['email' => 'traveler@tourlyyours.test'],
            [
                'name' => 'Sample Traveler',
                'role' => UserRole::Traveler,
                'account_status' => 'active',
                'profile_completed' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]
        );

        TravelerProfile::updateOrCreate(
            ['user_id' => $traveler->id],
            [
                'personality_type' => 'Cultural Explorer',
                'travel_pace' => 'balanced',
                'budget_preference' => 'mid-range',
                'trip_intensity' => 'moderate',
                'activity_preferences' => ['culture_heritage', 'food_dining', 'relaxation_spa'],
                'travel_styles' => ['balanced_mix'],
                'questionnaire_answers' => ['travel_style' => 'balanced_mix', 'interests' => ['culture_heritage', 'food_dining', 'relaxation_spa']],
            ]
        );

        $agencyUser = User::updateOrCreate(
            ['email' => 'agency@tourlyyours.test'],
            [
                'name' => 'Sample Agency Owner',
                'role' => UserRole::TravelAgency,
                'account_status' => 'active',
                'profile_completed' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]
        );

        $agencyProfile = AgencyProfile::updateOrCreate(
            ['user_id' => $agencyUser->id],
            [
                'agency_name' => 'CALABARZON Trails and Tours',
                'slug' => 'calabarzon-trails-and-tours',
                'contact_person' => 'Sample Agency Owner',
                'phone' => '+63 900 000 0000',
                'website' => 'https://example.com',
                'contact_link' => 'https://m.me/exampleagency',
                'province' => 'Batangas',
                'business_address' => 'Lipa City, Batangas',
                'description' => 'Local travel agency focused on weekend escapes and heritage routes.',
                'verification_status' => 'approved',
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]
        );

        $destinations = collect([
            [
                'slug' => 'taal-volcano-ridge',
                'name' => 'Taal Volcano Ridge View',
                'category' => 'Nature',
                'province' => 'Batangas',
                'city' => 'Tagaytay',
                'cover_image_url' => '/images/locations/taal-volcano.jpg',
                'short_description' => 'Scenic ridge destination for day trips and relaxed viewing.',
                'tags' => ['mountain hiking', 'nature', 'scenic'],
                'estimated_cost_min' => 500,
                'estimated_cost_max' => 1500,
            ],
            [
                'slug' => 'villa-escudero-cultural-estate',
                'name' => 'Villa Escudero Cultural Estate',
                'category' => 'Culture',
                'province' => 'Quezon',
                'city' => 'Tiaong',
                'cover_image_url' => '/images/locations/villa-escudero.jpg',
                'short_description' => 'Heritage, folk performances, and Filipino countryside dining.',
                'tags' => ['culture heritage', 'food dining', 'relaxation spa'],
                'estimated_cost_min' => 1200,
                'estimated_cost_max' => 2800,
            ],
            [
                'slug' => 'pagsanjan-falls-experience',
                'name' => 'Pagsanjan Falls Experience',
                'category' => 'Adventure',
                'province' => 'Laguna',
                'city' => 'Pagsanjan',
                'cover_image_url' => '/images/locations/pagsanjan-falls.jpg',
                'short_description' => 'River adventure and classic outdoor attraction.',
                'tags' => ['adventurous', 'mountain hiking', 'nature'],
                'estimated_cost_min' => 1000,
                'estimated_cost_max' => 2500,
            ],
            [
                'slug' => 'lukban-food-heritage-walk',
                'name' => 'Lucban Food and Heritage Walk',
                'category' => 'Food',
                'province' => 'Quezon',
                'city' => 'Lucban',
                'cover_image_url' => '/images/locations/lucban.jpg',
                'short_description' => 'Local cuisine, heritage architecture, and town-centered exploration.',
                'tags' => ['food dining', 'culture heritage', 'balanced mix'],
                'estimated_cost_min' => 700,
                'estimated_cost_max' => 1800,
            ],
            [
                'slug' => 'angono-arts-and-heritage',
                'name' => 'Angono Arts and Heritage Route',
                'category' => 'Culture',
                'province' => 'Rizal',
                'city' => 'Angono',
                'cover_image_url' => '/images/locations/angono.jpg',
                'short_description' => 'Art capital route featuring Angono culture and heritage landmarks.',
                'tags' => ['culture heritage', 'art', 'balanced mix'],
                'estimated_cost_min' => 600,
                'estimated_cost_max' => 1700,
            ],
        ])->map(function (array $destination) use ($admin) {
            return Destination::updateOrCreate(
                ['slug' => $destination['slug']],
                [
                    'created_by' => $admin->id,
                    'approved_by' => $admin->id,
                    'name' => $destination['name'],
                    'category' => $destination['category'],
                    'region' => 'CALABARZON',
                    'province' => $destination['province'],
                    'city' => $destination['city'],
                    'cover_image_url' => $destination['cover_image_url'] ?? null,
                    'short_description' => $destination['short_description'],
                    'description' => 'Curated destination seed for itinerary generation and recommendation testing.',
                    'tags' => $destination['tags'],
                    'estimated_cost_min' => $destination['estimated_cost_min'],
                    'estimated_cost_max' => $destination['estimated_cost_max'],
                    'visit_duration_hours' => 4,
                    'source_type' => 'curated',
                    'moderation_status' => 'approved',
                    'approved_at' => now(),
                    'is_featured' => true,
                ]
            );
        });

        Destination::updateOrCreate(
            ['slug' => 'pending-community-waterfall'],
            [
                'created_by' => $traveler->id,
                'approved_by' => null,
                'name' => 'Pending Community Waterfall Spot',
                'category' => 'Nature',
                'region' => 'CALABARZON',
                'province' => 'Rizal',
                'city' => 'Tanay',
                'short_description' => 'Community-submitted destination awaiting admin review.',
                'description' => 'Sample pending record for admin moderation queue testing.',
                'tags' => ['mountain hiking', 'nature'],
                'estimated_cost_min' => 400,
                'estimated_cost_max' => 1200,
                'visit_duration_hours' => 3,
                'source_type' => 'community_submission',
                'moderation_status' => 'pending',
                'approved_at' => null,
                'is_featured' => false,
            ]
        );

        AgencyPackage::updateOrCreate(
            ['slug' => 'batangas-weekend-escape'],
            [
                'agency_profile_id' => $agencyProfile->id,
                'title' => 'Batangas Weekend Escape',
                'description' => '2-day package for scenic and food-focused travelers.',
                'package_type' => 'Weekend Tour',
                'price_from' => 3500,
                'price_to' => 5500,
                'duration_days' => 2,
                'destination_coverage' => [$destinations[0]->name, $destinations[3]->name],
                'feature_tags' => ['food dining', 'nature', 'balanced mix'],
                'contact_link' => 'https://m.me/exampleagency',
                'visibility_status' => 'published',
                'moderation_status' => 'approved',
            ]
        );

        AgencyPackage::updateOrCreate(
            ['slug' => 'quezon-heritage-and-food-loop'],
            [
                'agency_profile_id' => $agencyProfile->id,
                'title' => 'Quezon Heritage and Food Loop',
                'description' => 'Culture and culinary package built for relaxed to balanced travelers.',
                'package_type' => 'Culture Heritage Tour',
                'price_from' => 4200,
                'price_to' => 6800,
                'duration_days' => 2,
                'destination_coverage' => [$destinations[1]->name, $destinations[3]->name],
                'feature_tags' => ['culture heritage', 'food dining', 'relaxation spa'],
                'contact_link' => 'https://m.me/exampleagency',
                'visibility_status' => 'published',
                'moderation_status' => 'approved',
            ]
        );

        AgencyPackage::updateOrCreate(
            ['slug' => 'pending-rizal-adventure-loop'],
            [
                'agency_profile_id' => $agencyProfile->id,
                'title' => 'Pending Rizal Adventure Loop',
                'description' => 'Package awaiting moderation review.',
                'package_type' => 'Adventure Tour',
                'price_from' => 3900,
                'price_to' => 6200,
                'duration_days' => 2,
                'destination_coverage' => ['Tanay', 'Rizal'],
                'feature_tags' => ['adventurous', 'mountain hiking', 'nature'],
                'contact_link' => 'https://m.me/exampleagency',
                'visibility_status' => 'published',
                'moderation_status' => 'pending',
            ]
        );

        Itinerary::updateOrCreate(
            ['title' => 'Sample CALABARZON Weekend Itinerary', 'user_id' => $traveler->id],
            [
                'summary' => 'Starter itinerary scaffold for the traveler dashboard.',
                'destination_scope' => 'CALABARZON',
                'total_days' => 2,
                'budget_min' => 3000,
                'budget_max' => 6000,
                'travel_pace' => 'balanced',
                'traveler_profile_snapshot' => ['personality_type' => 'Cultural Explorer'],
                'estimated_budget' => ['transport' => 1000, 'food' => 1500, 'fees' => 1000],
                'source_type' => 'ai_generated',
                'visibility' => 'private',
                'moderation_status' => 'pending',
            ]
        );

        $demoAdmins = collect([
            ['name' => 'Admin User', 'email' => 'admin.user@tourlyyours.test'],
            ['name' => 'Senior Moderator', 'email' => 'moderator@tourlyyours.test'],
        ])->map(function (array $adminRow) {
            return User::updateOrCreate(
                ['email' => $adminRow['email']],
                [
                    'name' => $adminRow['name'],
                    'role' => UserRole::Admin,
                    'account_status' => 'active',
                    'profile_completed' => true,
                    'email_verified_at' => now(),
                    'password' => Hash::make('password'),
                ]
            );
        });

        $demoTravelers = collect([
            ['name' => 'Alex Rivera', 'email' => 'alex@tourlyyours.test', 'pace' => 'balanced', 'style' => 'balanced_mix', 'prefs' => ['adventurous', 'nature', 'mountain_hiking']],
            ['name' => 'Jamie Ventura', 'email' => 'jamie@tourlyyours.test', 'pace' => 'relaxed', 'style' => 'slow_paced', 'prefs' => ['culture_heritage', 'food_dining', 'relaxation_spa']],
            ['name' => 'Maria Santos', 'email' => 'maria@tourlyyours.test', 'pace' => 'fast', 'style' => 'adventurous', 'prefs' => ['nightlife', 'beach', 'group_travel']],
            ['name' => 'Ian Relox', 'email' => 'ian@tourlyyours.test', 'pace' => 'balanced', 'style' => 'weekend_getaway', 'prefs' => ['nature', 'beach', 'food_dining']],
        ])->map(function (array $travelerRow) {
            $user = User::updateOrCreate(
                ['email' => $travelerRow['email']],
                [
                    'name' => $travelerRow['name'],
                    'role' => UserRole::Traveler,
                    'account_status' => 'active',
                    'profile_completed' => true,
                    'email_verified_at' => now(),
                    'password' => Hash::make('password'),
                ]
            );

            TravelerProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'personality_type' => 'Explorer',
                    'travel_pace' => $travelerRow['pace'],
                    'budget_preference' => 'mid-range',
                    'trip_intensity' => 'moderate',
                    'activity_preferences' => $travelerRow['prefs'],
                    'travel_styles' => [$travelerRow['style']],
                    'questionnaire_answers' => [
                        'travel_style' => $travelerRow['style'],
                        'interests' => $travelerRow['prefs'],
                    ],
                ]
            );

            return $user;
        });

        $agencyRows = collect([
            [
                'user' => ['name' => 'Sinik Travel Owner', 'email' => 'sinik@tourlyyours.test'],
                'profile' => [
                    'agency_name' => 'Sinik Travel & Tours',
                    'slug' => 'sinik-travel-and-tours',
                    'phone' => '+63 917 123 4567',
                    'website' => 'https://sinik.ph',
                    'contact_link' => 'https://m.me/sinikph',
                    'province' => 'Batangas',
                    'business_address' => 'Batangas City, Batangas',
                    'description' => 'Adventure and eco-tour packages across CALABARZON.',
                    'verification_status' => 'approved',
                ],
            ],
            [
                'user' => ['name' => 'ExplorePH Team', 'email' => 'exploreph@tourlyyours.test'],
                'profile' => [
                    'agency_name' => 'ExplorePH',
                    'slug' => 'exploreph',
                    'phone' => '+63 912 345 6789',
                    'website' => 'https://exploreph.com.ph',
                    'contact_link' => 'https://m.me/exploreph',
                    'province' => 'Metro Manila',
                    'business_address' => 'Makati City, Metro Manila',
                    'description' => 'City and province circuits tailored for groups.',
                    'verification_status' => 'pending',
                ],
            ],
            [
                'user' => ['name' => 'Island Adventures PH', 'email' => 'island@tourlyyours.test'],
                'profile' => [
                    'agency_name' => 'Island Adventures PH',
                    'slug' => 'island-adventures-ph',
                    'phone' => '+63 998 222 3344',
                    'website' => 'https://islandadventures.ph',
                    'contact_link' => 'https://m.me/islandadventuresph',
                    'province' => 'Laguna',
                    'business_address' => 'Sta. Cruz, Laguna',
                    'description' => 'Weekend nature and island-inspired getaways.',
                    'verification_status' => 'approved',
                ],
            ],
            [
                'user' => ['name' => 'Unverified Tour Co', 'email' => 'unverified@tourlyyours.test'],
                'profile' => [
                    'agency_name' => 'Unverified Tour Co.',
                    'slug' => 'unverified-tour-co',
                    'phone' => '+63 900 111 2222',
                    'website' => 'https://unverified.example',
                    'contact_link' => 'https://m.me/unverifiedtourco',
                    'province' => 'Cavite',
                    'business_address' => 'Dasmarinas, Cavite',
                    'description' => 'Low-cost tour packages for local trips.',
                    'verification_status' => 'rejected',
                ],
            ],
        ]);

        $agencies = $agencyRows->map(function (array $agencyRow) use ($admin) {
            $owner = User::updateOrCreate(
                ['email' => $agencyRow['user']['email']],
                [
                    'name' => $agencyRow['user']['name'],
                    'role' => UserRole::TravelAgency,
                    'account_status' => $agencyRow['profile']['verification_status'] === 'rejected' ? 'pending' : 'active',
                    'profile_completed' => true,
                    'email_verified_at' => now(),
                    'password' => Hash::make('password'),
                ]
            );

            $profile = AgencyProfile::updateOrCreate(
                ['user_id' => $owner->id],
                [
                    'agency_name' => $agencyRow['profile']['agency_name'],
                    'slug' => $agencyRow['profile']['slug'],
                    'contact_person' => $owner->name,
                    'phone' => $agencyRow['profile']['phone'],
                    'website' => $agencyRow['profile']['website'],
                    'contact_link' => $agencyRow['profile']['contact_link'],
                    'province' => $agencyRow['profile']['province'],
                    'business_address' => $agencyRow['profile']['business_address'],
                    'description' => $agencyRow['profile']['description'],
                    'verification_status' => $agencyRow['profile']['verification_status'],
                    'verified_by' => $agencyRow['profile']['verification_status'] === 'approved' ? $admin->id : null,
                    'verified_at' => $agencyRow['profile']['verification_status'] === 'approved' ? now()->subDays(7) : null,
                    'verification_submitted_at' => now()->subDays(12),
                    'business_license_path' => 'agency/licenses/demo-license-'.$agencyRow['profile']['slug'].'.pdf',
                ]
            );

            return ['user' => $owner, 'profile' => $profile];
        });

        $destinationsData = [
            ['name' => 'Nasugbu Beach', 'slug' => 'nasugbu-beach', 'province' => 'Batangas', 'city' => 'Nasugbu', 'category' => 'Leisure', 'status' => 'pending', 'source' => 'community_submission'],
            ['name' => 'Caleruega Retreat Center', 'slug' => 'caleruega-retreat-center', 'province' => 'Batangas', 'city' => 'Nasugbu', 'category' => 'Leisure', 'status' => 'pending', 'source' => 'community_submission'],
            ['name' => 'Mt. Cristobal Trail', 'slug' => 'mt-cristobal-trail', 'province' => 'Quezon', 'city' => 'Lucban', 'category' => 'Hiking', 'status' => 'pending', 'source' => 'community_submission'],
            ['name' => 'Pansol Hot Springs', 'slug' => 'pansol-hot-springs', 'province' => 'Laguna', 'city' => 'Calamba', 'category' => 'Leisure', 'status' => 'pending', 'source' => 'community_submission'],
            ['name' => 'Taal Lakeside Boardwalk', 'slug' => 'taal-lakeside-boardwalk', 'province' => 'Batangas', 'city' => 'Talisay', 'category' => 'Leisure', 'status' => 'pending', 'source' => 'community_submission'],
            ['name' => 'Liliw Heritage Street', 'slug' => 'liliw-heritage-street', 'province' => 'Laguna', 'city' => 'Liliw', 'category' => 'Culture', 'status' => 'pending', 'source' => 'community_submission'],
            ['name' => 'Paete Artisan Quarter', 'slug' => 'paete-artisan-quarter', 'province' => 'Laguna', 'city' => 'Paete', 'category' => 'Culture', 'status' => 'pending', 'source' => 'community_submission'],
            ['name' => 'Sariaya Coconut Grove Loop', 'slug' => 'sariaya-coconut-grove-loop', 'province' => 'Quezon', 'city' => 'Sariaya', 'category' => 'Nature', 'status' => 'pending', 'source' => 'community_submission'],
            ['name' => 'Lucena Baywalk', 'slug' => 'lucena-baywalk', 'province' => 'Quezon', 'city' => 'Lucena', 'category' => 'Leisure', 'status' => 'pending', 'source' => 'community_submission'],
            ['name' => 'Mauban Mangrove Route', 'slug' => 'mauban-mangrove-route', 'province' => 'Quezon', 'city' => 'Mauban', 'category' => 'Nature', 'status' => 'pending', 'source' => 'community_submission'],
            ['name' => 'Indang Farm Ridge', 'slug' => 'indang-farm-ridge', 'province' => 'Cavite', 'city' => 'Indang', 'category' => 'Nature', 'status' => 'pending', 'source' => 'community_submission'],
            ['name' => 'Maragondon River Walk', 'slug' => 'maragondon-river-walk', 'province' => 'Cavite', 'city' => 'Maragondon', 'category' => 'Leisure', 'status' => 'pending', 'source' => 'community_submission'],
            ['name' => 'Tagaytay Sunrise Deck', 'slug' => 'tagaytay-sunrise-deck', 'province' => 'Cavite', 'city' => 'Tagaytay', 'category' => 'Leisure', 'status' => 'pending', 'source' => 'community_submission'],
            ['name' => 'Tanay Pine Hills', 'slug' => 'tanay-pine-hills', 'province' => 'Rizal', 'city' => 'Tanay', 'category' => 'Hiking', 'status' => 'pending', 'source' => 'community_submission'],
            ['name' => 'Pililla Wind Farm Viewpoint', 'slug' => 'pililla-wind-farm-viewpoint', 'province' => 'Rizal', 'city' => 'Pililla', 'category' => 'Nature', 'status' => 'pending', 'source' => 'community_submission'],
            ['name' => 'Angono Lakeside Arts Park', 'slug' => 'angono-lakeside-arts-park', 'province' => 'Rizal', 'city' => 'Angono', 'category' => 'Culture', 'status' => 'pending', 'source' => 'community_submission'],
            ['name' => 'Calatagan Reef Shore', 'slug' => 'calatagan-reef-shore', 'province' => 'Batangas', 'city' => 'Calatagan', 'category' => 'Nature', 'status' => 'pending', 'source' => 'community_submission'],
            ['name' => 'Daranak Falls', 'slug' => 'daranak-falls', 'province' => 'Rizal', 'city' => 'Tanay', 'category' => 'Nature', 'status' => 'approved', 'source' => 'curated'],
            ['name' => 'Cawa-Cawa Boulevard', 'slug' => 'cawa-cawa-boulevard', 'province' => 'Cavite', 'city' => 'Bacoor', 'category' => 'Leisure', 'status' => 'approved', 'source' => 'curated'],
            ['name' => 'Enchanted Kingdom', 'slug' => 'enchanted-kingdom', 'province' => 'Laguna', 'city' => 'Sta. Rosa', 'category' => 'Entertainment', 'status' => 'approved', 'source' => 'curated'],
            ['name' => 'Unverified Campsite X', 'slug' => 'unverified-campsite-x', 'province' => 'Batangas', 'city' => 'Lipa', 'category' => 'Adventure', 'status' => 'rejected', 'source' => 'community_submission'],
        ];

        $allDestinations = collect($destinationsData)->map(function (array $destinationRow, int $index) use ($demoTravelers, $admin) {
            $creator = $demoTravelers[$index % $demoTravelers->count()];
            $imageMap = [
                'nasugbu-beach' => '/images/locations/beach.jpg',
                'caleruega-retreat-center' => '/images/locations/caleruega.jpg',
                'mt-cristobal-trail' => '/images/locations/quezon.jpg',
                'pansol-hot-springs' => '/images/locations/pansol.jpg',
                'daranak-falls' => '/images/locations/daranak-falls.jpg',
                'cawa-cawa-boulevard' => '/images/locations/cavite.jpg',
                'enchanted-kingdom' => '/images/locations/enchanted-kingdom.jpg',
                'unverified-campsite-x' => '/images/locations/batangas.jpg',
            ];

            return Destination::updateOrCreate(
                ['slug' => $destinationRow['slug']],
                [
                    'created_by' => $creator->id,
                    'approved_by' => $destinationRow['status'] === 'approved' ? $admin->id : null,
                    'name' => $destinationRow['name'],
                    'category' => $destinationRow['category'],
                    'region' => 'CALABARZON',
                    'province' => $destinationRow['province'],
                    'city' => $destinationRow['city'],
                    'cover_image_url' => $imageMap[$destinationRow['slug']] ?? '/images/locations/calabarzon.jpg',
                    'short_description' => 'Sample '.$destinationRow['category'].' destination for UI and moderation demos.',
                    'description' => 'Detailed destination entry used for moderation, reviews, and itinerary linking.',
                    'tags' => [strtolower($destinationRow['category']), 'calabarzon', 'demo'],
                    'estimated_cost_min' => 600 + ($index * 100),
                    'estimated_cost_max' => 2000 + ($index * 250),
                    'visit_duration_hours' => 4,
                    'source_type' => $destinationRow['source'],
                    'moderation_status' => $destinationRow['status'],
                    'approved_at' => $destinationRow['status'] === 'approved' ? now()->subDays(4) : null,
                    'is_featured' => $destinationRow['status'] === 'approved',
                ]
            );
        })->values();

        $packageSeeds = [
            ['slug' => 'taal-volcano-hiking-package', 'title' => 'Taal Volcano Hiking Package', 'agency' => 'sinik-travel-and-tours', 'status' => 'approved', 'visibility' => 'published', 'type' => 'Adventure'],
            ['slug' => 'laiya-beach-getaway', 'title' => 'Laiya Beach Getaway', 'agency' => 'sinik-travel-and-tours', 'status' => 'approved', 'visibility' => 'published', 'type' => 'Leisure'],
            ['slug' => 'mt-cristobal-challenge', 'title' => 'Mt. Cristobal Challenge', 'agency' => 'sinik-travel-and-tours', 'status' => 'pending', 'visibility' => 'published', 'type' => 'Hiking'],
            ['slug' => 'batangas-heritage-tour', 'title' => 'Batangas Heritage Tour', 'agency' => 'sinik-travel-and-tours', 'status' => 'approved', 'visibility' => 'draft', 'type' => 'Culture'],
            ['slug' => 'metro-food-loop', 'title' => 'Metro Food Loop', 'agency' => 'exploreph', 'status' => 'pending', 'visibility' => 'published', 'type' => 'Food'],
            ['slug' => 'laguna-hot-springs-tour', 'title' => 'Laguna Hot Springs Tour', 'agency' => 'island-adventures-ph', 'status' => 'approved', 'visibility' => 'published', 'type' => 'Leisure'],
            ['slug' => 'budget-cavite-walk', 'title' => 'Budget Cavite Walk', 'agency' => 'unverified-tour-co', 'status' => 'rejected', 'visibility' => 'draft', 'type' => 'Budget'],
        ];

        $packages = collect($packageSeeds)->map(function (array $packageRow, int $index) use ($agencies, $allDestinations, $admin) {
            $agencyProfile = $agencies->first(fn ($agency) => $agency['profile']->slug === $packageRow['agency'])['profile'];

            $package = AgencyPackage::updateOrCreate(
                ['slug' => $packageRow['slug']],
                [
                    'agency_profile_id' => $agencyProfile->id,
                    'title' => $packageRow['title'],
                    'description' => 'Demo package for '.$packageRow['type'].' travelers with flexible day plans.',
                    'package_type' => $packageRow['type'].' Tour',
                    'price_from' => 1800 + ($index * 600),
                    'price_to' => 3200 + ($index * 800),
                    'duration_days' => 1 + ($index % 3),
                    'destination_coverage' => $allDestinations->shuffle()->take(2)->pluck('name')->values()->all(),
                    'feature_tags' => [strtolower($packageRow['type']), 'calabarzon', 'guided'],
                    'contact_link' => $agencyProfile->contact_link,
                    'visibility_status' => $packageRow['visibility'],
                    'moderation_status' => $packageRow['status'],
                ]
            );

            AgencyPackageHistory::updateOrCreate(
                [
                    'agency_package_id' => $package->id,
                    'event_type' => 'moderated_by_admin',
                ],
                [
                    'changed_by' => $admin->id,
                    'before' => ['moderation_status' => 'pending'],
                    'after' => [
                        'moderation_status' => $packageRow['status'],
                        'visibility_status' => $packageRow['visibility'],
                    ],
                ]
            );

            return $package;
        })->values();

        $itinerarySeeds = [
            ['title' => 'Angono Art Town Day Trip', 'days' => 1, 'status' => 'approved', 'scope' => 'Angono, Rizal'],
            ['title' => '3-Day Batangas Adventure', 'days' => 3, 'status' => 'pending', 'scope' => 'Batangas'],
            ['title' => 'Quezon Province Weekend Escape', 'days' => 2, 'status' => 'pending', 'scope' => 'Quezon'],
            ['title' => 'Cavite Historical Trail', 'days' => 1, 'status' => 'pending', 'scope' => 'Cavite'],
            ['title' => 'Laguna Hot Springs Circuit', 'days' => 2, 'status' => 'pending', 'scope' => 'Laguna'],
            ['title' => 'Rizal Mountain and Museum Combo', 'days' => 2, 'status' => 'pending', 'scope' => 'Rizal'],
            ['title' => 'Quezon Food and Faith Trail', 'days' => 2, 'status' => 'pending', 'scope' => 'Quezon'],
            ['title' => 'Cavite Coffee and Coastal Drive', 'days' => 2, 'status' => 'pending', 'scope' => 'Cavite'],
            ['title' => 'Batangas Family Day Out Itinerary', 'days' => 1, 'status' => 'pending', 'scope' => 'Batangas'],
            ['title' => 'Laguna Waterfalls and Heritage Route', 'days' => 3, 'status' => 'pending', 'scope' => 'Laguna'],
            ['title' => 'Rizal Art Loop and Lakeside Stops', 'days' => 2, 'status' => 'pending', 'scope' => 'Rizal'],
            ['title' => 'Southern Quezon Coastal Weekend', 'days' => 2, 'status' => 'pending', 'scope' => 'Quezon'],
            ['title' => 'Cavite Highlands Quick Escape', 'days' => 1, 'status' => 'pending', 'scope' => 'Cavite'],
            ['title' => 'Rizal Ecotrail Day Trip', 'days' => 1, 'status' => 'approved', 'scope' => 'Rizal'],
            ['title' => 'Pagsanjan Falls Journey', 'days' => 2, 'status' => 'rejected', 'scope' => 'Laguna'],
        ];

        $itineraries = collect($itinerarySeeds)->map(function (array $itineraryRow, int $index) use ($demoTravelers, $admin, $allDestinations) {
            $travelerUser = $demoTravelers[$index % $demoTravelers->count()];
            $itinerary = Itinerary::updateOrCreate(
                ['title' => $itineraryRow['title'], 'user_id' => $travelerUser->id],
                [
                    'summary' => 'Demo itinerary for '.$itineraryRow['scope'].' with curated stops.',
                    'destination_scope' => $itineraryRow['scope'].', CALABARZON',
                    'total_days' => $itineraryRow['days'],
                    'budget_min' => 2500,
                    'budget_max' => 9000,
                    'travel_pace' => 'balanced',
                    'traveler_profile_snapshot' => ['traveler' => $travelerUser->name],
                    'recommendation_vector' => ['interests' => ['nature', 'food_dining'], 'travel_style' => 'balanced_mix'],
                    'estimated_budget' => ['transport' => 1500, 'food' => 2200, 'fees' => 1200],
                    'source_type' => 'community_submission',
                    'visibility' => $index % 2 === 0 ? 'public' : 'private',
                    'moderation_status' => $itineraryRow['status'],
                    'approved_by' => $itineraryRow['status'] === 'approved' ? $admin->id : null,
                    'approved_at' => $itineraryRow['status'] === 'approved' ? now()->subDays(2) : null,
                ]
            );

            for ($dayNum = 1; $dayNum <= $itineraryRow['days']; $dayNum++) {
                $day = ItineraryDay::updateOrCreate(
                    ['itinerary_id' => $itinerary->id, 'day_number' => $dayNum],
                    [
                        'title' => 'Day '.$dayNum.' Plan',
                        'notes' => 'Morning to evening route with balanced activities.',
                        'estimated_budget' => 1200 + ($dayNum * 350),
                    ]
                );

                $dayDestinations = $allDestinations->shuffle()->take(3)->values();
                foreach ($dayDestinations as $stopIndex => $destination) {
                    ItineraryStop::updateOrCreate(
                        ['itinerary_day_id' => $day->id, 'stop_order' => $stopIndex + 1],
                        [
                            'destination_id' => $destination->id,
                            'title' => $destination->name,
                            'stop_type' => $stopIndex === 1 ? 'meal' : 'destination',
                            'start_time' => sprintf('%02d:00', 7 + ($stopIndex * 4)),
                            'end_time' => sprintf('%02d:00', 10 + ($stopIndex * 4)),
                            'notes' => 'Planned stop in '.$destination->city.', '.$destination->province.'.',
                            'estimated_cost' => 350 + ($stopIndex * 300),
                        ]
                    );
                }
            }

            return $itinerary;
        })->values();

        $reviewSnippets = [
            ['rating' => 5, 'review' => 'Found a new favorite spot, very relaxing and clean.'],
            ['rating' => 4, 'review' => 'Great place and very accessible for weekend trips.'],
            ['rating' => 5, 'review' => 'Beautiful scenery and friendly local guides.'],
            ['rating' => 3, 'review' => 'Good destination but can get crowded during weekends.'],
        ];

        foreach ($demoTravelers as $travelerIndex => $travelerUser) {
            foreach ($allDestinations->take(3) as $destinationIndex => $destination) {
                $snippet = $reviewSnippets[($travelerIndex + $destinationIndex) % count($reviewSnippets)];

                DestinationReview::updateOrCreate(
                    [
                        'destination_id' => $destination->id,
                        'user_id' => $travelerUser->id,
                    ],
                    [
                        'rating' => $snippet['rating'],
                        'review' => $snippet['review'],
                        'moderation_status' => 'approved',
                    ]
                );
            }
        }

        foreach ($packages as $index => $package) {
            $agencyProfile = $package->agencyProfile;
            Referral::updateOrCreate(
                [
                    'agency_profile_id' => $agencyProfile->id,
                    'agency_package_id' => $package->id,
                    'source_page' => 'traveler.itineraries.show',
                ],
                [
                    'traveler_id' => $demoTravelers[$index % $demoTravelers->count()]->id,
                    'itinerary_id' => $itineraries[$index % $itineraries->count()]->id,
                    'destination_id' => $allDestinations[$index % $allDestinations->count()]->id,
                    'channel' => 'contact_redirect',
                    'clicked_at' => now()->subDays(10 - min(9, $index)),
                    'metadata' => ['match_score' => 60 + ($index * 5)],
                ]
            );
        }

        $this->call(MinimumDemoDataSeeder::class);
    }
}
