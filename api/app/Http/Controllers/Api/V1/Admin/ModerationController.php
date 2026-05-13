<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\Concerns\InteractsWithPagination;
use App\Http\Controllers\Controller;
use App\Models\AgencyPackage;
use App\Models\AgencyPackageHistory;
use App\Models\Destination;
use App\Models\Itinerary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ModerationController extends Controller
{
    use InteractsWithPagination;

    public function destinations(Request $request): JsonResponse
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
            ->paginate(10)
            ->withQueryString();

        return response()->json(array_merge($this->paginationPayload($destinations), [
            'filters' => [
                'status' => $status,
                'q' => $q,
                'province' => $province === '' ? 'all' : $province,
            ],
            'summary' => [
                'pending' => Destination::query()->where('moderation_status', 'pending')->count(),
                'approved' => Destination::query()->where('moderation_status', 'approved')->count(),
                'rejected' => Destination::query()->where('moderation_status', 'rejected')->count(),
            ],
            'provinces' => Destination::query()->select('province')->distinct()->orderBy('province')->pluck('province'),
        ]));
    }

    public function showDestination(Destination $destination): JsonResponse
    {
        return response()->json([
            'destination' => $destination->load(['creator', 'approver', 'reviews.user']),
        ]);
    }

    public function updateDestinationStatus(Request $request, Destination $destination): JsonResponse
    {
        if ($destination->moderation_status !== 'pending') {
            return response()->json([
                'message' => 'Destination already moderated.',
            ], 409);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected'],
        ]);

        $destination->update([
            'moderation_status' => $validated['status'],
            'approved_by' => $validated['status'] === 'approved' ? $request->user()->id : null,
            'approved_at' => $validated['status'] === 'approved' ? now() : null,
        ]);

        return response()->json([
            'message' => 'Destination status updated successfully.',
            'destination' => $destination->fresh(),
        ]);
    }

    public function itineraries(Request $request): JsonResponse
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
            ->paginate(10)
            ->withQueryString();

        return response()->json(array_merge($this->paginationPayload($itineraries), [
            'filters' => [
                'status' => $status,
                'q' => $q,
            ],
            'summary' => [
                'pending' => Itinerary::query()->where('moderation_status', 'pending')->count(),
                'approved' => Itinerary::query()->where('moderation_status', 'approved')->count(),
                'rejected' => Itinerary::query()->where('moderation_status', 'rejected')->count(),
            ],
        ]));
    }

    public function showItinerary(Itinerary $itinerary): JsonResponse
    {
        return response()->json([
            'itinerary' => $itinerary->load(['user', 'days.stops']),
        ]);
    }

    public function updateItineraryStatus(Request $request, Itinerary $itinerary): JsonResponse
    {
        if (in_array($itinerary->moderation_status, ['approved', 'rejected'], true)) {
            return response()->json([
                'message' => 'Itinerary already moderated.',
            ], 409);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:draft,pending,approved,rejected'],
        ]);

        $itinerary->update([
            'moderation_status' => $validated['status'],
            'approved_by' => $validated['status'] === 'approved' ? $request->user()->id : null,
            'approved_at' => $validated['status'] === 'approved' ? now() : null,
        ]);

        return response()->json([
            'message' => 'Itinerary status updated successfully.',
            'itinerary' => $itinerary->fresh(),
        ]);
    }

    public function agencyPackages(Request $request): JsonResponse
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
            ->paginate(10)
            ->withQueryString();

        return response()->json(array_merge($this->paginationPayload($packages), [
            'filters' => [
                'status' => $status,
                'q' => $q,
            ],
            'summary' => [
                'pending' => AgencyPackage::query()->where('moderation_status', 'pending')->count(),
                'approved' => AgencyPackage::query()->where('moderation_status', 'approved')->count(),
                'rejected' => AgencyPackage::query()->where('moderation_status', 'rejected')->count(),
            ],
        ]));
    }

    public function showAgencyPackage(AgencyPackage $package): JsonResponse
    {
        return response()->json([
            'package' => $package->load(['agencyProfile.user', 'historyEntries.actor']),
        ]);
    }

    public function updateAgencyPackageStatus(Request $request, AgencyPackage $package): JsonResponse
    {
        if ($package->moderation_status !== 'pending') {
            return response()->json([
                'message' => 'Package already moderated.',
            ], 409);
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

        return response()->json([
            'message' => 'Package status updated successfully.',
            'package' => $package->fresh(),
        ]);
    }
}
