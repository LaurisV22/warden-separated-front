<?php

namespace Database\Seeders;

use App\Domain\BankAccount\Actions\CreateBankAccount;
use App\Domain\BankAccount\Enums\AccountType;
use App\Domain\BankAccount\Enums\Currency;
use App\Domain\BlockchainWallet\Actions\CreateBlockchainWallet;
use App\Domain\BlockchainWallet\Enums\CryptoNetwork;
use App\Domain\Corporate\Models\Corporate;
use App\Domain\Individual\Models\Individual;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $createBankAccountAction = app(CreateBankAccount::class);
        $createBlockchainWalletAction = app(CreateBlockchainWallet::class);

        Individual::query()->chunk(100, function ($individuals) use ($createBankAccountAction, $createBlockchainWalletAction) {
            foreach ($individuals as $individual) {
                $bankAccountConfigs = [
                    ['account_type' => AccountType::CHECKING, 'currency' => Currency::USD, 'balance' => rand(1000, 50000)],
                    ['account_type' => AccountType::SAVINGS, 'currency' => Currency::EUR, 'balance' => rand(5000, 100000)],
                    ['account_type' => AccountType::INVESTMENT, 'currency' => Currency::GBP, 'balance' => rand(10000, 200000)],
                ];

                for ($i = 0; $i < rand(2, 3); $i++) {
                    $config = $bankAccountConfigs[$i];
                    $createBankAccountAction->execute($individual, [
                        'bank_name' => fake()->randomElement(['Bank of America', 'JPMorgan Chase', 'Wells Fargo', 'Citibank']),
                        'account_number' => fake()->numerify('############'),
                        'iban' => $this->generateIban(),
                        'swift' => $this->generateSwift(),
                        'currency' => $config['currency']->value,
                        'account_type' => $config['account_type']->value,
                        'balance' => $config['balance'],
                        'metadata' => [
                            'branch_code' => fake()->numerify('###'),
                            'opened_date' => fake()->dateTimeBetween('-2 years', '-1 month')->format('Y-m-d'),
                        ],
                        'is_active' => true,
                    ]);
                }

                $walletConfigs = [
                    ['network' => CryptoNetwork::ETHEREUM, 'balance' => rand(1, 10)],
                    ['network' => CryptoNetwork::BITCOIN, 'balance' => rand(0.01, 1)],
                ];

                for ($i = 0; $i < rand(1, 2); $i++) {
                    $config = $walletConfigs[$i];
                    $createBlockchainWalletAction->execute($individual, [
                        'network' => $config['network']->value,
                        'wallet_address' => $this->generateWalletAddress($config['network']),
                        'currency' => null,
                        'balance' => $config['balance'],
                        'metadata' => [
                            'created_via' => fake()->randomElement(['metamask', 'ledger', 'generated']),
                        ],
                        'is_active' => true,
                    ]);
                }
            }
        });

        Corporate::query()->chunk(100, function ($corporates) use ($createBankAccountAction, $createBlockchainWalletAction) {
            foreach ($corporates as $corporate) {
                $bankAccountConfigs = [
                    ['account_type' => AccountType::BUSINESS, 'currency' => Currency::USD, 'balance' => rand(100000, 1000000)],
                    ['account_type' => AccountType::BUSINESS, 'currency' => Currency::EUR, 'balance' => rand(100000, 1000000)],
                    ['account_type' => AccountType::BUSINESS, 'currency' => Currency::CHF, 'balance' => rand(100000, 1000000)],
                    ['account_type' => AccountType::INVESTMENT, 'currency' => Currency::USD, 'balance' => rand(500000, 5000000)],
                    ['account_type' => AccountType::BUSINESS, 'currency' => Currency::JPY, 'balance' => rand(10000000, 100000000)],
                ];

                for ($i = 0; $i < rand(3, 5); $i++) {
                    $config = $bankAccountConfigs[$i];
                    $createBankAccountAction->execute($corporate, [
                        'bank_name' => fake()->randomElement(['HSBC', 'Barclays', 'Deutsche Bank', 'BNP Paribas']),
                        'account_number' => fake()->numerify('############'),
                        'iban' => $this->generateIban(),
                        'swift' => $this->generateSwift(),
                        'currency' => $config['currency']->value,
                        'account_type' => $config['account_type']->value,
                        'balance' => $config['balance'],
                        'metadata' => [
                            'branch_code' => fake()->numerify('###'),
                            'business_type' => fake()->randomElement(['corporate', 'trading', 'treasury']),
                        ],
                        'is_active' => true,
                    ]);
                }

                $walletConfigs = [
                    ['network' => CryptoNetwork::ETHEREUM, 'currency' => 'USDT', 'balance' => rand(10000, 100000)],
                    ['network' => CryptoNetwork::BINANCE_SMART_CHAIN, 'currency' => 'USDC', 'balance' => rand(10000, 100000)],
                    ['network' => CryptoNetwork::POLYGON, 'currency' => null, 'balance' => rand(100, 10000)],
                    ['network' => CryptoNetwork::BITCOIN, 'currency' => null, 'balance' => rand(1, 50)],
                ];

                for ($i = 0; $i < rand(2, 4); $i++) {
                    $config = $walletConfigs[$i];
                    $createBlockchainWalletAction->execute($corporate, [
                        'network' => $config['network']->value,
                        'wallet_address' => $this->generateWalletAddress($config['network']),
                        'currency' => $config['currency'],
                        'balance' => $config['balance'],
                        'metadata' => [
                            'purpose' => fake()->randomElement(['treasury', 'operations', 'trading']),
                        ],
                        'is_active' => true,
                    ]);
                }
            }
        });
    }

    private function generateIban(): string
    {
        $countryCode = fake()->randomElement(['GB', 'DE', 'FR', 'ES', 'IT', 'NL', 'CH']);
        $checkDigits = fake()->numerify('##');
        $bankCode = fake()->numerify('####');
        $accountNumber = fake()->numerify('##############');

        return $countryCode.$checkDigits.$bankCode.$accountNumber;
    }

    private function generateSwift(): string
    {
        $bankCode = strtoupper(fake()->lexify('????'));
        $countryCode = fake()->randomElement(['US', 'GB', 'DE', 'FR', 'ES', 'IT', 'NL', 'CH']);
        $locationCode = strtoupper(fake()->lexify('??'));
        $branchCode = fake()->optional(0.5, '')->numerify('###');

        return $bankCode.$countryCode.$locationCode.$branchCode;
    }

    private function generateWalletAddress(CryptoNetwork $network): string
    {
        if ($network === CryptoNetwork::BITCOIN) {
            $format = fake()->randomElement(['p2pkh', 'p2sh', 'bech32']);

            return match ($format) {
                'p2pkh' => '1'.fake()->regexify('[A-HJ-NP-Za-km-z1-9]{33}'),
                'p2sh' => '3'.fake()->regexify('[A-HJ-NP-Za-km-z1-9]{33}'),
                'bech32' => 'bc1'.fake()->regexify('[a-z0-9]{39}'),
                default => '1'.fake()->regexify('[A-HJ-NP-Za-km-z1-9]{33}'),
            };
        }

        return '0x'.fake()->regexify('[a-fA-F0-9]{40}');
    }
}
