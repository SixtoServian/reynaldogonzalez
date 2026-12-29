<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\TeamPlayerRequest;
use App\Models\Player;
use App\Models\Team;
use App\Models\TeamPlayer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminTeamPlayerController extends Controller
{
    public function index(Team $team): View
    {
        $memberships = $team->playerMemberships()
            ->with('player')
            ->orderByDesc('is_active')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.team-players.index', compact('team', 'memberships'));
    }

    public function create(Team $team): View
    {
        $players = Player::query()
            ->whereDoesntHave('teamPlayers', fn ($query) => $query->where('team_id', $team->id))
            ->orderBy('name')
            ->get();

        return view('admin.team-players.create', compact('team', 'players'));
    }

    public function store(TeamPlayerRequest $request, Team $team): RedirectResponse
    {
        $data = $this->payload($request);
        $data['team_id'] = $team->id;

        TeamPlayer::query()->create($data);

        return redirect()
            ->route('admin.teams.players.index', $team)
            ->with('status', 'El jugador se agregó al equipo.');
    }

    public function edit(Team $team, TeamPlayer $teamPlayer): View
    {
        abort_unless($teamPlayer->team_id === $team->id, 404);

        $teamPlayer->load('player');
        $players = Player::query()->orderBy('name')->get();

        return view('admin.team-players.edit', compact('team', 'teamPlayer', 'players'));
    }

    public function update(TeamPlayerRequest $request, Team $team, TeamPlayer $teamPlayer): RedirectResponse
    {
        abort_unless($teamPlayer->team_id === $team->id, 404);

        $teamPlayer->update($this->payload($request));

        return redirect()
            ->route('admin.teams.players.index', $team)
            ->with('status', 'La ficha del jugador en el equipo se actualizó.');
    }

    public function toggleStatus(Request $request, Team $team, TeamPlayer $teamPlayer): RedirectResponse
    {
        abort_unless($teamPlayer->team_id === $team->id, 404);

        $teamPlayer->forceFill(['is_active' => ! $teamPlayer->is_active])->save();

        return back()->with('status', $teamPlayer->is_active ? 'La membresía se reactivó.' : 'La membresía se dio de baja.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(TeamPlayerRequest $request): array
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
