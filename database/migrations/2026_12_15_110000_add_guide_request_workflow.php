<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tour_guides', function (Blueprint $t) {
            $t->decimal('hourly_price', 12, 3)->nullable();
            $t->decimal('daily_price', 12, 3)->nullable();
            $t->unsignedSmallInteger('max_guests')->default(1);
            $t->json('governorate_ids')->nullable();
            $t->json('specialties')->nullable();
            $t->string('license_path')->nullable();
            $t->timestamp('license_reviewed_at')->nullable();
            $t->string('demo_key')->nullable()->unique();
        });
        Schema::table('bookings', function (Blueprint $t) {
            $t->string('guide_request_status', 30)->nullable();
            $t->timestamp('guide_payment_deadline')->nullable();
            $t->timestamp('guide_checkout_started_at')->nullable();
            $t->index(['tour_guide_id', 'guide_request_status', 'status'], 'guide_request_inventory');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $t) {
            $t->dropIndex('guide_request_inventory');
            $t->dropColumn(['guide_request_status', 'guide_payment_deadline', 'guide_checkout_started_at']);
        });
        Schema::table('tour_guides', function (Blueprint $t) {
            $t->dropUnique(['demo_key']);
            $t->dropColumn(['hourly_price', 'daily_price', 'max_guests', 'governorate_ids', 'specialties', 'license_path', 'license_reviewed_at', 'demo_key']);
        });
    }
};
