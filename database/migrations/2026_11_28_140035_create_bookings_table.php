<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->enum('booking_type', [
                'hotel', 'restaurant', 'flight', 'tour_guide', 'tourism_program',
            ]);
            $table->enum('booking_source', ['local', 'external'])->default('local');
            $table->foreignId('hotel_id')->nullable()->constrained();
            $table->foreignId('restaurant_id')->nullable()->constrained();
            $table->foreignId('tour_guide_id')->nullable()->constrained();
            $table->foreignId('tourism_program_id')->nullable()->constrained();
            $table->string('external_provider', 100)->nullable();
            $table->string('external_item_id', 191)->nullable();
            $table->string('external_booking_reference')->nullable();
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->unsignedInteger('party_size')->default(1);
            $table->decimal('total_amount', 12, 3);
            $table->char('currency', 3)->default('JOD');
            $table->enum('status', [
                'pending', 'confirmed', 'completed', 'cancelled', 'failed',
            ])->default('pending')->index();
            $table->json('booking_details')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
            $table->index(['booking_type', 'starts_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
