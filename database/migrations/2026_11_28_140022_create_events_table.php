<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('governorate_id')->constrained();
            $table->json('name');
            $table->string('slug')->unique();
            $table->json('description')->nullable();
            $table->date('start_date')->index();
            $table->date('end_date')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->json('location')->nullable();
            $table->string('google_maps_url', 500)->nullable();
            $table->string('event_url', 500)->nullable();
            $table->boolean('is_free')->default(true);
            $table->decimal('ticket_price', 12, 3)->nullable();
            $table->boolean('is_trending')->default(false);
            $table->json('images')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
