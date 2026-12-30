<?php

namespace App\Models;

use App\Models\Concerns\AuditsChanges;
use Database\Factories\TeamPlayerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeamPlayer extends Model
{
    use AuditsChanges;

    /** @use HasFactory<TeamPlayerFactory> */
    use HasFactory;

    protected $table = 'team_player';

    protected $fillable = [
        'team_id',
        'player_id',
        'number',
        'position',
        'is_active',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'number' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }
}
