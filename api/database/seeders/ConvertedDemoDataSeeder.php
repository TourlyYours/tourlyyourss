<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\AgencyPackage;
use App\Models\AgencyPackageHistory;
use App\Models\AgencyProfile;
use App\Models\Destination;
use App\Models\Itinerary;
use App\Models\ItineraryDay;
use App\Models\Referral;
use App\Models\TravelerProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ConvertedDemoDataSeeder extends Seeder
{
    private const PASSWORD = 'password';

    public function run(): void
    {
        $admin = $this->seedAdmin();
        [$fixedTraveler, $fixedAgency] = $this->seedFixedLogins($admin);

        $this->cleanupManagedDemoUsers();
        $travelers = $this->seedTravelers();
        $agencies = $this->seedAgencies($admin);
        $this->cleanupManagedDestinations();
        $destinations = $this->seedDestinations($admin);
        $packages = $this->seedPackages($agencies, $admin);

        $this->seedFixedTravelerItineraries($fixedTraveler, $destinations);
        $this->seedFixedAgencyPackages($fixedAgency, $admin);
        $this->seedItineraries($travelers, $destinations);
        $this->seedReferrals($travelers, $packages);
    }

    private function seedAdmin(): User
    {
        return User::updateOrCreate(
            ['email' => 'admin@tourlyyours.test'],
            [
                'name' => 'TourlyYours Admin',
                'role' => UserRole::Admin,
                'account_status' => 'active',
                'profile_completed' => true,
                'email_verified_at' => now(),
                'password' => Hash::make(self::PASSWORD),
            ]
        );
    }

    private function seedFixedLogins(User $admin): array
    {
        $traveler = User::updateOrCreate(
            ['email' => 'traveler@tourlyyours.test'],
            [
                'name' => 'Sample Traveler',
                'role' => UserRole::Traveler,
                'account_status' => 'active',
                'profile_completed' => true,
                'email_verified_at' => now(),
                'password' => Hash::make(self::PASSWORD),
            ]
        );

        TravelerProfile::updateOrCreate(
            ['user_id' => $traveler->id],
            [
                'personality_type' => 'Balanced Explorer',
                'travel_pace' => 'balanced',
                'budget_preference' => 'mid-range',
                'trip_intensity' => 'moderate',
                'activity_preferences' => ['culture_heritage', 'food_dining', 'relaxation_spa'],
                'travel_styles' => ['balanced_mix'],
                'questionnaire_answers' => [
                    'travel_style' => 'balanced_mix',
                    'interests' => ['culture_heritage', 'food_dining', 'relaxation_spa'],
                ],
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
                'password' => Hash::make(self::PASSWORD),
            ]
        );

        $agencyProfile = AgencyProfile::updateOrCreate(
            ['user_id' => $agencyUser->id],
            [
                'agency_name' => 'CALABARZON Trails and Tours',
                'slug' => 'calabarzon-trails-and-tours',
                'contact_person' => 'Sample Agency Owner',
                'phone' => '+63 900 000 0000',
                'website' => 'https://calabarzon-trails-and-tours.test',
                'contact_link' => 'https://m.me/calabarzontrails',
                'province' => 'Batangas',
                'business_address' => 'Lipa City, Batangas',
                'description' => 'General demo agency for quick login-based testing across CALABARZON routes.',
                'verification_status' => 'approved',
                'verified_by' => $admin->id,
                'verified_at' => now(),
                'verification_submitted_at' => now()->subWeek(),
                'business_license_path' => 'agency/licenses/calabarzon-trails-and-tours.pdf',
            ]
        );

        return [$traveler, $agencyProfile];
    }

    private function seedTravelers(): Collection
    {
        return collect($this->travelerRows())->map(function (array $travelerRow) {
            $user = User::updateOrCreate(
                ['email' => $travelerRow['email']],
                [
                    'name' => $travelerRow['name'],
                    'role' => UserRole::Traveler,
                    'account_status' => 'active',
                    'profile_completed' => true,
                    'email_verified_at' => now(),
                    'password' => Hash::make(self::PASSWORD),
                ]
            );

            TravelerProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'personality_type' => $travelerRow['personality_type'],
                    'travel_pace' => $this->normalizeTravelPace($travelerRow['travel_pace']),
                    'budget_preference' => $this->normalizeBudgetPreference($travelerRow['budget_preference']),
                    'trip_intensity' => $this->normalizeTripIntensity($travelerRow['trip_intensity']),
                    'activity_preferences' => $travelerRow['activity_preferences'],
                    'travel_styles' => [$travelerRow['travel_style']],
                    'questionnaire_answers' => [
                        'travel_style' => $travelerRow['travel_style'],
                        'interests' => $travelerRow['activity_preferences'],
                    ],
                ]
            );

            return $user;
        });
    }

    private function seedAgencies(User $admin): Collection
    {
        return collect($this->agencyRows())->map(function (array $agencyRow, int $index) use ($admin) {
            $email = sprintf('agency%d@tourlyyours.test', $index + 1);
            $owner = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $agencyRow['agency_name'],
                    'role' => UserRole::TravelAgency,
                    'account_status' => 'active',
                    'profile_completed' => true,
                    'email_verified_at' => now(),
                    'password' => Hash::make(self::PASSWORD),
                ]
            );

            $profile = AgencyProfile::updateOrCreate(
                ['user_id' => $owner->id],
                [
                    'agency_name' => $agencyRow['agency_name'],
                    'slug' => $agencyRow['slug'],
                    'contact_person' => $agencyRow['contact_person'],
                    'phone' => $agencyRow['phone'],
                    'website' => 'https://'.$agencyRow['slug'].'.test',
                    'contact_link' => 'https://m.me/'.Str::of($agencyRow['slug'])->replace('-', '')->value(),
                    'province' => $agencyRow['province'],
                    'business_address' => $agencyRow['business_address'],
                    'description' => $agencyRow['description'],
                    'verification_status' => 'approved',
                    'verified_by' => $admin->id,
                    'verified_at' => now(),
                    'verification_submitted_at' => now()->subWeek(),
                    'business_license_path' => 'agency/licenses/'.$agencyRow['slug'].'.pdf',
                ]
            );

            return $profile;
        });
    }

    private function seedDestinations(User $admin): Collection
    {
        return collect($this->destinationRows())->map(function (array $destinationRow) use ($admin) {
            return Destination::updateOrCreate(
                ['slug' => $destinationRow['slug']],
                [
                    'created_by' => $admin->id,
                    'approved_by' => $admin->id,
                    'name' => $destinationRow['name'],
                    'category' => $destinationRow['category'],
                    'region' => 'CALABARZON',
                    'province' => $destinationRow['province'],
                    'city' => $destinationRow['city'],
                    'short_description' => $destinationRow['short_description'],
                    'description' => $destinationRow['description'],
                    'tags' => $destinationRow['tags'],
                    'estimated_cost_min' => $destinationRow['estimated_cost_min'],
                    'estimated_cost_max' => $destinationRow['estimated_cost_max'],
                    'visit_duration_hours' => $destinationRow['visit_duration_hours'],
                    'source_type' => 'curated',
                    'moderation_status' => 'approved',
                    'approved_at' => now(),
                    'is_featured' => $destinationRow['is_featured'],
                ]
            );
        });
    }

    private function seedPackages(Collection $agencies, User $admin): Collection
    {
        $agencyMap = $agencies->keyBy('slug');

        return collect($this->packageRows())->map(function (array $packageRow) use ($agencyMap, $admin) {
            /** @var AgencyProfile $agency */
            $agency = $agencyMap->get($packageRow['agency_slug']);

            $package = AgencyPackage::updateOrCreate(
                ['slug' => $packageRow['slug']],
                [
                    'agency_profile_id' => $agency->id,
                    'title' => $packageRow['title'],
                    'description' => $packageRow['description'],
                    'package_type' => $packageRow['package_type'],
                    'price_from' => $packageRow['price_from'],
                    'price_to' => $packageRow['price_to'],
                    'duration_days' => $packageRow['duration_days'],
                    'destination_coverage' => $packageRow['destination_coverage'],
                    'feature_tags' => $packageRow['feature_tags'],
                    'contact_link' => 'https://m.me/'.Str::of($agency->slug)->replace('-', '')->value(),
                    'visibility_status' => 'published',
                    'moderation_status' => 'approved',
                    'is_featured' => $packageRow['is_featured'],
                ]
            );

            AgencyPackageHistory::query()->where('agency_package_id', $package->id)->delete();
            AgencyPackageHistory::create([
                'agency_package_id' => $package->id,
                'changed_by' => $admin->id,
                'event_type' => 'seed_created',
                'before' => null,
                'after' => [
                    'moderation_status' => 'approved',
                    'visibility_status' => 'published',
                    'price_from' => $package->price_from,
                    'price_to' => $package->price_to,
                ],
            ]);

            return $package->fresh('agencyProfile');
        });
    }

    private function seedFixedTravelerItineraries(User $traveler, Collection $destinations): void
    {
        $rows = [
            $this->buildItineraryBlueprint(
                'Sample CALABARZON Heritage Weekend',
                'Laguna',
                'balanced_mix',
                ['culture_heritage', 'food_dining', 'relaxation_spa'],
                $this->findPackageRowsByProvince('Laguna')->first(),
                true,
                'Balanced Explorer'
            ),
            $this->buildItineraryBlueprint(
                'Sample Rizal Art and Nature Day',
                'Rizal',
                'balanced_mix',
                ['culture_heritage', 'food_dining', 'relaxation_spa'],
                $this->findPackageRowsByProvince('Rizal')->first(),
                false,
                'Balanced Explorer'
            ),
            $this->buildItineraryBlueprint(
                'Sample Batangas Leisure Escape',
                'Batangas',
                'balanced_mix',
                ['culture_heritage', 'food_dining', 'relaxation_spa'],
                $this->findPackageRowsByProvince('Batangas')->values()->get(1),
                false,
                'Balanced Explorer'
            ),
        ];

        foreach ($rows as $row) {
            $itinerary = Itinerary::updateOrCreate(
                ['user_id' => $traveler->id, 'title' => $row['title']],
                [
                    'summary' => $row['summary'],
                    'destination_scope' => $row['destination_scope'],
                    'total_days' => $row['total_days'],
                    'budget_min' => $row['budget_min'],
                    'budget_max' => $row['budget_max'],
                    'travel_pace' => $row['travel_pace'],
                    'traveler_profile_snapshot' => [
                        'personality_type' => $row['personality_type'],
                        'travel_style' => $row['travel_style'],
                        'interests' => $row['interests'],
                    ],
                    'ai_context' => ['preferences' => $row['interests']],
                    'estimated_budget' => $row['estimated_budget'],
                    'recommendation_vector' => [
                        'travel_style' => $row['travel_style'],
                        'interests' => $row['interests'],
                        'destination_scope' => $row['recommendation_scope'],
                    ],
                    'visibility' => $row['visibility'],
                    'source_type' => 'ai_generated',
                    'moderation_status' => 'approved',
                    'approved_at' => now(),
                ]
            );

            $this->rewriteItineraryDaysAndStops($itinerary, $row['days'], $destinations);
        }
    }

    private function seedFixedAgencyPackages(AgencyProfile $agency, User $admin): void
    {
        $rows = [
            [
                'slug' => 'sample-laguna-heritage-escape',
                'title' => 'Sample Laguna Heritage Escape',
                'description' => 'Fixed demo package attached to the agency login for quick UI testing.',
                'package_type' => 'Culture',
                'price_from' => 2800,
                'price_to' => 4800,
                'duration_days' => 2,
                'destination_coverage' => ['Pila Heritage Town', 'Nagcarlan Underground Cemetery', 'Seven Lakes of San Pablo'],
                'feature_tags' => ['culture heritage', 'food dining', 'relaxation spa'],
                'is_featured' => true,
            ],
            [
                'slug' => 'sample-batangas-hiking-escape',
                'title' => 'Sample Batangas Hiking Escape',
                'description' => 'Fixed demo hiking package attached to the agency login.',
                'package_type' => 'Hiking',
                'price_from' => 3200,
                'price_to' => 5600,
                'duration_days' => 2,
                'destination_coverage' => ['Mount Batulao', 'Mount Maculot'],
                'feature_tags' => ['mountain hiking', 'viewpoint', 'local meals'],
                'is_featured' => false,
            ],
        ];

        foreach ($rows as $row) {
            $package = AgencyPackage::updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'agency_profile_id' => $agency->id,
                    'title' => $row['title'],
                    'description' => $row['description'],
                    'package_type' => $row['package_type'],
                    'price_from' => $row['price_from'],
                    'price_to' => $row['price_to'],
                    'duration_days' => $row['duration_days'],
                    'destination_coverage' => $row['destination_coverage'],
                    'feature_tags' => $row['feature_tags'],
                    'contact_link' => 'https://m.me/calabarzontrails',
                    'visibility_status' => 'published',
                    'moderation_status' => 'approved',
                    'is_featured' => $row['is_featured'],
                ]
            );

            AgencyPackageHistory::query()->where('agency_package_id', $package->id)->delete();
            AgencyPackageHistory::create([
                'agency_package_id' => $package->id,
                'changed_by' => $admin->id,
                'event_type' => 'seed_created',
                'before' => null,
                'after' => ['moderation_status' => 'approved', 'visibility_status' => 'published'],
            ]);
        }
    }

    private function seedItineraries(Collection $travelers, Collection $destinations): void
    {
        $travelersByName = $travelers->keyBy('name');

        foreach ($this->itineraryRows() as $row) {
            /** @var User $traveler */
            $traveler = $travelersByName->get($row['traveler_name']);

            $itinerary = Itinerary::updateOrCreate(
                ['user_id' => $traveler->id, 'title' => $row['title']],
                [
                    'summary' => $row['summary'],
                    'destination_scope' => $row['destination_scope'],
                    'total_days' => $row['total_days'],
                    'budget_min' => $row['budget_min'],
                    'budget_max' => $row['budget_max'],
                    'travel_pace' => $row['travel_pace'],
                    'traveler_profile_snapshot' => [
                        'personality_type' => $row['personality_type'],
                        'travel_style' => $row['travel_style'],
                        'interests' => $row['interests'],
                    ],
                    'ai_context' => [
                        'preferences' => $row['interests'],
                        'seed_package_title' => $row['package_title'],
                    ],
                    'estimated_budget' => $row['estimated_budget'],
                    'recommendation_vector' => [
                        'travel_style' => $row['travel_style'],
                        'interests' => $row['interests'],
                        'destination_scope' => $row['recommendation_scope'],
                    ],
                    'visibility' => $row['visibility'],
                    'source_type' => 'ai_generated',
                    'moderation_status' => 'approved',
                    'approved_at' => now(),
                ]
            );

            $this->rewriteItineraryDaysAndStops($itinerary, $row['days'], $destinations);
        }
    }

    private function rewriteItineraryDaysAndStops(Itinerary $itinerary, array $days, Collection $destinations): void
    {
        $destinationMap = $destinations->keyBy('name');
        $itinerary->days()->delete();

        foreach ($days as $dayRow) {
            $day = ItineraryDay::create([
                'itinerary_id' => $itinerary->id,
                'day_number' => $dayRow['day_number'],
                'title' => $dayRow['title'],
                'notes' => $dayRow['notes'],
                'estimated_budget' => $dayRow['estimated_budget'],
            ]);

            foreach ($dayRow['stops'] as $index => $stopRow) {
                $destination = $stopRow['destination_name'] ? $destinationMap->get($stopRow['destination_name']) : null;
                $day->stops()->create([
                    'destination_id' => $destination?->id,
                    'stop_order' => $index + 1,
                    'title' => $stopRow['title'],
                    'stop_type' => $stopRow['stop_type'],
                    'start_time' => $stopRow['start_time'],
                    'notes' => $stopRow['notes'],
                    'estimated_cost' => $stopRow['estimated_cost'],
                ]);
            }
        }
    }

    private function seedReferrals(Collection $travelers, Collection $packages): void
    {
        $travelersByName = $travelers->keyBy('name');
        $packagesByTitle = $packages->keyBy('title');
        $managedPackageIds = $packages->pluck('id');

        Referral::query()->whereIn('agency_package_id', $managedPackageIds)->delete();

        foreach ($this->referralRows() as $index => $row) {
            /** @var User $traveler */
            $traveler = $travelersByName->get($row['traveler_name']);
            /** @var AgencyPackage $package */
            $package = $packagesByTitle->get($row['package_title']);
            $itinerary = Itinerary::query()
                ->where('user_id', $traveler->id)
                ->where('title', $row['itinerary_title'])
                ->first();

            Referral::create([
                'traveler_id' => $traveler->id,
                'itinerary_id' => $itinerary?->id,
                'agency_profile_id' => $package->agency_profile_id,
                'agency_package_id' => $package->id,
                'channel' => $row['channel'],
                'source_page' => $row['source_page'],
                'clicked_at' => now()->subDays(($index % 7) + 1),
                'metadata' => ['context' => $row['context']],
            ]);
        }
    }

    private function cleanupManagedDemoUsers(): void
    {
        $travelerEmails = collect($this->travelerRows())->pluck('email')->all();

        User::query()
            ->where('role', UserRole::Traveler->value)
            ->where('email', 'like', 'traveler%@tourlyyours.test')
            ->whereNotIn('email', array_merge($travelerEmails, ['traveler@tourlyyours.test']))
            ->delete();

        $agencyEmails = collect($this->agencyRows())
            ->keys()
            ->map(fn (int $index) => sprintf('agency%d@tourlyyours.test', $index + 1))
            ->all();

        User::query()
            ->where('role', UserRole::TravelAgency->value)
            ->where('email', 'like', 'agency%@tourlyyours.test')
            ->whereNotIn('email', array_merge($agencyEmails, ['agency@tourlyyours.test']))
            ->delete();
    }

    private function cleanupManagedDestinations(): void
    {
        $expectedSlugs = collect($this->destinationRows())->pluck('slug')->all();

        Destination::query()
            ->where('region', 'CALABARZON')
            ->where('source_type', 'curated')
            ->whereNotIn('slug', $expectedSlugs)
            ->delete();
    }

    private function normalizeTravelPace(string $value): string
    {
        return match ($value) {
            'fast-paced', 'fast' => 'fast',
            'relaxed', 'easy' => 'relaxed',
            default => 'balanced',
        };
    }

    private function normalizeBudgetPreference(string $value): string
    {
        return match ($value) {
            'premium' => 'premium',
            'budget' => 'budget',
            default => 'mid-range',
        };
    }

    private function normalizeTripIntensity(string $value): string
    {
        return match ($value) {
            'high' => 'high',
            'low' => 'low',
            default => 'moderate',
        };
    }

    private function travelerRows(): array
    {
        return [
            ['name' => 'Mikaela Santos', 'email' => 'traveler1@tourlyyours.test', 'personality_type' => 'Nature-focused planner', 'travel_style' => 'adventurous', 'travel_pace' => 'fast-paced', 'budget_preference' => 'mid-range', 'trip_intensity' => 'high', 'activity_preferences' => ['mountain_hiking', 'beaches_islands', 'food_dining']],
            ['name' => 'Rafael Dizon', 'email' => 'traveler2@tourlyyours.test', 'personality_type' => 'Trail explorer', 'travel_style' => 'adventurous', 'travel_pace' => 'fast-paced', 'budget_preference' => 'budget', 'trip_intensity' => 'high', 'activity_preferences' => ['mountain_hiking', 'relaxation_spa', 'food_dining']],
            ['name' => 'Andrea Mercado', 'email' => 'traveler3@tourlyyours.test', 'personality_type' => 'Culture-loving foodie', 'travel_style' => 'balanced_mix', 'travel_pace' => 'balanced', 'budget_preference' => 'mid-range', 'trip_intensity' => 'medium', 'activity_preferences' => ['culture_heritage', 'food_dining', 'relaxation_spa']],
            ['name' => 'Paolo Reyes', 'email' => 'traveler4@tourlyyours.test', 'personality_type' => 'Weekend beach seeker', 'travel_style' => 'budget_friendly', 'travel_pace' => 'balanced', 'budget_preference' => 'budget', 'trip_intensity' => 'medium', 'activity_preferences' => ['beaches_islands', 'food_dining', 'relaxation_spa']],
            ['name' => 'Leah Villanueva', 'email' => 'traveler5@tourlyyours.test', 'personality_type' => 'Quiet nature traveler', 'travel_style' => 'balanced_mix', 'travel_pace' => 'balanced', 'budget_preference' => 'mid-range', 'trip_intensity' => 'medium', 'activity_preferences' => ['mountain_hiking', 'relaxation_spa', 'culture_heritage']],
            ['name' => 'Gabriel Tan', 'email' => 'traveler6@tourlyyours.test', 'personality_type' => 'Adventure photographer', 'travel_style' => 'adventurous', 'travel_pace' => 'fast-paced', 'budget_preference' => 'mid-range', 'trip_intensity' => 'high', 'activity_preferences' => ['mountain_hiking', 'beaches_islands', 'culture_heritage']],
            ['name' => 'Camille Navarro', 'email' => 'traveler7@tourlyyours.test', 'personality_type' => 'Comfort-first traveler', 'travel_style' => 'luxury_comfort', 'travel_pace' => 'relaxed', 'budget_preference' => 'premium', 'trip_intensity' => 'low', 'activity_preferences' => ['relaxation_spa', 'food_dining', 'culture_heritage']],
            ['name' => 'Nico Bautista', 'email' => 'traveler8@tourlyyours.test', 'personality_type' => 'Backpacker hiker', 'travel_style' => 'budget_friendly', 'travel_pace' => 'fast-paced', 'budget_preference' => 'budget', 'trip_intensity' => 'high', 'activity_preferences' => ['mountain_hiking', 'beaches_islands', 'food_dining']],
            ['name' => 'Trisha Lim', 'email' => 'traveler9@tourlyyours.test', 'personality_type' => 'Food trail enthusiast', 'travel_style' => 'balanced_mix', 'travel_pace' => 'balanced', 'budget_preference' => 'mid-range', 'trip_intensity' => 'medium', 'activity_preferences' => ['food_dining', 'culture_heritage', 'relaxation_spa']],
            ['name' => 'Joshua Garcia', 'email' => 'traveler10@tourlyyours.test', 'personality_type' => 'Mountain challenge seeker', 'travel_style' => 'adventurous', 'travel_pace' => 'fast-paced', 'budget_preference' => 'mid-range', 'trip_intensity' => 'high', 'activity_preferences' => ['mountain_hiking', 'beaches_islands', 'relaxation_spa']],
            ['name' => 'Sofia Cruz', 'email' => 'traveler11@tourlyyours.test', 'personality_type' => 'Heritage weekend planner', 'travel_style' => 'balanced_mix', 'travel_pace' => 'relaxed', 'budget_preference' => 'mid-range', 'trip_intensity' => 'low', 'activity_preferences' => ['culture_heritage', 'food_dining', 'relaxation_spa']],
            ['name' => 'Martin Chua', 'email' => 'traveler12@tourlyyours.test', 'personality_type' => 'Coastal road tripper', 'travel_style' => 'balanced_mix', 'travel_pace' => 'balanced', 'budget_preference' => 'mid-range', 'trip_intensity' => 'medium', 'activity_preferences' => ['beaches_islands', 'food_dining', 'culture_heritage']],
            ['name' => 'Danica Flores', 'email' => 'traveler13@tourlyyours.test', 'personality_type' => 'Spa and leisure traveler', 'travel_style' => 'luxury_comfort', 'travel_pace' => 'relaxed', 'budget_preference' => 'premium', 'trip_intensity' => 'low', 'activity_preferences' => ['relaxation_spa', 'food_dining', 'beaches_islands']],
            ['name' => 'Ethan Ramos', 'email' => 'traveler14@tourlyyours.test', 'personality_type' => 'Waterfall chaser', 'travel_style' => 'adventurous', 'travel_pace' => 'fast-paced', 'budget_preference' => 'budget', 'trip_intensity' => 'high', 'activity_preferences' => ['mountain_hiking', 'beaches_islands', 'relaxation_spa']],
            ['name' => 'Bianca Torres', 'email' => 'traveler15@tourlyyours.test', 'personality_type' => 'Family-friendly explorer', 'travel_style' => 'balanced_mix', 'travel_pace' => 'balanced', 'budget_preference' => 'mid-range', 'trip_intensity' => 'medium', 'activity_preferences' => ['culture_heritage', 'food_dining', 'beaches_islands']],
            ['name' => 'Kenji Morales', 'email' => 'traveler16@tourlyyours.test', 'personality_type' => 'Scenic viewpoint hunter', 'travel_style' => 'adventurous', 'travel_pace' => 'fast-paced', 'budget_preference' => 'mid-range', 'trip_intensity' => 'high', 'activity_preferences' => ['mountain_hiking', 'culture_heritage', 'food_dining']],
            ['name' => 'Alyssa Mendoza', 'email' => 'traveler17@tourlyyours.test', 'personality_type' => 'Island leisure traveler', 'travel_style' => 'luxury_comfort', 'travel_pace' => 'balanced', 'budget_preference' => 'premium', 'trip_intensity' => 'medium', 'activity_preferences' => ['beaches_islands', 'relaxation_spa', 'food_dining']],
            ['name' => 'Miguel Aquino', 'email' => 'traveler18@tourlyyours.test', 'personality_type' => 'Budget culture traveler', 'travel_style' => 'budget_friendly', 'travel_pace' => 'balanced', 'budget_preference' => 'budget', 'trip_intensity' => 'medium', 'activity_preferences' => ['culture_heritage', 'food_dining', 'mountain_hiking']],
            ['name' => 'Clarisse Ong', 'email' => 'traveler19@tourlyyours.test', 'personality_type' => 'Relaxed lake traveler', 'travel_style' => 'balanced_mix', 'travel_pace' => 'relaxed', 'budget_preference' => 'mid-range', 'trip_intensity' => 'low', 'activity_preferences' => ['relaxation_spa', 'food_dining', 'beaches_islands']],
            ['name' => 'Diego Castillo', 'email' => 'traveler20@tourlyyours.test', 'personality_type' => 'Rugged outdoor traveler', 'travel_style' => 'adventurous', 'travel_pace' => 'fast-paced', 'budget_preference' => 'budget', 'trip_intensity' => 'high', 'activity_preferences' => ['mountain_hiking', 'beaches_islands', 'culture_heritage']],
        ];
    }

    private function agencyRows(): array
    {
        return [
            ['agency_name' => 'Cavite Ridge Trails', 'slug' => 'cavite-ridge-trails', 'contact_person' => 'Marlon Javier', 'phone' => '+63 917 300 1101', 'province' => 'Cavite', 'business_address' => 'Tagaytay-Calamba Road, Tagaytay City, Cavite', 'description' => 'Hiking and ridge-view tours around Tagaytay, Maragondon, and upland Cavite.', 'focuses' => ['mountain_hiking', 'culture_heritage', 'relaxation_spa']],
            ['agency_name' => 'Ternate Coast Adventures', 'slug' => 'ternate-coast-adventures', 'contact_person' => 'Liza Manalo', 'phone' => '+63 918 220 3402', 'province' => 'Cavite', 'business_address' => 'Governor\'s Drive, Ternate, Cavite', 'description' => 'Coastal day trips, beach transfers, and nature escapes near Ternate and Maragondon.', 'focuses' => ['beaches_islands', 'mountain_hiking', 'relaxation_spa']],
            ['agency_name' => 'Laguna Falls and Forest Tours', 'slug' => 'laguna-falls-and-forest-tours', 'contact_person' => 'Rhea Alcantara', 'phone' => '+63 916 440 2103', 'province' => 'Laguna', 'business_address' => 'Pagsanjan Road, Pagsanjan, Laguna', 'description' => 'Nature packages focused on waterfalls, lake towns, and forest recreation in Laguna.', 'focuses' => ['mountain_hiking', 'relaxation_spa', 'food_dining']],
            ['agency_name' => 'Mount Makiling Eco Guides', 'slug' => 'mount-makiling-eco-guides', 'contact_person' => 'Dennis Pangan', 'phone' => '+63 915 800 4404', 'province' => 'Laguna', 'business_address' => 'Lopez Avenue, Los Baños, Laguna', 'description' => 'Guided hikes, hot spring stays, and educational nature tours around Mount Makiling.', 'focuses' => ['mountain_hiking', 'relaxation_spa', 'culture_heritage']],
            ['agency_name' => 'Batangas Blue Coast Travel', 'slug' => 'batangas-blue-coast-travel', 'contact_person' => 'Carla Dimaculangan', 'phone' => '+63 927 555 7805', 'province' => 'Batangas', 'business_address' => 'Bauan-Mabini Road, Mabini, Batangas', 'description' => 'Beach, island, and snorkeling-friendly packages in Mabini, Tingloy, and Nasugbu.', 'focuses' => ['beaches_islands', 'relaxation_spa', 'food_dining']],
            ['agency_name' => 'Batangas Summit Treks', 'slug' => 'batangas-summit-treks', 'contact_person' => 'Arvin Mendoza', 'phone' => '+63 917 900 7606', 'province' => 'Batangas', 'business_address' => 'JP Laurel Highway, Tanauan City, Batangas', 'description' => 'Mountain hiking packages covering Batulao, Maculot, and other Batangas trails.', 'focuses' => ['mountain_hiking', 'food_dining', 'culture_heritage']],
            ['agency_name' => 'Rizal Highlands Outdoor Co', 'slug' => 'rizal-highlands-outdoor-co', 'contact_person' => 'Jerome Santos', 'phone' => '+63 919 611 1707', 'province' => 'Rizal', 'business_address' => 'Manila East Road, Tanay, Rizal', 'description' => 'Adventure and hiking trips to Tanay, Pililla, and upland Rizal destinations.', 'focuses' => ['mountain_hiking', 'beaches_islands', 'culture_heritage']],
            ['agency_name' => 'Tanay Nature Circuit', 'slug' => 'tanay-nature-circuit', 'contact_person' => 'Mae Cordero', 'phone' => '+63 928 144 8808', 'province' => 'Rizal', 'business_address' => 'Sampaloc Road, Tanay, Rizal', 'description' => 'Budget-friendly nature circuits with waterfalls, caves, and mountain viewpoints.', 'focuses' => ['mountain_hiking', 'relaxation_spa', 'food_dining']],
            ['agency_name' => 'Quezon Heritage Journeys', 'slug' => 'quezon-heritage-journeys', 'contact_person' => 'Cecilia Roldan', 'phone' => '+63 922 744 9909', 'province' => 'Quezon', 'business_address' => 'Quezon Avenue, Lucena City, Quezon', 'description' => 'Heritage, pilgrimage, and food tours around Lucena, Tayabas, and Lucban.', 'focuses' => ['culture_heritage', 'food_dining', 'relaxation_spa']],
            ['agency_name' => 'Banahaw Footpath Travel', 'slug' => 'banahaw-footpath-travel', 'contact_person' => 'Renato Villareal', 'phone' => '+63 917 700 3310', 'province' => 'Quezon', 'business_address' => 'Lucban-Tayabas Road, Lucban, Quezon', 'description' => 'Pilgrimage, nature, and cultural routes near Mount Banahaw and Lucban.', 'focuses' => ['culture_heritage', 'mountain_hiking', 'relaxation_spa']],
            ['agency_name' => 'San Pablo Lakeside Escapes', 'slug' => 'san-pablo-lakeside-escapes', 'contact_person' => 'Donna Enriquez', 'phone' => '+63 918 410 1211', 'province' => 'Laguna', 'business_address' => 'Rizal Avenue, San Pablo City, Laguna', 'description' => 'Leisure tours around San Pablo’s lakes, food stops, and nearby nature parks.', 'focuses' => ['relaxation_spa', 'food_dining', 'culture_heritage']],
            ['agency_name' => 'Anilao Island Routes', 'slug' => 'anilao-island-routes', 'contact_person' => 'Marco Del Rosario', 'phone' => '+63 916 333 7712', 'province' => 'Batangas', 'business_address' => 'Anilao Port Road, Mabini, Batangas', 'description' => 'Coastal packages for beach travelers, island hopping, and relaxed seaside stays.', 'focuses' => ['beaches_islands', 'relaxation_spa', 'food_dining']],
            ['agency_name' => 'Quezon Coast and Farm Tours', 'slug' => 'quezon-coast-and-farm-tours', 'contact_person' => 'Irene Abcede', 'phone' => '+63 929 622 4513', 'province' => 'Quezon', 'business_address' => 'Maharlika Highway, Sariaya, Quezon', 'description' => 'Farm, beach, food, and heritage experiences in southern Quezon.', 'focuses' => ['beaches_islands', 'food_dining', 'culture_heritage']],
            ['agency_name' => 'Cavite Heritage and Leisure', 'slug' => 'cavite-heritage-and-leisure', 'contact_person' => 'Noel Sarabia', 'phone' => '+63 917 588 2214', 'province' => 'Cavite', 'business_address' => 'P. Burgos Avenue, Cavite City, Cavite', 'description' => 'Heritage walks, museum visits, and Tagaytay leisure add-ons.', 'focuses' => ['culture_heritage', 'relaxation_spa', 'food_dining']],
            ['agency_name' => 'Rizal Art and Nature Trips', 'slug' => 'rizal-art-and-nature-trips', 'contact_person' => 'Hazel Tuazon', 'phone' => '+63 918 705 6615', 'province' => 'Rizal', 'business_address' => 'Circumferential Road, Antipolo City, Rizal', 'description' => 'Art, pilgrimage, café, and nature combinations in Antipolo and Tanay.', 'focuses' => ['culture_heritage', 'food_dining', 'relaxation_spa']],
            ['agency_name' => 'Batangas Heritage Food Routes', 'slug' => 'batangas-heritage-food-routes', 'contact_person' => 'Jessa Lontok', 'phone' => '+63 918 221 1001', 'province' => 'Batangas', 'business_address' => 'Taal Poblacion, Batangas', 'description' => 'Batangas heritage walks, basilica visits, and culinary routes.', 'focuses' => ['culture_heritage', 'food_dining', 'relaxation_spa']],
            ['agency_name' => 'Laguna Wellness Retreats', 'slug' => 'laguna-wellness-retreats', 'contact_person' => 'Paula Natividad', 'phone' => '+63 919 331 2044', 'province' => 'Laguna', 'business_address' => 'Calamba Crossing, Laguna', 'description' => 'Comfortable escapes around hot springs, lakes, and easy cultural routes.', 'focuses' => ['relaxation_spa', 'food_dining', 'culture_heritage']],
            ['agency_name' => 'Laguna Heritage Trails Collective', 'slug' => 'laguna-heritage-trails-collective', 'contact_person' => 'Eli Zamora', 'phone' => '+63 917 663 1104', 'province' => 'Laguna', 'business_address' => 'Pila Town Center, Laguna', 'description' => 'Walking tours across heritage towns, artisan districts, and scenic lake stops.', 'focuses' => ['culture_heritage', 'food_dining', 'mountain_hiking']],
            ['agency_name' => 'Cavite Summit and Shrine Tours', 'slug' => 'cavite-summit-and-shrine-tours', 'contact_person' => 'Rico De Mesa', 'phone' => '+63 916 430 7788', 'province' => 'Cavite', 'business_address' => 'Silang Junction, Cavite', 'description' => 'Day trips built around scenic summits, retreat spaces, and Tagaytay viewpoints.', 'focuses' => ['mountain_hiking', 'culture_heritage', 'relaxation_spa']],
            ['agency_name' => 'Rizal Cafe and Peaks Travel Co', 'slug' => 'rizal-cafe-and-peaks-travel-co', 'contact_person' => 'Mica Bernardo', 'phone' => '+63 928 145 6670', 'province' => 'Rizal', 'business_address' => 'Antipolo Sumulong Highway, Rizal', 'description' => 'Cafe routes, art stops, and highland viewpoints around Antipolo and Tanay.', 'focuses' => ['food_dining', 'culture_heritage', 'mountain_hiking']],
            ['agency_name' => 'Quezon Island Hoppers Guild', 'slug' => 'quezon-island-hoppers-guild', 'contact_person' => 'Loren Gualberto', 'phone' => '+63 917 334 2291', 'province' => 'Quezon', 'business_address' => 'Mauban Port Area, Quezon', 'description' => 'Island day trips, beach camping, and coast-to-town escapes around Quezon.', 'focuses' => ['beaches_islands', 'relaxation_spa', 'food_dining']],
            ['agency_name' => 'Batangas Dive and Trek Co', 'slug' => 'batangas-dive-and-trek-co', 'contact_person' => 'Harold Rivera', 'phone' => '+63 919 544 4402', 'province' => 'Batangas', 'business_address' => 'Mabini Divers Road, Batangas', 'description' => 'Combines diving-friendly coastlines with ridge hikes and viewpoint loops.', 'focuses' => ['beaches_islands', 'mountain_hiking', 'relaxation_spa']],
            ['agency_name' => 'Rizal Pilgrimage and Art Routes', 'slug' => 'rizal-pilgrimage-and-art-routes', 'contact_person' => 'Anne Lucero', 'phone' => '+63 918 204 7718', 'province' => 'Rizal', 'business_address' => 'Antipolo Cathedral Drive, Rizal', 'description' => 'Pilgrimage stops, museums, and scenic food routes for slower-paced travelers.', 'focuses' => ['culture_heritage', 'food_dining', 'relaxation_spa']],
            ['agency_name' => 'Quezon Sierra Nature Trails', 'slug' => 'quezon-sierra-nature-trails', 'contact_person' => 'Tomas Salazar', 'phone' => '+63 916 115 3390', 'province' => 'Quezon', 'business_address' => 'Real Highway Junction, Quezon', 'description' => 'Waterfalls, mountain foothills, and coastal forests for adventure-first groups.', 'focuses' => ['mountain_hiking', 'beaches_islands', 'relaxation_spa']],
        ];
    }

    private function destinationRows(): array
    {
        $rows = [
            ['Mount Pico de Loro', 'mount-pico-de-loro', 'Mountain', 'Cavite', 'Maragondon', 'A popular Cavite hiking destination known for forest trails and dramatic summit views.', ['mountain hiking', 'nature', 'viewpoint'], 800, 1800, 8, true],
            ['Mount Marami', 'mount-marami', 'Mountain', 'Cavite', 'Maragondon', 'A rugged day hike with open grassland scenery and rocky summit formations.', ['mountain hiking', 'adventure', 'nature'], 700, 1600, 8, true],
            ['Corregidor Island', 'corregidor-island', 'Culture', 'Cavite', 'Cavite City', 'Historic island fortress with wartime ruins, memorials, tunnels, and coastal views.', ['culture heritage', 'island', 'history'], 2500, 4500, 8, true],
            ['Museo De La Salle', 'museo-de-la-salle', 'Museum', 'Cavite', 'Dasmariñas', 'A heritage museum showcasing 19th-century Filipino lifestyle and architecture.', ['culture heritage', 'museum', 'education'], 150, 500, 2, false],
            ['Sky Ranch Tagaytay', 'sky-ranch-tagaytay', 'Leisure', 'Cavite', 'Tagaytay City', 'A leisure park with rides, family attractions, and views of Taal Lake.', ['leisure', 'family', 'viewpoint'], 300, 1200, 4, false],
            ['People\'s Park in the Sky', 'peoples-park-in-the-sky', 'Leisure', 'Cavite', 'Tagaytay City', 'A high-elevation viewpoint and park overlooking Tagaytay and Taal Lake.', ['leisure', 'viewpoint', 'relaxation spa'], 200, 900, 3, false],
            ['Aguinaldo Shrine', 'aguinaldo-shrine', 'Culture', 'Cavite', 'Kawit', 'A major historical landmark tied to Philippine independence.', ['culture heritage', 'history', 'museum'], 100, 400, 2, false],
            ['Mount Makiling', 'mount-makiling', 'Mountain', 'Laguna', 'Los Baños', 'A forested mountain with biodiverse trails, mud springs, and challenging routes.', ['mountain hiking', 'forest', 'nature'], 500, 1500, 7, true],
            ['Pagsanjan Falls', 'pagsanjan-falls', 'Waterfall', 'Laguna', 'Pagsanjan', 'A famous waterfall reached by river travel through a scenic gorge.', ['waterfall', 'adventure', 'nature'], 1500, 3000, 5, true],
            ['Hulugan Falls', 'hulugan-falls', 'Waterfall', 'Laguna', 'Luisiana', 'A tall waterfall reached by forested trails and local guide-assisted routes.', ['waterfall', 'mountain hiking', 'nature'], 500, 1200, 4, true],
            ['Seven Lakes of San Pablo', 'seven-lakes-of-san-pablo', 'Nature', 'Laguna', 'San Pablo City', 'A cluster of crater lakes ideal for scenic drives, food stops, and light nature trips.', ['nature', 'relaxation spa', 'food dining'], 400, 1200, 6, true],
            ['Nagcarlan Underground Cemetery', 'nagcarlan-underground-cemetery', 'Culture', 'Laguna', 'Nagcarlan', 'A historic cemetery and underground crypt from the Spanish colonial period.', ['culture heritage', 'history', 'architecture'], 100, 500, 2, true],
            ['Rizal Shrine Calamba', 'rizal-shrine-calamba', 'Museum', 'Laguna', 'Calamba City', 'The ancestral home museum of Jose Rizal with preserved historical exhibits.', ['culture heritage', 'museum', 'history'], 100, 400, 2, true],
            ['Pila Heritage Town', 'pila-heritage-town', 'Culture', 'Laguna', 'Pila', 'A historic town center with preserved ancestral houses and church-front plaza.', ['culture heritage', 'history', 'food dining'], 200, 800, 3, true],
            ['Paete Heritage Town', 'paete-heritage-town', 'Culture', 'Laguna', 'Paete', 'A heritage craft town known for woodcarving, local workshops, and slow cultural walks.', ['culture heritage', 'art', 'food dining'], 250, 900, 3, false],
            ['Caliraya Lake', 'caliraya-lake', 'Nature', 'Laguna', 'Lumban', 'A broad lake setting for scenic drives, boating, and easy nature escapes.', ['nature', 'relaxation spa', 'leisure'], 500, 1600, 5, false],
            ['Liliw Town Center', 'liliw-town-center', 'Food', 'Laguna', 'Liliw', 'A food and shopping stop known for local snacks, pastries, and footwear shops.', ['food dining', 'culture heritage', 'leisure'], 300, 1000, 4, false],
            ['Mount Batulao', 'mount-batulao', 'Mountain', 'Batangas', 'Nasugbu', 'A scenic beginner-to-intermediate hike with rolling ridges and open summit views.', ['mountain hiking', 'adventure', 'viewpoint'], 600, 1500, 6, true],
            ['Mount Maculot', 'mount-maculot', 'Mountain', 'Batangas', 'Cuenca', 'A classic Batangas hike known for the Rockies viewpoint over Taal Lake.', ['mountain hiking', 'viewpoint', 'nature'], 700, 1600, 6, true],
            ['Masasa Beach', 'masasa-beach', 'Beach', 'Batangas', 'Tingloy', 'A relaxed island beach destination with clear water and budget-friendly stays.', ['beaches islands', 'relaxation spa', 'nature'], 1200, 3000, 8, true],
            ['Sombrero Island', 'sombrero-island', 'Beach', 'Batangas', 'Tingloy', 'A small island near Anilao known for clear water, snorkeling, and beach picnics.', ['beaches islands', 'snorkeling', 'island'], 1800, 4000, 6, true],
            ['Taal Heritage Town', 'taal-heritage-town', 'Culture', 'Batangas', 'Taal', 'A heritage town with ancestral houses, basilica visits, and traditional crafts.', ['culture heritage', 'food dining', 'history'], 500, 1500, 5, true],
            ['Anilao', 'anilao', 'Beach', 'Batangas', 'Mabini', 'A coastal destination known for diving, snorkeling, resorts, and sunset views.', ['beaches islands', 'relaxation spa', 'adventure'], 2000, 6000, 8, true],
            ['Fantasy World', 'fantasy-world', 'Leisure', 'Batangas', 'Lemery', 'A castle-like leisure attraction popular for photography and road trip stops.', ['leisure', 'photography', 'family'], 500, 1200, 3, false],
            ['Fortune Island', 'fortune-island', 'Beach', 'Batangas', 'Nasugbu', 'An island escape known for cliffs, ruins, and wide open sea views.', ['beaches islands', 'adventure', 'viewpoint'], 2000, 4800, 8, true],
            ['Laiya Beach', 'laiya-beach', 'Beach', 'Batangas', 'San Juan', 'A classic Batangas beach strip with resorts, day-use cottages, and family-friendly waters.', ['beaches islands', 'relaxation spa', 'food dining'], 1500, 4200, 8, false],
            ['Mount Daraitan', 'mount-daraitan', 'Mountain', 'Rizal', 'Tanay', 'A challenging hike with limestone formations, forest trails, and river scenery.', ['mountain hiking', 'adventure', 'nature'], 900, 1800, 8, true],
            ['Tinipak River', 'tinipak-river', 'Nature', 'Rizal', 'Tanay', 'A scenic river with limestone boulders often paired with Mount Daraitan hikes.', ['nature', 'river', 'adventure'], 500, 1200, 4, true],
            ['Daranak Falls', 'daranak-falls', 'Waterfall', 'Rizal', 'Tanay', 'A popular waterfall destination with swimming areas and picnic spaces.', ['waterfall', 'nature', 'leisure'], 300, 900, 3, true],
            ['Pililla Wind Farm', 'pililla-wind-farm', 'Nature', 'Rizal', 'Pililla', 'A scenic viewpoint with wind turbines overlooking Laguna de Bay.', ['viewpoint', 'nature', 'photography'], 300, 900, 2, true],
            ['Pinto Art Museum', 'pinto-art-museum', 'Museum', 'Rizal', 'Antipolo City', 'A well-known art museum with galleries, gardens, and Mediterranean-style spaces.', ['culture heritage', 'museum', 'relaxation spa'], 300, 1000, 3, true],
            ['Antipolo Cathedral', 'antipolo-cathedral', 'Pilgrimage', 'Rizal', 'Antipolo City', 'A major pilgrimage site dedicated to Our Lady of Peace and Good Voyage.', ['pilgrimage', 'culture heritage', 'city'], 100, 500, 2, true],
            ['Masungi Georeserve', 'masungi-georeserve', 'Nature', 'Rizal', 'Baras', 'A protected landscape with rope trails, karst towers, and guided conservation walks.', ['mountain hiking', 'nature', 'adventure'], 1800, 3500, 6, true],
            ['Hinulugang Taktak', 'hinulugang-taktak', 'Waterfall', 'Rizal', 'Antipolo City', 'A restored waterfall park used for light nature visits and family side trips.', ['nature', 'waterfall', 'relaxation spa'], 150, 700, 2, false],
            ['Wawa Dam', 'wawa-dam', 'Nature', 'Rizal', 'Rodriguez', 'A riverside scenic area with limestone walls and quick adventure access.', ['nature', 'adventure', 'river'], 200, 900, 3, false],
            ['Mount Banahaw', 'mount-banahaw', 'Pilgrimage', 'Quezon', 'Dolores', 'A sacred mountain area known for pilgrimage routes, nature, and spiritual traditions.', ['pilgrimage', 'mountain hiking', 'culture heritage'], 700, 1800, 7, true],
            ['Kamay ni Hesus Shrine', 'kamay-ni-hesus-shrine', 'Pilgrimage', 'Quezon', 'Lucban', 'A pilgrimage site with a hilltop statue, healing church, and religious grounds.', ['pilgrimage', 'culture heritage', 'viewpoint'], 100, 600, 2, true],
            ['Lucban Town', 'lucban-town', 'Food', 'Quezon', 'Lucban', 'A colorful town known for pancit habhab, longganisa, crafts, and heritage streets.', ['food dining', 'culture heritage', 'leisure'], 500, 1500, 5, true],
            ['Villa Escudero Plantations and Resort', 'villa-escudero-plantations-and-resort', 'Culture', 'Quezon', 'Tiaong', 'A cultural and leisure destination with museum collections, plantation scenery, and dining by the falls.', ['culture heritage', 'food dining', 'relaxation spa'], 1800, 4500, 6, true],
            ['Cagbalete Island', 'cagbalete-island', 'Beach', 'Quezon', 'Mauban', 'A low-tide island route known for sandbars, cottage stays, and slow beach days.', ['beaches islands', 'relaxation spa', 'nature'], 1800, 4200, 8, true],
            ['Minor Basilica of Saint Michael the Archangel', 'minor-basilica-of-saint-michael-the-archangel', 'Culture', 'Quezon', 'Tayabas', 'A grand Tayabas church stop often paired with heritage and food day trips.', ['culture heritage', 'pilgrimage', 'history'], 150, 600, 2, false],
            ['Kamayan sa Palaisdaan', 'kamayan-sa-palaisdaan', 'Food', 'Quezon', 'Tayabas', 'A well-known dining destination for comfort food, ponds, and family-style group meals.', ['food dining', 'relaxation spa', 'family'], 700, 1800, 3, false],
            ['Real Coast and Falls Access', 'real-coast-and-falls-access', 'Nature', 'Quezon', 'Real', 'A gateway for waterfalls, beach camps, and nature-heavy day trips in eastern Quezon.', ['nature', 'beaches islands', 'adventure'], 800, 2200, 5, false],
        ];

        return collect($rows)->map(function (array $row) {
            return [
                'name' => $row[0],
                'slug' => $row[1],
                'category' => $row[2],
                'province' => $row[3],
                'city' => $row[4],
                'short_description' => $row[5],
                'description' => $row[5],
                'tags' => $row[6],
                'estimated_cost_min' => $row[7],
                'estimated_cost_max' => $row[8],
                'visit_duration_hours' => $row[9],
                'is_featured' => $row[10],
            ];
        })->all();
    }

    private function packageRows(): array
    {
        $destinations = collect($this->destinationRows());

        return collect($this->agencyRows())
            ->flatMap(function (array $agency, int $agencyIndex) use ($destinations) {
                $focuses = collect($agency['focuses'])
                    ->merge(['culture_heritage', 'food_dining', 'relaxation_spa'])
                    ->unique()
                    ->take(3)
                    ->values();

                return $focuses->map(function (string $focus, int $focusIndex) use ($agency, $agencyIndex, $destinations) {
                    $coverage = $this->pickDestinationsForFocus($destinations, $agency['province'], $focus, 2, $agencyIndex + $focusIndex);
                    $primary = $coverage->first();
                    $secondary = $coverage->get(1);
                    $packageType = $this->packageTypeForFocus($focus);
                    $slugBase = Str::slug($primary['name'] ?? $agency['agency_name']);

                    return [
                        'agency_slug' => $agency['slug'],
                        'slug' => sprintf('%s-%s-%d', $agency['slug'], $slugBase, $focusIndex + 1),
                        'title' => $this->packageTitleForFocus($focus, $primary['name'] ?? $agency['province'], $agency['province']),
                        'description' => $this->packageDescriptionForFocus($focus, $primary['name'] ?? $agency['province'], $secondary['name'] ?? null, $agency['province']),
                        'package_type' => $packageType,
                        'price_from' => $this->basePriceForFocus($focus) + ($agencyIndex * 90) + ($focusIndex * 250),
                        'price_to' => $this->basePriceForFocus($focus) + 1800 + ($agencyIndex * 120) + ($focusIndex * 350),
                        'duration_days' => $focus === 'relaxation_spa' || $focus === 'beaches_islands' ? 2 : ($focus === 'mountain_hiking' ? 1 + (($agencyIndex + $focusIndex) % 2) : 1),
                        'destination_coverage' => $coverage->pluck('name')->values()->all(),
                        'feature_tags' => $this->featureTagsForFocus($focus, $primary['category'] ?? 'Leisure', $agency['province']),
                        'is_featured' => $focusIndex === 0,
                        'province' => $agency['province'],
                        'focus' => $focus,
                    ];
                });
            })
            ->values()
            ->all();
    }

    private function itineraryRows(): array
    {
        $packageRows = collect($this->packageRows());
        $travelers = collect($this->travelerRows());
        $publicQuota = 14;

        return $travelers
            ->flatMap(function (array $traveler, int $travelerIndex) use ($packageRows, &$publicQuota) {
                $matches = $this->matchingPackagesForTraveler($packageRows, $traveler)
                    ->values()
                    ->take(3);

                return $matches->map(function (array $package, int $slot) use ($traveler, $travelerIndex, &$publicQuota) {
                    $scope = $package['province'];
                    $public = $slot === 0 && $publicQuota > 0;
                    if ($public) {
                        $publicQuota--;
                    }

                    $title = $this->itineraryTitleForPackage($traveler['travel_style'], $package['destination_coverage'][0] ?? $scope, $scope, $slot);

                    return $this->buildItineraryBlueprint(
                        $title,
                        $scope,
                        $traveler['travel_style'],
                        $traveler['activity_preferences'],
                        $package,
                        $public,
                        $traveler['personality_type'],
                        $traveler['name'],
                        $travelerIndex + $slot
                    );
                });
            })
            ->values()
            ->all();
    }

    private function referralRows(): array
    {
        return collect($this->itineraryRows())
            ->groupBy('traveler_name')
            ->flatMap(function (Collection $rows, string $travelerName) {
                return $rows->take(2)->values()->map(function (array $row, int $index) use ($travelerName) {
                    return [
                        'traveler_name' => $travelerName,
                        'itinerary_title' => $row['title'],
                        'package_title' => $row['package_title'],
                        'channel' => $index === 0 ? 'package_click' : 'contact_redirect',
                        'source_page' => $index === 0 ? 'recommendations page' : 'itinerary page',
                        'context' => sprintf(
                            '%s explored %s after seeing a scope and interest match for %s.',
                            $travelerName,
                            $row['package_title'],
                            $row['destination_scope']
                        ),
                    ];
                });
            })
            ->values()
            ->all();
    }

    private function buildItineraryBlueprint(
        string $title,
        string $scope,
        string $travelStyle,
        array $interests,
        ?array $packageRow,
        bool $public,
        string $personalityType,
        ?string $travelerName = null,
        int $seed = 0
    ): array {
        $coverage = collect($packageRow['destination_coverage'] ?? [])->filter()->values();
        $primaryDestination = (string) ($coverage->get(0) ?? $scope);
        $secondaryDestination = (string) ($coverage->get(1) ?? $primaryDestination);
        $daysCount = max(1, min(3, (int) ($packageRow['duration_days'] ?? 2)));
        $dailyBudget = max(1400, (int) round((($packageRow['price_from'] ?? 3200) + ($packageRow['price_to'] ?? 5200)) / max(2, $daysCount)));
        $days = [];

        for ($day = 1; $day <= $daysCount; $day++) {
            $mainDestination = $coverage->get(($day - 1) % max(1, $coverage->count()), $primaryDestination);
            $altDestination = $coverage->get($day % max(1, $coverage->count()), $secondaryDestination);
            $dayStops = [
                [
                    'title' => $mainDestination,
                    'stop_type' => $this->stopTypeForInterest($interests[0] ?? 'relaxation_spa'),
                    'start_time' => sprintf('%02d:00', 8 + (($day - 1) % 2)),
                    'notes' => sprintf('Start the day at %s, one of the key approved destinations for this %s itinerary.', $mainDestination, str_replace('_', ' ', $travelStyle)),
                    'estimated_cost' => max(150, (int) round($dailyBudget * 0.28)),
                    'destination_name' => $mainDestination,
                ],
            ];

            if ($altDestination !== $mainDestination) {
                $dayStops[] = [
                    'title' => $altDestination,
                    'stop_type' => $this->stopTypeForInterest($interests[1] ?? $interests[0] ?? 'food_dining'),
                    'start_time' => '11:30',
                    'notes' => sprintf('Continue toward %s to deepen the %s theme of the route.', $altDestination, str_replace('_', ' ', $interests[0] ?? 'travel')),
                    'estimated_cost' => max(150, (int) round($dailyBudget * 0.22)),
                    'destination_name' => $altDestination,
                ];
            }

            $dayStops[] = [
                'title' => sprintf('%s food stop', $scope),
                'stop_type' => 'food_stop',
                'start_time' => '13:30',
                'notes' => sprintf('Add a local dining stop inspired by %s.', $packageRow['title'] ?? 'regional highlights'),
                'estimated_cost' => max(200, (int) round($dailyBudget * 0.18)),
                'destination_name' => null,
            ];

            $dayStops[] = [
                'title' => $mainDestination,
                'stop_type' => 'viewpoint',
                'start_time' => '16:00',
                'notes' => sprintf('Wrap the day with a scenic or reflective stop around %s.', $mainDestination),
                'estimated_cost' => max(0, (int) round($dailyBudget * 0.1)),
                'destination_name' => $mainDestination,
            ];

            $days[] = [
                'day_number' => $day,
                'title' => sprintf('Day %d in %s', $day, $scope),
                'notes' => sprintf(
                    '%s day structured from approved destinations and agency package coverage for %s.',
                    ucfirst($this->normalizeTravelPace($travelStyle === 'adventurous' ? 'fast-paced' : ($travelStyle === 'luxury_comfort' ? 'relaxed' : 'balanced'))),
                    $packageRow['title'] ?? $scope
                ),
                'estimated_budget' => $dailyBudget,
                'stops' => $dayStops,
            ];
        }

        return [
            'traveler_name' => $travelerName,
            'title' => $title,
            'summary' => sprintf(
                'A %s itinerary around %s built from approved destinations and the %s package.',
                strtolower(str_replace('_', ' ', $travelStyle)),
                $scope,
                $packageRow['title'] ?? 'regional highlight'
            ),
            'destination_scope' => $scope,
            'recommendation_scope' => $scope,
            'total_days' => $daysCount,
            'budget_min' => max(1500, (int) ($packageRow['price_from'] ?? 3200) - 300),
            'budget_max' => max(2600, (int) ($packageRow['price_to'] ?? 5200) + 400),
            'travel_pace' => $this->normalizeTravelPace(match ($travelStyle) {
                'adventurous', 'budget_friendly' => 'fast-paced',
                'luxury_comfort' => 'relaxed',
                default => 'balanced',
            }),
            'travel_style' => $travelStyle,
            'personality_type' => $personalityType,
            'interests' => array_values(array_slice($interests, 0, 3)),
            'visibility' => $public ? 'public' : 'private',
            'estimated_budget' => [
                'transport' => max(900, (int) round((($packageRow['price_from'] ?? 3200) * 0.3))),
                'food' => max(1200, (int) round((($packageRow['price_from'] ?? 3200) * 0.25))),
                'fees' => max(800, (int) round((($packageRow['price_from'] ?? 3200) * 0.22))),
            ],
            'days' => $days,
            'package_title' => $packageRow['title'] ?? 'Regional package',
            'seed' => $seed,
        ];
    }

    private function matchingPackagesForTraveler(Collection $packageRows, array $traveler): Collection
    {
        $interestMap = collect($traveler['activity_preferences'])
            ->map(fn (string $interest) => str_replace('_', ' ', $interest))
            ->values();

        $matching = $packageRows->filter(function (array $package) use ($interestMap) {
            $haystack = strtolower(implode(' ', array_merge(
                [$package['package_type'], $package['province'], $package['title'], $package['focus'] ?? ''],
                $package['feature_tags'],
                $package['destination_coverage']
            )));

            return $interestMap->contains(fn (string $interest) => str_contains($haystack, strtolower($interest)));
        });

        if ($matching->count() < 3) {
            $matching = $matching->merge($packageRows)->unique('slug');
        }

        return $matching
            ->sortBy(function (array $package) use ($traveler) {
                return crc32($traveler['email'].$package['slug']);
            })
            ->values();
    }

    private function findPackageRowsByProvince(string $province): Collection
    {
        return collect($this->packageRows())->where('province', $province)->values();
    }

    private function pickDestinationsForFocus(Collection $destinations, string $province, string $focus, int $count, int $offset): Collection
    {
        $categoryMap = match ($focus) {
            'mountain_hiking' => ['Mountain', 'Nature', 'Waterfall'],
            'beaches_islands' => ['Beach', 'Leisure', 'Nature'],
            'culture_heritage' => ['Culture', 'Museum', 'Pilgrimage', 'Food'],
            'food_dining' => ['Food', 'Culture', 'Leisure'],
            'relaxation_spa' => ['Leisure', 'Nature', 'Beach', 'Food'],
            default => ['Leisure', 'Nature'],
        };

        $provinceMatches = $destinations
            ->where('province', $province)
            ->filter(fn (array $item) => in_array($item['category'], $categoryMap, true))
            ->values();

        $pool = $provinceMatches->count() >= $count
            ? $provinceMatches
            : $provinceMatches
                ->merge($destinations->filter(fn (array $item) => in_array($item['category'], $categoryMap, true))->values())
                ->unique('slug')
                ->values();

        return collect(range(0, $count - 1))
            ->map(fn (int $slot) => $pool->get(($offset + $slot) % max(1, $pool->count())))
            ->filter()
            ->values();
    }

    private function packageTypeForFocus(string $focus): string
    {
        return match ($focus) {
            'mountain_hiking' => 'Hiking',
            'beaches_islands' => 'Beach Leisure',
            'culture_heritage' => 'Culture Heritage',
            'food_dining' => 'Food Culture',
            'relaxation_spa' => 'Leisure Escape',
            default => 'Weekend Tour',
        };
    }

    private function packageTitleForFocus(string $focus, string $destinationName, string $province): string
    {
        return match ($focus) {
            'mountain_hiking' => $destinationName.' Summit Route',
            'beaches_islands' => $destinationName.' Coast Escape',
            'culture_heritage' => $province.' Heritage Circuit',
            'food_dining' => $province.' Food and Culture Route',
            'relaxation_spa' => $province.' Slow Travel Weekend',
            default => $destinationName.' Explorer Package',
        };
    }

    private function packageDescriptionForFocus(string $focus, string $primary, ?string $secondary, string $province): string
    {
        return match ($focus) {
            'mountain_hiking' => sprintf('A guided outdoor route centered on %s%s in %s.', $primary, $secondary ? " and {$secondary}" : '', $province),
            'beaches_islands' => sprintf('A coastal escape covering %s%s with relaxed seaside pacing.', $primary, $secondary ? " and {$secondary}" : ''),
            'culture_heritage' => sprintf('A heritage-focused route featuring %s%s and slow cultural discovery.', $primary, $secondary ? " plus {$secondary}" : ''),
            'food_dining' => sprintf('A food-forward itinerary around %s%s with strong local dining stops.', $primary, $secondary ? " and {$secondary}" : ''),
            'relaxation_spa' => sprintf('A comfort-oriented escape around %s%s for slower travel days.', $primary, $secondary ? " and {$secondary}" : ''),
            default => sprintf('A curated %s route across %s.', strtolower($province), $primary),
        };
    }

    private function featureTagsForFocus(string $focus, string $category, string $province): array
    {
        $normalizedCategory = strtolower($category);

        return match ($focus) {
            'mountain_hiking' => ['mountain hiking', 'nature', $normalizedCategory, strtolower($province)],
            'beaches_islands' => ['beaches islands', 'relaxation spa', $normalizedCategory, strtolower($province)],
            'culture_heritage' => ['culture heritage', 'history', $normalizedCategory, strtolower($province)],
            'food_dining' => ['food dining', 'local meals', $normalizedCategory, strtolower($province)],
            'relaxation_spa' => ['relaxation spa', 'leisure', $normalizedCategory, strtolower($province)],
            default => [$normalizedCategory, strtolower($province)],
        };
    }

    private function basePriceForFocus(string $focus): int
    {
        return match ($focus) {
            'mountain_hiking' => 2200,
            'beaches_islands' => 3400,
            'culture_heritage' => 2600,
            'food_dining' => 2400,
            'relaxation_spa' => 3000,
            default => 2500,
        };
    }

    private function stopTypeForInterest(string $interest): string
    {
        return match ($interest) {
            'mountain_hiking' => 'trailhead',
            'beaches_islands' => 'beach_stop',
            'culture_heritage' => 'heritage_stop',
            'food_dining' => 'food_stop',
            'relaxation_spa' => 'leisure_stop',
            default => 'activity',
        };
    }

    private function itineraryTitleForPackage(string $travelStyle, string $primaryDestination, string $scope, int $slot): string
    {
        $base = match ($slot) {
            0 => sprintf('%s %s Escape', $scope, $this->titleWord($travelStyle)),
            1 => sprintf('%s and Beyond Route', $primaryDestination),
            default => sprintf('%s Weekend Loop', $scope),
        };

        return Str::limit($base, 255, '');
    }

    private function titleWord(string $travelStyle): string
    {
        return match ($travelStyle) {
            'adventurous' => 'Adventure',
            'budget_friendly' => 'Budget',
            'luxury_comfort' => 'Leisure',
            default => 'Explorer',
        };
    }
}
