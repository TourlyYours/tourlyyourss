<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgencyPackage;
use App\Models\AgencyPackageHistory;
use App\Models\Destination;
use App\Models\Itinerary;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ModerationController extends Controller
{
    public function showDestination(Destination $destination): View
    {
        return view('admin.moderation.destination-review', [
            'destination' => $destination->load(['creator', 'approver', 'reviews.user']),
        ]);
    }

    public function destinations(Request $request): View
    {
        $status = $request->string('status')->value() ?: 'pending';
        $q = trim($request->string('q')->value());
        $province = trim($request->string('province')->value());

        $destinations = Destination::query()
            ->with(['creator', 'approver'])
            ->when($status !== 'all', fn ($query) => $query->where('moderation_status', $status))
            ->when($province !== '' && strtolower($province) !== 'all', fn ($query) => $query->where('province', $province))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($subQuery) use ($q) {
                    $subQuery
                        ->where('name', 'like', "%{$q}%")
                        ->orWhere('province', 'like', "%{$q}%")
                        ->orWhere('city', 'like', "%{$q}%")
                        ->orWhereHas('creator', fn ($userQuery) => $userQuery->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.moderation.destinations', [
            'destinations' => $destinations,
            'status' => $status,
            'q' => $q,
            'province' => $province === '' ? 'all' : $province,
            'provinces' => Destination::query()->select('province')->distinct()->orderBy('province')->pluck('province'),
        ]);
    }

    public function updateDestinationStatus(Request $request, Destination $destination): RedirectResponse
    {
        if ($destination->moderation_status !== 'pending') {
            return back()->with('status', 'destination-already-moderated');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected'],
        ]);

        $destination->update([
            'moderation_status' => $validated['status'],
            'approved_by' => $validated['status'] === 'approved' ? $request->user()->id : null,
            'approved_at' => $validated['status'] === 'approved' ? now() : null,
        ]);

        return back()->with('status', 'destination-status-updated');
    }

    public function showItinerary(Itinerary $itinerary): View
    {
        return view('admin.moderation.itinerary-review', [
            'itinerary' => $itinerary->load(['user', 'days.stops']),
        ]);
    }

    public function itineraries(Request $request): View
    {
        $status = $request->string('status')->value() ?: 'pending';
        $q = trim($request->string('q')->value());

        $itineraries = Itinerary::query()
            ->with([
                'user',
                'days' => fn ($query) => $query->withCount('stops'),
            ])
            ->when($status !== 'all', fn ($query) => $query->where('moderation_status', $status))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($subQuery) use ($q) {
                    $subQuery
                        ->where('title', 'like', "%{$q}%")
                        ->orWhere('destination_scope', 'like', "%{$q}%")
                        ->orWhereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.moderation.itineraries', [
            'itineraries' => $itineraries,
            'status' => $status,
            'q' => $q,
        ]);
    }

    public function updateItineraryStatus(Request $request, Itinerary $itinerary): RedirectResponse
    {
        if (in_array($itinerary->moderation_status, ['approved', 'rejected'], true)) {
            return back()->with('status', 'itinerary-already-moderated');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:draft,pending,approved,rejected'],
        ]);

        $itinerary->update([
            'moderation_status' => $validated['status'],
            'approved_by' => $validated['status'] === 'approved' ? $request->user()->id : null,
            'approved_at' => $validated['status'] === 'approved' ? now() : null,
        ]);

        return back()->with('status', 'itinerary-status-updated');
    }

    public function showAgencyPackage(AgencyPackage $package): View
    {
        return view('admin.moderation.package-review', [
            'package' => $package->load(['agencyProfile.user', 'historyEntries.actor']),
        ]);
    }

    public function agencyPackages(Request $request): View
    {
        $status = $request->string('status')->value() ?: 'pending';
        $q = trim($request->string('q')->value());

        $packages = AgencyPackage::query()
            ->with(['agencyProfile.user'])
            ->when($status !== 'all', fn ($query) => $query->where('moderation_status', $status))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($subQuery) use ($q) {
                    $subQuery
                        ->where('title', 'like', "%{$q}%")
                        ->orWhere('description', 'like', "%{$q}%")
                        ->orWhereHas('agencyProfile', fn ($agencyQuery) => $agencyQuery->where('agency_name', 'like', "%{$q}%"));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.moderation.packages', [
            'packages' => $packages,
            'status' => $status,
            'q' => $q,
        ]);
    }

    public function updateAgencyPackageStatus(Request $request, AgencyPackage $package): RedirectResponse
    {
        if ($package->moderation_status !== 'pending') {
            return back()->with('status', 'package-already-moderated');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected'],
        ]);

        $before = $package->only([
            'visibility_status',
            'moderation_status',
        ]);

        $package->update([
            'moderation_status' => $validated['status'],
            'visibility_status' => $validated['status'] === 'approved'
                ? ($package->visibility_status === 'published' ? 'published' : 'draft')
                : 'draft',
        ]);

        AgencyPackageHistory::create([
            'agency_package_id' => $package->id,
            'changed_by' => $request->user()->id,
            'event_type' => 'moderated_by_admin',
            'before' => $before,
            'after' => $package->only([
                'visibility_status',
                'moderation_status',
            ]),
        ]);

        return back()->with('status', 'package-status-updated');
    }
}
