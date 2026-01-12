<?php

namespace App\Domain\Kri\Enums;

enum CddMetricType: string
{
    case COMPLETION = 'completion';
    case CLASSIFICATION = 'classification';
    case EXPIRATION = 'expiration';

    public function getName(): string
    {
        return match ($this) {
            self::COMPLETION => 'Completion',
            self::CLASSIFICATION => 'Classification',
            self::EXPIRATION => 'Expiration',
        };
    }

    public function getDescription(): string
    {
        return match ($this) {
            self::COMPLETION => 'CDD completion metrics',
            self::CLASSIFICATION => 'Customer classification metrics',
            self::EXPIRATION => 'CDD file expiration metrics',
        };
    }

    public static function getValues(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }
}
