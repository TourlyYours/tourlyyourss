<?php

namespace App\Http\Controllers\Api\V1\Traveler;

use App\Http\Controllers\Api\V1\Concerns\InteractsWithPagination;
use App\Http\Controllers\Controller;
use App\Models\AgencyProfile;
use App\Models\Referral;
use App\Support\PaperRecommendationScorer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;

class AgencyController extends Controller
{
    use InteractsWithPagination;

    public function index(Request $request, PaperRecommendationScorer $scorer): JsonResponse
    {
        $q = trim($request->string('q')->value());
        $perPage = 9;

        $travelerProfile = $request->user()->travelerProfile;
        $travelerInterests = collect($travelerProfile?->activity_preferences ?? [])
            ->filter();
        $travelStyle = (string) data_get($travelerProfile?->questionnaire_answers ?? [], 'travel_style', $travelerProfile?->travel_styles[0] ?? '');
        $recentItineraries = $request->user()
            ->itineraries()
            ->latest()
            ->limit(5)
            ->with('days.stops.destination:id,name,city,province')
            ->get(['id', 'destination_scope', 'budget_max']);
        $featureTokens = $scorer->travelerContextFeatureTokens(
            $travelerInterests,
            $travelStyle,
            $recentItineraries->flatMap(fn ($itinerary) => $itinerary->days->flatMap(fn ($day) => $day->stops->pluck('title'))),
            $recentItineraries->pluck('destination_scope')
        );
        $itineraryDestinations = $scorer->travelerContextDestinations($recentItineraries);
        $budgetMax = $recentItineraries
            ->pluck('budget_max')
            ->filter(fn ($value) => filled($value))
            ->max();

        $agencies = AgencyProfile::query()
            ->where('verification_status', 'approved')
            ->select([
                'id',
                'user_id',
                'agency_name',
                'slug',
                'province',
                'description',
                'phone',
                'website',
                'facebook_url',
                'instagram_url',
                'contact_link',
            ])
            ->with(['packages' => fn ($query) => $query
                ->where('moderation_status', 'approved')
                ->where('visibility_status', 'published')
                ->select([
                    'id',
                    'agency_profile_id',
                    'title',
                    'feature_tags',
                    'package_type',
                    'price_from',
                    'destination_coverage',
                    'contact_link',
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
            ->map(function (AgencyProfile $agency) use ($budgetMax, $featureTokens, $itineraryDestinations, $scorer) {
                $score = $this->bestAgencyScore($agency, $featureTokens, $itineraryDestinations, $budgetMax, $scorer);
                $agency->match_percent = $score['match_percent'];
                $agency->match_score = $score['match_score'];
                $agency->cosine_similarity = $score['cosine_similarity'];
                $agency->overlap_percent = $score['overlap_percent'];
                $agency->budget_fit = $score['budget_fit'];
                $agency->avg_rating = 4.9;
                $agency->referrals_count = 1200;

                return $agency;
            })
            ->sortByDesc('match_percent')
            ->values();

        $currentPage = Paginator::resolveCurrentPage('page');
        $pageItems = $agencies->forPage($currentPage, $perPage)->values();

        $paginator = new LengthAwarePaginator(
            $pageItems,
            $agencies->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return response()->json(array_merge($this->paginationPayload($paginator), [
            'filters' => ['q' => $q],
        ]));
    }

    public function show(AgencyProfile $agencyProfile, PaperRecommendationScorer $scorer): JsonResponse
    {
        abort_unless($agencyProfile->verification_status === 'approved', 404);

        $travelerProfile = request()->user()?->travelerProfile;
        $travelerInterests = collect($travelerProfile?->activity_preferences ?? [])
            ->filter();
        $travelStyle = (string) data_get($travelerProfile?->questionnaire_answers ?? [], 'travel_style', $travelerProfile?->travel_styles[0] ?? '');
        $recentItineraries = request()->user()
            ->itineraries()
            ->latest()
            ->limit(5)
            ->with('days.stops.destination:id,name,city,province')
            ->get(['id', 'destination_scope', 'budget_max']);
        $featureTokens = $scorer->travelerContextFeatureTokens(
            $travelerInterests,
            $travelStyle,
            $recentItineraries->flatMap(fn ($itinerary) => $itinerary->days->flatMap(fn ($day) => $day->stops->pluck('title'))),
            $recentItineraries->pluck('destination_scope')
        );
        $itineraryDestinations = $scorer->travelerContextDestinations($recentItineraries);
        $budgetMax = $recentItineraries
            ->pluck('budget_max')
            ->filter(fn ($value) => filled($value))
            ->max();
        $agency = $agencyProfile->load(['packages' => fn ($query) => $query
            ->where('moderation_status', 'approved')
            ->where('visibility_status', 'published')
            ->latest()]);
        $score = $this->bestAgencyScore($agency, $featureTokens, $itineraryDestinations, $budgetMax, $scorer);
        $agency->match_percent = $score['match_percent'];
        $agency->match_score = $score['match_score'];
        $agency->cosine_similarity = $score['cosine_similarity'];
        $agency->overlap_percent = $score['overlap_percent'];
        $agency->budget_fit = $score['budget_fit'];

        return response()->json([
            'agency' => $agency,
        ]);
    }

    public function contact(Request $request, AgencyProfile $agencyProfile): JsonResponse
    {
        abort_unless($agencyProfile->verification_status === 'approved', 404);

        $validated = $request->validate([
            'target' => ['nullable', 'in:facebook,instagram,phone,website,contact_link,package'],
            'package_id' => ['nullable', 'integer'],
        ]);

        $target = $validated['target'] ?? 'contact_link';
        $packageId = (int) ($validated['package_id'] ?? 0);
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
                function ($item) use (&$package): void {
                    $package = $item;
                }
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

        return response()->json([
            'message' => 'Agency contact referral created successfully.',
            'target' => $target,
            'redirect_url' => $url,
        ]);
    }

    private function bestAgencyScore(
        AgencyProfile $agency,
        Collection $featureTokens,
        Collection $itineraryDestinations,
        ?int $budgetMax,
        PaperRecommendationScorer $scorer,
    ): array {
        if ($agency->packages->isEmpty()) {
            return [
                'match_percent' => 0,
                'match_score' => 0,
                'cosine_similarity' => 0.0,
                'overlap_percent' => 0,
                'budget_fit' => 'unknown',
            ];
        }

        $best = $agency->packages
            ->map(function ($package) use ($featureTokens, $itineraryDestinations, $budgetMax, $scorer) {
                return array_merge(
                    $scorer->scorePackage($package, $featureTokens, $itineraryDestinations, $budgetMax),
                    [
                        'is_featured' => (bool) $package->is_featured,
                        'created_at' => optional($package->created_at)->timestamp ?? 0,
                    ]
                );
            })
            ->filter(fn (array $score) => $score['qualifies'])
            ->sort(function (array $left, array $right) {
                return [$right['match_percent'], (int) $right['is_featured'], $right['created_at']]
                    <=> [$left['match_percent'], (int) $left['is_featured'], $left['created_at']];
            })
            ->first();

        if (is_array($best)) {
            return collect($best)
                ->only(['match_percent', 'match_score', 'cosine_similarity', 'overlap_percent', 'budget_fit'])
                ->all();
        }

        return [
            'match_percent' => 0,
            'match_score' => 0,
            'cosine_similarity' => 0.0,
            'overlap_percent' => 0,
            'budget_fit' => 'unknown',
        ];
    }
}
