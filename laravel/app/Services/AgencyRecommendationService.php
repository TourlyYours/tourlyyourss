<?php

namespace App\Services;

use App\Models\AgencyPackage;
use App\Models\Itinerary;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class AgencyRecommendationService
{
    private const LOCATION_WEIGHT = 40;

    private const INTEREST_WEIGHT = 30;

    private const BUDGET_WEIGHT = 20;

    private const STYLE_WEIGHT = 10;

    public function recommendFor(User $traveler, Itinerary $itinerary, int $limit = 5): Collection
    {
        $cacheKey = sprintf(
            'agency_recommendations:%d:%s:%d',
            (int) $itinerary->id,
            optional($itinerary->updated_at)->timestamp ?? time(),
            $limit
        );

        $recommendationMeta = collect(Cache::remember($cacheKey, now()->addMinutes(5), function () use ($itinerary, $limit) {
            $interests = collect(data_get($itinerary->recommendation_vector, 'interests', []))
                ->filter()
                ->values();

            $travelStyle = data_get($itinerary->recommendation_vector, 'travel_style');
            $budgetMax = $itinerary->budget_max;
            $scopeTerms = $this->scopeTerms($itinerary->destination_scope);
            $stopTerms = $this->stopTerms($itinerary);

            return AgencyPackage::query()
                ->where('visibility_status', 'published')
                ->where('moderation_status', 'approved')
                ->when($budgetMax, fn ($query) => $query->where('price_from', '<=', (int) $budgetMax))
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
                ->limit(80)
                ->get()
                ->map(function (AgencyPackage $package) use ($interests, $travelStyle, $budgetMax, $scopeTerms, $stopTerms) {
                    $packageTags = collect($package->feature_tags ?? [])->map(fn ($tag) => str($tag)->replace('_', ' ')->lower()->value());
                    $coverage = collect($package->destination_coverage ?? [])
                        ->filter()
                        ->map(fn ($entry) => strtolower((string) $entry))
                        ->values();
                    $agencyProvince = strtolower((string) ($package->agencyProfile?->province ?? ''));

                    $matchedCoverageCount = $coverage->sum(function (string $entry) use ($scopeTerms, $stopTerms) {
                        $matchesScope = $scopeTerms->contains(fn (string $term) => str_contains($entry, $term));
                        $matchesStops = $stopTerms->contains(fn (string $stop) => str_contains($entry, $stop) || str_contains($stop, $entry));

                        return ($matchesScope || $matchesStops) ? 1 : 0;
                    });
                    $provinceMatch = $scopeTerms->contains(fn (string $term) => str_contains($agencyProvince, $term) || str_contains($term, $agencyProvince));
                    $locationChecks = max(1, $coverage->count() + 1);
                    $locationRatio = min(1, ($matchedCoverageCount + ($provinceMatch ? 1 : 0)) / $locationChecks);
                    $locationScore = (int) round($locationRatio * self::LOCATION_WEIGHT);

                    $matchedInterestCount = $interests
                        ->map(fn ($interest) => str($interest)->replace('_', ' ')->lower()->value())
                        ->sum(function (string $interest) use ($packageTags) {
                            return $packageTags->contains(fn (string $tag) => str($tag)->contains($interest) || str($interest)->contains($tag)) ? 1 : 0;
                        });
                    $interestChecks = max(1, $interests->count());
                    $interestScore = $interests->isEmpty()
                        ? self::INTEREST_WEIGHT
                        : (int) round(min(1, $matchedInterestCount / $interestChecks) * self::INTEREST_WEIGHT);

                    $normalizedStyle = str($travelStyle)->replace('_', ' ')->lower()->value();
                    $styleMatched = filled($travelStyle)
                        ? (
                            ($package->package_type && str($package->package_type)->lower()->contains($normalizedStyle))
                            || $packageTags->contains(fn (string $tag) => str($tag)->contains($normalizedStyle) || str($normalizedStyle)->contains($tag))
                        )
                        : true;
                    $styleScore = $styleMatched ? self::STYLE_WEIGHT : 0;

                    $budgetScore = (! $budgetMax || ! $package->price_from || $package->price_from <= $budgetMax)
                        ? self::BUDGET_WEIGHT
                        : 0;

                    $package->scope_score = $locationScore;
                    $package->match_score = $locationScore + $interestScore + $styleScore + $budgetScore;
                    $package->match_percent = $package->match_score;
                    $package->match_breakdown = [
                        'location' => $locationScore,
                        'interests' => $interestScore,
                        'budget' => $budgetScore,
                        'style' => $styleScore,
                    ];

                    return $package;
                })
                ->filter(fn (AgencyPackage $package) => $package->scope_score > 0)
                ->sortByDesc('match_score')
                ->take($limit)
                ->map(fn (AgencyPackage $package) => [
                    'id' => (int) $package->id,
                    'match_score' => (int) $package->match_score,
                    'match_percent' => (int) $package->match_percent,
                    'scope_score' => (int) $package->scope_score,
                    'match_breakdown' => $package->match_breakdown,
                ])
                ->values()
                ->all();
        }));

        if ($recommendationMeta->isEmpty()) {
            return collect();
        }

        $orderedIds = $recommendationMeta->pluck('id')->all();
        $scoresById = $recommendationMeta->keyBy('id');

        return AgencyPackage::query()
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
                $package->scope_score = (int) data_get($meta, 'scope_score', 0);
                $package->match_breakdown = data_get($meta, 'match_breakdown', []);

                return $package;
            })
            ->sortBy(fn (AgencyPackage $package) => array_search((int) $package->id, $orderedIds, true))
            ->values();
    }

    private function stopTerms(Itinerary $itinerary): Collection
    {
        $days = $itinerary->relationLoaded('days')
            ? $itinerary->days
            : $itinerary->days()->with('stops:id,itinerary_day_id,title')->get();

        return $days
            ->flatMap(fn ($day) => $day->stops->pluck('title'))
            ->filter()
            ->map(fn ($title) => strtolower((string) $title))
            ->values();
    }

    private function scopeTerms(?string $scope): Collection
    {
        return collect(preg_split('/[\s,\/-]+/', strtolower((string) $scope)) ?: [])
            ->map(fn (string $item) => trim($item))
            ->filter(fn (string $item) => strlen($item) >= 4)
            ->values();
    }
}
