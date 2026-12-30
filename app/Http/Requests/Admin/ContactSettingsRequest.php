<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ContactSettingsRequest extends FormRequest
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
            'owner_name' => ['nullable', 'string', 'max:120'],
            'owner_photo' => $this->imageRules(),
            'logo' => $this->imageRules(),
            'cv' => ['nullable', 'file', 'mimes:pdf', 'max:'.config('media.cv.max_kb')],
            'email' => ['nullable', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:50'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:255'],
            'hours' => ['nullable', 'string', 'max:255'],
            'observations' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<int, string>
     */
    private function imageRules(): array
    {
        return [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:'.config('media.images.contact_photo.max_kb'),
            'dimensions:max_width='.config('media.validation_max_dimension').',max_height='.config('media.validation_max_dimension'),
        ];
    }
}
