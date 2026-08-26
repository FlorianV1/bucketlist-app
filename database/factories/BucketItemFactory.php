<?php

namespace Database\Factories;

use App\Enums\Category;
use App\Enums\ItemStatus;
use App\Enums\Visibility;
use App\Models\BucketItem;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BucketItem>
 */
class BucketItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => rtrim(fake()->sentence(4), '.'),
            'description' => fake()->optional()->paragraph(),
            'category' => fake()->randomElement(Category::cases()),
            'status' => ItemStatus::Dreaming,
            'visibility' => Visibility::Private,
            'budget_saved' => 0,
            'sort' => 0,
        ];
    }

    public function publiclyVisible(): static
    {
        return $this->state(fn (array $attributes) => [
            'visibility' => Visibility::Public,
        ]);
    }

    public function planned(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ItemStatus::Planned,
            'target_date' => fake()->dateTimeBetween('+1 month', '+2 years'),
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ItemStatus::Completed,
            'completed_at' => fake()->dateTimeBetween('-2 years', 'now'),
        ]);
    }
}
