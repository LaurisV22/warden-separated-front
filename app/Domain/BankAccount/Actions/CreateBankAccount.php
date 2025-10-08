<?php

namespace App\Domain\BankAccount\Actions;

use App\Domain\BankAccount\Models\BankAccount;
use Illuminate\Database\Eloquent\Model;

class CreateBankAccount
{
    public function execute(Model $accountable, array $accountData): BankAccount
    {
        return $accountable->bankAccounts()->create(array_merge($accountData, [
            'balance' => $accountData['balance'] ?? 0,
            'turnover' => 0,
            'incoming_total' => 0,
            'outgoing_total' => 0,
            'is_active' => $accountData['is_active'] ?? true,
        ]));
    }
}
