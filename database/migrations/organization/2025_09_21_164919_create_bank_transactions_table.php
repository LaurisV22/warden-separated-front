<?php

use App\Domain\Shared\Enums\TransactionStatus;
use App\Domain\Shared\Enums\TransactionType;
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
        Schema::create('bank_transactions', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('bank_account_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('transaction_id');
            $table->decimal('amount', 20, 4);
            $table->string('currency', 3);
            $table->enum('type', array_column(TransactionType::cases(), 'value'))->index();
            $table->string('reference_number')->nullable();
            $table->string('sender_name')->nullable();
            $table->string('sender_account')->nullable();
            $table->string('sender_bank')->nullable();
            $table->string('recipient_name')->nullable();
            $table->string('recipient_account')->nullable();
            $table->string('recipient_bank')->nullable();
            $table->decimal('fee', 10, 4)->default(0);
            $table->text('description')->nullable();
            $table->timestampTz('transaction_date')->index();
            $table->decimal('balance_after', 20, 4);
            $table->enum('status', array_column(TransactionStatus::cases(), 'value'))->default(TransactionStatus::COMPLETED->value)->index();
            $table->jsonb('metadata')->nullable();
            $table->timestampsTz();

            $table->index(['bank_account_id', 'transaction_date']);
            $table->index(['bank_account_id', 'type', 'transaction_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_transactions');
    }
};
