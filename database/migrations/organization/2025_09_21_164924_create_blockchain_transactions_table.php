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
        Schema::create('blockchain_transactions', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('blockchain_wallet_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('tx_hash');
            $table->string('block_number')->nullable();
            $table->decimal('amount', 30, 18);
            $table->string('currency')->nullable();
            $table->enum('type', array_column(TransactionType::cases(), 'value'))->index();
            $table->decimal('gas_fee', 30, 18)->default(0);
            $table->string('from_address')->index();
            $table->string('to_address')->index();
            $table->integer('confirmations')->default(0);
            $table->enum('status', array_column(TransactionStatus::cases(), 'value'))->default(TransactionStatus::PENDING->value)->index();
            $table->timestampTz('transaction_date')->index();
            $table->decimal('balance_after', 30, 18);
            $table->string('network');
            $table->jsonb('metadata')->nullable();
            $table->timestampsTz();

            $table->index(['blockchain_wallet_id', 'transaction_date'], 'blockchain_tx_wallet_date_idx');
            $table->index(['blockchain_wallet_id', 'type', 'transaction_date'], 'blockchain_tx_wallet_type_date_idx');
            $table->index(['network', 'tx_hash'], 'blockchain_tx_network_hash_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blockchain_transactions');
    }
};
