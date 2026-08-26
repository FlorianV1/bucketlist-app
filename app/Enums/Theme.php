<?php

namespace App\Enums;

enum Theme: string
{
    case Golden = 'golden';
    case Meadow = 'meadow';
    case Lavender = 'lavender';
    case Ember = 'ember';
    case Dynamic = 'dynamic';

    public function label(): string
    {
        return match ($this) {
            self::Golden => 'Golden Hour',
            self::Meadow => 'Meadow',
            self::Lavender => 'Lavender Dusk',
            self::Ember => 'Midnight Ember',
            self::Dynamic => 'Dynamic',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Golden => 'Warm champagne & amber — optimistic and sunny.',
            self::Meadow => 'Sage & moss botanicals — calm and grounded.',
            self::Lavender => 'Lavender & dusty rose — soft and reflective.',
            self::Ember => 'Cozy warm dark — deep brown with ember glow.',
            self::Dynamic => 'Shifts with context: golden home, sage planning, lavender memories.',
        };
    }

    /**
     * @return list<array{value: string, label: string, description: string}>
     */
    public static function options(): array
    {
        return array_map(fn (self $theme): array => [
            'value' => $theme->value,
            'label' => $theme->label(),
            'description' => $theme->description(),
        ], self::cases());
    }
}
