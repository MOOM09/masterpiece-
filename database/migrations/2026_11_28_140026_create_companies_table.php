<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->nullable()->constrained();
            $table->json('name');
            $table->enum('type', ['airline', 'tourism', 'transportation'])->index();
            $table->json('description')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 16)->nullable();
            $table->string('website_url', 500)->nullable();
            $table->json('images')->nullable();
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
