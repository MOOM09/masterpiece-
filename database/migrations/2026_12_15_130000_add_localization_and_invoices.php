<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLES = ['governorates', 'places', 'place_categories', 'event_categories', 'events', 'foods', 'traditions', 'companies', 'hotels', 'restaurants', 'tour_guides', 'tourism_programs', 'program_activities', 'reviews'];

    public function up(): void
    {
        foreach (self::TABLES as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->json('translation_meta')->nullable();
                $t->boolean('translation_pending')->default(false)->index();
            });
        }
        Schema::create('translation_memory', function (Blueprint $t) {
            $t->char('source_hash', 64)->primary();
            $t->json('translations');
            $t->string('source_language', 35)->nullable();
            $t->timestamps();
        });
        Schema::table('visit_notifications', fn (Blueprint $t) => $t->foreignId('invoice_booking_id')->nullable()->constrained('bookings')->nullOnDelete());
    }

    public function down(): void
    {
        Schema::table('visit_notifications', fn (Blueprint $t) => $t->dropConstrainedForeignId('invoice_booking_id'));
        Schema::dropIfExists('translation_memory');
        foreach (self::TABLES as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->dropIndex(['translation_pending']);
                $t->dropColumn(['translation_meta', 'translation_pending']);
            });
        }
    }
};
