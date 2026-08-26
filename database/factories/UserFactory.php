<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'username' => $this->uniqueUsername(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'bio' => fake()->sentence(6),
            'avatar_path' => null,
            'theme' => 'golden',
            'is_public' => true,
            'is_admin' => false,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_admin' => true,
        ]);
    }

    /**
     * Build a handle that satisfies the app's username rules (lowercase, a-z 0-9 _ -).
     */
    protected function uniqueUsername(): string
    {
        $base = Str::of(fake()->userName())
            ->lower()
            ->replaceMatches('/[^a-z0-9_-]/', '')
            ->limit(20, '')
            ->toString();

        return ($base !== '' ? $base : 'dreamer').'-'.fake()->unique()->numberBetween(100, 99999);
    }
}
