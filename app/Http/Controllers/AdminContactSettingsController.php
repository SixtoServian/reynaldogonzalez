<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\ContactSettingsRequest;
use App\Models\ContactSetting;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class AdminContactSettingsController extends Controller
{
    public function __construct(private MediaService $mediaService) {}

    public function edit(): View
    {
        $contact = ContactSetting::query()
            ->with(['ownerPhoto', 'logo', 'cv'])
            ->first();

        return view('admin.contact-settings.edit', compact('contact'));
    }

    public function update(ContactSettingsRequest $request): RedirectResponse
    {
        $contact = ContactSetting::query()->firstOrCreate(['id' => 1]);

        $data = Arr::except($request->validated(), ['owner_photo', 'logo', 'cv']);
        $contact->fill($data);

        if ($request->hasFile('owner_photo')) {
            $contact->owner_photo_media_id = $this->mediaService->storeImage(
                $request->file('owner_photo'),
                'contact',
                $request->string('owner_name')->toString() ?: 'Dueño del campus',
                $request->user()?->id,
                (int) config('media.images.contact_photo.output_max_dimension'),
            )->id;
        }

        if ($request->hasFile('logo')) {
            $contact->logo_media_id = $this->mediaService->storeImage(
                $request->file('logo'),
                'contact',
                'Logo del Campus de Vóley Reynaldo González',
                $request->user()?->id,
                (int) config('media.images.logo.output_max_dimension'),
            )->id;
        }

        if ($request->hasFile('cv')) {
            $contact->cv_media_id = $this->mediaService->storePdf(
                $request->file('cv'),
                'contact',
                $request->user()?->id,
            )->id;
        }

        $contact->updated_by = $request->user()?->id;
        $contact->save();

        return redirect()
            ->route('admin.contact.edit')
            ->with('status', 'Los datos de contacto se actualizaron correctamente.');
    }
}
