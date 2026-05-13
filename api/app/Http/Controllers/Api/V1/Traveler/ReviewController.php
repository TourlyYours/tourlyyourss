<?php

namespace App\Http\Controllers\Api\V1\Traveler;

use App\Http\Controllers\Api\V1\Concerns\InteractsWithPagination;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    use InteractsWithPagination;

    public function __invoke(Request $request): JsonResponse
    {
        $reviewsQuery = $request->user()->reviews()
            ->with('destination')
            ->latest();

        $paginator = (clone $reviewsQuery)
            ->paginate(10)
            ->withQueryString();

        $averageRating = (clone $reviewsQuery)->avg('rating');

        return response()->json(array_merge($this->paginationPayload($paginator), [
            'summary' => [
                'review_count' => $paginator->total(),
                'average_rating' => $averageRating ? round((float) $averageRating, 1) : 0,
                'with_text_count' => (clone $reviewsQuery)->whereNotNull('review')->where('review', '!=', '')->count(),
            ],
        ]));
    }

    public function destroy(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        $deletedCount = $request->user()->reviews()
            ->whereIn('id', $validated['ids'])
            ->delete();

        return response()->json([
            'message' => $deletedCount === 1 ? 'Review deleted successfully.' : 'Reviews deleted successfully.',
            'deleted_count' => $deletedCount,
        ]);
    }
}
