<?php

namespace App\Http\Controllers\Individual;

use App\Domain\BankAccount\Models\BankAccount;
use App\Domain\BankAccount\Models\BankTransaction;
use App\Domain\Individual\Models\Individual;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\QueryBuilder\QueryBuilder;

class BankAccountController extends Controller
{
    public function show(Request $request, Individual $individual, BankAccount $bankAccount): Response
    {
        $transactions = QueryBuilder::for($bankAccount->transactions())
            ->defaultSort('-transaction_date', '-id')
            ->allowedSorts('transaction_date', 'amount', 'type', 'status')
            ->select(['id', 'transaction_id', 'amount', 'currency', 'type', 'transaction_date', 'balance_after']);

        return Inertia::render('Individuals/Accounts/BankAccount/Show', [
            'individual' => $individual,
            'account' => [
                'id' => $bankAccount->id,
                'bank_name' => $bankAccount->bank_name,
                'account_number' => $bankAccount->account_number,
                'iban' => $bankAccount->iban,
                'currency' => $bankAccount->currency->value,
                'account_type' => $bankAccount->account_type->value,
                'balance' => $bankAccount->balance,
                'incoming_total' => $bankAccount->incoming_total,
                'outgoing_total' => $bankAccount->outgoing_total,
                'turnover' => $bankAccount->turnover,
            ],
            'transactions' => $transactions->get(),
        ]);
    }

    public function transaction(Request $request, Individual $individual, BankAccount $bankAccount, BankTransaction $transaction): Response
    {
        return Inertia::render('Individuals/Accounts/BankAccount/Transaction', [
            'individual' => $individual,
            'account' => [
                'id' => $bankAccount->id,
                'bank_name' => $bankAccount->bank_name,
                'account_number' => $bankAccount->account_number,
                'currency' => $bankAccount->currency->value,
            ],
            'transaction' => [
                'id' => $transaction->id,
                'transaction_id' => $transaction->transaction_id,
                'amount' => $transaction->amount,
                'currency' => $transaction->currency->value,
                'type' => $transaction->type->value,
                'reference_number' => $transaction->reference_number,
                'sender_name' => $transaction->sender_name,
                'sender_account' => $transaction->sender_account,
                'sender_bank' => $transaction->sender_bank,
                'recipient_name' => $transaction->recipient_name,
                'recipient_account' => $transaction->recipient_account,
                'recipient_bank' => $transaction->recipient_bank,
                'fee' => $transaction->fee,
                'description' => $transaction->description,
                'transaction_date' => $transaction->transaction_date,
                'balance_after' => $transaction->balance_after,
                'status' => $transaction->status->value,
                'metadata' => $transaction->metadata,
            ],
        ]);
    }
}
