<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $user = $request->user()->loadMissing('travelerProfile');

        return response()->json([
            'user' => $user,
            'member_since' => $user->created_at,
            'traveler_profile' => $user->isTraveler() && $user->travelerProfile
                ? [
                    'personality_type' => $user->travelerProfile->personality_type,
                    'travel_pace' => $user->travelerProfile->travel_pace,
                    'budget_preference' => $user->travelerProfile->budget_preference,
                    'trip_intensity' => $user->travelerProfile->trip_intensity,
                    'activity_preferences' => $user->travelerProfile->activity_preferences ?? [],
                    'travel_styles' => $user->travelerProfile->travel_styles ?? [],
                    'questionnaire_answers' => $user->travelerProfile->questionnaire_answers ?? [],
                ]
                : null,
        ]);
    }

    public function update(ProfileUpdateRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $validated['name'] = trim($validated['first_name'].' '.$validated['last_name']);

        $request->user()->fill($validated);

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return response()->json([
            'message' => 'Profile updated successfully.',
            'user' => $request->user()->fresh(),
        ]);
    }

    public function destroy(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string'],
        ]);

        $user = $request->user();

        abort_unless(Hash::check($validated['password'], $user->password), 422, 'The provided password is incorrect.');

        $token = (string) $request->attributes->get('jwt_token', '');

        $request->user()->delete();

        if ($token !== '') {
            app(\App\Services\Auth\JwtService::class)->invalidate($token);
        }

        return response()->json([
            'message' => 'Account deleted successfully.',
        ]);
    }
}
