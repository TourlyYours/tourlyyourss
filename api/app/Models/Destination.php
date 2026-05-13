<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Destination extends Model
{
    protected $fillable = [
        'created_by',
        'approved_by',
        'name',
        'slug',
        'category',
        'region',
        'province',
        'city',
        'short_description',
        'description',
        'tags',
        'latitude',
        'longitude',
        'estimated_cost_min',
        'estimated_cost_max',
        'visit_duration_hours',
        'open_hours',
        'source_type',
        'moderation_status',
        'cover_image_url',
        'is_featured',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'open_hours' => 'array',
            'is_featured' => 'boolean',
            'approved_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(DestinationReview::class);
    }
}
