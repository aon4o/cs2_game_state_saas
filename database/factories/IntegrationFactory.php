<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Integration;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Random\RandomException;

/**
 * @extends Factory<Integration>
 */
class IntegrationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     *
     * @throws RandomException
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => $this->faker->word(),
            'token' => Integration::generateToken(),
            'public' => $this->faker->boolean(),
        ];
    }

    /**
     * Indicate that the integration is public.
     *
     * @return static
     */
    public function public(): static
    {
        return $this->state(fn (array $attributes) => [
            'public' => true,
        ]);
    }

    /**
     * Indicate that the integration is private.
     *
     * @return static
     */
    public function private(): static
    {
        return $this->state(fn (array $attributes) => [
            'public' => false,
        ]);
    }
}
