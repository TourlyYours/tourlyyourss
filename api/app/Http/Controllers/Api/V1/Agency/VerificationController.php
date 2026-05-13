<?php

namespace App\Http\Controllers\Api\V1\Agency;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VerificationController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $agency = $request->user()->agencyProfile;
        abort_unless($agency !== null, 404);
        $agency->normalizeVerificationState();

        return response()->json([
            'agency' => $agency,
            'state' => $agency->verification_status === 'approved'
                ? 'approved'
                : ($agency->hasVerificationSubmission() ? 'verifying' : 'registration_required'),
            'has_submission' => $agency->hasVerificationSubmission(),
            'business_license_url' => $agency->business_license_path
                ? Storage::disk('public')->url($agency->business_license_path)
                : null,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $agency = $request->user()->agencyProfile;
        abort_unless($agency !== null, 404);
        $agency->normalizeVerificationState();

        if ($agency->verification_status === 'approved') {
            return response()->json([
                'message' => 'Agency is already approved.',
            ], 409);
        }

        $validated = $request->validate([
            'business_license' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'description' => ['required', 'string'],
            'province' => ['required', 'string', 'max:255'],
            'business_address' => ['nullable', 'string', 'max:255'],
            'contact_1' => ['required', 'string', 'max:255'],
            'contact_2' => ['nullable', 'string', 'max:255'],
        ]);

        $licensePath = $agency->business_license_path;
        if ($request->hasFile('business_license')) {
            $licensePath = $request->file('business_license')->store('agency/licenses', 'public');
        }

        $primary = $validated['contact_1'];
        $secondary = $validated['contact_2'] ?? null;

        $agency->update([
            'description' => $validated['description'],
            'province' => $validated['province'],
            'business_address' => $validated['business_address'] ?: $validated['province'],
            'phone' => str_starts_with($primary, '+') ? $primary : ($agency->phone ?: null),
            'contact_link' => filter_var($primary, FILTER_VALIDATE_URL) ? $primary : ($agency->contact_link ?: null),
            'facebook_url' => str_contains(strtolower($primary), 'facebook') ? (filter_var($primary, FILTER_VALIDATE_URL) ? $primary : null) : $agency->facebook_url,
            'instagram_url' => str_contains(strtolower((string) $secondary), 'instagram') ? (filter_var((string) $secondary, FILTER_VALIDATE_URL) ? $secondary : null) : $agency->instagram_url,
            'verification_status' => 'pending',
            'verification_submitted_at' => now(),
            'verified_by' => null,
            'verified_at' => null,
            'business_license_path' => $licensePath,
        ]);

        return response()->json([
            'message' => 'Agency verification submitted successfully.',
            'agency' => $agency->fresh(),
            'state' => 'verifying',
            'business_license_url' => $licensePath ? Storage::disk('public')->url($licensePath) : null,
        ]);
    }
}
