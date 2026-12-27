<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('restaurants', function (Blueprint $table) {
            $table->decimal('reservation_price', 10, 3)->nullable();
            $table->unsignedSmallInteger('reservation_capacity')->nullable();
            $table->json('reservation_slots')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('restaurants', function (Blueprint $table) {
            $table->dropColumn(['reservation_price', 'reservation_capacity', 'reservation_slots']);
        });
    }
};
