<?php

namespace App\Support;

use App\Models\Destination;
use Illuminate\Support\Collection;

class DestinationScopeResolver
{
    public function matchesDestination(Destination $destination, Collection|array $resolvedScopes): bool
    {
        $scopes = collect($resolvedScopes)
            ->filter()
            ->map(fn ($item) => strtolower(trim((string) $item)))
            ->unique()
            ->values();

        if ($scopes->isEmpty() || $scopes->contains('calabarzon')) {
            return true;
        }

        $haystacks = collect([
            $destination->name,
            $destination->city,
            $destination->province,
            $destination->region,
        ])
            ->filter()
            ->map(fn ($item) => strtolower(trim((string) $item)))
            ->values();

        return $scopes->contains(function (string $scope) use ($haystacks): bool {
            return $haystacks->contains(fn (string $value) => $value === $scope);
        });
    }

    public function resolve(string $input): array
    {
        $options = $this->options();
        $optionMap = $options
            ->mapWithKeys(fn (string $item) => [strtolower($item) => $item]);

        $parts = $this->splitTerms($input);
        if ($parts->isEmpty()) {
            return [
                'normalized' => null,
                'resolved' => collect(),
                'unknown' => collect(),
                'corrections' => collect(),
            ];
        }

        $resolved = collect();
        $unknown = collect();
        $corrections = collect();

        foreach ($parts as $part) {
            $key = strtolower($part);
            if ($optionMap->has($key)) {
                $resolved->push($optionMap->get($key));
                continue;
            }

            $match = $this->closest($part, $options);
            if ($match !== null) {
                $resolved->push($match);
                $corrections->push([
                    'input' => $part,
                    'suggested' => $match,
                ]);
                continue;
            }

            $unknown->push($part);
        }

        $normalized = $unknown->isEmpty()
            ? $resolved->unique()->implode(', ')
            : null;

        return [
            'normalized' => $normalized,
            'resolved' => $resolved->unique()->values(),
            'unknown' => $unknown->values(),
            'corrections' => $corrections->values(),
        ];
    }

    public function options(): Collection
    {
        $provinces = Destination::query()
            ->where('moderation_status', 'approved')
            ->whereNotNull('province')
            ->pluck('province');

        $cities = Destination::query()
            ->where('moderation_status', 'approved')
            ->whereNotNull('city')
            ->pluck('city');

        $regions = Destination::query()
            ->where('moderation_status', 'approved')
            ->whereNotNull('region')
            ->pluck('region');

        return collect(['CALABARZON'])
            ->merge($provinces)
            ->merge($cities)
            ->merge($regions)
            ->filter()
            ->map(fn (string $item) => trim($item))
            ->unique(fn (string $item) => strtolower($item))
            ->sort()
            ->values();
    }

    private function splitTerms(string $input): Collection
    {
        $normalized = str_ireplace([' and ', ';', '|', '/'], ',', $input);

        return collect(explode(',', $normalized))
            ->map(fn (string $part) => trim($part))
            ->filter();
    }

    private function closest(string $needle, Collection $options): ?string
    {
        $needle = strtolower(trim($needle));
        if ($needle === '') {
            return null;
        }

        $best = null;
        $bestDistance = PHP_INT_MAX;

        foreach ($options as $option) {
            $candidate = strtolower($option);
            $distance = levenshtein($needle, $candidate);

            if ($distance < $bestDistance) {
                $bestDistance = $distance;
                $best = $option;
            }
        }

        if ($best === null) {
            return null;
        }

        $maxLen = max(strlen($needle), strlen((string) $best));
        $ratio = $maxLen > 0 ? ($bestDistance / $maxLen) : 1;

        if ($bestDistance <= 2 || $ratio <= 0.34) {
            return $best;
        }

        return null;
    }
}
