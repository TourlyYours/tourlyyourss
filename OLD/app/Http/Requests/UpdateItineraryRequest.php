<?php

namespace App\Http\Requests;

use App\Support\DestinationScopeResolver;
use Illuminate\Foundation\Http\FormRequest;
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
            $resolution = $this->scopeResolution
                ?? app(DestinationScopeResolver::class)->resolve((string) $this->input('destination_scope', ''));

            $unknown = collect($resolution['unknown'] ?? []);
            if ($unknown->isNotEmpty()) {
                $validator->errors()->add(
                    'destination_scope',
                    'Unknown destination: '.$unknown->implode(', ').'. Please choose from suggested locations.'
                );
            }
        });
    }
}
