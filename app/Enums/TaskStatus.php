<?php

namespace App\Enums;

enum TaskStatus: string
{
    case Todo = 'todo';
    case InProgress = 'in_progress';
    case Done = 'done';

    public function label(): string
    {
        return match ($this) {
            self::Todo => 'К выполнению',
            self::InProgress => 'В работе',
            self::Done => 'Готово',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Todo => 'badge-ghost',
            self::InProgress => 'badge-info',
            self::Done => 'badge-success',
        };
    }
}
