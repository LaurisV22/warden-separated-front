<?php

namespace App\Domain\BlockchainWallet\Actions;

use App\Domain\BlockchainWallet\Models\BlockchainWallet;
use Illuminate\Database\Eloquent\Model;

class CreateBlockchainWallet
{
    public function execute(Model $accountable, array $walletData): BlockchainWallet
    {
        return $accountable->blockchainWallets()->create(array_merge($walletData, [
            'balance' => $walletData['balance'] ?? '0',
            'turnover' => '0',
            'incoming_total' => '0',
            'outgoing_total' => '0',
            'is_active' => $walletData['is_active'] ?? true,
        ]));
    }
}
