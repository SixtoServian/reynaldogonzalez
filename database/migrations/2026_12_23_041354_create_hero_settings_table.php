<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('hero_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campus_hero_logo_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->foreignId('campus_hero_background_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->foreignId('cis_hero_logo_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->foreignId('cis_hero_shield_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->foreignId('cis_hero_background_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_settings');
    }
};
