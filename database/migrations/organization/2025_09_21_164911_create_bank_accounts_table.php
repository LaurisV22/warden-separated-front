<?php

use App\Domain\BankAccount\Enums\AccountType;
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
        Schema::create('bank_accounts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuidMorphs('accountable');
            $table->string('bank_name');
            $table->string('account_number');
            $table->string('iban')->nullable();
            $table->string('swift')->nullable();
            $table->string('currency', 3)->index();
            $table->enum('account_type', array_column(AccountType::cases(), 'value'))->default(AccountType::CHECKING->value);
            $table->decimal('balance', 20, 4)->default(0);
            $table->decimal('turnover', 20, 4)->default(0);
            $table->decimal('incoming_total', 20, 4)->default(0);
            $table->decimal('outgoing_total', 20, 4)->default(0);
            $table->jsonb('metadata')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestampsTz();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_accounts');
    }
};
