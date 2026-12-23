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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->text('description')->nullable();
            $table->string('image_url', 500)->nullable();
            $table->string('type', 20)->default('actividad');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured_home')->default(false);
            $table->unsignedTinyInteger('home_order')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamp('starts_at')->nullable();
            $table->string('schedule', 120)->nullable();
            $table->string('location', 180)->nullable();
            $table->unsignedSmallInteger('capacity')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->boolean('registration_open')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['is_active', 'is_featured_home', 'home_order']);
            $table->index(['type', 'is_active']);
            $table->index('sort_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
