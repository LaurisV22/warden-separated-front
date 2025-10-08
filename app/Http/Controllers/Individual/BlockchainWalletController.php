<?php

namespace App\Http\Controllers\Individual;

use App\Domain\BlockchainWallet\Models\BlockchainTransaction;
use App\Domain\BlockchainWallet\Models\BlockchainWallet;
use App\Domain\Individual\Models\Individual;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\QueryBuilder;

class BlockchainWalletController extends Controller
{
    public function show(Request $request, Individual $individual, BlockchainWallet $blockchainWallet): Response
    {
        $transactions = QueryBuilder::for($blockchainWallet->transactions())
            ->defaultSort('-transaction_date', '-id')
            ->allowedSorts('transaction_date', 'amount', 'type', 'confirmations')
            ->select(['id', 'tx_hash', 'amount', 'currency', 'type', 'gas_fee', 'confirmations', 'transaction_date', 'balance_after']);

        return Inertia::render('Individuals/Accounts/BlockchainWallet/Show', [
            'individual' => $individual,
            'wallet' => [
                'id' => $blockchainWallet->id,
                'network' => $blockchainWallet->network->value,
                'wallet_address' => $blockchainWallet->wallet_address,
                'currency' => $blockchainWallet->currency,
                'balance' => $blockchainWallet->balance,
                'incoming_total' => $blockchainWallet->incoming_total,
                'outgoing_total' => $blockchainWallet->outgoing_total,
                'turnover' => $blockchainWallet->turnover,
            ],
            'transactions' => $transactions->get(),
        ]);
    }

    public function transaction(Request $request, Individual $individual, BlockchainWallet $blockchainWallet, BlockchainTransaction $transaction): Response
    {
        return Inertia::render('Individuals/Accounts/BlockchainWallet/Transaction', [
            'individual' => $individual,
            'wallet' => [
                'id' => $blockchainWallet->id,
                'network' => $blockchainWallet->network->value,
                'wallet_address' => $blockchainWallet->wallet_address,
                'currency' => $blockchainWallet->currency,
            ],
            'transaction' => [
                'id' => $transaction->id,
                'tx_hash' => $transaction->tx_hash,
                'block_number' => $transaction->block_number,
                'amount' => $transaction->amount,
                'currency' => $transaction->currency,
                'type' => $transaction->type->value,
                'gas_fee' => $transaction->gas_fee,
                'from_address' => $transaction->from_address,
                'to_address' => $transaction->to_address,
                'confirmations' => $transaction->confirmations,
                'status' => $transaction->status->value,
                'transaction_date' => $transaction->transaction_date,
                'balance_after' => $transaction->balance_after,
                'network' => $transaction->network->value,
                'metadata' => $transaction->metadata,
            ],
        ]);
    }
}
