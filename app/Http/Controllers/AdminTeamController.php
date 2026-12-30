<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\TeamRequest;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminTeamController extends Controller
{
    public function index(): View
    {
        $teams = Team::query()
            ->orderByDesc('is_active')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.teams.index', compact('teams'));
    }

    public function create(): View
    {
        return view('admin.teams.create');
    }

    public function store(TeamRequest $request): RedirectResponse
    {
        $data = $this->payload($request);
        $data['created_by'] = $request->user()?->id;

        Team::query()->create($data);

        return redirect()
            ->route('admin.teams.index')
            ->with('status', 'El equipo se creó correctamente.');
    }

    public function edit(Team $team): View
    {
        return view('admin.teams.edit', compact('team'));
    }

    public function update(TeamRequest $request, Team $team): RedirectResponse
    {
        $data = $this->payload($request);
        $data['updated_by'] = $request->user()?->id;

        $team->update($data);

        return redirect()
            ->route('admin.teams.index')
            ->with('status', 'El equipo se actualizó correctamente.');
    }

    public function toggleStatus(Request $request, Team $team): RedirectResponse
    {
        $team->forceFill([
            'is_active' => ! $team->is_active,
            'updated_by' => $request->user()?->id,
        ])->save();

        return back()->with('status', $team->is_active ? 'El equipo se reactivó.' : 'El equipo se dio de baja.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(TeamRequest $request): array
    {
        $data = $request->validated();

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
