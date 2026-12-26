<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('saved_trips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('budget', 12, 3)->nullable();
            $table->char('currency', 3)->default('JOD');
            $table->json('itinerary');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saved_trips');
    }
};
