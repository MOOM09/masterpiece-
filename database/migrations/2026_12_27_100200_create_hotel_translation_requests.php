<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hotel_translation_requests', function (Blueprint $table) {
            $table->string('source_hash', 64)->primary();
            $table->text('source');
            $table->unsignedInteger('attempts')->default(0);
            $table->timestamp('retry_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotel_translation_requests');
    }
};
