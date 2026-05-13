<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgencyPackageHistory extends Model
{
    protected $fillable = [
        'agency_package_id',
        'changed_by',
        'event_type',
        'before',
        'after',
    ];

    protected function casts(): array
    {
        return [
            'before' => 'array',
            'after' => 'array',
        ];
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(AgencyPackage::class, 'agency_package_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
