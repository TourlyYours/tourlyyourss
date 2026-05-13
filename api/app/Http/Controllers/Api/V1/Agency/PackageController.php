<?php

namespace App\Http\Controllers\Api\V1\Agency;

use App\Http\Controllers\Api\V1\Concerns\InteractsWithPagination;
use App\Http\Controllers\Controller;
use App\Http\Requests\AgencyPackageRequest;
use App\Models\AgencyPackage;
use App\Models\AgencyPackageHistory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PackageController extends Controller
{
    use InteractsWithPagination;

    public function index(Request $request): JsonResponse
    {
        $agencyProfile = $request->user()->agencyProfile;
        abort_unless($agencyProfile !== null, 404);
        $agencyProfile->normalizeVerificationState();

        $paginator = $agencyProfile->packages()->latest()->paginate(10)->withQueryString();

        return response()->json(array_merge($this->paginationPayload($paginator), [
            'agency_state' => [
                'verification_status' => $agencyProfile->verification_status,
                'has_submission' => $agencyProfile->hasVerificationSubmission(),
            ],
        ]));
    }

    public function store(AgencyPackageRequest $request): JsonResponse
    {
        $agencyProfile = $request->user()->agencyProfile;
        abort_unless($agencyProfile !== null, 404);
        abort_unless($agencyProfile->verification_status === 'approved', 403);

        $createdPackage = $agencyProfile->packages()->create([
            'title' => $request->string('title')->value(),
            'slug' => Str::slug($request->string('title')->value()).'-'.Str::lower(Str::random(6)),
            'description' => $request->input('description'),
            'package_type' => $request->input('package_type'),
            'price_from' => $request->input('price_from'),
            'price_to' => $request->input('price_to'),
            'duration_days' => $request->input('duration_days'),
            'destination_coverage' => $this->explodeTags($request->input('destination_coverage')),
            'feature_tags' => $this->explodeTags($request->input('feature_tags')),
            'contact_link' => $request->input('contact_link') ?: $agencyProfile->contact_link,
            'visibility_status' => $request->string('visibility_status')->value(),
            'moderation_status' => 'pending',
        ]);

        AgencyPackageHistory::create([
            'agency_package_id' => $createdPackage->id,
            'changed_by' => $request->user()->id,
            'event_type' => 'created',
            'before' => null,
            'after' => $createdPackage->only([
                'title',
                'description',
                'package_type',
                'price_from',
                'price_to',
                'duration_days',
                'destination_coverage',
                'feature_tags',
                'contact_link',
                'visibility_status',
                'moderation_status',
            ]),
        ]);

        return response()->json([
            'message' => 'Package saved successfully.',
            'package' => $createdPackage->fresh('historyEntries'),
        ], 201);
    }

    public function show(Request $request, AgencyPackage $package): JsonResponse
    {
        abort_unless($package->agency_profile_id === $request->user()->agencyProfile?->id, 404);

        return response()->json([
            'package' => $package->load(['historyEntries.actor', 'agencyProfile.user']),
        ]);
    }

    public function update(AgencyPackageRequest $request, AgencyPackage $package): JsonResponse
    {
        abort_unless($package->agency_profile_id === $request->user()->agencyProfile?->id, 404);
        abort_unless($request->user()->agencyProfile?->verification_status === 'approved', 403);

        $before = $package->only([
            'title',
            'description',
            'package_type',
            'price_from',
            'price_to',
            'duration_days',
            'destination_coverage',
            'feature_tags',
            'contact_link',
            'visibility_status',
            'moderation_status',
        ]);

        $package->update([
            'title' => $request->string('title')->value(),
            'description' => $request->input('description'),
            'package_type' => $request->input('package_type'),
            'price_from' => $request->input('price_from'),
            'price_to' => $request->input('price_to'),
            'duration_days' => $request->input('duration_days'),
            'destination_coverage' => $this->explodeTags($request->input('destination_coverage')),
            'feature_tags' => $this->explodeTags($request->input('feature_tags')),
            'contact_link' => $request->input('contact_link'),
            'visibility_status' => $request->string('visibility_status')->value(),
            'moderation_status' => 'pending',
        ]);

        AgencyPackageHistory::create([
            'agency_package_id' => $package->id,
            'changed_by' => $request->user()->id,
            'event_type' => 'updated_by_agency',
            'before' => $before,
            'after' => $package->only([
                'title',
                'description',
                'package_type',
                'price_from',
                'price_to',
                'duration_days',
                'destination_coverage',
                'feature_tags',
                'contact_link',
                'visibility_status',
                'moderation_status',
            ]),
        ]);

        return response()->json([
            'message' => 'Package saved successfully.',
            'package' => $package->fresh('historyEntries'),
        ]);
    }

    private function explodeTags(?string $value): array
    {
        return collect(explode(',', (string) $value))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }
}
