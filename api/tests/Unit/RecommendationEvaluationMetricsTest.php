<?php

namespace Tests\Unit;

use App\Support\PaperRecommendationScorer;
use App\Support\RecommendationEvaluationMetrics;
use Illuminate\Support\Collection;
use Tests\TestCase;

class RecommendationEvaluationMetricsTest extends TestCase
{
    public function test_paper_formula_helpers_match_expected_values(): void
    {
        $scorer = new PaperRecommendationScorer();

        $overlapPercent = $scorer->overlapPercent(
            new Collection(['nasugbu', 'batangas']),
            new Collection(['nasugbu', 'batangas', 'tagaytay'])
        );

        $this->assertSame(100, $overlapPercent);
        $this->assertSame(81.6497, round($scorer->cosineSimilarity(
            new Collection(['nature', 'hiking']),
            new Collection(['nature', 'hiking', 'guided'])
        ) * 100, 4));
        $this->assertSame('within_budget', $scorer->budgetFit(5000, 4500));
        $this->assertSame('over_budget', $scorer->budgetFit(5000, 6500));
        $this->assertSame('unknown', $scorer->budgetFit(null, 6500));
        $this->assertSame(0.6667, RecommendationEvaluationMetrics::precisionAt3(2));
        $this->assertSame(0.75, RecommendationEvaluationMetrics::hitRateAt3(3, 4));
        $this->assertSame(75.0, RecommendationEvaluationMetrics::constraintSatisfactionRate(3, 4));
        $this->assertSame(66.67, RecommendationEvaluationMetrics::preferenceMatchScore(2, 3));
    }
}
