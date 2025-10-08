<?php

namespace App\Domain\BlockchainWallet\Actions;

use App\Domain\BlockchainWallet\Models\BlockchainTransaction;
use App\Domain\BlockchainWallet\Models\BlockchainWallet;
use App\Domain\Shared\Enums\TransactionType;
use Illuminate\Support\Facades\DB;

class RecordBlockchainTransaction
{
    public function execute(BlockchainWallet $wallet, array $transactionData): BlockchainTransaction
    {
        return DB::transaction(function () use ($wallet, $transactionData) {
            $currentBalance = $wallet->balance;

            $balanceAfter = $this->calculateBalanceAfter(
                $currentBalance,
                $transactionData['amount'],
                $transactionData['type'],
                $transactionData['gas_fee'] ?? 0
            );

            $transaction = $wallet->transactions()->create(array_merge($transactionData, [
                'balance_after' => $balanceAfter,
                'network' => $wallet->network,
                'currency' => $wallet->currency,
            ]));

            $this->updateWalletBalances($wallet, $transaction);

            return $transaction;
        });
    }

    protected function calculateBalanceAfter(string $currentBalance, string $amount, TransactionType $type, string $gasFee = '0'): string
    {
        if ($type === TransactionType::INCOMING) {
            return bcadd($currentBalance, $amount, 18);
        }

        $totalDeduction = bcadd($amount, $gasFee, 18);

        return bcsub($currentBalance, $totalDeduction, 18);
    }

    protected function updateWalletBalances(BlockchainWallet $wallet, BlockchainTransaction $transaction): void
    {
        $amount = $transaction->amount;
        $gasFee = $transaction->gas_fee;

        if ($transaction->type === TransactionType::INCOMING) {
            $wallet->balance = bcadd($wallet->balance, $amount, 18);
            $wallet->incoming_total = bcadd($wallet->incoming_total, $amount, 18);
        } else {
            $wallet->balance = bcsub($wallet->balance, $amount, 18);
            $wallet->outgoing_total = bcadd($wallet->outgoing_total, $amount, 18);

            if (bccomp($gasFee, '0', 18) > 0) {
                $wallet->balance = bcsub($wallet->balance, $gasFee, 18);
                $wallet->outgoing_total = bcadd($wallet->outgoing_total, $gasFee, 18);
            }
        }

        $wallet->turnover = bcadd($wallet->turnover, $amount, 18);
        $wallet->save();
    }
}
