<?php

use App\Domain\Shared\Enums\Gender;
use App\Domain\Shared\Enums\MaritalStatus;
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
        Schema::create('individual_questionnaires', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('individual_id')
                ->references('id')
                ->on('individuals')
                ->cascadeOnDelete();

            $table->enum('gender', array_column(Gender::cases(), 'value'))->nullable()->index();
            $table->date('date_of_birth')->nullable()->index();
            $table->enum('marital_status', array_column(MaritalStatus::cases(), 'value'))->nullable()->index();

            $table->string('nationality', 2)->nullable()->index();
            $table->string('country', 2)->nullable()->index();
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('address_line_1')->nullable();
            $table->string('address_line_2')->nullable();
            $table->string('postcode')->nullable();

            $table->jsonb('answers')->nullable();
            $table->timestampTz('submitted_at')->nullable()->index();
            $table->timestampsTz();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('individual_questionnaires');
    }
};
