<?php

namespace Database\Factories;

use App\Enums\Category;
use App\Models\DiscoverItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DiscoverItem>
 */
class DiscoverItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => rtrim(fake()->sentence(4), '.'),
            'description' => fake()->sentence(10),
            'category' => fake()->randomElement(Category::cases()),
            'is_featured' => false,
            'sort' => fake()->numberBetween(0, 50),
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }
}
