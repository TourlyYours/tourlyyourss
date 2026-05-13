<?php

namespace App\Http\Requests;

use App\Models\Destination;
use App\Support\DestinationScopeResolver;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateItineraryRequest extends FormRequest
{
    private ?array $scopeResolution = null;

    public function authorize(): bool
    {
        return $this->user()?->isTraveler() ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'destination_scope' => ['required', 'string', 'max:255'],
            'destination_ids' => ['nullable', 'array'],
            'destination_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('destinations', 'id')->where(fn ($query) => $query->where('moderation_status', 'approved')),
            ],
            'days' => ['nullable', 'array'],
            'days.*.id' => ['required', 'integer'],
            'days.*.stops' => ['nullable', 'array'],
            'days.*.stops.*.id' => ['nullable', 'integer'],
            'days.*.stops.*.destination_id' => [
                'required',
                'integer',
                Rule::exists('destinations', 'id')->where(fn ($query) => $query->where('moderation_status', 'approved')),
            ],
            'days.*.stops.*.start_time' => ['nullable', 'date_format:H:i'],
            'trip_start_date' => ['nullable', 'date'],
            'trip_end_date' => ['nullable', 'date', 'after_or_equal:trip_start_date'],
            'budget_min' => ['nullable', 'integer', 'min:0'],
            'budget_max' => ['nullable', 'integer', 'min:0', 'gte:budget_min'],
            'travel_pace' => ['nullable', 'in:relaxed,balanced,fast'],
            'preferences' => ['nullable', 'string', 'max:2000'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $scope = (string) $this->input('destination_scope', '');
        $this->scopeResolution = app(DestinationScopeResolver::class)->resolve($scope);

        if (filled($this->scopeResolution['normalized'] ?? null)) {
            $this->merge([
                'destination_scope' => $this->scopeResolution['normalized'],
            ]);
        }
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $resolver = app(DestinationScopeResolver::class);
            $resolution = $this->scopeResolution
                ?? $resolver->resolve((string) $this->input('destination_scope', ''));

            $unknown = collect($resolution['unknown'] ?? []);
            if ($unknown->isNotEmpty()) {
                $validator->errors()->add(
                    'destination_scope',
                    'Unknown destination: '.$unknown->implode(', ').'. Please choose from suggested locations.'
                );
            }

            $scopedDestinationIds = collect($this->input('days', []))
                ->flatMap(fn ($day) => collect($day['stops'] ?? [])->pluck('destination_id'))
                ->merge($this->input('destination_ids', []))
                ->filter()
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values();

            if ($scopedDestinationIds->isEmpty()) {
                return;
            }

            $outOfScope = Destination::query()
                ->whereIn('id', $scopedDestinationIds)
                ->get()
                ->reject(fn (Destination $destination) => $resolver->matchesDestination($destination, $resolution['resolved'] ?? []))
                ->map(fn (Destination $destination) => $destination->name)
                ->values();

            if ($outOfScope->isNotEmpty()) {
                $validator->errors()->add(
                    'days',
                    'Selected destinations must stay within the itinerary scope: '.$outOfScope->implode(', ').'.'
                );
            }
        });
    }
}
