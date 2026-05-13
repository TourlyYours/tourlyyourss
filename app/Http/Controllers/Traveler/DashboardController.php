<?php

namespace App\Http\Controllers\Traveler;

use App\Http\Controllers\Controller;
use App\Models\AgencyProfile;
use App\Models\Destination;
use App\Models\Itinerary;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $stats = Cache::remember('traveler_dashboard:stats', now()->addMinutes(5), function (): array {
            return [
                'community_itineraries_shared' => Itinerary::query()
                    ->where('visibility', 'public')
                    ->where('moderation_status', 'approved')
                    ->count(),
                'approved_destinations' => Destination::query()
                    ->where('moderation_status', 'approved')
                    ->count(),
                'verified_travel_agencies' => AgencyProfile::query()
                    ->where('verification_status', 'verified')
                    ->count(),
            ];
        });

        $trendingDestinationIds = Cache::remember('traveler_dashboard:trending_destination_ids', now()->addMinutes(3), function () {
            return Destination::query()
                ->where('moderation_status', 'approved')
                ->withCount('reviews')
                ->withAvg('reviews', 'rating')
                ->latest()
                ->take(4)
                ->pluck('id')
                ->all();
        });
        $trendingDestinationIds = collect((array) $trendingDestinationIds)
            ->map(fn ($id) => (int) $id)
            ->filter(fn (int $id) => $id > 0)
            ->values()
            ->all();

        $trendingDestinations = Destination::query()
            ->whereIn('id', $trendingDestinationIds)
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->get()
            ->sortBy(function (Destination $destination) use ($trendingDestinationIds): int {
                return array_search($destination->id, $trendingDestinationIds, true);
            })
            ->values();

        return view('traveler.dashboard', [
            'user' => $user,
            'stats' => $stats,
            'recentItineraries' => $user->itineraries()->latest()->take(2)->get(),
            'trendingDestinations' => $trendingDestinations,
        ]);
    }
}
