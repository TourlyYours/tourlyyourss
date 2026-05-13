<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgencyProfile;
use App\Models\Destination;
use App\Models\DestinationReview;
use App\Models\Itinerary;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use OpenApi\Attributes as OA;

class DashboardController extends Controller
{
    #[OA\Get(
        path: '/v1/admin/dashboard',
        operationId: 'admin.dashboard',
        tags: ['Admin'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Admin dashboard payload',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'stats', type: 'object'),
                        new OA\Property(property: 'user_growth', type: 'object'),
                        new OA\Property(property: 'destination_submissions', type: 'object'),
                        new OA\Property(property: 'recent_activity', type: 'array', items: new OA\Items(type: 'object')),
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
            new OA\Response(response: 403, description: 'Forbidden', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ]
    )]
    public function __invoke(): JsonResponse
    {
        $payload = Cache::remember('admin_dashboard_payload:v2', now()->addSeconds(30), function (): array {
            $startMonth = now()->startOfMonth()->subMonths(6);
            $months = collect(range(0, 6))->map(
                fn (int $offset) => $startMonth->copy()->addMonths($offset)
            );

            $monthKeys = $months->map(fn (Carbon $month) => $month->format('Y-m'));

            $userCountsByRole = User::query()
                ->selectRaw('role, COUNT(*) as aggregate')
                ->groupBy('role')
                ->pluck('aggregate', 'role');

            $newUsersByMonth = User::query()
                ->where('created_at', '>=', $startMonth)
                ->get(['created_at'])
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

            $destinationStatusCounts = Destination::query()
                ->selectRaw('moderation_status, COUNT(*) as aggregate')
                ->groupBy('moderation_status')
                ->pluck('aggregate', 'moderation_status');

            $itineraryStatusCounts = Itinerary::query()
                ->selectRaw('moderation_status, COUNT(*) as aggregate')
                ->groupBy('moderation_status')
                ->pluck('aggregate', 'moderation_status');

            $agencyVerificationCounts = AgencyProfile::query()
                ->selectRaw('verification_status, COUNT(*) as aggregate')
                ->groupBy('verification_status')
                ->pluck('aggregate', 'verification_status');

            $destinationByMonth = Destination::query()
                ->where('created_at', '>=', $startMonth)
                ->get(['created_at'])
                ->groupBy(fn (Destination $destination) => $destination->created_at->format('Y-m'))
                ->map->count();

            $destinationSeries = $monthKeys->mapWithKeys(function (string $key, int $index) use ($destinationByMonth, $months) {
                return [$months[$index]->format('M') => $destinationByMonth->get($key, 0)];
            });

            $flaggedReviews = (int) (DestinationReview::query()
                ->selectRaw("SUM(CASE WHEN moderation_status != 'approved' THEN 1 ELSE 0 END) as flagged_reviews")
                ->value('flagged_reviews') ?? 0);

            $recentActivity = collect()
                ->merge(Destination::query()
                    ->with('creator:id,name')
                    ->latest()
                    ->take(3)
                    ->get(['id', 'created_by', 'name', 'created_at'])
                    ->map(fn ($item) => ['text' => ($item->creator?->name ?? 'User').' submitted '.$item->name, 'time' => $item->created_at]))
                ->merge(AgencyProfile::query()
                    ->with('user:id,name')
                    ->latest()
                    ->take(2)
                    ->get(['id', 'user_id', 'agency_name', 'created_at'])
                    ->map(fn ($item) => ['text' => ($item->user?->name ?? 'User').' requested verification '.$item->agency_name, 'time' => $item->created_at]))
                ->merge(Itinerary::query()
                    ->with('user:id,name')
                    ->latest()
                    ->take(2)
                    ->get(['id', 'user_id', 'title', 'created_at'])
                    ->map(fn ($item) => ['text' => ($item->user?->name ?? 'User').' submitted itinerary '.$item->title, 'time' => $item->created_at]))
                ->sortByDesc('time')
                ->take(5)
                ->values();

            return [
                'stats' => [
                    'travelers' => (int) ($userCountsByRole->get('traveler', 0) ?? 0),
                    'registered_agencies' => (int) AgencyProfile::query()->count(),
                    'approved_destinations' => (int) ($destinationStatusCounts->get('approved', 0) ?? 0),
                    'pending_reviews' => (int) (($destinationStatusCounts->get('pending', 0) ?? 0) + ($itineraryStatusCounts->get('pending', 0) ?? 0)),
                    'pending_agencies' => (int) ($agencyVerificationCounts->get('pending', 0) ?? 0),
                    'pending_destinations' => (int) ($destinationStatusCounts->get('pending', 0) ?? 0),
                    'pending_itineraries' => (int) ($itineraryStatusCounts->get('pending', 0) ?? 0),
                    'flagged_reviews' => $flaggedReviews,
                    'users' => (int) User::query()->count(),
                ],
                'user_growth' => $userGrowthSeries,
                'destination_submissions' => $destinationSeries,
                'recent_activity' => $recentActivity,
            ];
        });

        return response()->json($payload);
    }
}
