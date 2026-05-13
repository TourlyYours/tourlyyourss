<?php

namespace App\Http\Controllers\Api\V1\Traveler;

use App\Http\Controllers\Api\V1\Concerns\InteractsWithPagination;
use App\Http\Controllers\Controller;
use App\Http\Requests\GenerateItineraryRequest;
use App\Http\Requests\UpdateItineraryRequest;
use App\Models\Itinerary;
use App\Services\AgencyRecommendationService;
use App\Services\ItineraryPlannerService;
use App\Support\DestinationScopeResolver;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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

        return response()->json([
            'message' => 'Itinerary updated successfully.',
            'itinerary' => $itinerary->fresh()->load('days.stops.destination'),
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
}
