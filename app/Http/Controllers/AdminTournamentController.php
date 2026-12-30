<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\TournamentRequest;
use App\Models\Team;
use App\Models\Tournament;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminTournamentController extends Controller
{
    public function index(): View
    {
        $tournaments = Tournament::query()
            ->withCount('teams')
            ->orderByDesc('is_current')
            ->orderByDesc('year')
            ->orderBy('sort_order')
            ->get();

        return view('admin.tournaments.index', compact('tournaments'));
    }

    public function create(): View
    {
        $teams = Team::query()
            ->orderByDesc('is_active')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.tournaments.create', compact('teams'));
    }

    public function store(TournamentRequest $request): RedirectResponse
    {
        [$data, $teamIds, $positions] = $this->payload($request);

        $tournament = Tournament::query()->create($data);
        $this->syncTeams($tournament, $teamIds, $positions);

        return redirect()
            ->route('admin.tournaments.index')
            ->with('status', 'El campeonato se creó correctamente.');
    }

    public function edit(Tournament $tournament): View
    {
        $tournament->load('teams');

        $teams = Team::query()
            ->orderByDesc('is_active')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.tournaments.edit', compact('tournament', 'teams'));
    }

    public function update(TournamentRequest $request, Tournament $tournament): RedirectResponse
    {
        [$data, $teamIds, $positions] = $this->payload($request);

        $tournament->update($data);
        $this->syncTeams($tournament, $teamIds, $positions);

        return redirect()
            ->route('admin.tournaments.index')
            ->with('status', 'El campeonato se actualizó correctamente.');
    }

    /**
     * @return array{0: array<string, mixed>, 1: array<int, int>, 2: array<string, int|null>}
     */
    private function payload(TournamentRequest $request): array
    {
        $data = $request->validated();
        $teamIds = array_map('intval', $data['teams'] ?? []);
        $positions = $data['positions'] ?? [];

        unset($data['teams'], $data['positions']);

        $data['is_current'] = $request->boolean('is_current');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return [$data, $teamIds, $positions];
    }

    /**
     * @param  array<int, int>  $teamIds
     * @param  array<string, int|null>  $positions
     */
    private function syncTeams(Tournament $tournament, array $teamIds, array $positions): void
    {
        $sync = [];

        foreach ($teamIds as $teamId) {
            $sync[$teamId] = ['position' => $positions[$teamId] ?? null];
        }

        $tournament->teams()->sync($sync);
    }
}
