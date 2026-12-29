<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\MatchRequest;
use App\Models\MatchGame;
use App\Models\Team;
use App\Models\Tournament;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminMatchController extends Controller
{
    public function index(): View
    {
        $matches = MatchGame::query()
            ->with(['team', 'tournament'])
            ->orderByRaw("CASE status WHEN 'scheduled' THEN 0 WHEN 'played' THEN 1 ELSE 2 END")
            ->orderBy('played_at')
            ->orderBy('id')
            ->get();

        return view('admin.matches.index', compact('matches'));
    }

    public function create(): View
    {
        return view('admin.matches.create', $this->formOptions());
    }

    public function store(MatchRequest $request): RedirectResponse
    {
        $data = $this->payload($request);
        $data['created_by'] = $request->user()?->id;

        MatchGame::query()->create($data);

        return redirect()
            ->route('admin.matches.index')
            ->with('status', 'El partido se creó correctamente.');
    }

    public function edit(MatchGame $matchGame): View
    {
        return view('admin.matches.edit', [
            'matchGame' => $matchGame,
            ...$this->formOptions(),
        ]);
    }

    public function update(MatchRequest $request, MatchGame $matchGame): RedirectResponse
    {
        $data = $this->payload($request, $matchGame);
        $data['updated_by'] = $request->user()?->id;

        $matchGame->update($data);

        return redirect()
            ->route('admin.matches.index')
            ->with('status', 'El partido se actualizó correctamente.');
    }

    public function toggleCancelled(Request $request, MatchGame $matchGame): RedirectResponse
    {
        $wasCancelled = $matchGame->status === 'cancelled';

        $matchGame->forceFill([
            'status' => $wasCancelled
                ? ($matchGame->result ? 'played' : 'scheduled')
                : 'cancelled',
            'updated_by' => $request->user()?->id,
        ])->save();

        return back()->with('status', $wasCancelled ? 'El partido se reactivó.' : 'El partido se dio de baja.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'teams' => Team::query()
                ->orderByDesc('is_active')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
            'tournaments' => Tournament::query()
                ->orderByDesc('is_current')
                ->orderByDesc('year')
                ->orderBy('sort_order')
                ->get(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(MatchRequest $request, ?MatchGame $matchGame = null): array
    {
        $data = $request->validated();

        $data['status'] = $data['status'] ?? 'scheduled';
        $data['tournament_id'] = $data['tournament_id'] ?? null;

        if ($data['status'] === 'scheduled') {
            $data['result'] = null;
        }

        if ($data['status'] === 'cancelled' && blank($data['result'] ?? null) && $matchGame !== null) {
            $data['result'] = $matchGame->result;
        }

        return $data;
    }
}
