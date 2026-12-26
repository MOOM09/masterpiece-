<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained();
            $table->string('provider', 100)->default('stripe');
            $table->string('provider_payment_id')->nullable();
            $table->decimal('amount', 12, 3);
            $table->char('currency', 3)->default('JOD');
            $table->decimal('refunded_amount', 12, 3)->default(0);
            $table->enum('status', [
                'pending', 'paid', 'failed', 'refunded', 'partially_refunded',
            ])->default('pending')->index();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            $table->unique(['provider', 'provider_payment_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
