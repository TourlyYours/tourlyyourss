<?php

namespace App\Services\AI;

use App\Services\AI\Contracts\GeneratesItineraryContent;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Support\Arr;
use RuntimeException;

class GeminiItineraryContentGenerator implements GeneratesItineraryContent
{
    public function __construct(
        private readonly HttpFactory $http,
    ) {
    }

    public function generate(array $payload): array
    {
        $apiKey = config('services.gemini.api_key');
        $model = config('services.gemini.model', 'gemini-2.5-flash');

        if (! $apiKey) {
            throw new RuntimeException('Gemini API key is not configured.');
        }

        $response = $this->http->baseUrl('https://generativelanguage.googleapis.com/v1beta')
            ->withHeaders([
                'x-goog-api-key' => $apiKey,
                'Content-Type' => 'application/json',
            ])
            ->timeout(60)
            ->post("/models/{$model}:generateContent", [
                'system_instruction' => [
                    'parts' => [[
                        'text' => 'You generate structured JSON for travel itineraries. Return only valid JSON.',
                    ]],
                ],
                'contents' => [[
                    'parts' => [[
                        'text' => $this->buildPrompt($payload),
                    ]],
                ]],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                ],
            ])
            ->throw()
            ->json();

        $parts = Arr::get($response, 'candidates.0.content.parts', []);
        $text = collect($parts)
            ->pluck('text')
            ->filter(fn ($item) => is_string($item) && trim($item) !== '')
            ->implode("\n");

        if (! is_string($text) || trim($text) === '') {
            throw new RuntimeException('Gemini did not return itinerary content.');
        }

        $decoded = $this->decodeJsonPayload($text);

        if (! is_array($decoded)) {
            throw new RuntimeException('Gemini returned invalid JSON itinerary content.');
        }

        $decoded['provider'] = 'gemini';
        $decoded['model'] = $model;
        $decoded['raw_text'] = $text;

        return $decoded;
    }

    private function decodeJsonPayload(string $text): ?array
    {
        $decoded = json_decode($text, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        $trimmed = trim($text);
        if (str_starts_with($trimmed, '```')) {
            $trimmed = preg_replace('/^```(?:json)?\s*/i', '', $trimmed) ?? $trimmed;
            $trimmed = preg_replace('/\s*```$/', '', $trimmed) ?? $trimmed;
            $decoded = json_decode(trim($trimmed), true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return null;
    }

    private function buildPrompt(array $payload): string
    {
        return json_encode([
            'task' => 'Generate a personalized multi-day travel itinerary for a Philippine web travel planner.',
            'requirements' => [
                'Return strict JSON with keys: summary, travel_pace, estimated_budget, recommendation_vector, days.',
                'Each day must contain day_number, title, notes, estimated_budget, and stops.',
                'Each stop must contain title, stop_type, start_time, destination_name, notes, estimated_cost.',
                'Strictly keep stops and recommendations within the destination_scope; do not include places outside it.',
                'Keep each day anchored to one local area; do not combine far-apart destinations in different cities for the same day unless the data clearly shows they are practical together.',
                'Prefer same-city stops first. If no same-city companion stop is practical, keep a single anchor destination for the day and use food or scenic stops around it.',
                'Use visit_duration_hours, province, and city from the provided destinations as route-sanity hints.',
                'Prefer the provided approved destinations, public community itineraries, and matching agency packages over invented places.',
                'When a stop refers to a real destination, set destination_name to the exact provided destination name.',
                'Use concise but useful notes.',
            ],
            'traveler' => [
                'personality_type' => $payload['personality_type'],
                'travel_style' => $payload['travel_style'],
                'travel_pace' => $payload['travel_pace'],
                'budget_preference' => $payload['budget_preference'],
                'interests' => $payload['interests'],
            ],
            'trip' => [
                'title' => $payload['title'],
                'destination_scope' => $payload['destination_scope'],
                'trip_start_date' => $payload['trip_start_date'],
                'trip_end_date' => $payload['trip_end_date'],
                'total_days' => $payload['total_days'],
                'budget_min' => $payload['budget_min'],
                'budget_max' => $payload['budget_max'],
                'preferences' => $payload['preferences'],
            ],
            'destinations' => $payload['destinations'],
            'community_reference_itineraries' => $payload['reference_itineraries'],
            'matching_agency_packages' => $payload['agency_packages'] ?? [],
            'selected_reference_itinerary' => $payload['selected_reference_itinerary'] ?? null,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }
}
