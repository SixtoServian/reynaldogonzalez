<?php

namespace App\Models;

use App\Models\Concerns\AuditsChanges;
use Database\Factories\MatchGameFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatchGame extends Model
{
    use AuditsChanges;

    /** @use HasFactory<MatchGameFactory> */
    use HasFactory;

    protected $table = 'matches';

    protected $fillable = [
        'team_id',
        'tournament_id',
        'opponent',
        'played_at',
        'location',
        'status',
        'result',
        'notes',
        'created_by',
        'updated_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'played_at' => 'datetime',
        ];
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopeScheduled(Builder $query): Builder
    {
        return $query->where('status', 'scheduled');
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('status', 'scheduled')->where('played_at', '>=', now());
    }

    public function scopePlayed(Builder $query): Builder
    {
        return $query->where('status', 'played');
    }
}
