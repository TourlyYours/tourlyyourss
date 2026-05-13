<?php

namespace App\Http\Controllers\Api\V1\Traveler;

use App\Http\Controllers\Api\V1\Concerns\InteractsWithPagination;
use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\DestinationReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class DestinationController extends Controller
{
    use InteractsWithPagination;

    public function index(Request $request): JsonResponse
    {
        $category = $request->string('category')->lower()->value();
        $province = trim((string) $request->string('province')->value());
        $q = trim($request->string('q')->value());

        $allowedCategories = collect(['all', 'beach', 'mountain', 'adventure', 'leisure', 'culture', 'food']);
        if (! $allowedCategories->contains($category)) {
            $category = 'all';
        }

        $provinceOptions = collect(Cache::remember('traveler_destinations:province_options', now()->addMinutes(10), function () {
            return Destination::query()
                ->where('moderation_status', 'approved')
                ->select('province')
                ->distinct()
                ->orderBy('province')
                ->pluck('province')
                ->filter()
                ->values()
                ->all();
        }))
            ->map(fn ($item) => is_scalar($item) ? trim((string) $item) : null)
            ->filter()
            ->unique()
            ->values();

        if ($province !== '' && ! $provinceOptions->contains($province)) {
            $province = 'all';
        }

        if ($province === '') {
            $province = 'all';
        }

        $categoryKeywords = [
            'beach' => ['beach', 'coast', 'island'],
            'mountain' => ['mountain', 'hiking', 'trail', 'volcano'],
            'adventure' => ['adventure', 'hiking', 'falls', 'cave'],
            'leisure' => ['leisure', 'resort', 'hot springs', 'relax'],
            'culture' => ['culture', 'heritage', 'historical', 'museum'],
            'food' => ['food', 'dining', 'culinary'],
        ];

        $paginator = Destination::query()
            ->where('moderation_status', 'approved')
            ->withCount([
                'reviews as approved_reviews_count' => fn ($query) => $query->where('moderation_status', 'approved'),
            ])
            ->withAvg([
                'reviews as approved_reviews_avg' => fn ($query) => $query->where('moderation_status', 'approved'),
            ], 'rating')
            ->when($province !== 'all', fn ($query) => $query->where('province', $province))
            ->when($category !== 'all', function ($query) use ($category, $categoryKeywords) {
                $keywords = $categoryKeywords[$category] ?? [$category];

                $query->where(function ($subQuery) use ($keywords) {
                    foreach ($keywords as $keyword) {
                        $subQuery
                            ->orWhereRaw('LOWER(category) like ?', ['%'.strtolower($keyword).'%'])
                            ->orWhereRaw('LOWER(name) like ?', ['%'.strtolower($keyword).'%'])
                            ->orWhereRaw('LOWER(short_description) like ?', ['%'.strtolower($keyword).'%'])
                            ->orWhere('tags', 'like', '%'.$keyword.'%');
                    }
                });
            })
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($subQuery) use ($q) {
                    $subQuery
                        ->where('name', 'like', "%{$q}%")
                        ->orWhere('province', 'like', "%{$q}%")
                        ->orWhere('city', 'like', "%{$q}%")
                        ->orWhere('short_description', 'like', "%{$q}%")
                        ->orWhere('description', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return response()->json(array_merge($this->paginationPayload($paginator), [
            'filters' => [
                'category' => $category,
                'province' => $province,
                'q' => $q,
            ],
            'province_options' => $provinceOptions,
        ]));
    }

    public function show(Request $request, Destination $destination): JsonResponse
    {
        abort_unless($destination->moderation_status === 'approved', 404);

        $reviews = $destination->reviews()
            ->where('moderation_status', 'approved')
            ->with('user:id,name')
            ->latest()
            ->get();

        return response()->json([
            'destination' => $destination,
            'reviews' => $reviews,
            'review_summary' => [
                'average_rating' => round((float) ($reviews->avg('rating') ?? 0), 1),
                'review_count' => $reviews->count(),
                'rating_breakdown' => collect([5, 4, 3, 2, 1])->mapWithKeys(function (int $rating) use ($reviews) {
                    $count = $reviews->where('rating', $rating)->count();
                    $total = max(1, $reviews->count());

                    return [
                        $rating => [
                            'count' => $count,
                            'percent' => (int) round(($count / $total) * 100),
                        ],
                    ];
                }),
            ],
            'existing_review' => DestinationReview::query()
                ->where('destination_id', $destination->id)
                ->where('user_id', $request->user()->id)
                ->first(),
        ]);
    }

    public function storeReview(Request $request, Destination $destination): JsonResponse
    {
        abort_unless($destination->moderation_status === 'approved', 404);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review' => ['nullable', 'string', 'max:1000'],
        ]);

        $review = DestinationReview::updateOrCreate(
            [
                'destination_id' => $destination->id,
                'user_id' => $request->user()->id,
            ],
            [
                'rating' => $validated['rating'],
                'review' => $validated['review'] ?? null,
                'moderation_status' => 'approved',
                'reviewed_by' => null,
                'reviewed_at' => null,
            ],
        );

        return response()->json([
            'message' => 'Review saved successfully.',
            'review' => $review->fresh('user'),
        ]);
    }
}
