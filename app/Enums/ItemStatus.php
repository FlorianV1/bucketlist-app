<?php

namespace App\Enums;

enum ItemStatus: string
{
    case Dreaming = 'dreaming';
    case Planned = 'planned';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Dreaming => 'Dreaming',
            self::Planned => 'Planned',
            self::Completed => 'Completed',
        };
    }
}
