<?php

namespace App\Domain\Shared\Enums;

enum RiskLevel: string
{
    case low = 'low';
    case medium = 'medium';
    case high = 'high';
    case very_high = 'very_high';
    case critical = 'critical';
    case prohibited = 'prohibited';

    public function label(): string
    {
        return match ($this) {
            self::low => __('Low'),
            self::medium => __('Medium'),
            self::high => __('High'),
            self::very_high => __('Very High'),
            self::critical => __('Critical'),
            self::prohibited => __('Prohibited'),
        };
    }
}
