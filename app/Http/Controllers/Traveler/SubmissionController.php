<?php

namespace App\Http\Controllers\Traveler;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    public function __invoke(Request $request): View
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
                    'subtitle' => ucfirst(str_replace('_', ' ', $itinerary->source_type)),
                    'submitted_at' => $itinerary->created_at,
                    'status' => $itinerary->moderation_status,
                    'message' => $itinerary->moderation_status === 'rejected'
                        ? 'Submission already exists in our database'
                        : null,
                    'image' => $itinerary->cover_image_url ?? null,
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
                    'subtitle' => $destination->category ?? 'Destination',
                    'submitted_at' => $destination->created_at,
                    'status' => $destination->moderation_status,
                    'message' => $destination->moderation_status === 'rejected'
                        ? 'Submission already exists in our database'
                        : null,
                    'image' => $destination->cover_image_url,
                ];
            });

        $items = $itineraries->concat($destinations)->sortByDesc('submitted_at')->values();

        if ($selectedStatus !== 'all') {
            $items = $items->where('status', $selectedStatus)->values();
        }

        return view('traveler.submission-status.index', [
            'items' => $items,
            'selectedStatus' => $selectedStatus,
        ]);
    }
}
