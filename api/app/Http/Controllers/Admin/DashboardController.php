<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgencyProfile;
use App\Models\Destination;
use App\Models\DestinationReview;
use App\Models\Itinerary;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $startMonth = now()->startOfMonth()->subMonths(6);
        $months = collect(range(0, 6))->map(
            fn (int $offset) => $startMonth->copy()->addMonths($offset)
        );

        $monthKeys = $months->map(fn (Carbon $month) => $month->format('Y-m'));

        $newUsersByMonth = User::query()
            ->where('created_at', '>=', $startMonth)
            ->get()
            ->groupBy(fn (User $user) => $user->created_at->format('Y-m'))
            ->map->count();

        $usersBeforeWindow = User::query()
            ->where('created_at', '<', $startMonth)
            ->count();

        $runningUserTotal = $usersBeforeWindow;
        $userGrowthSeries = $monthKeys->mapWithKeys(function (string $key, int $index) use (&$runningUserTotal, $newUsersByMonth, $months) {
            $runningUserTotal += $newUsersByMonth->get($key, 0);

            return [$months[$index]->format('M') => $runningUserTotal];
        });

        $destinationByMonth = Destination::query()
            ->where('created_at', '>=', $startMonth)
            ->get()
            ->groupBy(fn (Destination $destination) => $destination->created_at->format('Y-m'))
            ->map->count();

        $destinationSeries = $monthKeys->mapWithKeys(function (string $key, int $index) use ($destinationByMonth, $months) {
            return [$months[$index]->format('M') => $destinationByMonth->get($key, 0)];
        });

        return view('admin.dashboard', [
            'stats' => [
                'travelers' => User::query()->where('role', 'traveler')->count(),
                'registered_agencies' => AgencyProfile::query()->count(),
                'approved_destinations' => Destination::query()->where('moderation_status', 'approved')->count(),
                'pending_reviews' => Destination::query()->where('moderation_status', 'pending')->count() + Itinerary::query()->where('moderation_status', 'pending')->count(),
                'pending_agencies' => AgencyProfile::query()->where('verification_status', 'pending')->count(),
                'pending_destinations' => Destination::query()->where('moderation_status', 'pending')->count(),
                'pending_itineraries' => Itinerary::query()->where('moderation_status', 'pending')->count(),
                'flagged_reviews' => DestinationReview::query()->where('moderation_status', '!=', 'approved')->count(),
                'users' => User::query()->count(),
            ],
            'userGrowth' => $userGrowthSeries,
            'destinationSubmissions' => $destinationSeries,
            'recentActivity' => collect()
                ->merge(Destination::query()->latest()->take(3)->get()->map(fn ($item) => ['text' => ($item->creator?->name ?? 'User').' submitted '.$item->name, 'time' => $item->created_at]))
                ->merge(AgencyProfile::query()->latest()->take(2)->get()->map(fn ($item) => ['text' => ($item->user?->name ?? 'User').' requested verification '.$item->agency_name, 'time' => $item->created_at]))
                ->merge(Itinerary::query()->latest()->take(2)->get()->map(fn ($item) => ['text' => ($item->user?->name ?? 'User').' submitted itinerary '.$item->title, 'time' => $item->created_at]))
                ->sortByDesc('time')
                ->take(5)
                ->values(),
        ]);
    }
}
