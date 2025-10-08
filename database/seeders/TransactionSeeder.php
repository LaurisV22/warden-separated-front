<?php

namespace Database\Seeders;

use App\Domain\BankAccount\Actions\RecordBankTransaction;
use App\Domain\BankAccount\Models\BankAccount;
use App\Domain\BlockchainWallet\Actions\RecordBlockchainTransaction;
use App\Domain\BlockchainWallet\Models\BlockchainWallet;
use App\Domain\Shared\Enums\TransactionStatus;
use App\Domain\Shared\Enums\TransactionType;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $transactionCount = 100;

        $this->seedBankTransactions($transactionCount);
        $this->seedBlockchainTransactions($transactionCount);
    }

    /**
     * Seed bank transactions using actions.
     */
    private function seedBankTransactions(int $perAccount): void
    {
        $recordTransactionAction = app(RecordBankTransaction::class);

        BankAccount::query()->chunk(100, function ($bankAccounts) use ($recordTransactionAction, $perAccount) {
            foreach ($bankAccounts as $account) {
                for ($i = 0; $i < $perAccount; $i++) {
                    $type = rand(0, 10) > 5 ? TransactionType::INCOMING : TransactionType::OUTGOING;
                    $amount = rand(100, 10000) / 100;

                    if ($type === TransactionType::OUTGOING && $account->balance < $amount) {
                        $type = TransactionType::INCOMING;
                    }

                    $transactionData = [
                        'transaction_id' => strtoupper(fake()->unique()->regexify('[A-Z0-9]{16}')),
                        'amount' => $amount,
                        'type' => $type,
                        'transaction_date' => Carbon::now()->subDays(rand(1, 365))->subHours(rand(0, 23)),
                        'status' => TransactionStatus::COMPLETED,
                        'description' => fake()->optional()->sentence(),
                        'reference_number' => fake()->optional()->regexify('[A-Z0-9]{12}'),
                    ];

                    $recordTransactionAction->execute($account, $transactionData);
                }
            }
        });
    }

    /**
     * Seed blockchain transactions using actions.
     */
    private function seedBlockchainTransactions(int $perAccount): void
    {
        $recordTransactionAction = app(RecordBlockchainTransaction::class);

        BlockchainWallet::query()->chunk(100, function ($wallets) use ($recordTransactionAction, $perAccount) {
            foreach ($wallets as $wallet) {
                for ($i = 0; $i < $perAccount; $i++) {
                    $type = rand(0, 10) > 5 ? TransactionType::INCOMING : TransactionType::OUTGOING;

                    $amount = $this->getRandomAmountForNetwork($wallet->network->value);
                    $gasFee = $this->getRandomGasFeeForNetwork($wallet->network->value);

                    if ($type === TransactionType::OUTGOING && bccomp($wallet->balance, bcadd($amount, $gasFee, 18), 18) < 0) {
                        $type = TransactionType::INCOMING;
                    }

                    $transactionData = [
                        'tx_hash' => '0x'.fake()->regexify('[a-f0-9]{64}'),
                        'block_number' => (string) fake()->numberBetween(1000000, 20000000),
                        'amount' => $amount,
                        'type' => $type,
                        'gas_fee' => $type === TransactionType::OUTGOING ? $gasFee : '0',
                        'from_address' => $type === TransactionType::OUTGOING ? $wallet->wallet_address : $this->generateRandomAddress($wallet->network),
                        'to_address' => $type === TransactionType::INCOMING ? $wallet->wallet_address : $this->generateRandomAddress($wallet->network),
                        'confirmations' => rand(6, 1000),
                        'status' => TransactionStatus::CONFIRMED,
                        'transaction_date' => Carbon::now()->subDays(rand(1, 365))->subHours(rand(0, 23)),
                        'metadata' => [],
                    ];

                    $recordTransactionAction->execute($wallet, $transactionData);
                }
            }
        });
    }

    /**
     * Get random amount based on network.
     */
    private function getRandomAmountForNetwork(string $network): string
    {
        switch ($network) {
            case 'BTC':
                return number_format(rand(1, 10000) / 100000, 8, '.', ''); // 0.00001 to 0.1 BTC
            case 'ETH':
                return number_format(rand(1, 1000) / 1000, 18, '.', ''); // 0.001 to 1 ETH
            case 'BSC':
            case 'POLYGON':
            case 'AVAX':
                return number_format(rand(1, 10000) / 100, 18, '.', ''); // 0.01 to 100
            default:
                return number_format(rand(1, 1000) / 100, 18, '.', '');
        }
    }

    /**
     * Get random gas fee based on network.
     */
    private function getRandomGasFeeForNetwork(string $network): string
    {
        switch ($network) {
            case 'BTC':
                return number_format(rand(1, 100) / 100000, 8, '.', ''); // 0.00001 to 0.001 BTC
            case 'ETH':
                return number_format(rand(1, 100) / 1000, 18, '.', ''); // 0.001 to 0.1 ETH
            case 'BSC':
                return number_format(rand(1, 10) / 1000, 18, '.', ''); // 0.001 to 0.01 BNB
            case 'POLYGON':
                return number_format(rand(1, 10) / 10000, 18, '.', ''); // 0.0001 to 0.001 MATIC
            case 'AVAX':
                return number_format(rand(1, 10) / 1000, 18, '.', ''); // 0.001 to 0.01 AVAX
            default:
                return number_format(rand(1, 10) / 1000, 18, '.', '');
        }
    }

    /**
     * Generate a random address for the network.
     */
    private function generateRandomAddress($network): string
    {
        if ($network->value === 'BTC') {
            return '1'.fake()->regexify('[A-HJ-NP-Za-km-z1-9]{33}');
        }

        return '0x'.fake()->regexify('[a-fA-F0-9]{40}');
    }
}
