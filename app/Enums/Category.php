<?php

namespace App\Enums;

enum Category: string
{
    case Travel = 'travel';
    case Adventure = 'adventure';
    case Skills = 'skills';
    case Career = 'career';
    case Relationships = 'relationships';
    case Health = 'health';
    case Creativity = 'creativity';
    case Finance = 'finance';

    public function label(): string
    {
        return match ($this) {
            self::Travel => 'Travel',
            self::Adventure => 'Adventure',
            self::Skills => 'Skills',
            self::Career => 'Career',
            self::Relationships => 'Relationships',
            self::Health => 'Health',
            self::Creativity => 'Creativity',
            self::Finance => 'Finance',
        };
    }

    public function emoji(): string
    {
        return match ($this) {
            self::Travel => '🌍',
            self::Adventure => '🪂',
            self::Skills => '🎯',
            self::Career => '💼',
            self::Relationships => '💛',
            self::Health => '🌿',
            self::Creativity => '🎨',
            self::Finance => '🪙',
        };
    }

    /**
     * Warm gradient pair used as the fallback cover for items without a photo.
     *
     * @return array{from: string, to: string}
     */
    public function gradient(): array
    {
        return match ($this) {
            self::Travel => ['from' => '#E8A87C', 'to' => '#C97B63'],
            self::Adventure => ['from' => '#F4A261', 'to' => '#E76F51'],
            self::Skills => ['from' => '#B5A886', 'to' => '#8A9B7E'],
            self::Career => ['from' => '#D4B483', 'to' => '#B08968'],
            self::Relationships => ['from' => '#E5989B', 'to' => '#B5838D'],
            self::Health => ['from' => '#A3B18A', 'to' => '#6B8F71'],
            self::Creativity => ['from' => '#C3A6D9', 'to' => '#9A8AB8'],
            self::Finance => ['from' => '#E9C46A', 'to' => '#CA9F3D'],
        };
    }

    /**
     * Shape shared with the frontend for pickers and badges.
     *
     * @return array{value: string, label: string, emoji: string, gradient: array{from: string, to: string}}
     */
    public function toArray(): array
    {
        return [
            'value' => $this->value,
            'label' => $this->label(),
            'emoji' => $this->emoji(),
            'gradient' => $this->gradient(),
        ];
    }

    /**
     * @return list<array{value: string, label: string, emoji: string, gradient: array{from: string, to: string}}>
     */
    public static function options(): array
    {
        return array_map(fn (self $category): array => $category->toArray(), self::cases());
    }
}
