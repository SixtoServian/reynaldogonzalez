<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:180'],
            'body' => ['nullable', 'string'],
            'provider' => ['required', Rule::in(['instagram', 'facebook', 'youtube'])],
            'external_url' => ['required', 'url', 'max:500'],
            'embed_url' => ['nullable', 'url', 'max:500'],
            'published_at' => ['required', 'date'],
            'is_active' => ['boolean'],
        ];
    }
}
