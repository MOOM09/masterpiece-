<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ai_conversations', function (Blueprint $table) {
            $table->string('scope', 64)->change();
        });
    }

    public function down(): void
    {
        // Keep expanded scope to preserve facility conversation histories.
    }
};
