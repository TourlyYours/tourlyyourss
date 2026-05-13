<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Referral extends Model
{
    protected $fillable = [
        'traveler_id',
        'itinerary_id',
        'destination_id',
        'agency_profile_id',
        'agency_package_id',
        'channel',
        'source_page',
        'clicked_at',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'clicked_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function traveler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'traveler_id');
    }

    public function agencyProfile(): BelongsTo
    {
        return $this->belongsTo(AgencyProfile::class);
    }

    public function agencyPackage(): BelongsTo
    {
        return $this->belongsTo(AgencyPackage::class);
    }
}
