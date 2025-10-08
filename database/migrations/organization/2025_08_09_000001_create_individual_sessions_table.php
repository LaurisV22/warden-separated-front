<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('individual_sessions', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('individual_id')
                ->references('id')
                ->on('individuals')
                ->cascadeOnDelete();

            $table->ipAddress();
            $table->text('location')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestampTz('date')->index();
            $table->timestampsTz();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('individual_sessions');
    }
};
