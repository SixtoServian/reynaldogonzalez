<?php

namespace App\Models;

use App\Models\Concerns\AuditsChanges;
use Database\Factories\PlayerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Player extends Model
{
    use AuditsChanges;

    /** @use HasFactory<PlayerFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'show_name',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'show_name' => 'boolean',
        ];
    }

    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'team_player')
            ->withPivot(['number', 'position', 'is_active', 'sort_order'])
            ->withTimestamps();
    }

    public function teamPlayers(): HasMany
    {
        return $this->hasMany(TeamPlayer::class);
    }
}
