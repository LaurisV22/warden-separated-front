<?php

namespace Database\Factories;

use App\Domain\BlockchainWallet\Enums\CryptoNetwork;
use App\Domain\BlockchainWallet\Models\BlockchainTransaction;
use App\Domain\BlockchainWallet\Models\BlockchainWallet;
use App\Domain\Shared\Enums\TransactionStatus;
use App\Domain\Shared\Enums\TransactionType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domain\BlockchainWallet\Models\BlockchainTransaction>
 */
class BlockchainTransactionFactory extends Factory
{
    protected $model = BlockchainTransaction::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = $this->faker->randomElement(TransactionType::cases());
        $network = $this->faker->randomElement(CryptoNetwork::cases());
        $amount = $this->generateAmountForNetwork($network->value);
        $gasFee = $this->generateGasFeeForNetwork($network->value);

        $addresses = $this->generateAddressesForNetwork($network->value);

        return [
            'tx_hash' => '0x'.$this->faker->regexify('[a-f0-9]{64}'),
            'block_number' => (string) $this->faker->numberBetween(1000000, 20000000),
            'amount' => $amount,
            'currency' => $this->getCurrencyForNetwork($network->value),
            'type' => $type,
            'gas_fee' => $gasFee,
            'from_address' => $type === TransactionType::OUTGOING ? $addresses['own'] : $addresses['other'],
            'to_address' => $type === TransactionType::INCOMING ? $addresses['own'] : $addresses['other'],
            'confirmations' => $this->faker->numberBetween(0, 100),
            'status' => $this->faker->randomElement([TransactionStatus::CONFIRMED, TransactionStatus::CONFIRMED, TransactionStatus::CONFIRMED, TransactionStatus::PENDING, TransactionStatus::FAILED]),
            'transaction_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'balance_after' => $this->faker->randomFloat(18, 0, 1000),
            'network' => $network,
            'metadata' => $this->generateMetadataForNetwork($network->value),
        ];
    }

    /**
     * Configure the factory for a specific blockchain wallet.
     */
    public function forBlockchainWallet(BlockchainWallet $wallet): static
    {
        return $this->state(function (array $attributes) use ($wallet) {
            $addresses = $this->generateAddressesForNetwork($wallet->network);

            return [
                'blockchain_wallet_id' => $wallet->id,
                'network' => $wallet->network,
                'currency' => $wallet->currency,
                'from_address' => $attributes['type'] === 'outgoing' ? $wallet->wallet_address : $addresses['other'],
                'to_address' => $attributes['type'] === 'incoming' ? $wallet->wallet_address : $addresses['other'],
            ];
        });
    }

    /**
     * Indicate that the transaction is on Ethereum network.
     */
    public function ethereum(): static
    {
        return $this->state(function (array $attributes) {
            $addresses = $this->generateAddressesForNetwork('ETH');

            return [
                'network' => CryptoNetwork::ETHEREUM,
                'amount' => $this->faker->randomFloat(18, 0.001, 10),
                'gas_fee' => $this->faker->randomFloat(18, 0.001, 0.1),
                'from_address' => $attributes['type'] === TransactionType::OUTGOING ? $addresses['own'] : $addresses['other'],
                'to_address' => $attributes['type'] === TransactionType::INCOMING ? $addresses['own'] : $addresses['other'],
                'metadata' => $this->generateMetadataForNetwork('ETH'),
            ];
        });
    }

    /**
     * Indicate that the transaction is on Bitcoin network.
     */
    public function bitcoin(): static
    {
        return $this->state(function (array $attributes) {
            $addresses = $this->generateAddressesForNetwork('BTC');

            return [
                'network' => CryptoNetwork::BITCOIN,
                'amount' => $this->faker->randomFloat(8, 0.00001, 1),
                'gas_fee' => $this->faker->randomFloat(8, 0.00001, 0.001),
                'from_address' => $attributes['type'] === TransactionType::OUTGOING ? $addresses['own'] : $addresses['other'],
                'to_address' => $attributes['type'] === TransactionType::INCOMING ? $addresses['own'] : $addresses['other'],
                'metadata' => $this->generateMetadataForNetwork('BTC'),
            ];
        });
    }

    /**
     * Indicate that the transaction is incoming.
     */
    public function incoming(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => TransactionType::INCOMING,
        ]);
    }

    /**
     * Indicate that the transaction is outgoing.
     */
    public function outgoing(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => TransactionType::OUTGOING,
        ]);
    }

    /**
     * Indicate that the transaction is pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TransactionStatus::PENDING,
            'confirmations' => $this->faker->numberBetween(0, 2),
        ]);
    }

    /**
     * Indicate that the transaction is confirmed.
     */
    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TransactionStatus::CONFIRMED,
            'confirmations' => $this->faker->numberBetween(6, 100),
        ]);
    }

    /**
     * Indicate that the transaction is failed.
     */
    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TransactionStatus::FAILED,
            'confirmations' => 0,
        ]);
    }

    /**
     * Generate amount based on network.
     */
    private function generateAmountForNetwork(string $network): string
    {
        switch ($network) {
            case 'BTC':
                return $this->faker->randomFloat(8, 0.00001, 1);
            case 'ETH':
            case 'BSC':
            case 'POLYGON':
            case 'AVAX':
                return $this->faker->randomFloat(18, 0.001, 10);
            default:
                return $this->faker->randomFloat(18, 0.001, 100);
        }
    }

    /**
     * Generate gas fee based on network.
     */
    private function generateGasFeeForNetwork(string $network): string
    {
        switch ($network) {
            case 'BTC':
                return $this->faker->randomFloat(8, 0.00001, 0.001);
            case 'ETH':
                return $this->faker->randomFloat(18, 0.001, 0.1);
            case 'BSC':
                return $this->faker->randomFloat(18, 0.0001, 0.01);
            case 'POLYGON':
                return $this->faker->randomFloat(18, 0.00001, 0.001);
            case 'AVAX':
                return $this->faker->randomFloat(18, 0.0001, 0.01);
            default:
                return $this->faker->randomFloat(18, 0.0001, 0.01);
        }
    }

    /**
     * Get currency for network.
     */
    private function getCurrencyForNetwork(string $network): ?string
    {
        if ($network === 'BTC') {
            return null;
        }

        return $this->faker->optional(0.3)->randomElement(['USDT', 'USDC', 'DAI', 'WETH', 'LINK']);
    }

    /**
     * Generate addresses based on network.
     */
    private function generateAddressesForNetwork(string $network): array
    {
        if ($network === 'BTC') {
            return [
                'own' => $this->generateBitcoinAddress(),
                'other' => $this->generateBitcoinAddress(),
            ];
        }

        return [
            'own' => $this->generateEthereumAddress(),
            'other' => $this->generateEthereumAddress(),
        ];
    }

    /**
     * Generate metadata based on network.
     */
    private function generateMetadataForNetwork(string $network): array
    {
        $baseMetadata = [
            'nonce' => $this->faker->numberBetween(0, 10000),
            'input_data' => '0x'.$this->faker->optional()->regexify('[a-f0-9]{128}'),
        ];

        switch ($network) {
            case 'BTC':
                return [
                    'size' => $this->faker->numberBetween(200, 500),
                    'weight' => $this->faker->numberBetween(800, 2000),
                    'fee_rate' => $this->faker->numberBetween(1, 100).' sat/vB',
                ];
            case 'ETH':
            case 'BSC':
            case 'POLYGON':
            case 'AVAX':
                return array_merge($baseMetadata, [
                    'gas_limit' => $this->faker->numberBetween(21000, 200000),
                    'gas_price' => $this->faker->numberBetween(1, 200).' gwei',
                    'max_fee_per_gas' => $this->faker->optional()->numberBetween(10, 300).' gwei',
                    'max_priority_fee_per_gas' => $this->faker->optional()->numberBetween(1, 10).' gwei',
                ]);
            default:
                return $baseMetadata;
        }
    }

    /**
     * Generate Ethereum-style address.
     */
    private function generateEthereumAddress(): string
    {
        return '0x'.$this->faker->regexify('[a-fA-F0-9]{40}');
    }

    /**
     * Generate Bitcoin address.
     */
    private function generateBitcoinAddress(): string
    {
        $format = $this->faker->randomElement(['p2pkh', 'p2sh', 'bech32']);

        switch ($format) {
            case 'p2pkh':
                return '1'.$this->faker->regexify('[A-HJ-NP-Za-km-z1-9]{33}');
            case 'p2sh':
                return '3'.$this->faker->regexify('[A-HJ-NP-Za-km-z1-9]{33}');
            case 'bech32':
                return 'bc1'.$this->faker->regexify('[a-z0-9]{39}');
            default:
                return '1'.$this->faker->regexify('[A-HJ-NP-Za-km-z1-9]{33}');
        }
    }
}
