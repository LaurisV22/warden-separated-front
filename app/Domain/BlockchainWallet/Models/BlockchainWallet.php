<?php

namespace App\Domain\BlockchainWallet\Models;

use App\Domain\BlockchainWallet\Enums\CryptoNetwork;
use Database\Factories\BlockchainWalletFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class BlockchainWallet extends Model
{
    use HasFactory, HasUuids, UsesTenantConnection;

    protected $fillable = [
        'network',
        'wallet_address',
        'currency',
        'balance',
        'turnover',
        'incoming_total',
        'outgoing_total',
        'metadata',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'balance' => 'decimal:18',
            'turnover' => 'decimal:18',
            'incoming_total' => 'decimal:18',
            'outgoing_total' => 'decimal:18',
            'network' => CryptoNetwork::class,
            'metadata' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function accountable(): MorphTo
    {
        return $this->morphTo();
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(BlockchainTransaction::class);
    }

    protected static function newFactory()
    {
        return new BlockchainWalletFactory;
    }
}
