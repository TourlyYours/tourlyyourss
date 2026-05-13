<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\AgencyPackage;
use App\Models\AgencyPackageHistory;
use App\Models\AgencyProfile;
use App\Models\Destination;
use App\Models\Itinerary;
use App\Models\ItineraryDay;
use App\Models\ItineraryStop;
use App\Models\Referral;
use App\Models\TravelerProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MinimumDemoDataSeeder extends Seeder
{
    private const MIN_USERS = 20;

    private const MIN_AGENCIES = 20;

    private const MIN_APPROVED_DESTINATIONS = 20;

    private const MIN_COMMUNITY_ITINERARIES = 20;

    private const MIN_PACKAGES = 20;

    private const DESTINATION_POOL = [
        ['name' => 'Masungi Georeserve Trail', 'category' => 'Nature', 'province' => 'Rizal', 'city' => 'Baras'],
        ['name' => 'Mt. Batulao Summit Trail', 'category' => 'Adventure', 'province' => 'Batangas', 'city' => 'Nasugbu'],
        ['name' => 'Pico de Loro Cove', 'category' => 'Leisure', 'province' => 'Batangas', 'city' => 'Nasugbu'],
        ['name' => 'Kamay ni Hesus Pilgrimage Site', 'category' => 'Culture', 'province' => 'Quezon', 'city' => 'Lucban'],
        ['name' => 'Laiya White Beach Strip', 'category' => 'Beach', 'province' => 'Batangas', 'city' => 'San Juan'],
        ['name' => 'Pagsanjan Gorge River Route', 'category' => 'Adventure', 'province' => 'Laguna', 'city' => 'Pagsanjan'],
        ['name' => 'Nagcarlan Underground Cemetery', 'category' => 'Culture', 'province' => 'Laguna', 'city' => 'Nagcarlan'],
        ['name' => 'Paete Woodcarving District', 'category' => 'Culture', 'province' => 'Laguna', 'city' => 'Paete'],
        ['name' => 'Calatagan Sandbar Point', 'category' => 'Beach', 'province' => 'Batangas', 'city' => 'Calatagan'],
        ['name' => 'Talisay Lakefront Promenade', 'category' => 'Leisure', 'province' => 'Batangas', 'city' => 'Talisay'],
        ['name' => 'Tagaytay Ridge View Deck', 'category' => 'Leisure', 'province' => 'Cavite', 'city' => 'Tagaytay'],
        ['name' => 'Silang Coffee Heritage Route', 'category' => 'Food', 'province' => 'Cavite', 'city' => 'Silang'],
        ['name' => 'Ternate Marine Park Shoreline', 'category' => 'Beach', 'province' => 'Cavite', 'city' => 'Ternate'],
        ['name' => 'Carmona Birding Wetlands', 'category' => 'Nature', 'province' => 'Cavite', 'city' => 'Carmona'],
        ['name' => 'Lucena Baywalk Strip', 'category' => 'Leisure', 'province' => 'Quezon', 'city' => 'Lucena'],
        ['name' => 'Sampaloc Lake Cultural Walk', 'category' => 'Culture', 'province' => 'Laguna', 'city' => 'San Pablo'],
        ['name' => 'Pililla Wind Farm Lookout', 'category' => 'Nature', 'province' => 'Rizal', 'city' => 'Pililla'],
        ['name' => 'Caliraya Ridge Campsite', 'category' => 'Mountain', 'province' => 'Laguna', 'city' => 'Lumban'],
        ['name' => 'Taytay Tiangge Shopping Hub', 'category' => 'Leisure', 'province' => 'Rizal', 'city' => 'Taytay'],
        ['name' => 'Liliw Footwear Main Street', 'category' => 'Food', 'province' => 'Laguna', 'city' => 'Liliw'],
        ['name' => 'Mauban Island Jump-Off Port', 'category' => 'Beach', 'province' => 'Quezon', 'city' => 'Mauban'],
        ['name' => 'Infanta Pacific Coastline', 'category' => 'Beach', 'province' => 'Quezon', 'city' => 'Infanta'],
        ['name' => 'Tanay Forest Ridge Trail', 'category' => 'Mountain', 'province' => 'Rizal', 'city' => 'Tanay'],
        ['name' => 'Trece Martires Museum Block', 'category' => 'Culture', 'province' => 'Cavite', 'city' => 'Trece Martires'],
    ];

    private const ITINERARY_TITLES = [
        'Rizal Nature and Art Weekend',
        'Batangas Coast and Cafe Escape',
        'Laguna Heritage and Food Crawl',
        'Quezon Pilgrimage and Market Route',
        'Cavite Scenic Road Trip',
        'CALABARZON Barkada Adventure Loop',
        'Lucban and Tayabas Culture Day',
        'Tagaytay to Nasugbu Chill Run',
        'South Luzon Falls and Springs Tour',
        'Tanay Sunrise to Sunset Plan',
        'Laiya Beach and Bistro Weekend',
        'Pililla Windmills and River Lunch',
        'Laguna Lakeside Slow Travel',
        'Rizal Mountain and Museum Combo',
        'Quezon Food and Faith Trail',
        'Cavite Coffee and Coastal Drive',
        'Batangas Family Day Out Itinerary',
        'Weekend Camp and Cafe Circuit',
        'CALABARZON Budget Traveler Route',
        'Relaxed Two-Day Southern Loop',
        'Adventure-First CALABARZON Plan',
        'Culture and Coast Combo Trip',
    ];

    private const PACKAGE_TITLE_PARTS = [
        'Weekend Discovery',
        'Sunrise Adventure',
        'Island and Highlands',
        'Heritage and Food',
        'Beach and Bistro',
        'Nature Immersion',
        'Road Trip Essentials',
        'Family Explorer',
        'Barkada Fun Run',
        'Relaxed Escape',
    ];

    private const TRAVELER_NAMES = [
        'Noah Dela Cruz',
        'Ava Mendoza',
        'Liam Navarro',
        'Mia Garcia',
        'Ethan Santos',
        'Isla Villanueva',
        'Lucas Ramos',
        'Zoe Castillo',
        'Caleb Bautista',
        'Nina Dominguez',
        'Owen Flores',
        'Ella Mercado',
        'Mason Lim',
        'Sofia Aquino',
        'Logan Cruz',
        'Bea Romero',
        'Jared Ignacio',
        'Chloe Herrera',
        'Kian Salazar',
        'Kyla Perez',
    ];

    private const AGENCY_DATA = [
        ['agency_name' => 'Lakbay Alon Tours', 'owner_name' => 'Carlo Velez', 'province' => 'Batangas'],
        ['agency_name' => 'Southbound Trails PH', 'owner_name' => 'Tricia Manalo', 'province' => 'Laguna'],
        ['agency_name' => 'Ridge and Reef Travel Co.', 'owner_name' => 'Vince Javier', 'province' => 'Cavite'],
        ['agency_name' => 'Biyaheng Rizal Adventures', 'owner_name' => 'Kate Lim', 'province' => 'Rizal'],
        ['agency_name' => 'Kape at Kalsada Tours', 'owner_name' => 'Jao Buan', 'province' => 'Cavite'],
        ['agency_name' => 'Quezon Heritage Routes', 'owner_name' => 'Mara Solis', 'province' => 'Quezon'],
        ['agency_name' => 'Lakbay Timog Collective', 'owner_name' => 'Neil Balagtas', 'province' => 'Laguna'],
        ['agency_name' => 'Harborlight Travel Services', 'owner_name' => 'Paolo Serrano', 'province' => 'Batangas'],
        ['agency_name' => 'Berde Trail Experiences', 'owner_name' => 'Rica Gonzales', 'province' => 'Rizal'],
        ['agency_name' => 'Coastline Compass Tours', 'owner_name' => 'Sam Adlawan', 'province' => 'Quezon'],
        ['agency_name' => 'Puno and Peak Getaways', 'owner_name' => 'Miko Valdez', 'province' => 'Rizal'],
        ['agency_name' => 'Sariwa Escapes PH', 'owner_name' => 'Nica David', 'province' => 'Laguna'],
        ['agency_name' => 'Luntian Road Trips', 'owner_name' => 'Toni Pangan', 'province' => 'Quezon'],
        ['agency_name' => 'Caldera Horizon Travel', 'owner_name' => 'Derek Alonzo', 'province' => 'Batangas'],
        ['agency_name' => 'Verde Passage Voyages', 'owner_name' => 'Iris Mapa', 'province' => 'Batangas'],
        ['agency_name' => 'Kapihan Weekend Tours', 'owner_name' => 'Gio Rosales', 'province' => 'Cavite'],
        ['agency_name' => 'Pilgrim Path Journeys', 'owner_name' => 'Anne Fabros', 'province' => 'Quezon'],
        ['agency_name' => 'Trailmix Group Travel', 'owner_name' => 'Harvey Mallari', 'province' => 'Laguna'],
        ['agency_name' => 'Archipelago Local Guides', 'owner_name' => 'Lara Ong', 'province' => 'Rizal'],
        ['agency_name' => 'Bayanihan Destination Co.', 'owner_name' => 'Ian Mendez', 'province' => 'Quezon'],
    ];

    private const PROVINCE_DESTINATIONS = [
        'Laguna' => [
            ['name' => 'Los Banos Nature Reserve Walk', 'category' => 'Nature', 'city' => 'Los Banos'],
            ['name' => 'Calamba Heritage House Circuit', 'category' => 'Culture', 'city' => 'Calamba'],
            ['name' => 'Pila Town Plaza and Museums', 'category' => 'Culture', 'city' => 'Pila'],
            ['name' => 'Majayjay River and Falls Park', 'category' => 'Adventure', 'city' => 'Majayjay'],
        ],
        'Quezon' => [
            ['name' => 'Tayabas Heritage Church Trail', 'category' => 'Culture', 'city' => 'Tayabas'],
            ['name' => 'Sariaya Old Houses Route', 'category' => 'Culture', 'city' => 'Sariaya'],
            ['name' => 'Cagbalete Island Sandbar Access', 'category' => 'Beach', 'city' => 'Mauban'],
            ['name' => 'Atimonan Forest View Deck', 'category' => 'Nature', 'city' => 'Atimonan'],
        ],
        'Batangas' => [
            ['name' => 'Anilao Diving Coastline', 'category' => 'Beach', 'city' => 'Mabini'],
            ['name' => 'Lobo Coastal Mountain Drive', 'category' => 'Leisure', 'city' => 'Lobo'],
            ['name' => 'Cuenca Food and Farm Route', 'category' => 'Food', 'city' => 'Cuenca'],
            ['name' => 'Taal Heritage Town Walk', 'category' => 'Culture', 'city' => 'Taal'],
        ],
    ];

    public function run(): void
    {
        $admin = User::query()->where('role', UserRole::Admin->value)->first();

        if (! $admin) {
            $admin = User::create([
                'name' => 'TourlyYours Platform Admin',
                'email' => 'platform-admin@tourlyyours.test',
                'role' => UserRole::Admin,
                'account_status' => 'active',
                'profile_completed' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]);
        } elseif (Str::startsWith($admin->name, 'Seed ')) {
            $admin->update(['name' => 'TourlyYours Platform Admin']);
        }

        $this->normalizeLegacySeedLabels();
        $this->ensureMinimumAgencies($admin);
        $this->ensureMinimumUsers();
        $this->ensureMinimumApprovedDestinations($admin);
        $this->ensureProvinceSpecificExperienceData($admin);
        $this->ensureMinimumCommunityItineraries($admin);
        $this->ensureAgencyPackagesWithinRange($admin);
        $this->ensureMinimumTotalPackages($admin);
        $this->ensurePackageReferrals();
    }

    private function normalizeLegacySeedLabels(): void
    {
        $travelerNameIndex = 0;
        User::query()
            ->where('role', UserRole::Traveler->value)
            ->where('name', 'like', 'Seed %')
            ->orderBy('id')
            ->get()
            ->each(function (User $user) use (&$travelerNameIndex) {
                $name = self::TRAVELER_NAMES[$travelerNameIndex % count(self::TRAVELER_NAMES)];
                $travelerNameIndex++;
                $user->update(['name' => $name]);
            });

        AgencyProfile::query()
            ->where('agency_name', 'like', 'Seed %')
            ->orderBy('id')
            ->get()
            ->values()
            ->each(function (AgencyProfile $agency, int $idx) {
                $data = self::AGENCY_DATA[$idx % count(self::AGENCY_DATA)];
                $agency->update([
                    'agency_name' => $data['agency_name'],
                    'contact_person' => $data['owner_name'],
                    'province' => $data['province'],
                    'description' => 'Full-service travel agency focused on curated local trips and weekend experiences.',
                ]);

                if ($agency->user && Str::startsWith($agency->user->name, 'Seed ')) {
                    $agency->user->update(['name' => $data['owner_name']]);
                }
            });

        Destination::query()
            ->where('name', 'like', 'Seed %')
            ->orderBy('id')
            ->get()
            ->values()
            ->each(function (Destination $destination, int $idx) {
                $item = self::DESTINATION_POOL[$idx % count(self::DESTINATION_POOL)];
                $destination->update([
                    'name' => $item['name'],
                    'category' => $item['category'],
                    'province' => $item['province'],
                    'city' => $item['city'],
                    'short_description' => 'Popular '.$item['category'].' stop in '.$item['city'].', '.$item['province'].'.',
                    'description' => 'Community-verified destination with practical details for trip planning.',
                    'tags' => [strtolower($item['category']), strtolower($item['province']), 'calabarzon'],
                ]);
            });

        Itinerary::query()
            ->where('title', 'like', 'Seed %')
            ->orderBy('id')
            ->get()
            ->values()
            ->each(function (Itinerary $itinerary, int $idx) {
                $title = self::ITINERARY_TITLES[$idx % count(self::ITINERARY_TITLES)];
                $itinerary->update([
                    'title' => $title,
                    'summary' => 'Community itinerary crafted for practical transport timing, meals, and stop sequencing.',
                ]);
            });

        AgencyPackage::query()
            ->where('title', 'like', 'Seed %')
            ->orderBy('id')
            ->get()
            ->values()
            ->each(function (AgencyPackage $package, int $idx) {
                $title = self::PACKAGE_TITLE_PARTS[$idx % count(self::PACKAGE_TITLE_PARTS)];
                $agencyName = $package->agencyProfile?->agency_name ?? 'Local Agency';
                $package->update([
                    'title' => $agencyName.' '.$title,
                    'description' => 'Agency-curated package with flexible pickup points and guided destination coverage.',
                ]);
            });
    }

    private function ensureMinimumUsers(): void
    {
        $existingCount = User::query()->count();
        $nameIndex = 0;

        while ($existingCount < self::MIN_USERS) {
            $name = self::TRAVELER_NAMES[$nameIndex % count(self::TRAVELER_NAMES)];
            $baseEmail = 'traveler.'.Str::slug($name, '.');
            $email = $baseEmail.'@tourlyyours.test';
            $nameIndex++;

            $suffix = 2;
            while (User::query()->where('email', $email)->exists()) {
                $email = $baseEmail.'.'.$suffix.'@tourlyyours.test';
                $suffix++;
            }

            $user = User::create([
                'name' => $name,
                'email' => $email,
                'role' => UserRole::Traveler,
                'account_status' => 'active',
                'profile_completed' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]);

            $this->upsertTravelerProfile($user);
            $existingCount++;
        }
    }

    private function ensureMinimumAgencies(User $admin): void
    {
        $existingCount = AgencyProfile::query()->count();
        $index = 0;

        while ($existingCount < self::MIN_AGENCIES) {
            $agencyData = self::AGENCY_DATA[$index % count(self::AGENCY_DATA)];
            $index++;

            $slugBase = Str::slug($agencyData['agency_name']);
            $slug = $slugBase;
            $suffix = 2;
            while (AgencyProfile::query()->where('slug', $slug)->exists()) {
                $slug = $slugBase.'-'.$suffix;
                $suffix++;
            }

            $email = 'agency.'.$slug.'@tourlyyours.test';
            $owner = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $agencyData['owner_name'],
                    'role' => UserRole::TravelAgency,
                    'account_status' => 'active',
                    'profile_completed' => true,
                    'email_verified_at' => now(),
                    'password' => Hash::make('password'),
                ]
            );

            $status = $existingCount % 9 === 0 ? 'pending' : ($existingCount % 13 === 0 ? 'rejected' : 'approved');

            AgencyProfile::create([
                'user_id' => $owner->id,
                'agency_name' => $agencyData['agency_name'],
                'slug' => $slug,
                'contact_person' => $agencyData['owner_name'],
                'phone' => '+63 9'.str_pad((string) random_int(100000000, 999999999), 9, '0', STR_PAD_LEFT),
                'website' => 'https://'.$slug.'.com',
                'contact_link' => 'https://m.me/'.$slug,
                'region' => 'CALABARZON',
                'province' => $agencyData['province'],
                'business_address' => 'Main Office, '.$agencyData['province'],
                'description' => 'Trusted local agency for day tours, weekend escapes, and custom group packages.',
                'verification_status' => $status,
                'verified_by' => $status === 'approved' ? $admin->id : null,
                'verified_at' => $status === 'approved' ? now()->subDays($existingCount % 7) : null,
                'business_license_path' => 'agency/licenses/'.$slug.'.pdf',
                'verification_submitted_at' => now()->subDays(8 + ($existingCount % 10)),
            ]);

            $existingCount++;
        }
    }

    private function ensureMinimumApprovedDestinations(User $admin): void
    {
        $travelers = User::query()->where('role', UserRole::Traveler->value)->pluck('id');
        $creatorIds = $travelers->isNotEmpty() ? $travelers : collect([$admin->id]);
        $poolIndex = 0;

        while (Destination::query()->where('moderation_status', 'approved')->count() < self::MIN_APPROVED_DESTINATIONS) {
            $item = self::DESTINATION_POOL[$poolIndex % count(self::DESTINATION_POOL)];
            $poolIndex++;

            $slugBase = Str::slug($item['name']);
            $slug = $slugBase;
            $suffix = 2;
            while (Destination::query()->where('slug', $slug)->exists()) {
                $slug = $slugBase.'-'.$suffix;
                $suffix++;
            }

            Destination::create([
                'created_by' => $creatorIds->random(),
                'approved_by' => $admin->id,
                'name' => $item['name'],
                'slug' => $slug,
                'category' => $item['category'],
                'region' => 'CALABARZON',
                'province' => $item['province'],
                'city' => $item['city'],
                'cover_image_url' => '/images/locations/calabarzon.jpg',
                'short_description' => 'Popular '.$item['category'].' destination in '.$item['city'].', '.$item['province'].'.',
                'description' => 'High-interest local destination with practical route and budget planning notes.',
                'tags' => [strtolower($item['category']), strtolower($item['province']), 'calabarzon'],
                'estimated_cost_min' => 700 + ($poolIndex * 120),
                'estimated_cost_max' => 1900 + ($poolIndex * 180),
                'visit_duration_hours' => 4,
                'source_type' => 'community_submission',
                'moderation_status' => 'approved',
                'is_featured' => $poolIndex % 5 === 0,
                'approved_at' => now()->subDays($poolIndex % 10),
            ]);
        }
    }

    private function ensureProvinceSpecificExperienceData(User $admin): void
    {
        foreach (self::PROVINCE_DESTINATIONS as $province => $rows) {
            $created = collect();

            foreach ($rows as $row) {
                $slug = Str::slug($row['name']);
                $destination = Destination::firstOrCreate(
                    ['slug' => $slug],
                    [
                        'created_by' => $admin->id,
                        'approved_by' => $admin->id,
                        'name' => $row['name'],
                        'category' => $row['category'],
                        'region' => 'CALABARZON',
                        'province' => $province,
                        'city' => $row['city'],
                        'cover_image_url' => '/images/locations/calabarzon.jpg',
                        'short_description' => $row['category'].' destination in '.$row['city'].', '.$province.'.',
                        'description' => 'Localized destination record for province-specific itinerary and package matching.',
                        'tags' => [strtolower($row['category']), strtolower($province), 'calabarzon'],
                        'estimated_cost_min' => 900,
                        'estimated_cost_max' => 3200,
                        'visit_duration_hours' => 4,
                        'source_type' => 'curated',
                        'moderation_status' => 'approved',
                        'is_featured' => true,
                        'approved_at' => now()->subDays(2),
                    ]
                );

                $created->push($destination->name);
            }

            $this->ensureProvinceSpecificPackages($admin, $province, $created->values());
        }
    }

    private function ensureProvinceSpecificPackages(User $admin, string $province, \Illuminate\Support\Collection $destinationNames): void
    {
        $approvedAgencies = AgencyProfile::query()
            ->where('verification_status', 'approved')
            ->where('province', $province)
            ->get();

        if ($approvedAgencies->isEmpty() || $destinationNames->isEmpty()) {
            return;
        }

        $provinceSlug = Str::slug($province);

        foreach ($approvedAgencies as $agency) {
            $targetLocalPackages = 2;
            $existingLocalPackages = $agency->packages()
                ->where('slug', 'like', $agency->slug.'-'.$provinceSlug.'-local-%')
                ->count();

            for ($i = $existingLocalPackages + 1; $i <= $targetLocalPackages; $i++) {
                if ($agency->packages()->count() >= 5) {
                    break;
                }

                $slug = sprintf('%s-%s-local-%02d', $agency->slug, $provinceSlug, $i);
                $coverage = $destinationNames->shuffle()->take(2)->values()->all();

                $package = AgencyPackage::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'agency_profile_id' => $agency->id,
                        'title' => $agency->agency_name.' '.($province.' Local Explorer '.$i),
                        'description' => 'Province-focused package covering '.$province.' highlights for better recommendation accuracy.',
                        'package_type' => 'Local Province Tour',
                        'price_from' => 2600 + ($i * 600),
                        'price_to' => 4800 + ($i * 900),
                        'duration_days' => 2,
                        'destination_coverage' => $coverage,
                        'feature_tags' => [strtolower($province), 'local-experience', 'guided'],
                        'contact_link' => $agency->contact_link,
                        'visibility_status' => 'published',
                        'moderation_status' => 'approved',
                        'is_featured' => $i === 1,
                    ]
                );

                AgencyPackageHistory::firstOrCreate(
                    [
                        'agency_package_id' => $package->id,
                        'event_type' => 'seed_created',
                    ],
                    [
                        'changed_by' => $admin->id,
                        'before' => null,
                        'after' => $package->only(['visibility_status', 'moderation_status']),
                    ]
                );
            }
        }
    }

    private function ensureMinimumCommunityItineraries(User $admin): void
    {
        $travelers = User::query()
            ->where('role', UserRole::Traveler->value)
            ->get();
        $destinations = Destination::query()
            ->where('moderation_status', 'approved')
            ->get();

        if ($travelers->isEmpty() || $destinations->isEmpty()) {
            return;
        }

        $titleIndex = 0;
        $attempts = 0;
        $maxAttempts = 1000;
        while ($this->communityItineraryCount() < self::MIN_COMMUNITY_ITINERARIES && $attempts < $maxAttempts) {
            $titleBase = self::ITINERARY_TITLES[$titleIndex % count(self::ITINERARY_TITLES)];
            $titleIndex++;
            $attempts++;

            $title = $titleBase;
            $titleSuffix = 2;
            while (Itinerary::query()->where('title', $title)->exists()) {
                $title = $titleBase.' '.$titleSuffix;
                $titleSuffix++;
            }

            $traveler = $travelers->random();
            $days = ($titleIndex % 3) + 1;

            $itinerary = Itinerary::create([
                'user_id' => $traveler->id,
                'approved_by' => $admin->id,
                'title' => $title,
                'summary' => 'Community-sourced route with time-aware stop order and balanced activity pacing.',
                'destination_scope' => 'CALABARZON',
                'total_days' => $days,
                'budget_min' => 2600 + ($days * 700),
                'budget_max' => 7600 + ($days * 1100),
                'travel_pace' => ['relaxed', 'balanced', 'fast'][$titleIndex % 3],
                'traveler_profile_snapshot' => ['community' => true, 'traveler_id' => $traveler->id],
                'recommendation_vector' => ['interests' => ['nature', 'culture_heritage', 'food_dining']],
                'estimated_budget' => ['transport' => 1500, 'food' => 2100, 'fees' => 1300],
                'visibility' => 'public',
                'source_type' => 'community_submission',
                'moderation_status' => 'approved',
                'approved_at' => now()->subDays($titleIndex % 7),
            ]);

            for ($dayNumber = 1; $dayNumber <= $days; $dayNumber++) {
                $day = ItineraryDay::create([
                    'itinerary_id' => $itinerary->id,
                    'day_number' => $dayNumber,
                    'title' => 'Day '.$dayNumber.' Plan',
                    'notes' => 'Includes sightseeing, local meals, and transit buffers.',
                    'estimated_budget' => 1400 + ($dayNumber * 280),
                ]);

                $stopDestinations = $destinations->shuffle()->take(3)->values();
                foreach ($stopDestinations as $stopIndex => $destination) {
                    ItineraryStop::create([
                        'itinerary_day_id' => $day->id,
                        'destination_id' => $destination->id,
                        'stop_order' => $stopIndex + 1,
                        'title' => $destination->name,
                        'stop_type' => $stopIndex === 1 ? 'meal' : 'destination',
                        'start_time' => sprintf('%02d:00', 8 + ($stopIndex * 3)),
                        'end_time' => sprintf('%02d:00', 10 + ($stopIndex * 3)),
                        'notes' => 'Stopover at '.$destination->city.', '.$destination->province.'.',
                        'estimated_cost' => 420 + ($stopIndex * 260),
                    ]);
                }
            }
        }
    }

    private function ensureAgencyPackagesWithinRange(User $admin): void
    {
        $destinations = Destination::query()->where('moderation_status', 'approved')->pluck('name');
        $agencies = AgencyProfile::query()->get();

        if ($destinations->isEmpty()) {
            return;
        }

        foreach ($agencies as $agency) {
            $existing = $agency->packages()->count();
            $target = max(1, min(5, ($agency->id % 5) + 1));

            if ($existing >= $target) {
                continue;
            }

            for ($i = $existing + 1; $i <= $target; $i++) {
                $status = $i % 5 === 0 ? 'pending' : ($i % 7 === 0 ? 'rejected' : 'approved');
                $visibility = $status === 'approved' ? 'published' : 'draft';
                $titlePart = self::PACKAGE_TITLE_PARTS[($agency->id + $i) % count(self::PACKAGE_TITLE_PARTS)];
                $slug = $agency->slug.'-package-'.$i;

                if (AgencyPackage::query()->where('slug', $slug)->exists()) {
                    continue;
                }

                $package = AgencyPackage::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'agency_profile_id' => $agency->id,
                        'title' => $agency->agency_name.' '.$titlePart,
                        'description' => 'Curated package with destination coverage, flexible pacing, and direct agency coordination.',
                        'package_type' => ['Adventure', 'Culture', 'Leisure', 'Food', 'Weekend'][$i % 5].' Tour',
                        'price_from' => 2200 + ($i * 550),
                        'price_to' => 4200 + ($i * 820),
                        'duration_days' => ($i % 3) + 1,
                        'destination_coverage' => $destinations->shuffle()->take(2)->values()->all(),
                        'feature_tags' => ['guided', 'calabarzon', 'local-experience'],
                        'contact_link' => $agency->contact_link,
                        'visibility_status' => $visibility,
                        'moderation_status' => $status,
                        'is_featured' => $status === 'approved' && $i === 1,
                    ]
                );

                AgencyPackageHistory::create([
                    'agency_package_id' => $package->id,
                    'changed_by' => $status === 'approved' ? $admin->id : null,
                    'event_type' => 'seed_created',
                    'before' => null,
                    'after' => $package->only(['visibility_status', 'moderation_status']),
                ]);
            }
        }
    }

    private function ensureMinimumTotalPackages(User $admin): void
    {
        $agencies = AgencyProfile::query()
            ->withCount('packages')
            ->get()
            ->sortBy('packages_count')
            ->values();
        $destinations = Destination::query()->where('moderation_status', 'approved')->pluck('name');

        if ($agencies->isEmpty() || $destinations->isEmpty()) {
            return;
        }

        $extraIndex = 1;
        while (AgencyPackage::query()->count() < self::MIN_PACKAGES) {
            $agency = $agencies->first(function ($item) {
                return $item->packages()->count() < 5;
            });

            if (! $agency) {
                break;
            }

            $agencyPackageNumber = $agency->packages()->count() + 1;
            $slug = sprintf('%s-extra-package-%02d', $agency->slug, $extraIndex);
            $extraIndex++;

            if (AgencyPackage::query()->where('slug', $slug)->exists()) {
                continue;
            }

            $titlePart = self::PACKAGE_TITLE_PARTS[($agency->id + $agencyPackageNumber) % count(self::PACKAGE_TITLE_PARTS)];
            $package = AgencyPackage::updateOrCreate(
                ['slug' => $slug],
                [
                    'agency_profile_id' => $agency->id,
                    'title' => $agency->agency_name.' '.$titlePart,
                    'description' => 'Top-up package added to keep traveler listings populated across all approved agencies.',
                    'package_type' => 'Flexible Tour',
                    'price_from' => 2500,
                    'price_to' => 5600,
                    'duration_days' => 2,
                    'destination_coverage' => $destinations->shuffle()->take(2)->values()->all(),
                    'feature_tags' => ['flexible', 'calabarzon', 'weekend'],
                    'contact_link' => $agency->contact_link,
                    'visibility_status' => 'published',
                    'moderation_status' => 'approved',
                    'is_featured' => false,
                ]
            );

            AgencyPackageHistory::create([
                'agency_package_id' => $package->id,
                'changed_by' => $admin->id,
                'event_type' => 'seed_created',
                'before' => null,
                'after' => $package->only(['visibility_status', 'moderation_status']),
            ]);

            $agencies = AgencyProfile::query()->withCount('packages')->get()->sortBy('packages_count')->values();
        }
    }

    private function ensurePackageReferrals(): void
    {
        $travelers = User::query()->where('role', UserRole::Traveler->value)->pluck('id');
        $itineraryIds = Itinerary::query()->pluck('id');
        $destinationIds = Destination::query()->where('moderation_status', 'approved')->pluck('id');

        if ($travelers->isEmpty() || $itineraryIds->isEmpty() || $destinationIds->isEmpty()) {
            return;
        }

        AgencyPackage::query()->with('agencyProfile')->get()->each(function (AgencyPackage $package) use ($travelers, $itineraryIds, $destinationIds) {
            if ($package->referrals()->exists() || ! $package->agencyProfile) {
                return;
            }

            Referral::create([
                'traveler_id' => $travelers->random(),
                'itinerary_id' => $itineraryIds->random(),
                'destination_id' => $destinationIds->random(),
                'agency_profile_id' => $package->agency_profile_id,
                'agency_package_id' => $package->id,
                'channel' => 'contact_redirect',
                'source_page' => 'traveler.agencies.index',
                'clicked_at' => now()->subDays(random_int(0, 30)),
                'metadata' => ['source' => 'demo-seed'],
            ]);
        });
    }

    private function communityItineraryCount(): int
    {
        return Itinerary::query()
            ->where('source_type', 'community_submission')
            ->where('visibility', 'public')
            ->where('moderation_status', 'approved')
            ->count();
    }

    private function upsertTravelerProfile(User $user): void
    {
        TravelerProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'personality_type' => 'Explorer',
                'travel_pace' => 'balanced',
                'budget_preference' => 'mid-range',
                'trip_intensity' => 'moderate',
                'activity_preferences' => ['nature', 'culture_heritage', 'food_dining'],
                'travel_styles' => ['balanced_mix'],
                'questionnaire_answers' => [
                    'travel_style' => 'balanced_mix',
                    'interests' => ['nature', 'culture_heritage', 'food_dining'],
                ],
            ]
        );
    }
}
