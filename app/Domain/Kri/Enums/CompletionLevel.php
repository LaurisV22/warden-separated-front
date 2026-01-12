<?php

namespace App\Domain\Kri\Enums;

enum CompletionLevel: string
{
    case COMPLETED = 'completed';
    case INCOMPLETE = 'incomplete';
    case NOT_STARTED = 'not_started';

    public function getName(): string
    {
        return match ($this) {
            self::COMPLETED => 'Completed',
            self::INCOMPLETE => 'Incomplete',
            self::NOT_STARTED => 'Not Started',
        };
    }

    public function getDescription(): string
    {
        return match ($this) {
            self::COMPLETED => 'CDD file is fully completed',
            self::INCOMPLETE => 'CDD file is partially completed',
            self::NOT_STARTED => 'CDD file has not been started',
        };
    }

    public static function getValues(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }
}
