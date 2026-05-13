<?php

namespace App\Http\Controllers\Api\V1\Agency;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'user' => $user,
            'member_since' => $user->created_at,
            'agency' => $user->agencyProfile,
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $user = $request->user();
        $agency = $user->agencyProfile;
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

        return response()->json([
            'message' => 'Agency profile updated successfully.',
            'user' => $user->fresh(),
            'member_since' => $user->created_at,
            'agency' => $agency->fresh(),
        ]);
    }
}
