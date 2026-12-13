<?php

namespace Database\Factories;

use App\Models\Character;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Character>
 */
class CharacterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'alias' => fake()->optional()->word(),
            'status' => fake()->randomElement(['alive', 'deceased', 'missing', 'unknown']),
            'biography' => fake()->paragraph(),
        ];
    }
}
