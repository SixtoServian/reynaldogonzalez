<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\HeroSettingsRequest;
use App\Models\HeroSetting;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminHeroSettingsController extends Controller
{
    public function __construct(private MediaService $mediaService) {}

    public function edit(): View
    {
        $hero = HeroSetting::query()
            ->with(['campusLogo', 'campusBackground', 'cisLogo', 'cisShield', 'cisBackground'])
            ->first();

        return view('admin.hero-settings.edit', compact('hero'));
    }

    public function update(HeroSettingsRequest $request): RedirectResponse
    {
        $hero = HeroSetting::query()->firstOrCreate(['id' => 1]);

        $images = [
            'campus_hero_logo' => ['column' => 'campus_hero_logo_media_id', 'type' => 'logo', 'alt' => 'Logo del Campus de Vóley Reynaldo González'],
            'campus_hero_background' => ['column' => 'campus_hero_background_media_id', 'type' => 'hero_background', 'alt' => 'Fondo del hero del Campus de Vóley Reynaldo González'],
            'cis_hero_logo' => ['column' => 'cis_hero_logo_media_id', 'type' => 'logo', 'alt' => 'Logo del Club Independencia Star'],
            'cis_hero_shield' => ['column' => 'cis_hero_shield_media_id', 'type' => 'logo', 'alt' => 'Escudo del Club Independencia Star'],
            'cis_hero_background' => ['column' => 'cis_hero_background_media_id', 'type' => 'hero_background', 'alt' => 'Fondo del hero del Club Independencia Star'],
        ];

        foreach ($images as $field => $image) {
            if (! $request->hasFile($field)) {
                continue;
            }

            $media = $this->mediaService->storeImage(
                $request->file($field),
                'hero',
                $image['alt'],
                $request->user()?->id,
                (int) config("media.images.{$image['type']}.output_max_dimension"),
            );

            $hero->{$image['column']} = $media->id;
        }

        $hero->updated_by = $request->user()?->id;
        $hero->save();

        return redirect()
            ->route('admin.hero.edit')
            ->with('status', 'Las imágenes principales se actualizaron correctamente.');
    }
}
