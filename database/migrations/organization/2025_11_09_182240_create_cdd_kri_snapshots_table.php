<?php

use App\Domain\Kri\Enums\CddMetricName;
use App\Domain\Kri\Enums\CddMetricType;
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
        Schema::create('cdd_kri_snapshots', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->date('snapshot_date')->index();
            $table->string('entity_type')->index();
            $table->uuid('entity_id')->nullable()->index();
            $table->enum('risk_level', array_column(RiskLevel::cases(), 'value'))->nullable()->index();
            $table->enum('metric_type', array_column(CddMetricType::cases(), 'value'))->index();
            $table->enum('metric_name', array_column(CddMetricName::cases(), 'value'))->index();
            $table->decimal('metric_value', 20, 4)->nullable()->index();
            $table->jsonb('metric_data')->nullable();
            $table->timestampTz('calculated_at')->index();
            $table->timestampsTz();

            $table->index(['snapshot_date', 'metric_type']);
            $table->index(['snapshot_date', 'entity_type', 'metric_type']);
            $table->index(['entity_type', 'entity_id', 'snapshot_date']);
            $table->unique(['snapshot_date', 'entity_type', 'entity_id', 'metric_type', 'metric_name', 'risk_level'], 'cdd_kri_snapshots_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cdd_kri_snapshots');
    }
};
