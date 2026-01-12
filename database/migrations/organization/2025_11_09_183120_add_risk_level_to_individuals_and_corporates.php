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
        Schema::table('individuals', function (Blueprint $table) {
            $table->enum('risk_level', array_column(RiskLevel::cases(), 'value'))->nullable()->index()->after('phone');
        });

        Schema::table('corporates', function (Blueprint $table) {
            $table->enum('risk_level', array_column(RiskLevel::cases(), 'value'))->nullable()->index()->after('website');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('individuals', function (Blueprint $table) {
            $table->dropColumn('risk_level');
        });

        Schema::table('corporates', function (Blueprint $table) {
            $table->dropColumn('risk_level');
        });
    }
};
