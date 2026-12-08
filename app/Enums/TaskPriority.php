<?php

namespace App\Enums;

enum TaskPriority: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';

    public function label(): string
    {
        return match ($this) {
            self::Low => 'Низкий',
            self::Medium => 'Средний',
            self::High => 'Высокий',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Low => 'badge-outline',
            self::Medium => 'badge-warning',
            self::High => 'badge-error',
        };
    }
}
