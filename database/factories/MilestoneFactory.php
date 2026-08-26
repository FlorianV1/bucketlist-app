<?php

namespace Database\Factories;

use App\Models\BucketItem;
use App\Models\Milestone;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Milestone>
 */
class MilestoneFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'bucket_item_id' => BucketItem::factory(),
            'title' => Str::ucfirst(rtrim(fake()->sentence(3), '.')),
            'is_done' => fake()->boolean(40),
            'sort' => fake()->numberBetween(0, 10),
        ];
    }

    public function done(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_done' => true,
        ]);
    }
}
