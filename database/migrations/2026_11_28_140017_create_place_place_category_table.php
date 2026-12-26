<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('place_place_category', function (Blueprint $table) {
            $table->foreignId('place_id')->constrained()->cascadeOnDelete();
            $table->foreignId('place_category_id')->constrained()->cascadeOnDelete();
            $table->primary(['place_id', 'place_category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('place_place_category');
    }
};
