<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('governorates', function (Blueprint $table) {
            $table->text('carousel_image')->nullable();
            $table->json('carousel_region')->nullable();
            $table->json('carousel_summary')->nullable();
            $table->json('carousel_landmark')->nullable();
            $table->json('carousel_landmark_description')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('governorates', function (Blueprint $table) {
            $table->dropColumn(['carousel_image', 'carousel_region', 'carousel_summary', 'carousel_landmark', 'carousel_landmark_description']);
        });
    }
};
