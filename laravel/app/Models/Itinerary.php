<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Itinerary extends Model
{
    protected $fillable = [
        'user_id',
        'approved_by',
        'title',
        'summary',
        'destination_scope',
        'trip_start_date',
        'trip_end_date',
        'total_days',
        'budget_min',
        'budget_max',
        'travel_pace',
        'traveler_profile_snapshot',
        'ai_context',
        'estimated_budget',
        'recommendation_vector',
        'visibility',
        'source_type',
        'moderation_status',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'trip_start_date' => 'date',
            'trip_end_date' => 'date',
            'traveler_profile_snapshot' => 'array',
            'ai_context' => 'array',
            'estimated_budget' => 'array',
            'recommendation_vector' => 'array',
            'approved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function days(): HasMany
    {
        return $this->hasMany(ItineraryDay::class)->orderBy('day_number');
    }
}
