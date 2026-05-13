<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AgencyPackage extends Model
{
    protected $fillable = [
        'agency_profile_id',
        'title',
        'slug',
        'description',
        'package_type',
        'price_from',
        'price_to',
        'duration_days',
        'destination_coverage',
        'feature_tags',
        'contact_link',
        'visibility_status',
        'moderation_status',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'destination_coverage' => 'array',
            'feature_tags' => 'array',
            'is_featured' => 'boolean',
        ];
    }

    public function agencyProfile(): BelongsTo
    {
        return $this->belongsTo(AgencyProfile::class);
    }

    public function referrals(): HasMany
    {
        return $this->hasMany(Referral::class);
    }

    public function historyEntries(): HasMany
    {
        return $this->hasMany(AgencyPackageHistory::class)->latest();
    }
}
