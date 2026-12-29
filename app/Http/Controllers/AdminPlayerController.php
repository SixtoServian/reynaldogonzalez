<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\PlayerRequest;
use App\Models\Player;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminPlayerController extends Controller
{
    public function index(): View
    {
        $players = Player::query()
            ->with('teams')
            ->orderBy('name')
            ->get();

        return view('admin.players.index', compact('players'));
    }

    public function create(): View
    {
        return view('admin.players.create');
    }

    public function store(PlayerRequest $request): RedirectResponse
    {
        Player::query()->create($this->payload($request));

        return redirect()
            ->route('admin.players.index')
            ->with('status', 'El jugador se creó correctamente.');
    }

    public function edit(Player $player): View
    {
        return view('admin.players.edit', compact('player'));
    }

    public function update(PlayerRequest $request, Player $player): RedirectResponse
    {
        $player->update($this->payload($request));

        return redirect()
            ->route('admin.players.index')
            ->with('status', 'El jugador se actualizó correctamente.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(PlayerRequest $request): array
    {
        $data = $request->validated();
        $data['show_name'] = $request->boolean('show_name');

        return $data;
    }
}
