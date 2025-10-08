<?php

namespace App\Domain\BankAccount\Enums;

enum Currency: string
{
    case USD = 'USD';
    case EUR = 'EUR';
    case GBP = 'GBP';
    case CHF = 'CHF';
    case JPY = 'JPY';
    case CAD = 'CAD';
    case AUD = 'AUD';
    case SEK = 'SEK';
    case NOK = 'NOK';
    case DKK = 'DKK';
    case PLN = 'PLN';
    case CZK = 'CZK';
    case HUF = 'HUF';
    case SGD = 'SGD';
    case HKD = 'HKD';
    case NZD = 'NZD';

    public function getSymbol(): string
    {
        return match ($this) {
            self::USD => '$',
            self::EUR => '€',
            self::GBP => '£',
            self::CHF => 'CHF',
            self::JPY => '¥',
            self::CAD => 'C$',
            self::AUD => 'A$',
            self::SEK => 'kr',
            self::NOK => 'kr',
            self::DKK => 'kr',
            self::PLN => 'zł',
            self::CZK => 'Kč',
            self::HUF => 'Ft',
            self::SGD => 'S$',
            self::HKD => 'HK$',
            self::NZD => 'NZ$',
        };
    }

    public function getName(): string
    {
        return match ($this) {
            self::USD => 'US Dollar',
            self::EUR => 'Euro',
            self::GBP => 'British Pound',
            self::CHF => 'Swiss Franc',
            self::JPY => 'Japanese Yen',
            self::CAD => 'Canadian Dollar',
            self::AUD => 'Australian Dollar',
            self::SEK => 'Swedish Krona',
            self::NOK => 'Norwegian Krone',
            self::DKK => 'Danish Krone',
            self::PLN => 'Polish Złoty',
            self::CZK => 'Czech Koruna',
            self::HUF => 'Hungarian Forint',
            self::SGD => 'Singapore Dollar',
            self::HKD => 'Hong Kong Dollar',
            self::NZD => 'New Zealand Dollar',
        };
    }

    public function getDecimalPlaces(): int
    {
        return match ($this) {
            self::JPY, self::HUF => 0,
            default => 2,
        };
    }

    public static function getValues(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }
}
