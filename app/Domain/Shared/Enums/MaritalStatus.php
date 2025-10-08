<?php

namespace App\Domain\Shared\Enums;

enum MaritalStatus: string
{
    case single = 'single';
    case married = 'married';
    case separated = 'separated';
    case divorced = 'divorced';
    case widowed = 'widowed';

    public function label(): string
    {
        return match ($this) {
            self::single => __('Single'),
            self::married => __('Married'),
            self::separated => __('Separated'),
            self::divorced => __('Divorced'),
            self::widowed => __('Widowed'),
        };
    }
}
