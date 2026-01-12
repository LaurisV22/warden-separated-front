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
        Schema::table('individual_questionnaires', function (Blueprint $table) {
            $table->date('expiration_date')->nullable()->index()->after('submitted_at');
        });

        Schema::table('corporate_questionnaires', function (Blueprint $table) {
            $table->date('expiration_date')->nullable()->index()->after('submitted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('individual_questionnaires', function (Blueprint $table) {
            $table->dropColumn('expiration_date');
        });

        Schema::table('corporate_questionnaires', function (Blueprint $table) {
            $table->dropColumn('expiration_date');
        });
    }
};
