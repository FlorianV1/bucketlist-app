<?php

namespace Database\Factories;

use App\Models\BucketItem;
use App\Models\Memory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Memory>
 */
class MemoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'bucket_item_id' => BucketItem::factory()->completed(),
            'story' => fake()->paragraph(),
            'completed_on' => fake()->dateTimeBetween('-2 years', 'now'),
            'photos' => [],
        ];
    }
}
