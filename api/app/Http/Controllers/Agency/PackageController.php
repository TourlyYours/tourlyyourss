<?php

namespace App\Http\Controllers\Agency;

use App\Http\Controllers\Controller;
use App\Http\Requests\AgencyPackageRequest;
use App\Models\AgencyPackage;
use App\Models\AgencyPackageHistory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PackageController extends Controller
{
    public function index(Request $request): View
    {
        $agencyProfile = $request->user()->agencyProfile;
        abort_unless($agencyProfile !== null, 404);
        $agencyProfile->normalizeVerificationState();

        if ($agencyProfile->verification_status === 'approved') {
            return view('agency.packages.index', [
                'packages' => $agencyProfile->packages()->latest()->paginate(10),
            ]);
        }

        if (! $agencyProfile->hasVerificationSubmission()) {
            return view('agency.registration', ['agency' => $agencyProfile]);
        }

        return view('agency.verifying', ['agency' => $agencyProfile]);
    }

    public function create(): View
    {
        $agencyProfile = auth()->user()->agencyProfile;
        abort_unless($agencyProfile !== null, 404);
        abort_unless($agencyProfile->verification_status === 'approved', 403);

        return view('agency.packages.form', [
            'package' => new AgencyPackage(),
            'formAction' => route('agency.packages.store'),
            'formMethod' => 'POST',
        ]);
    }

    public function store(AgencyPackageRequest $request): RedirectResponse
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

        return redirect()->route('agency.packages.index')->with('status', 'package-saved');
    }

    public function edit(Request $request, AgencyPackage $package): View
    {
        abort_unless($package->agency_profile_id === $request->user()->agencyProfile?->id, 404);
        abort_unless($request->user()->agencyProfile?->verification_status === 'approved', 403);

        return view('agency.packages.form', [
            'package' => $package,
            'formAction' => route('agency.packages.update', $package),
            'formMethod' => 'PUT',
        ]);
    }

    public function update(AgencyPackageRequest $request, AgencyPackage $package): RedirectResponse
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

        return redirect()->route('agency.packages.index')->with('status', 'package-saved');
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
