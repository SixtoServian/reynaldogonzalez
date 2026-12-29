<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TournamentRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:180'],
            'year' => ['required', 'integer', 'min:1900', 'max:2100'],
            'is_current' => ['boolean'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['integer', 'min:0', 'max:65535'],
            'teams' => ['nullable', 'array'],
            'teams.*' => ['distinct', 'integer', 'exists:teams,id'],
            'positions' => ['nullable', 'array'],
            'positions.*' => ['nullable', 'integer', 'min:1', 'max:999'],
        ];
    }
}
