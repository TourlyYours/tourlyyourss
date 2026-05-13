<?php

namespace App\Http\Controllers\Api\V1\Agency;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class DashboardController extends Controller
{
    #[OA\Get(
        path: '/v1/agency/dashboard',
        operationId: 'agency.dashboard',
        tags: ['Agency'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Agency dashboard payload',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'state', type: 'string'),
                        new OA\Property(property: 'agency_profile', type: 'object'),
                        new OA\Property(property: 'stats', type: 'object', nullable: true),
                        new OA\Property(property: 'monthly_referrals', type: 'object', nullable: true),
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
            new OA\Response(response: 403, description: 'Forbidden', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ]
    )]
    public function __invoke(Request $request): JsonResponse
    {
        $agencyProfile = $request->user()->agencyProfile;
        abort_unless($agencyProfile !== null, 404);
        $agencyProfile->normalizeVerificationState();

        if ($agencyProfile->verification_status !== 'approved') {
            return response()->json([
                'state' => $agencyProfile->hasVerificationSubmission() ? 'verifying' : 'registration_required',
                'agency_profile' => $agencyProfile,
                'stats' => null,
                'monthly_referrals' => null,
            ]);
        }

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

        return response()->json([
            'state' => 'approved',
            'agency_profile' => $agencyProfile,
            'stats' => [
                'packages' => $agencyProfile?->packages()->count() ?? 0,
                'active_packages' => $agencyProfile?->packages()->where('visibility_status', 'published')->count() ?? 0,
                'verification_status' => $agencyProfile?->verification_status ?? 'pending',
                'referrals' => $agencyProfile->referrals()->count(),
                'profile_views' => 300 + ($agencyProfile->referrals()->count() * 3),
            ],
            'monthly_referrals' => $referralSeries,
        ]);
    }
}
