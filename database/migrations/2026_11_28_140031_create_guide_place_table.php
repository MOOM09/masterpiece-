<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guide_place', function (Blueprint $table) {
            $table->foreignId('guide_id')->constrained('tour_guides')->cascadeOnDelete();
            $table->foreignId('place_id')->constrained()->cascadeOnDelete();
            $table->primary(['guide_id', 'place_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guide_place');
    }
};
