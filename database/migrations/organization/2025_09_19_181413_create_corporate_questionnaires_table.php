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
        Schema::create('corporate_questionnaires', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('corporate_id')
                ->references('id')
                ->on('corporates')
                ->cascadeOnDelete();

            $table->string('legal_entity_code')->nullable();
            $table->string('brand_name')->nullable();
            $table->string('legal_form')->nullable();
            $table->date('date_of_incorporation')->nullable()->index();
            $table->string('vat_code')->nullable();
            $table->string('number_of_employees')->nullable();

            $table->string('legal_country', 2)->nullable();
            $table->string('legal_state')->nullable();
            $table->string('legal_city')->nullable();
            $table->string('legal_address_line_1')->nullable();
            $table->string('legal_address_line_2')->nullable();
            $table->string('legal_postcode')->nullable();

            $table->string('factual_country', 2)->nullable();
            $table->string('factual_state')->nullable();
            $table->string('factual_city')->nullable();
            $table->string('factual_address_line_1')->nullable();
            $table->string('factual_address_line_2')->nullable();
            $table->string('factual_postcode')->nullable();

            $table->string('website')->nullable();
            $table->string('main_contact_phone')->nullable();
            $table->string('main_contact_email')->nullable();

            $table->text('reason_for_account_opening')->nullable();
            $table->text('detailed_business_description')->nullable();
            $table->jsonb('business_activities')->nullable();
            $table->boolean('license_for_activity')->nullable();
            $table->string('license_proof_url')->nullable();
            $table->string('main_source_of_funds')->nullable();
            $table->text('incoming_outgoing_transactions')->nullable();
            $table->jsonb('payment_types')->nullable();
            $table->string('avg_monthly_incoming_transactions')->nullable();
            $table->string('avg_monthly_outgoing_transactions')->nullable();
            $table->string('avg_expected_transaction_value')->nullable();
            $table->decimal('last_year_turnover', 15, 2)->nullable();
            $table->decimal('expected_turnover', 15, 2)->nullable();
            $table->jsonb('origin_of_deposited_crypto_assets')->nullable();
            $table->jsonb('main_reasons_for_crypto_withdrawals')->nullable();

            $table->jsonb('representatives')->nullable();
            $table->jsonb('major_shareholders_tree')->nullable();
            $table->jsonb('major_shareholders_details')->nullable();
            $table->jsonb('ubo_tree')->nullable();
            $table->jsonb('ubo_details')->nullable();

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
        Schema::dropIfExists('corporate_questionnaires');
    }
};
