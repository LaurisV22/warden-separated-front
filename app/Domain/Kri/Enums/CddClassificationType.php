<?php

namespace App\Domain\Kri\Enums;

enum CddClassificationType: string
{
    case PRIVATE = 'private';
    case COMPANY = 'company';

    public function getName(): string
    {
        return match ($this) {
            self::PRIVATE => 'Private Individual',
            self::COMPANY => 'Company',
        };
    }

    public function getDescription(): string
    {
        return match ($this) {
            self::PRIVATE => 'Individual customer classification',
            self::COMPANY => 'Corporate/company customer classification',
        };
    }

    public static function getValues(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }
}
