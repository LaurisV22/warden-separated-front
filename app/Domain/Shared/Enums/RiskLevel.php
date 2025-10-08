<?php

namespace App\Domain\Shared\Enums;

enum RiskLevel: string
{
    case low = 'low';
    case medium = 'medium';
    case high = 'high';
    case critical = 'critical';

    public function label(): string
    {
        return match ($this) {
            self::low => __('Low'),
            self::medium => __('Medium'),
            self::high => __('High'),
            self::critical => __('Critical'),
        };
    }
}
