<?php

namespace App\Http\Requests\Admin;

use App\Models\Team;
use App\Models\TeamPlayer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TeamPlayerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isActiveAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $team = $this->route('team');
        $teamPlayer = $this->route('teamPlayer');

        return [
            'player_id' => [
                'required',
                'integer',
                'exists:players,id',
                Rule::unique('team_player', 'player_id')
                    ->where(fn ($query) => $query->where('team_id', $team instanceof Team ? $team->id : $team))
                    ->ignore($teamPlayer instanceof TeamPlayer ? $teamPlayer->id : $teamPlayer),
            ],
            'number' => ['nullable', 'integer', 'min:1', 'max:99'],
            'position' => ['nullable', 'string', 'max:60'],
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0', 'max:65535'],
        ];
    }
}
