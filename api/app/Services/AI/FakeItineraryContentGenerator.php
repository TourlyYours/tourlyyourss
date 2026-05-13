<?php

namespace App\Services\AI;

use App\Services\AI\Contracts\GeneratesItineraryContent;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class FakeItineraryContentGenerator implements GeneratesItineraryContent
{
    private const MAX_CLUSTER_VISIT_HOURS = 6.5;

    public function generate(array $payload): array
    {
        $destinations = collect($payload['destinations'] ?? [])->values();
        $packages = collect($payload['agency_packages'] ?? [])->values();
        $references = collect($payload['reference_itineraries'] ?? [])->values();
        $interests = collect($payload['interests'] ?? [])->filter()->values();
        $daysCount = max(1, (int) ($payload['total_days'] ?? 1));
        $travelStyle = (string) ($payload['travel_style'] ?? 'balanced_mix');
        $travelPace = (string) ($payload['travel_pace'] ?? 'balanced');
        $scope = (string) ($payload['destination_scope'] ?? 'CALABARZON');
        $selectedPackage = $packages->first();
        $selectedReference = $references->first();
        $selectedCoverageDestinations = $this->destinationsFromCoverage($destinations, $selectedPackage);

        $rankedDestinations = $this->rankDestinations($destinations, $interests, $packages, $scope);
        if ($selectedCoverageDestinations->isNotEmpty()) {
            $rankedDestinations = $selectedCoverageDestinations
                ->merge($rankedDestinations)
                ->unique(fn (array $destination) => data_get($destination, 'name'))
                ->values();
        }
        if ($rankedDestinations->isEmpty()) {
            $rankedDestinations = $destinations;
        }
        $routeDestinations = $selectedCoverageDestinations->isNotEmpty() ? $selectedCoverageDestinations : $rankedDestinations;

        $transportBudget = 0;
        $foodBudget = 0;
        $feesBudget = 0;
        $days = [];

        for ($day = 1; $day <= $daysCount; $day++) {
            $primary = $routeDestinations->get(($day - 1) % max(1, $routeDestinations->count()));
            $secondary = $this->findClusterCompanion($primary, $routeDestinations, $interests);
            $referenceTitle = data_get($selectedReference, 'title');
            $packageTitle = data_get($selectedPackage, 'title', 'matched local package');
            $packageAgency = data_get($selectedPackage, 'agency_name', 'a local agency');
            $dayBudget = $this->dayBudget($payload, $selectedPackage, $day, $daysCount);
            $transportBudget += (int) round($dayBudget * 0.28);
            $foodBudget += (int) round($dayBudget * 0.27);
            $feesBudget += (int) round($dayBudget * 0.24);

            $stops = [];

            if ($primary) {
                $stops[] = [
                    'title' => (string) data_get($primary, 'name', $scope.' destination'),
                    'destination_name' => (string) data_get($primary, 'name'),
                    'stop_type' => $this->stopTypeForDestination($primary, $interests->first()),
                    'start_time' => $day === 1 ? '08:00' : '08:30',
                    'notes' => sprintf(
                        'Start at %s, chosen from approved destinations in %s and aligned with %s preferences.',
                        data_get($primary, 'name'),
                        $scope,
                        $this->readableInterest($interests->first())
                    ),
                    'estimated_cost' => max(150, (int) round($dayBudget * 0.26)),
                ];
            }

            if ($secondary && data_get($secondary, 'name') !== data_get($primary, 'name')) {
                $stops[] = [
                    'title' => (string) data_get($secondary, 'name'),
                    'destination_name' => (string) data_get($secondary, 'name'),
                    'stop_type' => $this->stopTypeForDestination($secondary, $interests->get(1)),
                    'start_time' => '11:30',
                    'notes' => sprintf(
                        'Continue within the %s area to %s, keeping the day practical while using package coverage from %s.',
                        $this->locationLabel($primary, $scope),
                        data_get($secondary, 'name'),
                        $packageTitle
                    ),
                    'estimated_cost' => max(120, (int) round($dayBudget * 0.18)),
                ];
            }

            $stops[] = [
                'title' => trim(sprintf('%s local food stop', $this->locationLabel($primary, $scope))),
                'destination_name' => null,
                'stop_type' => 'food_stop',
                'start_time' => '13:30',
                'notes' => sprintf(
                    'Add a meal stop that fits the route theme and mirrors %s recommendations from %s.',
                    $packageTitle,
                    $packageAgency
                ),
                'estimated_cost' => max(220, (int) round($dayBudget * 0.17)),
            ];

            if ($primary) {
                $stops[] = [
                    'title' => (string) data_get($primary, 'name'),
                    'destination_name' => (string) data_get($primary, 'name'),
                    'stop_type' => 'viewpoint',
                    'start_time' => '16:00',
                    'notes' => $referenceTitle
                        ? sprintf('Close the day with a reflective stop inspired by the community itinerary "%s".', $referenceTitle)
                        : sprintf('Close the day with a slower scenic stop around %s.', data_get($primary, 'name')),
                    'estimated_cost' => max(0, (int) round($dayBudget * 0.08)),
                ];
            }

            $days[] = [
                'day_number' => $day,
                'title' => sprintf('Day %d in %s', $day, $scope),
                'notes' => sprintf(
                    'Generated locally from approved destinations, %s package data, and public community itineraries.',
                    $packageTitle
                ),
                'estimated_budget' => $dayBudget,
                'stops' => $stops,
            ];
        }

        return [
            'summary' => sprintf(
                'A locally generated %s itinerary in %s built from approved destinations, public itineraries, and agency packages.',
                str_replace('_', ' ', $travelStyle),
                $scope
            ),
            'travel_pace' => $travelPace,
            'estimated_budget' => [
                'transport' => max(900, $transportBudget),
                'food' => max(1200, $foodBudget),
                'fees' => max(800, $feesBudget),
            ],
            'recommendation_vector' => [
                'travel_style' => $travelStyle,
                'interests' => $interests->values()->all(),
                'destination_scope' => $scope,
            ],
            'days' => $days,
            'provider' => 'fallback',
            'model' => 'local-data-backed',
            'raw_text' => null,
        ];
    }

    private function rankDestinations(Collection $destinations, Collection $interests, Collection $packages, string $scope): Collection
    {
        $packageCoverage = $packages
            ->flatMap(fn (array $package) => $package['destination_coverage'] ?? [])
            ->filter()
            ->map(fn (string $name) => Str::lower($name))
            ->values();

        return $destinations
            ->map(function (array $destination) use ($interests, $packageCoverage, $scope) {
                $haystack = Str::lower(implode(' ', array_filter([
                    data_get($destination, 'name'),
                    data_get($destination, 'category'),
                    data_get($destination, 'province'),
                    data_get($destination, 'city'),
                    data_get($destination, 'short_description'),
                    $this->stringifyTags(data_get($destination, 'tags')),
                ])));

                $score = 0;
                foreach ($interests as $interest) {
                    $needle = str_replace('_', ' ', Str::lower((string) $interest));
                    if (str_contains($haystack, $needle)) {
                        $score += 3;
                    }
                }

                if (str_contains($haystack, Str::lower($scope))) {
                    $score += 2;
                }

                if ($packageCoverage->contains(Str::lower((string) data_get($destination, 'name')))) {
                    $score += 4;
                }

                $destination['_score'] = $score;

                return $destination;
            })
            ->sortByDesc('_score')
            ->values();
    }

    private function stringifyTags(mixed $tags): string
    {
        if (is_string($tags)) {
            return $tags;
        }

        if (! is_array($tags)) {
            return '';
        }

        return implode(' ', array_filter($tags, fn (mixed $tag) => is_scalar($tag)));
    }

    private function destinationsFromCoverage(Collection $destinations, mixed $selectedPackage): Collection
    {
        $coverage = collect(data_get($selectedPackage, 'destination_coverage', []))
            ->filter()
            ->map(fn (string $name) => Str::lower($name))
            ->values();

        if ($coverage->isEmpty()) {
            return collect();
        }

        return $destinations
            ->filter(fn (array $destination) => $coverage->contains(Str::lower((string) data_get($destination, 'name'))))
            ->values();
    }

    private function dayBudget(array $payload, mixed $selectedPackage, int $day, int $daysCount): int
    {
        $budgetMax = (int) ($payload['budget_max'] ?? 0);
        $packagePrice = (int) data_get($selectedPackage, 'price_from', 0);
        $baseline = max($budgetMax, $packagePrice, 2800);
        $dayBudget = (int) floor($baseline / max(1, $daysCount));

        return max(1600, $dayBudget + (($day - 1) * 150));
    }

    private function findClusterCompanion(?array $anchor, Collection $destinations, Collection $interests): ?array
    {
        if (! $anchor) {
            return null;
        }

        $sameCity = $destinations
            ->filter(fn (array $candidate) => $this->isCandidateCompanion($anchor, $candidate, true))
            ->sortByDesc(fn (array $candidate) => $this->companionScore($anchor, $candidate, $interests))
            ->values();

        if ($sameCity->isNotEmpty()) {
            return $sameCity->first();
        }

        $sameProvinceCluster = $destinations
            ->filter(fn (array $candidate) => $this->isCandidateCompanion($anchor, $candidate, false))
            ->sortByDesc(fn (array $candidate) => $this->companionScore($anchor, $candidate, $interests))
            ->values();

        return $sameProvinceCluster->first();
    }

    private function isCandidateCompanion(array $anchor, array $candidate, bool $requireSameCity): bool
    {
        if (data_get($candidate, 'name') === data_get($anchor, 'name')) {
            return false;
        }

        $anchorProvince = $this->normalizedLocality($anchor, 'province');
        $candidateProvince = $this->normalizedLocality($candidate, 'province');
        if ($anchorProvince === '' || $candidateProvince === '' || $anchorProvince !== $candidateProvince) {
            return false;
        }

        $anchorCity = $this->normalizedLocality($anchor, 'city');
        $candidateCity = $this->normalizedLocality($candidate, 'city');

        if ($requireSameCity) {
            return $anchorCity !== '' && $anchorCity === $candidateCity;
        }

        if ($anchorCity !== '' && $candidateCity !== '' && $anchorCity !== $candidateCity) {
            return false;
        }

        return $this->isPracticalProvinceCluster($anchor, $candidate);
    }

    private function isPracticalProvinceCluster(array $anchor, array $candidate): bool
    {
        $combinedVisitHours = $this->visitHours($anchor) + $this->visitHours($candidate);

        if ($combinedVisitHours > self::MAX_CLUSTER_VISIT_HOURS) {
            return false;
        }

        $anchorCategory = Str::lower((string) data_get($anchor, 'category'));
        $candidateCategory = Str::lower((string) data_get($candidate, 'category'));

        if ($anchorCategory !== '' && $anchorCategory === $candidateCategory) {
            return false;
        }

        return true;
    }

    private function companionScore(array $anchor, array $candidate, Collection $interests): int
    {
        $score = 0;

        if ($this->normalizedLocality($anchor, 'city') !== '' && $this->normalizedLocality($anchor, 'city') === $this->normalizedLocality($candidate, 'city')) {
            $score += 6;
        }

        $candidateHaystack = Str::lower(implode(' ', array_filter([
            data_get($candidate, 'name'),
            data_get($candidate, 'category'),
            data_get($candidate, 'province'),
            data_get($candidate, 'city'),
            data_get($candidate, 'short_description'),
            $this->stringifyTags(data_get($candidate, 'tags')),
        ])));

        foreach ($interests as $interest) {
            $needle = str_replace('_', ' ', Str::lower((string) $interest));
            if (str_contains($candidateHaystack, $needle)) {
                $score += 2;
            }
        }

        $score += max(0, 4 - (int) round($this->visitHours($candidate)));

        return $score;
    }

    private function normalizedLocality(array $destination, string $field): string
    {
        $value = data_get($destination, $field);

        if (! is_string($value) || trim($value) === '') {
            return '';
        }

        return Str::lower(trim($value));
    }

    private function visitHours(array $destination): float
    {
        $hours = data_get($destination, 'visit_duration_hours');

        if (is_numeric($hours)) {
            return max(1.5, (float) $hours);
        }

        return 3.0;
    }

    private function stopTypeForDestination(array $destination, ?string $interest): string
    {
        $category = Str::lower((string) data_get($destination, 'category'));

        if (str_contains($category, 'mountain')) {
            return 'trailhead';
        }

        if (str_contains($category, 'beach')) {
            return 'beach_stop';
        }

        if (str_contains($category, 'waterfall') || str_contains($category, 'nature')) {
            return 'nature_stop';
        }

        if (str_contains($category, 'culture') || str_contains($category, 'museum') || str_contains($category, 'pilgrimage')) {
            return 'heritage_stop';
        }

        return match ($interest) {
            'mountain_hiking' => 'trailhead',
            'beaches_islands' => 'beach_stop',
            'culture_heritage' => 'heritage_stop',
            'food_dining' => 'food_stop',
            'relaxation_spa' => 'leisure_stop',
            default => 'activity',
        };
    }

    private function locationLabel(?array $destination, string $scope): string
    {
        if (! $destination) {
            return $scope;
        }

        return (string) (data_get($destination, 'city') ?: data_get($destination, 'province') ?: $scope);
    }

    private function readableInterest(?string $interest): string
    {
        return $interest ? str_replace('_', ' ', $interest) : 'traveler';
    }
}
