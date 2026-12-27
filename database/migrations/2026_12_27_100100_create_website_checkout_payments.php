<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_checkout_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('website_id')->constrained('owner_websites')->restrictOnDelete();
            $table->uuid('checkout_key')->unique();
            $table->unsignedTinyInteger('months');
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3);
            $table->string('session_id')->nullable()->unique();
            $table->string('payment_intent')->nullable()->unique();
            $table->string('status')->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_checkout_payments');
    }
};
