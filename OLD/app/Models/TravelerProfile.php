<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TravelerProfile extends Model
{
    protected $fillable = [
        'user_id',
        'personality_type',
        'travel_pace',
        'budget_preference',
        'trip_intensity',
        'activity_preferences',
        'travel_styles',
        'questionnaire_answers',
    ];

    protected function casts(): array
    {
        return [
            'activity_preferences' => 'array',
            'travel_styles' => 'array',
            'questionnaire_answers' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
