<?php

namespace App\Support;

use App\Models\AgencyPackage;
use App\Models\Itinerary;
use Illuminate\Support\Collection;

class PaperRecommendationScorer
{
    public function itineraryFeatureTokens(Itinerary $itinerary): Collection
    {
        $vector = $itinerary->recommendation_vector ?? [];
        $stops = $this->itineraryStops($itinerary);

        return $this->normalizeFeatureTokens([
            data_get($vector, 'interests', []),
            data_get($vector, 'travel_style'),
            $stops->pluck('title'),
            [$itinerary->destination_scope],
        ]);
    }

    public function travelerContextFeatureTokens(Collection $interests, ?string $travelStyle, Collection $stopTitles, Collection $destinationScopes): Collection
    {
        return $this->normalizeFeatureTokens([
            $interests,
            [$travelStyle],
            $stopTitles,
            $destinationScopes,
        ]);
    }

    public function itineraryDestinations(Itinerary $itinerary): Collection
    {
        $stops = $this->itineraryStops($itinerary);
        $linkedDestinations = $stops
            ->flatMap(function ($stop) {
                return [
                    $stop->destination?->name,
                    $stop->destination?->city,
                    $stop->destination?->province,
                ];
            })
            ->filter()
            ->map(fn ($value) => $this->normalizePhrase((string) $value))
            ->filter()
            ->unique()
            ->values();

        if ($linkedDestinations->isNotEmpty()) {
            return $linkedDestinations;
        }

        return $this->normalizeDestinationCoverage(
            $stops->pluck('title')->merge([$itinerary->destination_scope])
        );
    }

    public function travelerContextDestinations(Collection $itineraries): Collection
    {
        $linkedDestinations = $itineraries
            ->flatMap(function (Itinerary $itinerary) {
                return $this->itineraryStops($itinerary)
                    ->flatMap(fn ($stop) => [
                        $stop->destination?->name,
                        $stop->destination?->city,
                        $stop->destination?->province,
                    ]);
            })
            ->filter()
            ->map(fn ($value) => $this->normalizePhrase((string) $value))
            ->filter()
            ->unique()
            ->values();

        if ($linkedDestinations->isNotEmpty()) {
            return $linkedDestinations;
        }

        return $this->normalizeDestinationCoverage(
            $itineraries
                ->flatMap(fn ($itinerary) => $this->itineraryStops($itinerary)->pluck('title'))
                ->merge($itineraries->pluck('destination_scope'))
        );
    }

    public function scorePackage(AgencyPackage $package, Collection $featureTokens, Collection $itineraryDestinations, ?int $budgetMax): array
    {
        $packageFeatureTokens = $this->normalizeFeatureTokens([
            $package->feature_tags ?? [],
            [$package->package_type],
            $package->destination_coverage ?? [],
        ]);
        $packageDestinations = $this->normalizeDestinationCoverage($package->destination_coverage ?? []);
        $overlapPercent = $this->overlapPercent($itineraryDestinations, $packageDestinations);
        $cosineSimilarity = $this->cosineSimilarity($featureTokens, $packageFeatureTokens);
        $matchPercent = (int) round($cosineSimilarity * 100);

        return [
            'cosine_similarity' => round($cosineSimilarity, 4),
            'match_percent' => $matchPercent,
            'match_score' => $matchPercent,
            'overlap_percent' => $overlapPercent,
            'budget_fit' => $this->budgetFit($budgetMax, $package->price_from),
            'qualifies' => $overlapPercent >= 50,
        ];
    }

    public function normalizeDestinationCoverage(iterable $values): Collection
    {
        return collect($values)
            ->flatten()
            ->map(fn ($value) => $this->normalizePhrase((string) $value))
            ->filter()
            ->unique()
            ->values();
    }

    public function normalizeFeatureTokens(iterable $values): Collection
    {
        return collect($values)
            ->flatten()
            ->filter()
            ->flatMap(function ($value) {
                $normalized = $this->normalizePhrase((string) $value);
                if ($normalized === '') {
                    return [];
                }

                $parts = preg_split('/\s+/', $normalized) ?: [];

                return collect([$normalized])
                    ->merge(collect($parts)->filter(fn ($part) => strlen($part) >= 3))
                    ->all();
            })
            ->unique()
            ->values();
    }

    public function overlapPercent(Collection $itineraryDestinations, Collection $packageDestinations): int
    {
        $itineraryTerms = $itineraryDestinations
            ->map(fn ($value) => $this->normalizePhrase((string) $value))
            ->filter()
            ->unique()
            ->values();
        $packageTerms = $packageDestinations
            ->map(fn ($value) => $this->normalizePhrase((string) $value))
            ->filter()
            ->unique()
            ->values();

        if ($itineraryTerms->isEmpty() || $packageTerms->isEmpty()) {
            return 0;
        }

        $matched = $itineraryTerms->filter(function (string $itineraryTerm) use ($packageTerms) {
            return $packageTerms->contains(function (string $packageTerm) use ($itineraryTerm) {
                return $itineraryTerm === $packageTerm
                    || str_contains($itineraryTerm, $packageTerm)
                    || str_contains($packageTerm, $itineraryTerm);
            });
        })->count();

        return (int) round(($matched / max(1, $itineraryTerms->count())) * 100);
    }

    public function cosineSimilarity(Collection $leftTokens, Collection $rightTokens): float
    {
        $left = $leftTokens->filter()->unique()->values();
        $right = $rightTokens->filter()->unique()->values();

        if ($left->isEmpty() || $right->isEmpty()) {
            return 0.0;
        }

        $intersection = $left->intersect($right)->count();
        if ($intersection === 0) {
            return 0.0;
        }

        return $intersection / sqrt($left->count() * $right->count());
    }

    public function budgetFit(?int $budgetMax, mixed $priceFrom): string
    {
        if (! $budgetMax || ! $priceFrom) {
            return 'unknown';
        }

        return (int) $priceFrom <= $budgetMax ? 'within_budget' : 'over_budget';
    }

    public function normalizePhrase(string $value): string
    {
        $normalized = str($value)
            ->lower()
            ->replace(['_', '-'], ' ')
            ->replaceMatches('/[^a-z0-9\s,]/', ' ')
            ->replaceMatches('/\s+/', ' ')
            ->trim()
            ->value();

        return $normalized;
    }

    private function itineraryStops(Itinerary $itinerary): Collection
    {
        $days = $itinerary->relationLoaded('days')
            ? $itinerary->days
            : $itinerary->days()->with('stops.destination:id,name,city,province')->get();

        return $days->flatMap(fn ($day) => $day->stops);
    }
}
