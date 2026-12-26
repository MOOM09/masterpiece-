<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tourism_program_id')->constrained()->cascadeOnDelete();
            $table->foreignId('place_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('day_number');
            $table->unsignedInteger('activity_order');
            $table->json('name');
            $table->json('description')->nullable();
            $table->timestamps();
            $table->unique(
                ['tourism_program_id', 'day_number', 'activity_order'],
                'program_activities_day_order_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_activities');
    }
};
