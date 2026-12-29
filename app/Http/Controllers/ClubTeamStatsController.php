<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use App\Models\HeroSetting;
use App\Models\SocialLink;
use App\Models\Team;
use Illuminate\View\View;

class ClubTeamStatsController extends Controller
{
    public function show(Team $team): View
    {
        abort_unless($team->is_active, 404);

        $hero = HeroSetting::query()
            ->with(['campusLogo', 'campusBackground', 'cisBackground'])
            ->first();

        $socialLinks = SocialLink::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $advertisements = Advertisement::query()
            ->active()
            ->currentlyValid()
            ->whereHas('media')
            ->with('media')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $players = $team->players()
            ->wherePivot('is_active', true)
            ->where('show_name', true)
            ->orderBy('team_player.sort_order')
            ->orderBy('players.name')
            ->get();

        $matches = $team->matches()
            ->played()
            ->with('tournament')
            ->orderByDesc('played_at')
            ->get();

        $tournaments = $team->tournaments()
            ->orderByDesc('is_current')
            ->orderByDesc('year')
            ->orderBy('sort_order')
            ->get();

        $currentTournaments = $tournaments->where('is_current', true)->values();
        $tournamentHistory = $tournaments->where('is_current', false)->values();

        $playedCount = $matches->count();
        $wonCount = $matches->where('result', 'win')->count();
        $lostCount = $matches->where('result', 'loss')->count();

        return view('club.teams.stats', compact(
            'team',
            'hero',
            'socialLinks',
            'advertisements',
            'players',
            'matches',
            'currentTournaments',
            'tournamentHistory',
            'playedCount',
            'wonCount',
            'lostCount',
        ));
    }
}
