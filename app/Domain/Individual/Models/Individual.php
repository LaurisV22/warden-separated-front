<?php

namespace App\Domain\Individual\Models;

use App\Domain\BankAccount\Models\BankAccount;
use App\Domain\BlockchainWallet\Models\BlockchainWallet;
use App\Domain\Shared\Enums\RiskLevel;
use Database\Factories\IndividualFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class Individual extends Model
{
    use HasFactory, HasUuids, UsesTenantConnection;

    protected function casts(): array
    {
        return [
            'risk_level' => RiskLevel::class,
        ];
    }

    public function questionnaire(): HasOne
    {
        return $this->hasOne(Questionnaire::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(History::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(Session::class);
    }

    public function bankAccounts(): MorphMany
    {
        return $this->morphMany(BankAccount::class, 'accountable');
    }

    public function blockchainWallets(): MorphMany
    {
        return $this->morphMany(BlockchainWallet::class, 'accountable');
    }

    protected static function newFactory()
    {
        return new IndividualFactory;
    }
}
