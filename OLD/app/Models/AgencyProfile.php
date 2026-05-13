<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AgencyProfile extends Model
{
    protected $fillable = [
        'user_id',
        'agency_name',
        'slug',
        'contact_person',
        'phone',
        'website',
        'facebook_url',
        'instagram_url',
        'contact_link',
        'region',
        'province',
        'business_address',
        'description',
        'verification_status',
        'verified_by',
        'verified_at',
        'business_license_path',
        'verification_submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'verified_at' => 'datetime',
            'verification_submitted_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function packages(): HasMany
    {
        return $this->hasMany(AgencyPackage::class);
    }

    public function referrals(): HasMany
    {
        return $this->hasMany(Referral::class);
    }

    public function hasVerificationSubmission(): bool
    {
        return filled($this->verification_submitted_at)
            || filled($this->description)
            || filled($this->business_license_path);
    }

    public function normalizeVerificationState(): void
    {
        if ($this->verification_status === 'pending' && ! $this->hasVerificationSubmission()) {
            $this->forceFill([
                'verification_status' => 'draft',
                'verified_by' => null,
                'verified_at' => null,
            ])->save();

            $this->refresh();
        }
    }
}
