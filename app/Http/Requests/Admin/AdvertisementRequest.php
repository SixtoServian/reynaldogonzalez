<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdvertisementRequest extends FormRequest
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
        $isUpdate = $this->route('advertisement') !== null;
        $maxImageKb = config('media.images.ad_banner.max_kb');
        $maxDimension = config('media.validation_max_dimension');

        return [
            'title' => ['required', 'string', 'max:180'],
            'image' => [
                Rule::requiredIf(! $isUpdate),
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:'.$maxImageKb,
                'dimensions:max_width='.$maxDimension.',max_height='.$maxDimension,
            ],
            'link_url' => ['required', 'url', 'max:500'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => array_filter([
                'nullable',
                'date',
                $this->filled('starts_at') ? 'after_or_equal:starts_at' : null,
            ]),
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0', 'max:65535'],
        ];
    }
}
