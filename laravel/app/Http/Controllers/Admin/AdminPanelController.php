<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgencyPackageHistory;
use App\Models\AgencyProfile;
use App\Models\Destination;
use App\Models\Itinerary;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class AdminPanelController extends Controller
{
    public function moderateContent(): View
    {
        return view('admin.moderate-content', [
            'stats' => [
                'itineraries' => [
                    'pending' => Itinerary::query()->where('moderation_status', 'pending')->count(),
                    'approved' => Itinerary::query()->where('moderation_status', 'approved')->count(),
                    'rejected' => Itinerary::query()->where('moderation_status', 'rejected')->count(),
                ],
                'destinations' => [
                    'pending' => Destination::query()->where('moderation_status', 'pending')->count(),
                    'approved' => Destination::query()->where('moderation_status', 'approved')->count(),
                    'rejected' => Destination::query()->where('moderation_status', 'rejected')->count(),
                ],
                'agencies' => [
                    'pending' => AgencyProfile::query()->where('verification_status', 'pending')->count(),
                    'approved' => AgencyProfile::query()->where('verification_status', 'approved')->count(),
                    'rejected' => AgencyProfile::query()->where('verification_status', 'rejected')->count(),
                ],
            ],
            'recentActions' => collect()
                ->merge(Destination::query()->latest()->take(4)->get()->map(fn ($item) => ['category' => 'Destination', 'name' => $item->name, 'status' => $item->moderation_status, 'time' => $item->updated_at]))
                ->merge(Itinerary::query()->latest()->take(4)->get()->map(fn ($item) => ['category' => 'Itinerary', 'name' => $item->title, 'status' => $item->moderation_status, 'time' => $item->updated_at]))
                ->merge(AgencyProfile::query()->latest()->take(4)->get()->map(fn ($item) => ['category' => 'Agency', 'name' => $item->agency_name, 'status' => $item->verification_status, 'time' => $item->updated_at]))
                ->sortByDesc('time')
                ->take(8)
                ->values(),
        ]);
    }

    public function agencyVerification(Request $request): View
    {
        $status = $request->string('status')->value() ?: 'all';
        $q = trim($request->string('q')->value());

        $agencies = AgencyProfile::query()
            ->with('user')
            ->withCount('packages')
            ->when($status !== 'all', fn ($query) => $query->where('verification_status', $status))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($subQuery) use ($q) {
                    $subQuery
                        ->where('agency_name', 'like', "%{$q}%")
                        ->orWhere('province', 'like', "%{$q}%")
                        ->orWhereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.agency-verification.index', [
            'status' => $status,
            'agencies' => $agencies,
            'q' => $q,
            'stats' => [
                'pending' => AgencyProfile::query()->where('verification_status', 'pending')->count(),
                'approved' => AgencyProfile::query()->where('verification_status', 'approved')->count(),
                'rejected' => AgencyProfile::query()->where('verification_status', 'rejected')->count(),
                'this_month' => AgencyProfile::query()->whereMonth('updated_at', now()->month)->count(),
            ],
        ]);
    }

    public function showAgencyVerification(AgencyProfile $agencyProfile): View
    {
        return view('admin.agency-verification.show', [
            'agency' => $agencyProfile->load(['user', 'packages']),
        ]);
    }

    public function updateAgencyVerificationStatus(Request $request, AgencyProfile $agencyProfile): RedirectResponse
    {
        if ($agencyProfile->verification_status !== 'pending') {
            return back()->with('status', 'agency-already-moderated');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected'],
        ]);

        $agencyProfile->update([
            'verification_status' => $validated['status'],
            'verified_by' => $validated['status'] === 'approved' ? $request->user()->id : null,
            'verified_at' => $validated['status'] === 'approved' ? now() : null,
        ]);

        return back()->with('status', 'agency-verification-updated');
    }

    public function userManagement(Request $request): View
    {
        $role = $request->string('role')->value() ?: 'all';
        $status = $request->string('status')->value() ?: 'all';
        $q = trim($request->string('q')->value());

        $users = User::query()
            ->withCount('itineraries')
            ->with(['agencyProfile' => fn ($query) => $query->withCount('packages')])
            ->when($role !== 'all', fn ($query) => $query->where('role', $role))
            ->when($status !== 'all', fn ($query) => $query->where('account_status', $status))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($subQuery) use ($q) {
                    $subQuery
                        ->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.user-management', [
            'users' => $users,
            'selectedRole' => $role,
            'selectedStatus' => $status,
            'q' => $q,
        ]);
    }

    public function updateUserStatus(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'account_status' => ['required', 'in:active,suspended,pending'],
        ]);

        $user->update([
            'account_status' => $validated['account_status'],
        ]);

        return back()->with('status', 'user-status-updated');
    }

    public function reportsLogs(Request $request): View
    {
        $q = trim($request->string('q')->value());
        $status = $request->string('status')->value() ?: 'all';
        $perPage = 10;

        $logs = collect()
            ->merge(Destination::query()->with(['creator', 'approver'])->orderByDesc('updated_at')->take(20)->get()->map(fn ($item) => [
                'category' => 'Destination',
                'action' => ucfirst($item->moderation_status),
                'subject' => $item->name,
                'target_user' => $item->creator?->email ?? 'unknown@user.com',
                'performed_by' => $item->approver?->email ?? 'System',
                'at' => $item->updated_at,
                'notes' => 'Moderation action logged.',
            ]))
            ->merge(Itinerary::query()->with('user')->orderByDesc('updated_at')->take(20)->get()->map(fn ($item) => [
                'category' => 'Itinerary',
                'action' => ucfirst($item->moderation_status),
                'subject' => $item->title,
                'target_user' => $item->user?->email ?? 'unknown@user.com',
                'performed_by' => $item->approved_by ? 'Admin #'.$item->approved_by : 'System',
                'at' => $item->updated_at,
                'notes' => 'Itinerary moderation processed.',
            ]))
            ->merge(AgencyProfile::query()->with('user')->orderByDesc('updated_at')->take(20)->get()->map(fn ($item) => [
                'category' => 'Agency',
                'action' => ucfirst($item->verification_status),
                'subject' => $item->agency_name,
                'target_user' => $item->user?->email ?? 'unknown@user.com',
                'performed_by' => $item->verified_by ? 'Admin #'.$item->verified_by : 'System',
                'at' => $item->updated_at,
                'notes' => 'Agency verification updated.',
            ]))
            ->merge(AgencyPackageHistory::query()
                ->with(['actor', 'package.agencyProfile.user'])
                ->where('event_type', 'moderated_by_admin')
                ->latest()
                ->take(20)
                ->get()
                ->map(fn ($item) => [
                    'category' => 'Package',
                    'action' => ucfirst((string) data_get($item->after, 'moderation_status', 'pending')),
                    'subject' => $item->package?->title ?? 'Unknown package',
                    'target_user' => $item->package?->agencyProfile?->user?->email ?? 'unknown@user.com',
                    'performed_by' => $item->actor?->email ?? 'Admin User',
                    'at' => $item->created_at,
                    'notes' => 'Package moderation processed.',
                ]))
            ->sortByDesc('at')
            ->values()
            ->take(60);

        $filteredLogs = $logs
            ->when($status !== 'all', fn ($collection) => $collection->filter(fn ($log) => str($log['action'])->lower()->contains(strtolower($status))))
            ->when($q !== '', fn ($collection) => $collection->filter(function ($log) use ($q) {
                return str($log['subject'])->lower()->contains(strtolower($q))
                    || str($log['target_user'])->lower()->contains(strtolower($q))
                    || str($log['category'])->lower()->contains(strtolower($q));
            }))
            ->values();

        $currentPage = Paginator::resolveCurrentPage('page');
        $pageItems = $filteredLogs->forPage($currentPage, $perPage)->values();

        $logs = new LengthAwarePaginator(
            $pageItems,
            $filteredLogs->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('admin.reports-logs', [
            'logs' => $logs,
            'q' => $q,
            'status' => $status,
            'summary' => [
                'actions' => $filteredLogs->count(),
                'approvals' => $filteredLogs->filter(fn ($log) => str($log['action'])->lower()->contains('approved'))->count(),
                'rejections' => $filteredLogs->filter(fn ($log) => str($log['action'])->lower()->contains('rejected'))->count(),
                'suspensions' => User::query()->where('account_status', 'suspended')->count(),
            ],
        ]);
    }
}
