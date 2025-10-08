<?php

namespace App\Domain\Shared\Enums;

enum Gender: string
{
    case male = 'male';
    case female = 'female';

    public function label(): string
    {
        return match ($this) {
            self::male => __('Male'),
            self::female => __('Female'),
        };
    }
}
