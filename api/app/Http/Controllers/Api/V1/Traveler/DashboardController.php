<?php

namespace App\Http\Controllers\Api\V1\Traveler;

use App\Http\Controllers\Controller;
use App\Models\AgencyProfile;
use App\Models\Destination;
use App\Models\DestinationReview;
use App\Models\Itinerary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use OpenApi\Attributes as OA;

class DashboardController extends Controller
{
    #[OA\Get(
        path: '/v1/traveler/dashboard',
        operationId: 'traveler.dashboard',
        tags: ['Traveler'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Traveler dashboard payload',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'user', ref: '#/components/schemas/User'),
                        new OA\Property(property: 'stats', type: 'object'),
                        new OA\Property(property: 'recent_itineraries', type: 'array', items: new OA\Items(type: 'object')),
                        new OA\Property(property: 'trending_destinations', type: 'array', items: new OA\Items(type: 'object')),
                        new OA\Property(property: 'notifications', type: 'array', items: new OA\Items(type: 'object')),
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
            new OA\Response(response: 403, description: 'Forbidden', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
            new OA\Response(response: 409, description: 'Profile incomplete', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ]
    )]
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();
        $stats = Cache::remember('traveler_dashboard:stats:v2', now()->addMinutes(5), function (): array {
            return [
                'community_itineraries_shared' => Itinerary::query()
                    ->where('visibility', 'public')
                    ->where('moderation_status', 'approved')
                    ->count(),
                'approved_destinations' => Destination::query()
                    ->where('moderation_status', 'approved')
                    ->count(),
                'verified_travel_agencies' => AgencyProfile::query()
                    ->where('verification_status', 'approved')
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

        return response()->json([
            'user' => $user,
            'stats' => $stats,
            'recent_itineraries' => $user->itineraries()->latest()->take(2)->get(),
            'trending_destinations' => $trendingDestinations,
            'notifications' => $this->buildNotifications($user),
        ]);
    }

    private function buildNotifications($user): Collection
    {
        $itineraryApprovals = Itinerary::query()
            ->where('user_id', $user->id)
            ->where('moderation_status', 'approved')
            ->whereNotNull('approved_at')
            ->latest('approved_at')
            ->take(3)
            ->get(['id', 'title', 'approved_at'])
            ->map(function (Itinerary $itinerary): array {
                return [
                    'kind' => 'itinerary_approved',
                    'title' => 'Itinerary Approved',
                    'message' => "Your '{$itinerary->title}' was approved by the community.",
                    'time' => $itinerary->approved_at?->diffForHumans() ?? 'Recently',
                    'timestamp' => $itinerary->approved_at?->timestamp ?? 0,
                    'unread' => $itinerary->approved_at?->gt(now()->subDay()) ?? false,
                ];
            });

        $aiGeneratedItineraries = Itinerary::query()
            ->where('user_id', $user->id)
            ->where('source_type', 'ai_generated')
            ->latest()
            ->take(2)
            ->get(['title', 'created_at'])
            ->map(function (Itinerary $itinerary): array {
                return [
                    'kind' => 'ai_generated',
                    'title' => 'AI Itinerary Generated',
                    'message' => "Your '{$itinerary->title}' itinerary was generated successfully.",
                    'time' => $itinerary->created_at?->diffForHumans() ?? 'Recently',
                    'timestamp' => $itinerary->created_at?->timestamp ?? 0,
                    'unread' => $itinerary->created_at?->gt(now()->subDay()) ?? false,
                ];
            });

        $destinationUpdates = Destination::query()
            ->where('moderation_status', 'approved')
            ->whereNotNull('approved_at')
            ->latest('approved_at')
            ->take(3)
            ->get(['name', 'province', 'approved_at'])
            ->map(function (Destination $destination): array {
                $province = $destination->province ?: 'CALABARZON';

                return [
                    'kind' => 'destination_added',
                    'title' => 'New Destination Added',
                    'message' => "{$destination->name} in {$province} has been verified and listed.",
                    'time' => $destination->approved_at?->diffForHumans() ?? 'Recently',
                    'timestamp' => $destination->approved_at?->timestamp ?? 0,
                    'unread' => $destination->approved_at?->gt(now()->subDay()) ?? false,
                ];
            });

        $reviewActivity = DestinationReview::query()
            ->where('user_id', $user->id)
            ->latest()
            ->take(2)
            ->with('destination:id,name')
            ->get()
            ->map(function (DestinationReview $review): array {
                $destinationName = $review->destination?->name ?: 'a destination';

                return [
                    'kind' => 'review_activity',
                    'title' => 'Review Received',
                    'message' => "Your review for {$destinationName} received new activity.",
                    'time' => $review->created_at?->diffForHumans() ?? 'Recently',
                    'timestamp' => $review->created_at?->timestamp ?? 0,
                    'unread' => $review->created_at?->gt(now()->subDay()) ?? false,
                ];
            });

        return $itineraryApprovals
            ->concat($aiGeneratedItineraries)
            ->concat($destinationUpdates)
            ->concat($reviewActivity)
            ->sortByDesc('timestamp')
            ->take(8)
            ->values();
    }
}
