<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('local_flights', function (Blueprint $t) {
            $t->id();
            $t->foreignId('company_id')->constrained()->restrictOnDelete();
            $t->string('flight_number', 20);
            $t->char('origin', 3);
            $t->char('destination', 3);
            $t->dateTime('starts_at');
            $t->dateTime('ends_at');
            $t->unsignedInteger('capacity');
            $t->decimal('price_per_person', 12, 3);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->unique(['company_id', 'flight_number', 'starts_at']);
            $t->index(['origin', 'destination', 'starts_at']);
        });
        Schema::table('bookings', function (Blueprint $t) {
            $t->foreignId('local_flight_id')->nullable()->constrained()->restrictOnDelete();
            $t->foreignId('partner_owner_id')->nullable()->constrained('owners')->restrictOnDelete();
            $t->unsignedSmallInteger('commission_bps')->default(0);
            $t->string('partner_event_state', 100)->nullable();
            $t->timestamp('local_checkout_started_at')->nullable();
            $t->index(['partner_owner_id', 'status']);
        });
        Schema::table('reviews', function (Blueprint $t) {
            $t->text('owner_reply')->nullable();
            $t->timestamp('owner_replied_at')->nullable();
        });
        Schema::table('users', fn (Blueprint $t) => $t->string('booking_notification_channel', 12)->default('none'));
        Schema::create('visit_notifications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('event_key', 191);
            $t->string('message', 500);
            $t->string('channel', 12)->default('none');
            $t->string('delivery_status', 24)->default('not_requested');
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
            $t->unique(['user_id', 'event_key']);
        });
        // Preserve historical ownership and old zero commission. New partner bookings have 5%.
        DB::table('bookings')->where('booking_source', 'local')->orderBy('id')->chunkById(200, function ($rows) {
            foreach ($rows as $b) {
                $owner = null;
                if ($b->booking_type === 'hotel' && $b->hotel_id) {
                    $owner = DB::table('hotels')->where('id', $b->hotel_id)->value('owner_id');
                } elseif ($b->booking_type === 'restaurant' && $b->restaurant_id) {
                    $owner = DB::table('restaurants')->where('id', $b->restaurant_id)->value('owner_id');
                } elseif ($b->booking_type === 'tour_guide' && $b->tour_guide_id) {
                    $owner = DB::table('tour_guides')->where('id', $b->tour_guide_id)->value('owner_id');
                } elseif ($b->booking_type === 'tourism_program' && $b->tourism_program_id) {
                    $owner = DB::table('tourism_programs')->join('companies', 'companies.id', '=', 'tourism_programs.company_id')->where('tourism_programs.id', $b->tourism_program_id)->value('companies.owner_id');
                }
                if ($owner) {
                    DB::table('bookings')->where('id', $b->id)->update(['partner_owner_id' => $owner, 'partner_event_state' => $b->status.'|'.($b->guide_request_status ?? '')]);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visit_notifications');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('booking_notification_channel'));
        Schema::table('reviews', fn (Blueprint $t) => $t->dropColumn(['owner_reply', 'owner_replied_at']));
        Schema::table('bookings', function (Blueprint $t) {
            $t->dropIndex(['partner_owner_id', 'status']);
            $t->dropConstrainedForeignId('partner_owner_id');
            $t->dropConstrainedForeignId('local_flight_id');
            $t->dropColumn(['commission_bps', 'partner_event_state', 'local_checkout_started_at']);
        });
        Schema::dropIfExists('local_flights');
    }
};
