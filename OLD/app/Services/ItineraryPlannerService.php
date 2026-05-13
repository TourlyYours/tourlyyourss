<?php

namespace App\Services;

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
use Throwable;

class ItineraryPlannerService
{
    public function __construct(
        private readonly GeneratesItineraryContent $generator,
        private readonly FakeItineraryContentGenerator $fallbackGenerator,
    ) {
    }

    public function generateFor(User $traveler, array $validated): Itinerary
    {
        $profile = $traveler->travelerProfile;
        $referenceId = (int) ($validated['reference_itinerary_id'] ?? 0);
        $selectedReference = null;

        $destinations = $this->resolveDestinationCandidates($validated['destination_scope']);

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
            'destinations' => $destinations->toArray(),
            'reference_itineraries' => Itinerary::query()
                ->where('visibility', 'public')
                ->where('moderation_status', 'approved')
                ->limit(5)
                ->get(['title', 'summary', 'total_days', 'travel_pace'])
                ->toArray(),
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

        return DB::transaction(function () use ($traveler, $validated, $profile, $normalized, $selectedReference) {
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
                    $day->stops()->create([
                        'stop_order' => $index + 1,
                        'title' => $stopData['title'],
                        'stop_type' => $stopData['stop_type'] ?? 'activity',
                        'notes' => $stopData['notes'] ?? null,
                        'estimated_cost' => $stopData['estimated_cost'] ?? null,
                    ]);
                }
            }

            return $itinerary->load('days.stops');
        });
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

    private function resolveDestinationCandidates(string $destinationScope): Collection
    {
        $scope = trim($destinationScope);

        $query = Destination::query()
            ->where('moderation_status', 'approved')
            ->where(function ($builder) use ($scope) {
                $builder->where('region', 'like', '%'.$scope.'%')
                    ->orWhere('province', 'like', '%'.$scope.'%')
                    ->orWhere('city', 'like', '%'.$scope.'%');
            })
            ->limit(12)
            ->get(['name', 'category', 'province', 'city', 'short_description', 'estimated_cost_min', 'estimated_cost_max']);

        if ($query->isNotEmpty()) {
            return $query;
        }

        // Fallback to CALABARZON only when the user scope has no direct match.
        return Destination::query()
            ->where('moderation_status', 'approved')
            ->where('region', 'CALABARZON')
            ->limit(10)
            ->get(['name', 'category', 'province', 'city', 'short_description', 'estimated_cost_min', 'estimated_cost_max']);
    }
}
