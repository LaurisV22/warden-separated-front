<?php

namespace App\Domain\BankAccount\Actions;

use App\Domain\BankAccount\Models\BankAccount;
use App\Domain\BankAccount\Models\BankTransaction;
use App\Domain\Shared\Enums\TransactionType;
use Illuminate\Support\Facades\DB;

class RecordBankTransaction
{
    public function execute(BankAccount $account, array $transactionData): BankTransaction
    {
        return DB::transaction(function () use ($account, $transactionData) {
            $currentBalance = $account->balance;

            $balanceAfter = $this->calculateBalanceAfter(
                $currentBalance,
                $transactionData['amount'],
                $transactionData['type']
            );

            $transaction = $account->transactions()->create(array_merge($transactionData, [
                'balance_after' => $balanceAfter,
                'currency' => $account->currency,
            ]));

            $this->updateAccountBalances($account, $transaction);

            return $transaction;
        });
    }

    protected function calculateBalanceAfter(float $currentBalance, float $amount, TransactionType $type): float
    {
        return $type === TransactionType::INCOMING
            ? $currentBalance + $amount
            : $currentBalance - $amount;
    }

    protected function updateAccountBalances(BankAccount $account, BankTransaction $transaction): void
    {
        $amount = $transaction->amount;

        if ($transaction->type === TransactionType::INCOMING) {
            $account->increment('balance', $amount);
            $account->increment('incoming_total', $amount);
        } else {
            $account->decrement('balance', $amount);
            $account->increment('outgoing_total', $amount);
        }

        $account->increment('turnover', $amount);
    }
}
