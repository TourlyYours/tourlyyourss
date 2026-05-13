<?php

namespace App\Support;

class RecommendationEvaluationMetrics
{
    public static function precisionAt3(int $relevantInTopThree): float
    {
        return round($relevantInTopThree / 3, 4);
    }

    public static function hitRateAt3(int $casesWithHit, int $totalCases): float
    {
        if ($totalCases <= 0) {
            return 0.0;
        }

        return round($casesWithHit / $totalCases, 4);
    }

    public static function constraintSatisfactionRate(int $satisfiedConstraints, int $totalConstraints): float
    {
        if ($totalConstraints <= 0) {
            return 0.0;
        }

        return round(($satisfiedConstraints / $totalConstraints) * 100, 2);
    }

    public static function preferenceMatchScore(int $matchedPreferenceTags, int $totalPreferenceTags): float
    {
        if ($totalPreferenceTags <= 0) {
            return 0.0;
        }

        return round(($matchedPreferenceTags / $totalPreferenceTags) * 100, 2);
    }
}
