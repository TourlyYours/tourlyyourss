<?php

namespace App\Services\AI;

use App\Services\AI\Contracts\GeneratesItineraryContent;

class FakeItineraryContentGenerator implements GeneratesItineraryContent
{
    public function generate(array $payload): array
    {
        $days = [];

        for ($day = 1; $day <= $payload['total_days']; $day++) {
            $days[] = [
                'day_number' => $day,
                'title' => "Day {$day} itinerary",
                'notes' => 'Generated locally because no Gemini API key is configured.',
                'estimated_budget' => max(500, (int) floor(($payload['budget_max'] ?? 3000) / max($payload['total_days'], 1))),
                'stops' => [
                    [
                        'title' => 'Destination highlight',
                        'stop_type' => 'destination',
                        'notes' => 'Visit an approved attraction aligned with the traveler profile.',
                        'estimated_cost' => 500,
                    ],
                    [
                        'title' => 'Food stop',
                        'stop_type' => 'activity',
                        'notes' => 'Add a dining experience that matches the itinerary theme.',
                        'estimated_cost' => 350,
                    ],
                ],
            ];
        }

        return [
            'summary' => 'Fallback itinerary generated without external AI. Configure Gemini to test live model output.',
            'travel_pace' => $payload['travel_pace'] ?? 'balanced',
            'estimated_budget' => [
                'transport' => 1000,
                'food' => 1500,
                'fees' => 1000,
            ],
            'recommendation_vector' => [
                'travel_style' => $payload['travel_style'],
                'interests' => $payload['interests'],
                'destination_scope' => $payload['destination_scope'],
            ],
            'days' => $days,
            'provider' => 'fallback',
            'model' => 'local-mock',
            'raw_text' => null,
        ];
    }
}
