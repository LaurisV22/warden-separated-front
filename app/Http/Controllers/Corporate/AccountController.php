<?php

namespace App\Http\Controllers\Corporate;

use App\Domain\Corporate\Models\Corporate;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AccountController extends Controller
{
    public function index(Request $request, Corporate $corporate): Response
    {
        $bankAccounts = $corporate->bankAccounts()
            ->where('is_active', true)
            ->get()
            ->map(function ($account) {
                return [
                    'id' => $account->id,
                    'type' => 'bank',
                    'name' => $account->currency->getName(),
                    'identifier' => $account->account_number,
                    'currency' => $account->currency->value,
                    'balance' => $account->balance,
                    'incoming_total' => $account->incoming_total,
                    'outgoing_total' => $account->outgoing_total,
                    'turnover' => $account->turnover,
                    'account_type' => $account->account_type->value,
                    'updated_at' => $account->updated_at,
                ];
            });

        $blockchainWallets = $corporate->blockchainWallets()
            ->where('is_active', true)
            ->get()
            ->map(function ($wallet) {
                return [
                    'id' => $wallet->id,
                    'type' => 'crypto',
                    'name' => $wallet->network->getName(),
                    'identifier' => $wallet->wallet_address,
                    'currency' => $wallet->network->value,
                    'balance' => $wallet->balance,
                    'incoming_total' => $wallet->incoming_total,
                    'outgoing_total' => $wallet->outgoing_total,
                    'turnover' => $wallet->turnover,
                    'network' => $wallet->network->value,
                    'updated_at' => $wallet->updated_at,
                ];
            });

        $accounts = $bankAccounts->concat($blockchainWallets)->sortBy('name')->values();

        return Inertia::render('Corporates/Accounts/Index', [
            'corporate' => $corporate,
            'accounts' => $accounts,
        ]);
    }
}
