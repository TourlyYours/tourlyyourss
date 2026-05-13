<?php

namespace App\Services;

use App\Models\AgencyPackage;
use App\Models\Destination;
use App\Models\Itinerary;
use App\Models\ItineraryDay;
use App\Models\User;
use App\Services\AI\Contracts\GeneratesItineraryContent;
use App\Services\AI\FakeItineraryContentGenerator;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class ItineraryPlannerService
{
    private const PACKAGE_CANDIDATE_LIMIT = 48;
    private const SLOW_REQUEST_MS = 250;

    public function __construct(
        private readonly GeneratesItineraryContent $generator,
        private readonly FakeItineraryContentGenerator $fallbackGenerator,
    ) {
    }

    public function generateFor(User $traveler, array $validated): Itinerary
    {
        $startedAt = hrtime(true);
        $profile = $traveler->travelerProfile;
        $referenceId = (int) ($validated['reference_itinerary_id'] ?? 0);
        $selectedReference = null;
        $scopeContext = $this->buildScopeContext($validated['destination_scope']);
        $scopeTerms = $scopeContext['terms'];
        $scopePhrases = $scopeContext['phrases'];
        $destinations = $this->resolveDestinationCandidates($scopeContext);
        $referenceItineraries = $this->resolveReferenceItineraries($scopeContext, (int) $validated['total_days']);
        $packages = $this->resolvePackageCandidates(
            $scopeContext,
            $profile?->activity_preferences ?? [],
            $validated['budget_max'] ?? null,
            $destinations
        );

        if ($referenceId > 0) {
            $selectedReference = Itinerary::query()
                ->whereKey($referenceId)
                ->where(function ($builder) use ($traveler): void {
                    $builder
                        ->where('user_id', $traveler->id)
                        ->orWhere(function ($publicBuilder): void {
                            $publicBuilder
                                ->where('visibility', 'public')
                                ->where('moderation_status', 'approved');
                        });
                })
                ->first(['id', 'title', 'summary', 'destination_scope', 'total_days', 'travel_pace', 'budget_min', 'budget_max']);
        }

        $payload = [
            'title' => $validated['title'],
            'destination_scope' => $validated['destination_scope'],
            'scope_terms' => $scopeTerms->values()->all(),
            'scope_phrases' => $scopePhrases->values()->all(),
            'trip_start_date' => $validated['trip_start_date'] ?? null,
            'trip_end_date' => $validated['trip_end_date'] ?? null,
            'total_days' => (int) $validated['total_days'],
            'budget_min' => $validated['budget_min'] ?? null,
            'budget_max' => $validated['budget_max'] ?? null,
            'preferences' => $validated['preferences'] ?? null,
            'personality_type' => $profile?->personality_type,
            'travel_style' => Arr::get($profile?->questionnaire_answers ?? [], 'travel_style'),
            'travel_pace' => $profile?->travel_pace,
            'budget_preference' => $profile?->budget_preference,
            'interests' => $profile?->activity_preferences ?? [],
            'destinations' => $destinations->map(fn (Destination $destination) => $this->serializeDestinationCandidate($destination))->all(),
            'reference_itineraries' => $referenceItineraries->toArray(),
            'agency_packages' => $packages->toArray(),
            'selected_reference_itinerary' => $selectedReference ? [
                'id' => $selectedReference->id,
                'title' => $selectedReference->title,
                'summary' => $selectedReference->summary,
                'destination_scope' => $selectedReference->destination_scope,
                'total_days' => $selectedReference->total_days,
                'travel_pace' => $selectedReference->travel_pace,
                'budget_min' => $selectedReference->budget_min,
                'budget_max' => $selectedReference->budget_max,
            ] : null,
        ];

        try {
            $generated = $this->generator->generate($payload);
        } catch (Throwable $exception) {
            Log::warning('Gemini itinerary generation failed. Falling back to local generator.', [
                'user_id' => $traveler->id,
                'destination_scope' => $validated['destination_scope'] ?? null,
                'error' => $exception->getMessage(),
            ]);

            $generated = $this->fallbackGenerator->generate($payload);
        }

        $normalized = $this->normalizeGenerated($generated, (int) $validated['total_days']);

        $itinerary = DB::transaction(function () use ($traveler, $validated, $profile, $normalized, $selectedReference, $destinations) {
            $itinerary = Itinerary::create([
                'user_id' => $traveler->id,
                'title' => $validated['title'],
                'summary' => $normalized['summary'] ?? null,
                'destination_scope' => $validated['destination_scope'],
                'trip_start_date' => $validated['trip_start_date'] ?? null,
                'trip_end_date' => $validated['trip_end_date'] ?? null,
                'total_days' => (int) $validated['total_days'],
                'budget_min' => $validated['budget_min'] ?? null,
                'budget_max' => $validated['budget_max'] ?? null,
                'travel_pace' => $normalized['travel_pace'] ?? $profile?->travel_pace,
                'traveler_profile_snapshot' => [
                    'personality_type' => $profile?->personality_type,
                    'travel_style' => data_get($profile?->questionnaire_answers ?? [], 'travel_style'),
                    'interests' => $profile?->activity_preferences ?? [],
                ],
                'ai_context' => [
                    'provider' => $normalized['provider'] ?? 'unknown',
                    'model' => $normalized['model'] ?? 'unknown',
                    'preferences' => $validated['preferences'] ?? null,
                    'raw_text' => $normalized['raw_text'] ?? null,
                    'selected_reference_itinerary' => $selectedReference ? [
                        'id' => $selectedReference->id,
                        'title' => $selectedReference->title,
                    ] : null,
                ],
                'estimated_budget' => $normalized['estimated_budget'] ?? [],
                'recommendation_vector' => $normalized['recommendation_vector'] ?? [
                    'travel_style' => data_get($profile?->questionnaire_answers ?? [], 'travel_style'),
                    'interests' => $profile?->activity_preferences ?? [],
                    'destination_scope' => $validated['destination_scope'],
                ],
                'visibility' => 'private',
                'source_type' => 'ai_generated',
                'moderation_status' => 'draft',
            ]);

            foreach (($normalized['days'] ?? []) as $dayData) {
                $day = ItineraryDay::create([
                    'itinerary_id' => $itinerary->id,
                    'day_number' => $dayData['day_number'],
                    'title' => $dayData['title'] ?? null,
                    'notes' => $dayData['notes'] ?? null,
                    'estimated_budget' => $dayData['estimated_budget'] ?? null,
                ]);

                foreach (($dayData['stops'] ?? []) as $index => $stopData) {
                    $destination = $this->resolveStopDestination($stopData, $destinations);

                    $day->stops()->create([
                        'destination_id' => $destination?->id,
                        'stop_order' => $index + 1,
                        'title' => $stopData['title'],
                        'stop_type' => $stopData['stop_type'] ?? 'activity',
                        'start_time' => $stopData['start_time'] ?? null,
                        'notes' => $stopData['notes'] ?? null,
                        'estimated_cost' => $stopData['estimated_cost'] ?? null,
                    ]);
                }
            }

            return $itinerary->load('days.stops.destination');
        });

        $this->logIfSlow($startedAt, $traveler, $validated['destination_scope'], $destinations->count(), $packages->count());

        return $itinerary;
    }

    private function normalizeGenerated(array $generated, int $requestedDays): array
    {
        $normalized = $generated;
        $estimated = is_array($generated['estimated_budget'] ?? null) ? $generated['estimated_budget'] : [];
        $normalized['estimated_budget'] = [
            'transport' => $this->toInt($estimated['transport'] ?? null),
            'food' => $this->toInt($estimated['food'] ?? null),
            'fees' => $this->toInt($estimated['fees'] ?? null),
        ];

        $days = collect($generated['days'] ?? [])
            ->filter(fn ($day) => is_array($day))
            ->values()
            ->take(max(1, $requestedDays))
            ->map(function (array $day, int $index) {
                return [
                    'day_number' => max(1, (int) ($day['day_number'] ?? $index + 1)),
                    'title' => $day['title'] ?? 'Day '.($index + 1).' Plan',
                    'notes' => $day['notes'] ?? null,
                    'estimated_budget' => $this->toInt($day['estimated_budget'] ?? null),
                    'stops' => collect($day['stops'] ?? [])
                        ->filter(fn ($stop) => is_array($stop) && filled($stop['title'] ?? null))
                        ->values()
                        ->map(fn (array $stop) => [
                            'title' => (string) ($stop['title'] ?? 'Planned stop'),
                            'stop_type' => (string) ($stop['stop_type'] ?? 'activity'),
                            'start_time' => $stop['start_time'] ?? null,
                            'destination_name' => $stop['destination_name'] ?? null,
                            'notes' => $stop['notes'] ?? null,
                            'estimated_cost' => $this->toInt($stop['estimated_cost'] ?? null),
                        ])
                        ->all(),
                ];
            })
            ->all();

        $normalized['days'] = $days;

        return $normalized;
    }

    private function resolveDestinationCandidates(array $scopeContext): Collection
    {
        $scopePhrases = $scopeContext['phrases'];

        $query = Destination::query()
            ->where('moderation_status', 'approved')
            ->when($scopePhrases->isNotEmpty(), function ($builder) use ($scopePhrases) {
                $builder->where(function ($nested) use ($scopePhrases): void {
                    foreach ($scopePhrases as $term) {
                        $nested
                            ->orWhereRaw('LOWER(region) = ?', [$term])
                            ->orWhereRaw('LOWER(province) = ?', [$term])
                            ->orWhereRaw('LOWER(city) = ?', [$term]);
                    }
                });
            })
            ->orderByDesc('is_featured')
            ->orderBy('province')
            ->orderBy('name')
            ->limit(24)
            ->get([
                'id',
                'name',
                'slug',
                'category',
                'region',
                'province',
                'city',
                'short_description',
                'description',
                'tags',
                'estimated_cost_min',
                'estimated_cost_max',
                'visit_duration_hours',
            ]);

        if ($query->isNotEmpty()) {
            return $query->values();
        }

        return Destination::query()
            ->where('moderation_status', 'approved')
            ->where('region', 'CALABARZON')
            ->orderByDesc('is_featured')
            ->orderBy('province')
            ->orderBy('name')
            ->limit(18)
            ->get([
                'id',
                'name',
                'slug',
                'category',
                'region',
                'province',
                'city',
                'short_description',
                'description',
                'tags',
                'estimated_cost_min',
                'estimated_cost_max',
                'visit_duration_hours',
            ]);
    }

    private function resolveReferenceItineraries(array $scopeContext, int $requestedDays): Collection
    {
        $scopePhrases = $scopeContext['phrases'];

        return Itinerary::query()
            ->where('visibility', 'public')
            ->where('moderation_status', 'approved')
            ->when($scopePhrases->isNotEmpty(), function ($builder) use ($scopePhrases) {
                $builder->where(function ($nested) use ($scopePhrases): void {
                    foreach ($scopePhrases as $term) {
                        $like = '%'.$term.'%';
                        $nested
                            ->orWhere('destination_scope', 'like', $like)
                            ->orWhere('summary', 'like', $like);
                    }
                });
            })
            ->orderByRaw('ABS(total_days - ?) asc', [$requestedDays])
            ->latest('approved_at')
            ->limit(10)
            ->get([
                'id',
                'title',
                'summary',
                'destination_scope',
                'total_days',
                'travel_pace',
                'recommendation_vector',
            ]);
    }

    private function resolvePackageCandidates(array $scopeContext, array $interests, mixed $budgetMax, Collection $destinations): Collection
    {
        $scopePhrases = $scopeContext['phrases'];
        $interestNeedles = collect($interests)
            ->filter()
            ->map(fn (string $interest) => str_replace('_', ' ', strtolower($interest)))
            ->values();
        $budgetMax = $this->toInt($budgetMax);
        $candidateNames = $destinations->pluck('name')->filter()->map(fn ($name) => Str::lower((string) $name))->values();
        $candidateCities = $destinations->pluck('city')->filter()->map(fn ($name) => Str::lower((string) $name))->unique()->values();
        $candidateProvinces = $destinations->pluck('province')->filter()->map(fn ($name) => Str::lower((string) $name))->unique()->values();

        return AgencyPackage::query()
            ->where('visibility_status', 'published')
            ->where('moderation_status', 'approved')
            ->when($budgetMax !== null, function ($query) use ($budgetMax) {
                $query->where(function ($budgetQuery) use ($budgetMax): void {
                    $budgetQuery
                        ->whereNull('price_from')
                        ->orWhere('price_from', '<=', $budgetMax + 2500);
                });
            })
            ->with('agencyProfile:id,agency_name,slug,province')
            ->orderByDesc('is_featured')
            ->latest()
            ->limit(self::PACKAGE_CANDIDATE_LIMIT)
            ->get([
                'id',
                'agency_profile_id',
                'title',
                'slug',
                'description',
                'package_type',
                'price_from',
                'price_to',
                'duration_days',
                'destination_coverage',
                'feature_tags',
                'contact_link',
                'is_featured',
                'created_at',
            ])
            ->map(function (AgencyPackage $package) use ($scopePhrases, $interestNeedles, $budgetMax, $candidateNames, $candidateCities, $candidateProvinces) {
                $haystack = strtolower(implode(' ', array_filter(array_merge(
                    [$package->title, $package->description, $package->package_type, $package->agencyProfile?->province],
                    $package->destination_coverage ?? [],
                    $package->feature_tags ?? []
                ))));

                $coverageTerms = collect($package->destination_coverage ?? [])
                    ->map(fn ($value) => Str::lower((string) $value))
                    ->values();
                $scopeScore = 0;
                if ($scopePhrases->contains(fn (string $phrase) => Str::lower((string) $package->agencyProfile?->province) === $phrase)) {
                    $scopeScore += 4;
                }
                if ($scopePhrases->contains(fn (string $phrase) => $candidateCities->contains($phrase) || $candidateProvinces->contains($phrase))) {
                    $scopeScore += 2;
                }
                if ($coverageTerms->intersect($candidateNames)->isNotEmpty()) {
                    $scopeScore += 5;
                }
                $interestScore = $interestNeedles->reduce(
                    fn (int $carry, string $needle) => $carry + (str_contains($haystack, $needle) ? 3 : 0),
                    0
                );
                $budgetScore = $budgetMax !== null && $package->price_from !== null && $package->price_from <= ($budgetMax + 1500) ? 2 : 0;
                $package->planner_score = $scopeScore + $interestScore + $budgetScore + ((int) $package->is_featured);

                return $package;
            })
            ->filter(fn (AgencyPackage $package) => $package->planner_score > 0)
            ->sortByDesc('planner_score')
            ->take(12)
            ->values()
            ->map(fn (AgencyPackage $package) => [
                'id' => $package->id,
                'title' => $package->title,
                'slug' => $package->slug,
                'description' => $package->description,
                'package_type' => $package->package_type,
                'price_from' => $package->price_from,
                'price_to' => $package->price_to,
                'duration_days' => $package->duration_days,
                'destination_coverage' => $package->destination_coverage ?? [],
                'feature_tags' => $package->feature_tags ?? [],
                'province' => $package->agencyProfile?->province,
                'agency_name' => $package->agencyProfile?->agency_name,
            ]);
    }

    private function buildScopeContext(string $destinationScope): array
    {
        return [
            'terms' => $this->scopeTerms($destinationScope),
            'phrases' => $this->scopePhrases($destinationScope),
        ];
    }

    private function serializeDestinationCandidate(Destination $destination): array
    {
        return [
            'id' => $destination->id,
            'name' => $destination->name,
            'slug' => $destination->slug,
            'category' => $destination->category,
            'region' => $destination->region,
            'province' => $destination->province,
            'city' => $destination->city,
            'province_key' => Str::lower((string) $destination->province),
            'city_key' => Str::lower((string) $destination->city),
            'locality_cluster_key' => Str::lower(trim(implode('|', array_filter([
                (string) $destination->province,
                (string) $destination->city,
            ])))),
            'short_description' => $destination->short_description,
            'description' => $destination->description,
            'tags' => $destination->tags,
            'estimated_cost_min' => $destination->estimated_cost_min,
            'estimated_cost_max' => $destination->estimated_cost_max,
            'visit_duration_hours' => $destination->visit_duration_hours !== null
                ? (float) $destination->visit_duration_hours
                : null,
        ];
    }

    private function resolveStopDestination(array $stopData, Collection $destinations): ?Destination
    {
        $destinationName = trim((string) ($stopData['destination_name'] ?? ''));
        $title = trim((string) ($stopData['title'] ?? ''));

        foreach ([$destinationName, $title] as $candidate) {
            if ($candidate === '') {
                continue;
            }

            $match = $destinations->first(function (Destination $destination) use ($candidate): bool {
                return strcasecmp($destination->name, $candidate) === 0
                    || strcasecmp((string) $destination->city, $candidate) === 0
                    || strcasecmp((string) $destination->province, $candidate) === 0;
            });

            if ($match instanceof Destination) {
                return $match;
            }
        }

        return null;
    }

    private function scopeTerms(string $destinationScope): Collection
    {
        return collect(preg_split('/[,|\\/]+/', $destinationScope) ?: [])
            ->flatMap(fn (string $part) => preg_split('/\s+/', trim($part)) ?: [])
            ->map(fn (string $term) => trim($term))
            ->filter()
            ->map(fn (string $term) => Str::lower($term))
            ->unique()
            ->values();
    }

    private function scopePhrases(string $destinationScope): Collection
    {
        return collect(preg_split('/[,|\\/]+/', $destinationScope) ?: [])
            ->map(fn (string $part) => trim($part))
            ->filter()
            ->map(fn (string $part) => Str::lower($part))
            ->unique()
            ->values();
    }

    private function toInt(mixed $value): ?int
    {
        if (is_int($value)) {
            return max(0, $value);
        }

        if (is_float($value)) {
            return max(0, (int) round($value));
        }

        if (is_string($value)) {
            preg_match('/\d[\d,]*/', $value, $matches);
            if (! empty($matches[0])) {
                return (int) str_replace(',', '', $matches[0]);
            }
        }

        return null;
    }

    private function logIfSlow(int $startedAt, User $traveler, string $destinationScope, int $destinationCount, int $packageCount): void
    {
        $elapsedMs = (int) round((hrtime(true) - $startedAt) / 1_000_000);

        if ($elapsedMs < self::SLOW_REQUEST_MS) {
            return;
        }

        Log::info('Itinerary generation exceeded slow-path threshold.', [
            'traveler_id' => $traveler->id,
            'destination_scope' => $destinationScope,
            'destination_count' => $destinationCount,
            'package_count' => $packageCount,
            'elapsed_ms' => $elapsedMs,
        ]);
    }
}
