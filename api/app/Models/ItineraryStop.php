<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItineraryStop extends Model
{
    protected $fillable = [
        'itinerary_day_id',
        'destination_id',
        'stop_order',
        'title',
        'stop_type',
        'start_time',
        'end_time',
        'notes',
        'estimated_cost',
    ];

    public function itineraryDay(): BelongsTo
    {
        return $this->belongsTo(ItineraryDay::class);
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }
}
