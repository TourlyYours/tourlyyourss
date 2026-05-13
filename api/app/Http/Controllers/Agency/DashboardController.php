<?php

namespace App\Http\Controllers\Agency;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $agencyProfile = $request->user()->agencyProfile;
        abort_unless($agencyProfile !== null, 404);
        $agencyProfile->normalizeVerificationState();

        if ($agencyProfile->verification_status === 'approved') {
            return $this->approvedDashboard($agencyProfile);
        }

        if (! $agencyProfile->hasVerificationSubmission()) {
            return view('agency.registration', ['agency' => $agencyProfile]);
        }

        return view('agency.verifying', ['agency' => $agencyProfile]);
    }

    private function approvedDashboard($agencyProfile): View
    {
        $startMonth = now()->startOfMonth()->subMonths(5);
        $months = collect(range(0, 5))->map(
            fn (int $offset) => $startMonth->copy()->addMonths($offset)
        );
        $monthKeys = $months->map(fn (Carbon $month) => $month->format('Y-m'));

        $monthlyReferrals = $agencyProfile->referrals()
            ->where('created_at', '>=', $startMonth)
            ->get()
            ->groupBy(fn ($referral) => $referral->created_at->format('Y-m'))
            ->map->count();

        $referralSeries = $monthKeys->mapWithKeys(function (string $key, int $index) use ($monthlyReferrals, $months) {
            return [$months[$index]->format('M') => $monthlyReferrals->get($key, 0)];
        });

        return view('agency.dashboard', [
            'agencyProfile' => $agencyProfile,
            'stats' => [
                'packages' => $agencyProfile?->packages()->count() ?? 0,
                'active_packages' => $agencyProfile?->packages()->where('visibility_status', 'published')->count() ?? 0,
                'verification_status' => $agencyProfile?->verification_status ?? 'pending',
                'referrals' => $agencyProfile->referrals()->count(),
                'profile_views' => 300 + ($agencyProfile->referrals()->count() * 3),
            ],
            'monthlyReferrals' => $referralSeries,
        ]);
    }
}
