<?php

namespace App\Models;

use App\Models\Concerns\AuditsChanges;
use Database\Factories\ActivityFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Activity extends Model
{
    use AuditsChanges;

    /** @use HasFactory<ActivityFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image_url',
        'type',
        'is_active',
        'is_featured_home',
        'home_order',
        'sort_order',
        'starts_at',
        'schedule',
        'location',
        'capacity',
        'price',
        'registration_open',
        'created_by',
        'updated_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_featured_home' => 'boolean',
            'home_order' => 'integer',
            'sort_order' => 'integer',
            'starts_at' => 'datetime',
            'capacity' => 'integer',
            'price' => 'decimal:2',
            'registration_open' => 'boolean',
        ];
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFeaturedOnHome(Builder $query): Builder
    {
        return $query->where('is_featured_home', true);
    }
}
