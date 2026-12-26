<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hotel_rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->unsignedTinyInteger('max_adults')->default(2);
            $table->unsignedSmallInteger('stock')->default(1);
            $table->decimal('nightly_price', 12, 3);
            $table->char('currency', 3)->default('JOD');
            $table->string('board')->default('ROOM ONLY');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('hotel_room_id')->nullable()->constrained('hotel_rooms')->restrictOnDelete();
            $table->index(['hotel_room_id', 'status', 'starts_at', 'ends_at'], 'hotel_room_booking_dates');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropIndex('hotel_room_booking_dates');
            $table->dropConstrainedForeignId('hotel_room_id');
        });
        Schema::dropIfExists('hotel_rooms');
    }
};
