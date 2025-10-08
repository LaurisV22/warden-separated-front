<?php

use App\Domain\Shared\Enums\RiskLevel;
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
        Schema::create('individual_histories', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('individual_id')
                ->references('id')
                ->on('individuals')
                ->cascadeOnDelete();

            $table->text('description')->nullable();
            $table->enum('risk_level_from', array_column(RiskLevel::cases(), 'value'))->nullable();
            $table->enum('risk_level_to', array_column(RiskLevel::cases(), 'value'))->nullable();
            $table->nullableMorphs('causer');
            $table->timestampTz('date')->index();
            $table->timestampsTz();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('individual_histories');
    }
};
