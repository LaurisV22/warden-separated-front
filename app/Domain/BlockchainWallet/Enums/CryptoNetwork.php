<?php

namespace App\Domain\BlockchainWallet\Enums;

enum CryptoNetwork: string
{
    case ETHEREUM = 'ETH';
    case BITCOIN = 'BTC';
    case BINANCE_SMART_CHAIN = 'BSC';
    case POLYGON = 'POLYGON';
    case AVALANCHE = 'AVAX';
    case ARBITRUM = 'ARBITRUM';
    case OPTIMISM = 'OPTIMISM';
    case SOLANA = 'SOL';
    case CARDANO = 'ADA';
    case POLKADOT = 'DOT';

    public function getName(): string
    {
        return match ($this) {
            self::ETHEREUM => 'Ethereum',
            self::BITCOIN => 'Bitcoin',
            self::BINANCE_SMART_CHAIN => 'Binance Smart Chain',
            self::POLYGON => 'Polygon',
            self::AVALANCHE => 'Avalanche',
            self::ARBITRUM => 'Arbitrum',
            self::OPTIMISM => 'Optimism',
            self::SOLANA => 'Solana',
            self::CARDANO => 'Cardano',
            self::POLKADOT => 'Polkadot',
        };
    }

    public function getNativeCurrency(): string
    {
        return match ($this) {
            self::ETHEREUM => 'ETH',
            self::BITCOIN => 'BTC',
            self::BINANCE_SMART_CHAIN => 'BNB',
            self::POLYGON => 'MATIC',
            self::AVALANCHE => 'AVAX',
            self::ARBITRUM => 'ETH',
            self::OPTIMISM => 'ETH',
            self::SOLANA => 'SOL',
            self::CARDANO => 'ADA',
            self::POLKADOT => 'DOT',
        };
    }

    public function getDecimalPlaces(): int
    {
        return match ($this) {
            self::BITCOIN => 8,
            default => 18,
        };
    }

    public function isEthereumBased(): bool
    {
        return in_array($this, [
            self::ETHEREUM,
            self::BINANCE_SMART_CHAIN,
            self::POLYGON,
            self::AVALANCHE,
            self::ARBITRUM,
            self::OPTIMISM,
        ]);
    }

    public function getAddressPattern(): string
    {
        return match ($this) {
            self::BITCOIN => '/^[13][a-km-zA-HJ-NP-Z1-9]{25,34}$|^3[a-km-zA-HJ-NP-Z1-9]{25,34}$|^bc1[a-z0-9]{39,59}$/',
            default => '/^0x[a-fA-F0-9]{40}$/',
        };
    }

    public static function getValues(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }
}
