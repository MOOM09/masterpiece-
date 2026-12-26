<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restaurants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->nullable()->constrained();
            $table->foreignId('governorate_id')->constrained();
            $table->string('external_id', 191)->nullable();
            $table->string('external_provider', 100)->nullable();
            $table->json('name');
            $table->json('description')->nullable();
            $table->json('cuisine_type')->nullable();
            $table->json('address')->nullable();
            $table->string('phone', 16)->nullable();
            $table->string('email')->nullable();
            $table->string('website_url', 500)->nullable();
            $table->string('google_maps_url', 500)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->decimal('average_meal_price', 12, 3)->nullable();
            $table->json('images')->nullable();
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['external_provider', 'external_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurants');
    }
};
