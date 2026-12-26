<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('target_type', [
                'place', 'hotel', 'restaurant', 'tour_guide', 'tourism_program',
            ]);
            $table->string('target_id', 191);
            $table->string('source', 100)->default('local');
            $table->json('target_snapshot')->nullable();
            $table->timestamps();
            $table->unique(
                ['user_id', 'target_type', 'source', 'target_id'],
                'favorites_target_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorites');
    }
};
