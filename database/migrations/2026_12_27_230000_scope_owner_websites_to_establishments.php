<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('owner_websites', function (Blueprint $table) {
            $table->string('establishment_key', 80)->nullable();
            $table->index('owner_id', 'owner_websites_owner_lookup');
            $table->unique(['owner_id', 'establishment_key'], 'owner_websites_establishment_unique');
        });
        Schema::table('owner_websites', function (Blueprint $table) {
            $table->dropUnique(['owner_id']);
        });
    }

    public function down(): void
    {
        if (DB::table('owner_websites')->select('owner_id')->groupBy('owner_id')->havingRaw('COUNT(*) > 1')->exists()) {
            throw new \RuntimeException('Cannot roll back while owners have multiple websites.');
        }
        Schema::table('owner_websites', function (Blueprint $table) {
            $table->unique('owner_id');
            $table->dropUnique('owner_websites_establishment_unique');
            $table->dropIndex('owner_websites_owner_lookup');
            $table->dropColumn('establishment_key');
        });
    }
};
