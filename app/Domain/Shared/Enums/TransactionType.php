<?php

namespace App\Domain\Shared\Enums;

enum TransactionType: string
{
    case INCOMING = 'incoming';
    case OUTGOING = 'outgoing';

    public function getName(): string
    {
        return match ($this) {
            self::INCOMING => 'Incoming',
            self::OUTGOING => 'Outgoing',
        };
    }

    public function getDescription(): string
    {
        return match ($this) {
            self::INCOMING => 'Money received into the account',
            self::OUTGOING => 'Money sent from the account',
        };
    }

    public function getSign(): string
    {
        return match ($this) {
            self::INCOMING => '+',
            self::OUTGOING => '-',
        };
    }

    public static function getValues(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }
}
