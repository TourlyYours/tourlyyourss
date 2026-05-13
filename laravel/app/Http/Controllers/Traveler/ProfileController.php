<?php

namespace App\Http\Controllers\Traveler;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return view('traveler.profile.index', [
            'user' => $user,
            'profile' => $user->travelerProfile,
            'stats' => [
                'trips' => $user->itineraries()->count(),
                'submissions' => Destination::query()->where('created_by', $user->id)->count(),
                'reviews' => $user->reviews()->count(),
                'saved_plans' => $user->itineraries()->where('source_type', 'community_submission')->count(),
            ],
        ]);
    }
}
