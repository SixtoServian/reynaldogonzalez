<?php

namespace App\Models;

use App\Models\Concerns\AuditsChanges;
use Database\Factories\ContactSettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactSetting extends Model
{
    use AuditsChanges;

    /** @use HasFactory<ContactSettingFactory> */
    use HasFactory;

    protected $fillable = [
        'owner_name',
        'owner_photo_media_id',
        'logo_media_id',
        'cv_media_id',
        'email',
        'phone',
        'whatsapp',
        'address',
        'hours',
        'observations',
        'updated_by',
    ];

    public function ownerPhoto(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'owner_photo_media_id');
    }

    public function logo(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'logo_media_id');
    }

    public function cv(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cv_media_id');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function whatsappUrl(): ?string
    {
        if (blank($this->whatsapp)) {
            return null;
        }

        return 'https://wa.me/'.preg_replace('/\D+/', '', $this->whatsapp);
    }

    public function phoneUrl(): ?string
    {
        if (blank($this->phone)) {
            return null;
        }

        return 'tel:'.preg_replace('/[^0-9+]/', '', $this->phone);
    }
}
