<?php

namespace App\Domain\Shared\Enums;

enum TransactionStatus: string
{
    case PENDING = 'pending';
    case COMPLETED = 'completed';
    case FAILED = 'failed';
    case REVERSED = 'reversed';
    case CANCELLED = 'cancelled';
    case CONFIRMED = 'confirmed';
    case PROCESSING = 'processing';

    public function getName(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::COMPLETED => 'Completed',
            self::FAILED => 'Failed',
            self::REVERSED => 'Reversed',
            self::CANCELLED => 'Cancelled',
            self::CONFIRMED => 'Confirmed',
            self::PROCESSING => 'Processing',
        };
    }

    public function getDescription(): string
    {
        return match ($this) {
            self::PENDING => 'Transaction is awaiting processing',
            self::COMPLETED => 'Transaction has been successfully completed',
            self::FAILED => 'Transaction failed to process',
            self::REVERSED => 'Transaction has been reversed',
            self::CANCELLED => 'Transaction was cancelled',
            self::CONFIRMED => 'Transaction has been confirmed on the blockchain',
            self::PROCESSING => 'Transaction is currently being processed',
        };
    }

    public function isSuccessful(): bool
    {
        return in_array($this, [self::COMPLETED, self::CONFIRMED]);
    }

    public function isFinal(): bool
    {
        return in_array($this, [self::COMPLETED, self::CONFIRMED, self::FAILED, self::REVERSED, self::CANCELLED]);
    }

    public function canBeReversed(): bool
    {
        return in_array($this, [self::COMPLETED, self::CONFIRMED]);
    }

    public function getBankStatuses(): array
    {
        return [self::PENDING, self::COMPLETED, self::FAILED, self::REVERSED, self::CANCELLED, self::PROCESSING];
    }

    public function getBlockchainStatuses(): array
    {
        return [self::PENDING, self::CONFIRMED, self::FAILED];
    }

    public static function getValues(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }
}
