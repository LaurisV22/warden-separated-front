<?php

namespace App\Domain\BankAccount\Models;

use App\Domain\BankAccount\Enums\Currency;
use App\Domain\Shared\Enums\TransactionStatus;
use App\Domain\Shared\Enums\TransactionType;
use Database\Factories\BankTransactionFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class BankTransaction extends Model
{
    use HasFactory, HasUuids, UsesTenantConnection;

    protected $fillable = [
        'bank_account_id',
        'transaction_id',
        'amount',
        'currency',
        'type',
        'reference_number',
        'sender_name',
        'sender_account',
        'sender_bank',
        'recipient_name',
        'recipient_account',
        'recipient_bank',
        'fee',
        'description',
        'transaction_date',
        'balance_after',
        'status',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:4',
            'fee' => 'decimal:4',
            'balance_after' => 'decimal:4',
            'currency' => Currency::class,
            'type' => TransactionType::class,
            'status' => TransactionStatus::class,
            'transaction_date' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function bankAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class);
    }

    protected static function newFactory()
    {
        return new BankTransactionFactory;
    }
}
