<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MatchRequest extends FormRequest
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
        return [
            'team_id' => ['required', 'integer', 'exists:teams,id'],
            'tournament_id' => ['nullable', 'integer', 'exists:tournaments,id'],
            'opponent' => ['required', 'string', 'max:180'],
            'played_at' => ['required', 'date'],
            'location' => ['nullable', 'string', 'max:180'],
            'status' => ['required', Rule::in(['scheduled', 'played', 'cancelled'])],
            'result' => [
                'nullable',
                'required_if:status,played',
                Rule::in(['win', 'loss']),
            ],
            'notes' => ['nullable', 'string'],
        ];
    }
}
