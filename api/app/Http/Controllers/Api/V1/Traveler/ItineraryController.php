<?php

namespace App\Http\Controllers\Api\V1\Traveler;

use App\Http\Controllers\Api\V1\Concerns\InteractsWithPagination;
use App\Http\Controllers\Controller;
use App\Http\Requests\GenerateItineraryRequest;
use App\Http\Requests\UpdateItineraryRequest;
use App\Models\Destination;
use App\Models\Itinerary;
use App\Models\ItineraryDay;
use App\Services\AgencyRecommendationService;
use App\Services\ItineraryPlannerService;
use App\Support\DestinationScopeResolver;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ItineraryController extends Controller
{
    use InteractsWithPagination;

    public function index(Request $request): JsonResponse
    {
        $status = (string) $request->string('status', 'all');
        $query = (string) $request->string('q', '');

        $itinerariesQuery = $request->user()->itineraries()->latest();

        if ($query !== '') {
            $itinerariesQuery->where(function ($builder) use ($query): void {
                $builder
                    ->where('title', 'like', "%{$query}%")
                    ->orWhere('destination_scope', 'like', "%{$query}%");
            });
        }

        if ($status === 'generated') {
            $itinerariesQuery->where('source_type', 'ai_generated');
        } elseif ($status === 'saved') {
            $itinerariesQuery->where('source_type', 'community_submission');
        }

        $paginator = $itinerariesQuery->paginate(9)->withQueryString();

        return response()->json(array_merge($this->paginationPayload($paginator), [
            'filters' => [
                'q' => $query,
                'status' => in_array($status, ['all', 'saved', 'generated'], true) ? $status : 'all',
            ],
        ]));
    }

    public function formMeta(Request $request, DestinationScopeResolver $scopeResolver): JsonResponse
    {
        $referenceId = (int) $request->integer('reference');
        $referenceItinerary = null;

        if ($referenceId > 0) {
            $referenceItinerary = Itinerary::query()
                ->whereKey($referenceId)
                ->where(function ($builder) use ($request): void {
                    $builder
                        ->where('user_id', $request->user()->id)
                        ->orWhere(function ($publicBuilder): void {
                            $publicBuilder
                                ->where('visibility', 'public')
                                ->where('moderation_status', 'approved');
                        });
                })
                ->select([
                    'id',
                    'title',
                    'summary',
                    'destination_scope',
                    'total_days',
                    'budget_min',
                    'budget_max',
                    'travel_pace',
                    'user_id',
                ])
                ->with('user:id,name')
                ->first();
        }

        return response()->json([
            'profile' => $request->user()->travelerProfile,
            'scope_options' => $scopeResolver->options()->values(),
            'destination_options' => Destination::query()
                ->where('moderation_status', 'approved')
                ->orderBy('name')
                ->orderBy('city')
                ->orderBy('province')
                ->get(['id', 'name', 'city', 'province']),
            'reference_itinerary' => $referenceItinerary,
        ]);
    }

    public function store(GenerateItineraryRequest $request, ItineraryPlannerService $planner): JsonResponse
    {
        $itinerary = $planner->generateFor($request->user(), $request->validated());

        return response()->json([
            'message' => 'Itinerary generated successfully.',
            'itinerary' => $itinerary->load('days.stops.destination'),
        ], 201);
    }

    public function show(Request $request, Itinerary $itinerary, AgencyRecommendationService $recommendations): JsonResponse
    {
        abort_unless($itinerary->user_id === $request->user()->id, 404);

        return response()->json([
            'itinerary' => $itinerary->load('days.stops.destination'),
            'recommendations' => $recommendations->recommendFor($request->user(), $itinerary),
        ]);
    }

    public function update(UpdateItineraryRequest $request, Itinerary $itinerary): JsonResponse
    {
        abort_unless($itinerary->user_id === $request->user()->id, 404);

        $validated = $request->validated();

        $itinerary = DB::transaction(function () use ($itinerary, $validated) {
            $aiContext = $itinerary->ai_context ?? [];
            $aiContext['preferences'] = $validated['preferences'] ?? null;

            $recommendationVector = $itinerary->recommendation_vector ?? [];
            $recommendationVector['destination_scope'] = $validated['destination_scope'];

            $itinerary->update([
                'title' => $validated['title'],
                'destination_scope' => $validated['destination_scope'],
                'trip_start_date' => $validated['trip_start_date'] ?? null,
                'trip_end_date' => $validated['trip_end_date'] ?? null,
                'budget_min' => $validated['budget_min'] ?? null,
                'budget_max' => $validated['budget_max'] ?? null,
                'travel_pace' => $validated['travel_pace'] ?? $itinerary->travel_pace,
                'ai_context' => $aiContext,
                'recommendation_vector' => $recommendationVector,
            ]);

            if (array_key_exists('days', $validated)) {
                $this->syncEditedDays($itinerary, $validated['days'] ?? []);
            } elseif (array_key_exists('destination_ids', $validated)) {
                $this->syncEditedDestinations($itinerary, $validated['destination_ids'] ?? []);
            }

            return $itinerary->fresh()->load('days.stops.destination');
        });

        return response()->json([
            'message' => 'Itinerary updated successfully.',
            'itinerary' => $itinerary,
        ]);
    }

    public function destroy(Request $request, Itinerary $itinerary): JsonResponse
    {
        abort_unless($itinerary->user_id === $request->user()->id, 404);

        $itinerary->delete();

        return response()->json([
            'message' => 'Itinerary deleted successfully.',
        ]);
    }

    private function syncEditedDestinations(Itinerary $itinerary, array $destinationIds): void
    {
        $selectedIds = collect($destinationIds)
            ->map(fn ($id) => (int) $id)
            ->filter(fn (int $id) => $id > 0)
            ->unique()
            ->values();

        $days = $this->ensureItineraryDays($itinerary);
        $itinerary->load('days.stops.destination');

        foreach ($itinerary->days as $day) {
            $day->stops
                ->filter(fn ($stop) => $stop->destination_id !== null && ! $selectedIds->contains((int) $stop->destination_id))
                ->each
                ->delete();
        }

        $itinerary->load('days.stops.destination');

        $existingDestinationIds = $itinerary->days
            ->flatMap(fn ($day) => $day->stops)
            ->pluck('destination_id')
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($selectedIds->isNotEmpty()) {
            $missingIds = $selectedIds->diff($existingDestinationIds)->values();

            if ($missingIds->isNotEmpty()) {
                $destinations = Destination::query()
                    ->whereIn('id', $missingIds)
                    ->where('moderation_status', 'approved')
                    ->get()
                    ->keyBy('id');

                foreach ($missingIds as $destinationId) {
                    /** @var Destination|null $destination */
                    $destination = $destinations->get($destinationId);
                    if (! $destination) {
                        continue;
                    }

                    /** @var ItineraryDay $targetDay */
                    $targetDay = $days
                        ->sortBy(fn (ItineraryDay $day) => $day->stops()->count())
                        ->first();

                    $nextStopOrder = ((int) $targetDay->stops()->max('stop_order')) + 1;

                    $targetDay->stops()->create([
                        'destination_id' => $destination->id,
                        'stop_order' => $nextStopOrder,
                        'title' => $destination->name,
                        'stop_type' => $this->normalizeStopType($destination->category),
                        'notes' => $destination->short_description ?: $this->defaultStopNotes($destination),
                    ]);
                }
            }
        }

        $this->resequenceStops($itinerary);
    }

    private function syncEditedDays(Itinerary $itinerary, array $daysPayload): void
    {
        $days = $this->ensureItineraryDays($itinerary)->keyBy('id');

        foreach ($daysPayload as $dayPayload) {
            /** @var ItineraryDay|null $day */
            $day = $days->get((int) ($dayPayload['id'] ?? 0));
            if (! $day) {
                continue;
            }

            $submittedStops = collect($dayPayload['stops'] ?? [])->values();
            $submittedIds = $submittedStops
                ->pluck('id')
                ->filter()
                ->map(fn ($id) => (int) $id)
                ->values();

            $existingStops = $day->stops()->get()->keyBy('id');

            $day->stops()
                ->when($submittedIds->isNotEmpty(), fn ($query) => $query->whereNotIn('id', $submittedIds), fn ($query) => $query)
                ->when($submittedIds->isEmpty(), fn ($query) => $query)
                ->get()
                ->each
                ->delete();

            foreach ($submittedStops as $index => $stopPayload) {
                $destinationId = (int) ($stopPayload['destination_id'] ?? 0);
                /** @var Destination|null $destination */
                $destination = Destination::query()
                    ->whereKey($destinationId)
                    ->where('moderation_status', 'approved')
                    ->first();

                if (! $destination) {
                    continue;
                }

                $existingStop = $existingStops->get((int) ($stopPayload['id'] ?? 0));
                $attributes = [
                    'destination_id' => $destination->id,
                    'stop_order' => $index + 1,
                    'title' => $destination->name,
                    'start_time' => $this->normalizeStartTime($stopPayload['start_time'] ?? null, $existingStop?->start_time),
                    'stop_type' => $existingStop?->destination_id === $destination->id
                        ? ($existingStop->stop_type ?: $this->normalizeStopType($destination->category))
                        : $this->normalizeStopType($destination->category),
                    'notes' => $existingStop?->destination_id === $destination->id
                        ? ($existingStop->notes ?: ($destination->short_description ?: $this->defaultStopNotes($destination)))
                        : ($destination->short_description ?: $this->defaultStopNotes($destination)),
                ];

                if ($existingStop) {
                    $existingStop->update($attributes);
                } else {
                    $day->stops()->create($attributes);
                }
            }
        }

        $this->resequenceStops($itinerary);
    }

    /**
     * @return Collection<int, ItineraryDay>
     */
    private function ensureItineraryDays(Itinerary $itinerary): Collection
    {
        $itinerary->loadMissing('days.stops');

        if ($itinerary->days->isNotEmpty()) {
            return $itinerary->days;
        }

        $totalDays = max(1, (int) ($itinerary->total_days ?: 1));

        for ($dayNumber = 1; $dayNumber <= $totalDays; $dayNumber++) {
            ItineraryDay::create([
                'itinerary_id' => $itinerary->id,
                'day_number' => $dayNumber,
                'title' => sprintf('Day %d itinerary', $dayNumber),
            ]);
        }

        return $itinerary->fresh()->load('days.stops')->days;
    }

    private function resequenceStops(Itinerary $itinerary): void
    {
        $itinerary->load('days.stops');

        foreach ($itinerary->days as $day) {
            $day->stops()
                ->orderBy('stop_order')
                ->get()
                ->values()
                ->each(function ($stop, int $index): void {
                    $expectedOrder = $index + 1;
                    if ((int) $stop->stop_order !== $expectedOrder) {
                        $stop->update(['stop_order' => $expectedOrder]);
                    }
                });
        }
    }

    private function normalizeStopType(?string $category): string
    {
        $normalized = Str::of((string) $category)
            ->lower()
            ->replace([' and ', '/', '&'], ' ')
            ->replaceMatches('/[^a-z0-9 ]/', '')
            ->trim()
            ->value();

        if (str_contains($normalized, 'food')) {
            return 'food';
        }

        if (str_contains($normalized, 'adventure') || str_contains($normalized, 'mountain')) {
            return 'adventure';
        }

        if (str_contains($normalized, 'leisure') || str_contains($normalized, 'beach')) {
            return 'leisure';
        }

        return 'destination';
    }

    private function defaultStopNotes(Destination $destination): string
    {
        $location = collect([$destination->city, $destination->province])->filter()->implode(', ');

        return $location !== ''
            ? sprintf('Added %s in %s while editing this itinerary.', $destination->name, $location)
            : sprintf('Added %s while editing this itinerary.', $destination->name);
    }

    private function normalizeStartTime(mixed $submittedTime, ?string $fallback): ?string
    {
        if (is_string($submittedTime) && trim($submittedTime) !== '') {
            return trim($submittedTime);
        }

        if (is_string($fallback) && trim($fallback) !== '') {
            return substr(trim($fallback), 0, 5);
        }

        return null;
    }
}
