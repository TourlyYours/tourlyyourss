<?php

namespace App\Http\Controllers\Api\V1\Traveler;

use App\Http\Controllers\Api\V1\Concerns\InteractsWithPagination;
use App\Http\Controllers\Controller;
use App\Models\Itinerary;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class CommunityItineraryController extends Controller
{
    use InteractsWithPagination;

    public function index(Request $request): JsonResponse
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
            ->when($theme !== 'all', fn (Builder $builder) => $this->applyThemeFilter($builder, $theme))
            ->latest();

        $paginator = $query->paginate(9)->withQueryString();

        $emptyFallback = collect();
        if ($paginator->isEmpty()) {
            $rawFallback = Cache::remember(
                'traveler_community:fallback:v2:'.$request->user()->id,
                now()->addMinutes(3),
                fn () => $request->user()->itineraries()->latest()->take(4)->get()
            );

            $emptyFallback = $this->normalizeFallback($rawFallback, $request);
        }

        return response()->json(array_merge($this->paginationPayload($paginator), [
            'filters' => [
                'theme' => $theme,
                'q' => $q,
            ],
            'empty_fallback' => $emptyFallback->values(),
            'theme_options' => ['all', 'beach', 'nature', 'hiking', 'culture', 'adventure', 'leisure'],
        ]));
    }

    public function show(Request $request, Itinerary $itinerary): JsonResponse
    {
        $allowed = $itinerary->user_id === $request->user()->id
            || ($itinerary->visibility === 'public' && $itinerary->moderation_status === 'approved');

        abort_unless($allowed, 404);

        return response()->json([
            'itinerary' => $itinerary->load(['days.stops.destination', 'user:id,name']),
            'can_save' => $itinerary->visibility === 'public' && $itinerary->moderation_status === 'approved',
        ]);
    }

    public function save(Request $request, Itinerary $itinerary): JsonResponse
    {
        abort_unless($itinerary->visibility === 'public' && $itinerary->moderation_status === 'approved', 404);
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

        return response()->json([
            'message' => 'Community itinerary saved successfully.',
            'itinerary' => $copy->fresh()->load('days.stops'),
        ], 201);
    }

    private function normalizeFallback(mixed $fallback, Request $request): Collection
    {
        $items = collect($fallback);

        $models = $items->filter(fn ($item) => $item instanceof Itinerary)->values();
        if ($models->isNotEmpty()) {
            return $models;
        }

        $ids = $items
            ->map(function ($item) {
                if (is_numeric($item)) {
                    return (int) $item;
                }

                if (is_array($item) && isset($item['id']) && is_numeric($item['id'])) {
                    return (int) $item['id'];
                }

                return null;
            })
            ->filter()
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return collect();
        }

        return $request->user()
            ->itineraries()
            ->whereIn('id', $ids)
            ->latest()
            ->take(4)
            ->get();
    }

    private function applyThemeFilter(Builder $query, string $theme): void
    {
        $themeConfig = $this->themeConfig()[$theme] ?? null;
        if (! is_array($themeConfig)) {
            return;
        }

        $categories = $themeConfig['categories'] ?? [];
        $keywords = $themeConfig['keywords'] ?? [];

        $query->where(function (Builder $scopedQuery) use ($categories, $keywords) {
            if (! empty($categories)) {
                $scopedQuery->whereHas('days.stops.destination', function (Builder $destinationQuery) use ($categories) {
                    $destinationQuery->whereIn('category', $categories);
                });
            }

            if (! empty($keywords)) {
                $scopedQuery->orWhere(function (Builder $textQuery) use ($keywords) {
                    foreach ($keywords as $keyword) {
                        $like = '%'.$keyword.'%';
                        $textQuery
                            ->orWhere('title', 'like', $like)
                            ->orWhere('summary', 'like', $like)
                            ->orWhere('destination_scope', 'like', $like)
                            ->orWhereHas('days.stops', function (Builder $stopQuery) use ($like) {
                                $stopQuery
                                    ->where('title', 'like', $like)
                                    ->orWhere('notes', 'like', $like);
                            });
                    }
                });
            }
        });
    }

    private function themeConfig(): array
    {
        return [
            'beach' => [
                'categories' => ['Beach'],
                'keywords' => ['beach', 'coast', 'coastal', 'island', 'shore', 'sandbar', 'bay'],
            ],
            'nature' => [
                'categories' => ['Nature'],
                'keywords' => ['nature', 'falls', 'river', 'lake', 'forest', 'mangrove', 'wind farm', 'georeserve'],
            ],
            'hiking' => [
                'categories' => ['Hiking', 'Adventure'],
                'keywords' => ['hike', 'hiking', 'trail', 'summit', 'mountain', 'camp', 'volcano'],
            ],
            'culture' => [
                'categories' => ['Culture'],
                'keywords' => ['culture', 'heritage', 'museum', 'church', 'art', 'artisan', 'history'],
            ],
            'adventure' => [
                'categories' => ['Adventure', 'Hiking'],
                'keywords' => ['adventure', 'extreme', 'challenge', 'climb', 'rafting', 'canyon', 'zipline'],
            ],
            'leisure' => [
                'categories' => ['Leisure'],
                'keywords' => ['leisure', 'relax', 'spa', 'resort', 'cafe', 'bistro', 'weekend', 'slow travel'],
            ],
        ];
    }
}
