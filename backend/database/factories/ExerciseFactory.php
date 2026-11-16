<?php

namespace Database\Factories;

use App\Models\Exercise;
use Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Exercise>
 */
class ExerciseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'description' => fake()->paragrapgh(),
            'is_active' => fake()->boolean(),
        ];
    }
}
