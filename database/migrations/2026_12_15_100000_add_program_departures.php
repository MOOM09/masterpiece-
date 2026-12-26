<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tourism_programs', function (Blueprint $t) {
            $t->json('destinations')->nullable();
            $t->json('inclusions')->nullable();
            $t->string('demo_key')->nullable()->unique();
        });
        Schema::table('program_activities', fn (Blueprint $t) => $t->string('destination', 20)->nullable());
        Schema::create('program_departures', function (Blueprint $t) {
            $t->id();
            $t->foreignId('tourism_program_id')->constrained()->restrictOnDelete();
            $t->dateTime('starts_at');
            $t->dateTime('ends_at');
            $t->unsignedInteger('capacity');
            $t->decimal('price_per_person', 12, 3);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->unique(['tourism_program_id', 'starts_at']);
        });
        Schema::table('bookings', function (Blueprint $t) {
            $t->foreignId('program_departure_id')->nullable()->constrained()->restrictOnDelete();
            $t->index(['program_departure_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $t) {
            $t->dropIndex(['program_departure_id', 'status']);
            $t->dropConstrainedForeignId('program_departure_id');
        });
        Schema::dropIfExists('program_departures');
        Schema::table('program_activities', fn (Blueprint $t) => $t->dropColumn('destination'));
        Schema::table('tourism_programs', function (Blueprint $t) {
            $t->dropUnique(['demo_key']);
            $t->dropColumn(['destinations', 'inclusions', 'demo_key']);
        });
    }
};
