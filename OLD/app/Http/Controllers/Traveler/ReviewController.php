<?php

namespace App\Http\Controllers\Traveler;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('traveler.reviews.index', [
            'reviews' => $request->user()->reviews()
                ->with('destination')
                ->latest()
                ->paginate(10),
        ]);
    }
}

