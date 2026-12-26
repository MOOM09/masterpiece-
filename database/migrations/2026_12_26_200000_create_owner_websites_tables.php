<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('owner_websites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')
                ->unique()
                ->constrained('owners')
                ->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('slug')->unique();
            $table->string('tagline', 180)->nullable();
            $table->text('intro')->nullable();
            $table->string('theme')->default('sand');
            $table->string('logo_path')->nullable();
            $table->string('hero_image_path')->nullable();
            $table->string('maps_url', 2048)->nullable();
            $table->boolean('is_published')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamp('trial_started_at')->nullable();
            $table->timestamp('trial_ends_at')->nullable();
            $table->timestamp('paid_until')->nullable();
            $table->timestamp('ai_generated_at')->nullable();
            $table->timestamps();
        });

        Schema::create('owner_website_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('website_id')
                ->constrained('owner_websites')
                ->cascadeOnDelete();
            $table->string('resource_type', 30);
            $table->unsignedBigInteger('resource_id');
            $table->string('title', 120)->nullable();
            $table->text('description')->nullable();
            $table->json('images')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(
                ['website_id', 'resource_type', 'resource_id'],
                'owner_site_resource_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('owner_website_sections');
        Schema::dropIfExists('owner_websites');
    }
};
