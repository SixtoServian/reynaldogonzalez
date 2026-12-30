<?php

namespace App\Models;

use App\Models\Concerns\AuditsChanges;
use Database\Factories\HeroSettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HeroSetting extends Model
{
    use AuditsChanges;

    /** @use HasFactory<HeroSettingFactory> */
    use HasFactory;

    protected $fillable = [
        'campus_hero_logo_media_id',
        'campus_hero_background_media_id',
        'cis_hero_logo_media_id',
        'cis_hero_shield_media_id',
        'cis_hero_background_media_id',
        'updated_by',
    ];

    public function campusLogo(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'campus_hero_logo_media_id');
    }

    public function campusBackground(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'campus_hero_background_media_id');
    }

    public function cisLogo(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cis_hero_logo_media_id');
    }

    public function cisShield(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cis_hero_shield_media_id');
    }

    public function cisBackground(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cis_hero_background_media_id');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
