<?php

namespace App\Http\Requests\Admin;

use App\Models\Activity;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ActivityRequest extends FormRequest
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
            'description' => ['nullable', 'string'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'type' => ['required', Rule::in(['actividad', 'curso'])],
            'is_active' => ['boolean'],
            'is_featured_home' => ['boolean'],
            'home_order' => [
                Rule::requiredIf(fn (): bool => $this->boolean('is_featured_home')),
                'nullable',
                'integer',
                'between:1,4',
            ],
            'sort_order' => ['integer', 'min:0', 'max:65535'],
            'starts_at' => ['nullable', 'date'],
            'schedule' => ['nullable', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:180'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'registration_open' => ['boolean'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['is_featured_home', 'is_active', 'home_order'])) {
                    return;
                }

                if (! $this->boolean('is_featured_home') || ! $this->boolean('is_active')) {
                    return;
                }

                $currentActivity = $this->route('activity');

                $featured = Activity::query()
                    ->where('is_active', true)
                    ->where('is_featured_home', true)
                    ->when($currentActivity instanceof Activity, function ($query) use ($currentActivity): void {
                        $query->where('id', '!=', $currentActivity->getKey());
                    });

                if ((clone $featured)->count() >= 4) {
                    $validator->errors()->add('is_featured_home', 'Ya hay cuatro actividades activas destacadas en la home.');

                    return;
                }

                if ($this->filled('home_order') && (clone $featured)->where('home_order', $this->integer('home_order'))->exists()) {
                    $validator->errors()->add('home_order', 'Ese orden ya está usado por otra actividad destacada.');
                }
            },
        ];
    }
}
