<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AgencyPackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isTravelAgency() ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'package_type' => ['nullable', 'string', 'max:255'],
            'price_from' => ['nullable', 'integer', 'min:0'],
            'price_to' => ['nullable', 'integer', 'min:0', 'gte:price_from'],
            'duration_days' => ['nullable', 'integer', 'min:1', 'max:30'],
            'destination_coverage' => ['nullable', 'string', 'max:2000'],
            'feature_tags' => ['nullable', 'string', 'max:2000'],
            'contact_link' => ['nullable', 'url', 'max:255'],
            'visibility_status' => ['required', 'string', 'in:draft,published'],
        ];
    }
}
