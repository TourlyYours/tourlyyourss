<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AgencyProfile;
use App\Models\TravelerProfile;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Register a new account and optionally issue a personal access token.
     *
     * @unauthenticated
     */
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class, 'email')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'device_name' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', Rule::in([UserRole::Traveler->value, UserRole::TravelAgency->value])],
            'agency_name' => ['nullable', 'string', 'max:255', 'required_if:role,'.UserRole::TravelAgency->value],
        ]);

        $role = $validated['role'] ?? UserRole::Traveler->value;

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $role,
        ]);

        if ($role === UserRole::Traveler->value) {
            TravelerProfile::create([
                'user_id' => $user->id,
                'questionnaire_answers' => [],
            ]);
        }

        if ($role === UserRole::TravelAgency->value) {
            AgencyProfile::create([
                'user_id' => $user->id,
                'agency_name' => $validated['agency_name'],
                'slug' => Str::slug($validated['agency_name']).'-'.$user->id,
                'verification_status' => 'draft',
            ]);
        }

        if (! empty($validated['device_name'])) {
            $token = $user->createToken($validated['device_name'])->plainTextToken;

            return response()->json([
                'message' => 'Registration successful.',
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => $user,
            ], 201);
        }

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return response()->json([
            'message' => 'Registration successful.',
            'user' => $user,
        ], 201);
    }

    /**
     * Authenticate user for mobile token auth or stateful session auth.
     *
     * @throws ValidationException
     *
     * @unauthenticated
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $user = User::query()->where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials.'],
            ]);
        }

        if ($user->account_status !== 'active') {
            return response()->json([
                'message' => 'Your account is not active.',
            ], 403);
        }

        if (! empty($validated['device_name'])) {
            $token = $user->createToken($validated['device_name'])->plainTextToken;

            return response()->json([
                'message' => 'Login successful.',
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => $user,
            ]);
        }

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return response()->json([
            'message' => 'Login successful.',
            'user' => $user,
        ]);
    }

    /**
     * Return currently authenticated user.
     */
    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'user' => $request->user(),
        ]);
    }

    /**
     * Logout the user for both token and session based auth.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()?->currentAccessToken()?->delete();

        if ($request->hasSession()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return response()->json([
            'message' => 'Logged out successfully.',
        ]);
    }
}
