<?php

namespace App\Services;

use App\Models\AgencyPackage;
use App\Models\Itinerary;
use App\Models\User;
use App\Support\PaperRecommendationScorer;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class AgencyRecommendationService
{
    private const CANDIDATE_LIMIT = 48;
    private const CACHE_TTL_MINUTES = 5;
    private const SLOW_REQUEST_MS = 150;

    public function __construct(
        private readonly PaperRecommendationScorer $scorer,
    ) {
    }

    public function recommendFor(User $traveler, Itinerary $itinerary, int $limit = 5): Collection
    {
        $startedAt = hrtime(true);
        $itinerary = $itinerary->loadMissing('days.stops.destination');
        $budgetMax = $itinerary->budget_max;
        $featureTokens = $this->scorer->itineraryFeatureTokens($itinerary);
        $itineraryDestinations = $this->scorer->itineraryDestinations($itinerary);
        $fingerprint = md5(json_encode([
            'id' => (int) $itinerary->id,
            'updated_at' => optional($itinerary->updated_at)->timestamp,
            'budget_max' => $budgetMax,
            'destination_scope' => $itinerary->destination_scope,
            'feature_tokens' => $featureTokens->all(),
            'destinations' => $itineraryDestinations->all(),
        ], JSON_THROW_ON_ERROR));
        $candidateKey = sprintf('agency_recommendation_candidates:%s', $fingerprint);
        $metaKey = sprintf('agency_recommendations:%s:%d', $fingerprint, $limit);

        $candidatePackages = collect(Cache::remember($candidateKey, now()->addMinutes(self::CACHE_TTL_MINUTES), function () use ($budgetMax) {
            return AgencyPackage::query()
                ->where('visibility_status', 'published')
                ->where('moderation_status', 'approved')
                ->when($budgetMax !== null, function ($query) use ($budgetMax) {
                    $query->where(function ($budgetQuery) use ($budgetMax): void {
                        $budgetQuery
                            ->whereNull('price_from')
                            ->orWhere('price_from', '<=', $budgetMax + 2500);
                    });
                })
                ->with(['agencyProfile' => fn ($query) => $query->select('id', 'province')])
                ->select([
                    'id',
                    'agency_profile_id',
                    'title',
                    'description',
                    'package_type',
                    'price_from',
                    'destination_coverage',
                    'feature_tags',
                    'contact_link',
                    'is_featured',
                    'created_at',
                ])
                ->orderByDesc('is_featured')
                ->latest()
                ->limit(self::CANDIDATE_LIMIT)
                ->get();
        }));

        $recommendationMeta = collect(Cache::remember($metaKey, now()->addMinutes(self::CACHE_TTL_MINUTES), function () use (
            $budgetMax,
            $candidatePackages,
            $featureTokens,
            $itineraryDestinations,
            $limit
        ) {
            return $candidatePackages
                ->map(function (AgencyPackage $package) use ($featureTokens, $itineraryDestinations, $budgetMax) {
                    $score = $this->scorer->scorePackage($package, $featureTokens, $itineraryDestinations, $budgetMax);
                    $package->cosine_similarity = $score['cosine_similarity'];
                    $package->match_score = $score['match_score'];
                    $package->match_percent = $score['match_percent'];
                    $package->overlap_percent = $score['overlap_percent'];
                    $package->budget_fit = $score['budget_fit'];
                    $package->qualifies = $score['qualifies'];

                    return $package;
                })
                ->filter(fn (AgencyPackage $package) => $package->qualifies)
                ->sort(function (AgencyPackage $left, AgencyPackage $right) {
                    return [$right->match_percent, (int) $right->is_featured, optional($right->created_at)->timestamp ?? 0]
                        <=> [$left->match_percent, (int) $left->is_featured, optional($left->created_at)->timestamp ?? 0];
                })
                ->take($limit)
                ->map(fn (AgencyPackage $package) => [
                    'id' => (int) $package->id,
                    'match_score' => (int) $package->match_score,
                    'match_percent' => (int) $package->match_percent,
                    'cosine_similarity' => (float) $package->cosine_similarity,
                    'overlap_percent' => (int) $package->overlap_percent,
                    'budget_fit' => $package->budget_fit,
                ])
                ->values()
                ->all();
        }));

        if ($recommendationMeta->isEmpty()) {
            $this->logIfSlow($startedAt, $traveler, $itinerary, $limit, 0);

            return collect();
        }

        $orderedIds = $recommendationMeta->pluck('id')->all();
        $scoresById = $recommendationMeta->keyBy('id');

        $results = AgencyPackage::query()
            ->with(['agencyProfile' => fn ($query) => $query->select('id', 'user_id', 'agency_name', 'slug', 'province')])
            ->whereIn('id', $orderedIds)
            ->select([
                'id',
                'agency_profile_id',
                'title',
                'description',
                'package_type',
                'price_from',
                'destination_coverage',
                'feature_tags',
                'contact_link',
                'is_featured',
                'created_at',
            ])
            ->get()
            ->map(function (AgencyPackage $package) use ($scoresById) {
                $meta = $scoresById->get((int) $package->id);
                $package->match_score = (int) data_get($meta, 'match_score', 0);
                $package->match_percent = (int) data_get($meta, 'match_percent', $package->match_score);
                $package->cosine_similarity = (float) data_get($meta, 'cosine_similarity', 0);
                $package->overlap_percent = (int) data_get($meta, 'overlap_percent', 0);
                $package->budget_fit = (string) data_get($meta, 'budget_fit', 'unknown');

                return $package;
            })
            ->sortBy(fn (AgencyPackage $package) => array_search((int) $package->id, $orderedIds, true))
            ->values();

        $this->logIfSlow($startedAt, $traveler, $itinerary, $limit, $candidatePackages->count());

        return $results;
    }

    private function logIfSlow(int $startedAt, User $traveler, Itinerary $itinerary, int $limit, int $candidateCount): void
    {
        $elapsedMs = (int) round((hrtime(true) - $startedAt) / 1_000_000);

        if ($elapsedMs < self::SLOW_REQUEST_MS) {
            return;
        }

        Log::info('Agency recommendations exceeded slow-path threshold.', [
            'traveler_id' => $traveler->id,
            'itinerary_id' => $itinerary->id,
            'destination_scope' => $itinerary->destination_scope,
            'limit' => $limit,
            'candidate_count' => $candidateCount,
            'elapsed_ms' => $elapsedMs,
        ]);
    }
}
