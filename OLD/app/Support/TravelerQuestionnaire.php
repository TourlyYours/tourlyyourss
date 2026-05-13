<?php

namespace App\Support;

class TravelerQuestionnaire
{
    public const TRAVEL_STYLES = [
        'luxury_comfort' => 'Luxury and Comfort',
        'budget_friendly' => 'Budget-Friendly',
        'balanced_mix' => 'Balanced Mix',
        'adventurous' => 'Adventurous',
    ];

    public const INTERESTS = [
        'beaches_islands' => 'Beaches and Islands',
        'mountain_hiking' => 'Mountain and Hiking',
        'culture_heritage' => 'Culture and Heritage',
        'food_dining' => 'Food and Dining',
        'relaxation_spa' => 'Relaxation and Spa',
    ];

    public static function personalityFor(string $travelStyle, array $interests): string
    {
        $primaryInterest = $interests[0] ?? null;

        return match (true) {
            $travelStyle === 'adventurous' && in_array('mountain_hiking', $interests, true) => 'Adventure Seeker',
            $travelStyle === 'luxury_comfort' && in_array('relaxation_spa', $interests, true) => 'Luxury Leisure Traveler',
            $primaryInterest === 'culture_heritage' => 'Cultural Explorer',
            $primaryInterest === 'food_dining' => 'Food Trip Planner',
            $primaryInterest === 'beaches_islands' => 'Coastal Escape Traveler',
            default => 'Balanced Explorer',
        };
    }

    public static function paceFor(string $travelStyle): string
    {
        return match ($travelStyle) {
            'luxury_comfort' => 'relaxed',
            'budget_friendly' => 'steady',
            'balanced_mix' => 'balanced',
            'adventurous' => 'fast-paced',
            default => 'balanced',
        };
    }

    public static function budgetFor(string $travelStyle): string
    {
        return match ($travelStyle) {
            'luxury_comfort' => 'premium',
            'budget_friendly' => 'budget',
            'balanced_mix' => 'mid-range',
            'adventurous' => 'mid-range',
            default => 'mid-range',
        };
    }

    public static function intensityFor(string $travelStyle): string
    {
        return match ($travelStyle) {
            'luxury_comfort' => 'low',
            'budget_friendly' => 'moderate',
            'balanced_mix' => 'moderate',
            'adventurous' => 'high',
            default => 'moderate',
        };
    }
}
