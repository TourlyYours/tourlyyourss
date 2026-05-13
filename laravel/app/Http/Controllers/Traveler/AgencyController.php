<?php

namespace App\Http\Controllers\Traveler;

use App\Http\Controllers\Controller;
use App\Models\AgencyProfile;
use App\Models\Referral;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class AgencyController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim($request->string('q')->value());
        $perPage = 9;

        $travelerInterests = collect($request->user()->travelerProfile?->activity_preferences ?? [])
            ->map(fn (string $interest) => str($interest)->replace('_', ' ')->lower()->value());

        $agencies = AgencyProfile::query()
            ->where('verification_status', 'approved')
            ->select([
                'id',
                'user_id',
                'agency_name',
                'slug',
                'province',
                'description',
            ])
            ->with(['packages' => fn ($query) => $query
                ->where('moderation_status', 'approved')
                ->where('visibility_status', 'published')
                ->select([
                    'id',
                    'agency_profile_id',
                    'title',
                    'feature_tags',
                    'created_at',
                ])
                ->latest()])
            ->get()
            ->when($q !== '', function ($collection) use ($q) {
                $needle = strtolower($q);

                return $collection->filter(function (AgencyProfile $agency) use ($needle) {
                    return str_contains(strtolower((string) $agency->agency_name), $needle)
                        || str_contains(strtolower((string) $agency->province), $needle)
                        || str_contains(strtolower((string) $agency->description), $needle);
                });
            })
            ->map(function (AgencyProfile $agency) use ($travelerInterests) {
                $tags = $agency->packages
                    ->flatMap(fn ($package) => $package->feature_tags ?? [])
                    ->map(fn (string $tag) => str($tag)->replace('_', ' ')->lower()->value())
                    ->unique()
                    ->values();

                $matches = $travelerInterests->filter(fn (string $interest) => $tags->contains($interest))->count();
                $max = max(1, $travelerInterests->count());
                $agency->match_percent = $travelerInterests->isEmpty()
                    ? 100
                    : (int) round(min(1, $matches / $max) * 100);
                $agency->avg_rating = 4.9;
                $agency->referrals_count = 1200;

                return $agency;
            })
            ->sortByDesc('match_percent')
            ->values();

        $currentPage = Paginator::resolveCurrentPage('page');
        $pageItems = $agencies->forPage($currentPage, $perPage)->values();

        $agencies = new LengthAwarePaginator(
            $pageItems,
            $agencies->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('traveler.agencies.index', [
            'agencies' => $agencies,
            'q' => $q,
        ]);
    }

    public function show(AgencyProfile $agencyProfile): View
    {
        abort_unless($agencyProfile->verification_status === 'approved', 404);

        return view('traveler.agencies.show', [
            'agency' => $agencyProfile->load(['packages' => fn ($query) => $query->latest()]),
        ]);
    }

    public function redirectContact(Request $request, AgencyProfile $agencyProfile): RedirectResponse
    {
        abort_unless($agencyProfile->verification_status === 'approved', 404);

        $target = $request->string('target')->value() ?: 'contact_link';
        $packageId = $request->integer('package_id');
        $package = null;

        $url = match ($target) {
            'facebook' => $agencyProfile->facebook_url,
            'instagram' => $agencyProfile->instagram_url,
            'phone' => $agencyProfile->phone ? 'tel:'.$agencyProfile->phone : null,
            'website' => $agencyProfile->website,
            'contact_link' => $agencyProfile->contact_link,
            'package' => tap(
                $agencyProfile->packages()
                    ->whereKey($packageId)
                    ->where('moderation_status', 'approved')
                    ->where('visibility_status', 'published')
                    ->first(),
                fn ($item) => $package = $item
            )?->contact_link,
            default => null,
        };

        abort_if(blank($url), 404);

        Referral::create([
            'traveler_id' => $request->user()->id,
            'agency_profile_id' => $agencyProfile->id,
            'agency_package_id' => $package?->id,
            'channel' => 'contact_redirect',
            'source_page' => str($request->headers->get('referer') ?? 'traveler_agency')->limit(255)->value(),
            'clicked_at' => now(),
            'metadata' => [
                'target' => $target,
            ],
        ]);

        return redirect()->away($url);
    }
}
