<?php

namespace App\Domain\BlockchainWallet\Models;

use App\Domain\BlockchainWallet\Enums\CryptoNetwork;
use App\Domain\Shared\Enums\TransactionStatus;
use App\Domain\Shared\Enums\TransactionType;
use Database\Factories\BlockchainTransactionFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class BlockchainTransaction extends Model
{
    use HasFactory, HasUuids, UsesTenantConnection;

    protected $fillable = [
        'blockchain_wallet_id',
        'tx_hash',
        'block_number',
        'amount',
        'currency',
        'type',
        'gas_fee',
        'from_address',
        'to_address',
        'confirmations',
        'status',
        'transaction_date',
        'balance_after',
        'network',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:18',
            'gas_fee' => 'decimal:18',
            'balance_after' => 'decimal:18',
            'type' => TransactionType::class,
            'status' => TransactionStatus::class,
            'network' => CryptoNetwork::class,
            'confirmations' => 'integer',
            'transaction_date' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function blockchainWallet(): BelongsTo
    {
        return $this->belongsTo(BlockchainWallet::class);
    }

    protected static function newFactory()
    {
        return new BlockchainTransactionFactory;
    }
}
