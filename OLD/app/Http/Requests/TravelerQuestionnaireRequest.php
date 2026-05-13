<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TravelerQuestionnaireRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isTraveler() ?? false;
    }

    public function rules(): array
    {
        return [
            'travel_style' => ['required', 'string', 'in:luxury_comfort,budget_friendly,balanced_mix,adventurous'],
            'interests' => ['required', 'array', 'min:1'],
            'interests.*' => ['required', 'string', 'in:beaches_islands,mountain_hiking,culture_heritage,food_dining,relaxation_spa'],
        ];
    }
}
