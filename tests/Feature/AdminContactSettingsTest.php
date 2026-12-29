<?php

namespace Tests\Feature;

use App\Models\ContactSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContactSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_contact_data_images_and_cv(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->put(route('admin.contact.update'), [
            'owner_name' => 'Reynaldo González',
            'email' => 'contacto@example.com',
            'phone' => '+54 9 3704 000 000',
            'whatsapp' => '+54 9 3704 111 111',
            'address' => 'Formosa, Argentina',
            'hours' => 'Lunes a viernes de 18 a 21',
            'observations' => 'La inscripción es presencial. Traer DNI y ropa deportiva.',
            'owner_photo' => UploadedFile::fake()->image('dueño.jpg', 600, 900),
            'cv' => UploadedFile::fake()->create('cv.pdf', 10, 'application/pdf'),
        ]);

        $response->assertRedirect(route('admin.contact.edit'));

        $contact = ContactSetting::query()->firstOrFail();

        $this->assertSame('Reynaldo González', $contact->owner_name);
        $this->assertSame('contacto@example.com', $contact->email);
        $this->assertSame('Formosa, Argentina', $contact->address);
        $this->assertSame('La inscripción es presencial. Traer DNI y ropa deportiva.', $contact->observations);
        $this->assertNotNull($contact->owner_photo_media_id);
        $this->assertNotNull($contact->cv_media_id);
        $this->assertSame('image/webp', $contact->ownerPhoto->mime);
        $this->assertSame('application/pdf', $contact->cv->mime);
        $this->assertTrue(Storage::disk('public')->exists($contact->cv->path));
    }
}
