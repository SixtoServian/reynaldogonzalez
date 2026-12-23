<?php

namespace Database\Factories;

use App\Models\HeroSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HeroSetting>
 */
class HeroSettingFactory extends Factory
{
    protected $model = HeroSetting::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'campus_hero_logo_media_id' => null,
            'campus_hero_background_media_id' => null,
            'cis_hero_logo_media_id' => null,
            'cis_hero_shield_media_id' => null,
            'cis_hero_background_media_id' => null,
            'updated_by' => null,
        ];
    }
}
