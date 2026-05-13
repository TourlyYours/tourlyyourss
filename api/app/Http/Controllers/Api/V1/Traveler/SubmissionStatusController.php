<?php

namespace App\Http\Controllers\Api\V1\Traveler;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubmissionStatusController extends Controller
{
    private function sourceLabel(string $type, ?string $sourceType): string
    {
        if ($type === 'destination') {
            return 'User-submitted destination';
        }

        return match ($sourceType) {
            'ai_generated' => 'AI-generated itinerary',
            'community_submission' => 'Shared itinerary',
            default => 'Traveler itinerary',
        };
    }

    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();
        $selectedStatus = $request->string('status')->value() ?: 'all';

        $itineraries = $user->itineraries()
            ->latest()
            ->take(6)
            ->get()
            ->map(function ($itinerary) {
                return [
                    'title' => $itinerary->title,
                    'submitted_at' => $itinerary->created_at,
                    'status' => $itinerary->moderation_status,
                    'message' => $itinerary->moderation_status === 'rejected'
                        ? 'Submission already exists in our database'
                        : null,
                    'image' => $itinerary->cover_image_url ?? null,
                    'type' => 'itinerary',
                    'source_type' => $itinerary->source_type,
                    'source_label' => $this->sourceLabel('itinerary', $itinerary->source_type),
                ];
            });

        $destinations = Destination::query()
            ->where('created_by', $user->id)
            ->latest()
            ->take(6)
            ->get()
            ->map(function (Destination $destination) {
                return [
                    'title' => $destination->name,
                    'submitted_at' => $destination->created_at,
                    'status' => $destination->moderation_status,
                    'message' => $destination->moderation_status === 'rejected'
                        ? 'Submission already exists in our database'
                        : null,
                    'image' => $destination->cover_image_url,
                    'type' => 'destination',
                    'source_type' => $destination->source_type,
                    'source_label' => $this->sourceLabel('destination', $destination->source_type),
                ];
            });

        $allItems = $itineraries->concat($destinations)->sortByDesc('submitted_at')->values();
        $items = $allItems;

        if ($selectedStatus !== 'all') {
            $items = $items->where('status', $selectedStatus)->values();
        }

        return response()->json([
            'items' => $items->values(),
            'filters' => [
                'status' => $selectedStatus,
            ],
            'summary' => [
                'draft' => $allItems->where('status', 'draft')->count(),
                'pending' => $allItems->where('status', 'pending')->count(),
                'approved' => $allItems->where('status', 'approved')->count(),
                'rejected' => $allItems->where('status', 'rejected')->count(),
            ],
        ]);
    }
}
