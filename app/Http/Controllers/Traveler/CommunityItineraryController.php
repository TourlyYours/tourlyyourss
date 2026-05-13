<?php

namespace App\Http\Controllers\Traveler;

use App\Http\Controllers\Controller;
use App\Models\Itinerary;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CommunityItineraryController extends Controller
{
    public function index(Request $request): View
    {
        $theme = $request->string('theme')->lower()->value();
        $q = trim($request->string('q')->value());

        $allowedThemes = collect(['all', 'beach', 'nature', 'hiking', 'culture', 'adventure', 'leisure']);
        if (! $allowedThemes->contains($theme)) {
            $theme = 'all';
        }

        $query = Itinerary::query()
            ->where('visibility', 'public')
            ->where('moderation_status', 'approved')
            ->select([
                'id',
                'user_id',
                'title',
                'summary',
                'destination_scope',
                'travel_pace',
                'total_days',
                'budget_min',
                'budget_max',
                'created_at',
            ])
            ->with('user:id,name')
            ->when($q !== '', function ($builder) use ($q) {
                $builder->where(function ($subQuery) use ($q) {
                    $subQuery
                        ->where('title', 'like', "%{$q}%")
                        ->orWhere('summary', 'like', "%{$q}%")
                        ->orWhere('destination_scope', 'like', "%{$q}%");
                });
            })
            ->when($theme !== 'all', function ($builder) use ($theme) {
                $builder->where(function ($subQuery) use ($theme) {
                    $subQuery
                        ->where('title', 'like', "%{$theme}%")
                        ->orWhere('summary', 'like', "%{$theme}%")
                        ->orWhere('destination_scope', 'like', "%{$theme}%");
                });
            })
            ->latest();

        $items = $query->paginate(9)->withQueryString();

        return view('traveler.community-itineraries.index', [
            'itineraries' => $items,
            'emptyFallback' => $items->isEmpty()
                ? Cache::remember('traveler_community:fallback:'.$request->user()->id, now()->addMinutes(3), fn () => $request->user()->itineraries()->latest()->take(4)->get())
                : collect(),
            'selectedTheme' => $theme,
            'q' => $q,
        ]);
    }

    public function show(Request $request, Itinerary $itinerary): View
    {
        $allowed = $itinerary->user_id === $request->user()->id
            || ($itinerary->visibility === 'public' && $itinerary->moderation_status === 'approved');

        abort_unless($allowed, 404);

        return view('traveler.community-itineraries.show', [
            'itinerary' => $itinerary->load(['days.stops.destination', 'user:id,name']),
        ]);
    }

    public function save(Request $request, Itinerary $itinerary): RedirectResponse
    {
        $allowed = $itinerary->visibility === 'public' && $itinerary->moderation_status === 'approved';
        abort_unless($allowed, 404);
        $itinerary->loadMissing('days.stops');

        $copy = $itinerary->replicate([
            'approved_by',
            'approved_at',
        ]);
        $copy->user_id = $request->user()->id;
        $copy->title = $itinerary->title.' (Saved Copy)';
        $copy->visibility = 'private';
        $copy->source_type = 'community_submission';
        $copy->moderation_status = 'pending';
        $copy->save();

        foreach ($itinerary->days as $day) {
            $newDay = $day->replicate();
            $newDay->itinerary_id = $copy->id;
            $newDay->save();

            foreach ($day->stops as $stop) {
                $newStop = $stop->replicate();
                $newStop->itinerary_day_id = $newDay->id;
                $newStop->save();
            }
        }

        return redirect()
            ->route('traveler.itineraries.show', $copy)
            ->with('status', 'community-itinerary-saved');
    }
}
