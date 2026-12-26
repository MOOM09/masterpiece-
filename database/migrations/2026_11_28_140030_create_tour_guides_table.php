<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tour_guides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('email')->nullable();
            $table->string('phone', 16)->nullable();
            $table->json('bio')->nullable();
            $table->json('qualification')->nullable();
            $table->string('license_number')->nullable();
            $table->unsignedInteger('years_of_experience')->default(0);
            $table->json('languages');
            $table->decimal('price', 12, 3);
            $table->enum('price_unit', ['hour', 'day'])->default('day');
            $table->json('images')->nullable();
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_guides');
    }
};
