<?php

namespace Database\Factories;

use App\Models\ContactSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactSetting>
 */
class ContactSettingFactory extends Factory
{
    protected $model = ContactSetting::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'owner_name' => 'Reynaldo González',
            'owner_photo_media_id' => null,
            'logo_media_id' => null,
            'cv_media_id' => null,
            'email' => 'contacto@campusreynaldo.org',
            'phone' => '+54 9 3704 123 456',
            'whatsapp' => '+54 9 3704 123 456',
            'address' => 'Formosa, Argentina',
            'hours' => null,
            'observations' => null,
            'updated_by' => null,
        ];
    }
}
