<?php

namespace App\Models;

use App\Models\Concerns\AuditsChanges;
use Database\Factories\TournamentTeamFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TournamentTeam extends Model
{
    use AuditsChanges;

    /** @use HasFactory<TournamentTeamFactory> */
    use HasFactory;

    protected $table = 'tournament_team';

    protected $fillable = [
        'tournament_id',
        'team_id',
        'position',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'position' => 'integer',
        ];
    }

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }
}
