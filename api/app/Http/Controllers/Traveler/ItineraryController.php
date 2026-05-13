<?php

namespace App\Http\Controllers\Traveler;

use App\Http\Controllers\Controller;
use App\Http\Requests\GenerateItineraryRequest;
use App\Http\Requests\UpdateItineraryRequest;
use App\Models\Itinerary;
use App\Services\AgencyRecommendationService;
use App\Services\ItineraryPlannerService;
use App\Support\DestinationScopeResolver;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ItineraryController extends Controller
{
    public function index(Request $request): View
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

        return view('traveler.itineraries.index', [
            'itineraries' => $itinerariesQuery->paginate(9)->withQueryString(),
            'filters' => [
                'q' => $query,
                'status' => in_array($status, ['all', 'saved', 'generated'], true) ? $status : 'all',
            ],
        ]);
    }

    public function create(Request $request, DestinationScopeResolver $scopeResolver): View
    {
        $referenceId = (int) $request->integer('reference');
        $referenceItinerary = null;

        if ($referenceId > 0) {
            $referenceItinerary = Itinerary::query()
                ->whereKey($referenceId)
                ->where(function ($builder) use ($request) {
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

        return view('traveler.itineraries.create', [
            'profile' => $request->user()->travelerProfile,
            'scopeOptions' => $scopeResolver->options(),
            'referenceItinerary' => $referenceItinerary,
        ]);
    }

    public function store(
        GenerateItineraryRequest $request,
        ItineraryPlannerService $planner,
    ): RedirectResponse {
        $itinerary = $planner->generateFor($request->user(), $request->validated());

        return redirect()
            ->route('traveler.itineraries.show', $itinerary)
            ->with('status', 'itinerary-generated');
    }

    public function show(
        Request $request,
        Itinerary $itinerary,
        AgencyRecommendationService $recommendations,
    ): View {
        abort_unless($itinerary->user_id === $request->user()->id, 404);

        return view('traveler.itineraries.show', [
            'itinerary' => $itinerary->load('days.stops.destination'),
            'recommendations' => $recommendations->recommendFor($request->user(), $itinerary),
        ]);
    }

    public function edit(Request $request, Itinerary $itinerary, DestinationScopeResolver $scopeResolver): View
    {
        abort_unless($itinerary->user_id === $request->user()->id, 404);

        return view('traveler.itineraries.edit', [
            'itinerary' => $itinerary,
            'scopeOptions' => $scopeResolver->options(),
        ]);
    }

    public function update(
        UpdateItineraryRequest $request,
        Itinerary $itinerary,
    ): RedirectResponse {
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

        return redirect()
            ->route('traveler.itineraries.show', $itinerary)
            ->with('status', 'itinerary-updated');
    }

    public function destroy(Request $request, Itinerary $itinerary): RedirectResponse
    {
        abort_unless($itinerary->user_id === $request->user()->id, 404);

        $itinerary->delete();

        return redirect()
            ->route('traveler.itineraries.index')
            ->with('status', 'itinerary-deleted');
    }
}
