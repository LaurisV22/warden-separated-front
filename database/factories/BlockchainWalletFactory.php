<?php

namespace Database\Factories;

use App\Domain\BlockchainWallet\Enums\CryptoNetwork;
use App\Domain\BlockchainWallet\Models\BlockchainWallet;
use App\Domain\Corporate\Models\Corporate;
use App\Domain\Individual\Models\Individual;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domain\BlockchainWallet\Models\BlockchainWallet>
 */
class BlockchainWalletFactory extends Factory
{
    protected $model = BlockchainWallet::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $network = $this->faker->randomElement(CryptoNetwork::cases());

        $walletData = $this->generateWalletForNetwork($network);

        return [
            'network' => $network,
            'wallet_address' => $walletData['address'],
            'currency' => $walletData['currency'],
            'balance' => $this->faker->randomFloat(18, 0, 100),
            'turnover' => 0,
            'incoming_total' => 0,
            'outgoing_total' => 0,
            'metadata' => [
                'label' => $this->faker->optional()->words(2, true),
                'created_via' => $this->faker->randomElement(['metamask', 'ledger', 'trezor', 'exchange', 'generated']),
                'last_activity' => $this->faker->optional()->dateTimeBetween('-30 days', 'now')->format('Y-m-d H:i:s'),
            ],
            'is_active' => true,
        ];
    }

    /**
     * Configure the factory to attach to an Individual.
     */
    public function forIndividual(Individual $individual): static
    {
        return $this->state(fn (array $attributes) => [
            'accountable_type' => Individual::class,
            'accountable_id' => $individual->id,
        ]);
    }

    /**
     * Configure the factory to attach to a Corporate.
     */
    public function forCorporate(Corporate $corporate): static
    {
        return $this->state(fn (array $attributes) => [
            'accountable_type' => Corporate::class,
            'accountable_id' => $corporate->id,
        ]);
    }

    /**
     * Indicate that the wallet is on Ethereum network.
     */
    public function ethereum(): static
    {
        return $this->state(fn (array $attributes) => [
            'network' => CryptoNetwork::ETHEREUM,
            'wallet_address' => $this->generateEthereumAddress(),
            'currency' => null,
        ]);
    }

    /**
     * Indicate that the wallet is on Bitcoin network.
     */
    public function bitcoin(): static
    {
        return $this->state(fn (array $attributes) => [
            'network' => CryptoNetwork::BITCOIN,
            'wallet_address' => $this->generateBitcoinAddress(),
            'currency' => null,
        ]);
    }

    /**
     * Indicate that the wallet is on BSC network.
     */
    public function bsc(): static
    {
        return $this->state(fn (array $attributes) => [
            'network' => CryptoNetwork::BINANCE_SMART_CHAIN,
            'wallet_address' => $this->generateEthereumAddress(),
            'currency' => null,
        ]);
    }

    /**
     * Indicate that the wallet is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Indicate that the wallet has a specific balance.
     */
    public function withBalance(string $balance): static
    {
        return $this->state(fn (array $attributes) => [
            'balance' => $balance,
        ]);
    }

    /**
     * Indicate that the wallet holds a specific token.
     */
    public function withToken(string $token): static
    {
        return $this->state(fn (array $attributes) => [
            'currency' => $token,
        ]);
    }

    /**
     * Generate wallet data based on network.
     */
    private function generateWalletForNetwork(CryptoNetwork $network): array
    {
        if ($network === CryptoNetwork::BITCOIN) {
            return [
                'address' => $this->generateBitcoinAddress(),
                'currency' => null,
            ];
        }

        if ($network->isEthereumBased()) {
            return [
                'address' => $this->generateEthereumAddress(),
                'currency' => $this->faker->optional(0.3)->randomElement(['USDT', 'USDC', 'DAI', 'WETH', 'LINK']),
            ];
        }

        return [
            'address' => $this->generateEthereumAddress(),
            'currency' => null,
        ];
    }

    /**
     * Generate a realistic Ethereum-style address.
     */
    private function generateEthereumAddress(): string
    {
        return '0x'.$this->faker->regexify('[a-fA-F0-9]{40}');
    }

    /**
     * Generate a realistic Bitcoin address (P2PKH format).
     */
    private function generateBitcoinAddress(): string
    {
        // Bitcoin addresses can be P2PKH (starting with 1), P2SH (starting with 3), or Bech32 (starting with bc1)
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
