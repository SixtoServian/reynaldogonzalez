<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class HeroSettingsRequest extends FormRequest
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
            'campus_hero_logo' => $this->imageRules('logo'),
            'campus_hero_background' => $this->imageRules('hero_background'),
            'cis_hero_logo' => $this->imageRules('logo'),
            'cis_hero_shield' => $this->imageRules('logo'),
            'cis_hero_background' => $this->imageRules('hero_background'),
        ];
    }

    /**
     * @return array<int, string>
     */
    private function imageRules(string $type): array
    {
        return [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:'.config("media.images.{$type}.max_kb"),
            'dimensions:max_width='.config('media.validation_max_dimension').',max_height='.config('media.validation_max_dimension'),
        ];
    }
}
