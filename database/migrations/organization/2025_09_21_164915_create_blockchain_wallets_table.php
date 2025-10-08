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
        Schema::create('blockchain_wallets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuidMorphs('accountable');
            $table->string('network');
            $table->string('wallet_address');
            $table->string('currency')->nullable();
            $table->decimal('balance', 30, 18)->default(0);
            $table->decimal('turnover', 30, 18)->default(0);
            $table->decimal('incoming_total', 30, 18)->default(0);
            $table->decimal('outgoing_total', 30, 18)->default(0);
            $table->jsonb('metadata')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestampsTz();

            $table->index(['network', 'wallet_address']);
            $table->unique(['network', 'wallet_address']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blockchain_wallets');
    }
};
