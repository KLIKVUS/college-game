<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CollegeImprovements>
 */
class CollegeImprovementsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(),
            'description' => fake()->text(),
            'points_bonus' => fake()->numberBetween(1, 2),
            'cost' => fake()->numberBetween(5, 25),
        ];
    }
}
