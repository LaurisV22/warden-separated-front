<?php

namespace App\Domain\BankAccount\Enums;

enum AccountType: string
{
    case CHECKING = 'checking';
    case SAVINGS = 'savings';
    case BUSINESS = 'business';
    case INVESTMENT = 'investment';
    case CREDIT = 'credit';
    case MONEY_MARKET = 'money_market';

    public function getName(): string
    {
        return match ($this) {
            self::CHECKING => 'Checking Account',
            self::SAVINGS => 'Savings Account',
            self::BUSINESS => 'Business Account',
            self::INVESTMENT => 'Investment Account',
            self::CREDIT => 'Credit Account',
            self::MONEY_MARKET => 'Money Market Account',
        };
    }

    public function getDescription(): string
    {
        return match ($this) {
            self::CHECKING => 'For everyday transactions and payments',
            self::SAVINGS => 'For saving money with interest earnings',
            self::BUSINESS => 'For business operations and commercial transactions',
            self::INVESTMENT => 'For investment holdings and trading',
            self::CREDIT => 'For credit facilities and loans',
            self::MONEY_MARKET => 'High-yield savings with limited transactions',
        };
    }

    public static function getValues(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }
}
