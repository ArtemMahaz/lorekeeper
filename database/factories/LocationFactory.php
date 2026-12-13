<?php

namespace Database\Factories;

use App\Models\Location;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Location>
 */
class LocationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->city(),
            'type' => fake()->randomElement(['city', 'building', 'landmark', 'hideout', 'region']),
            'historical_context' => fake()->paragraph(),
            'description' => fake()->paragraph(),
        ];
    }
}
