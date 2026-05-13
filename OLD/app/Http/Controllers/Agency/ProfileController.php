<?php

namespace App\Http\Controllers\Agency;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function __invoke(Request $request): View
    {
        $agency = $request->user()->agencyProfile;

        return view('agency.profile', [
            'agency' => $agency,
            'isEditing' => $request->boolean('edit'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $agency = $request->user()->agencyProfile;
        abort_unless($agency !== null, 404);

        $validated = $request->validate([
            'agency_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'province' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'contact_link' => ['nullable', 'url', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
        ]);

        $agency->update($validated);

        return redirect()->route('agency.profile')->with('status', 'agency-profile-updated');
    }
}

