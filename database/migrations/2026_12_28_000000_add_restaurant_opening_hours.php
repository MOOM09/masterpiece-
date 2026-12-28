<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('restaurants', function (Blueprint $table) {
            $table->time('reservation_opens_at')->nullable();
            $table->time('reservation_closes_at')->nullable();
        });
    }
    public function down(): void {
        Schema::table('restaurants', fn (Blueprint $table) => $table->dropColumn(['reservation_opens_at', 'reservation_closes_at']));
    }
};
