<?php

namespace App\Domain\BankAccount\Models;

use App\Domain\BankAccount\Enums\AccountType;
use App\Domain\BankAccount\Enums\Currency;
use Database\Factories\BankAccountFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class BankAccount extends Model
{
    use HasFactory, HasUuids, UsesTenantConnection;

    protected $fillable = [
        'bank_name',
        'account_number',
        'iban',
        'swift',
        'currency',
        'account_type',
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
            'balance' => 'decimal:4',
            'turnover' => 'decimal:4',
            'incoming_total' => 'decimal:4',
            'outgoing_total' => 'decimal:4',
            'currency' => Currency::class,
            'account_type' => AccountType::class,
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
        return $this->hasMany(BankTransaction::class);
    }

    protected static function newFactory()
    {
        return new BankAccountFactory;
    }
}
