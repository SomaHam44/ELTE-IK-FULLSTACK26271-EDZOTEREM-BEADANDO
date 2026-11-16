<?php

namespace Database\Factories;

use App\Models\Training;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Training>
 */
class TrainingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'session_date' => fake()->date(),
            'starts_at' => now(),
            'ends_at' => now(),
            'status' => fake()->status(),
            'cancellation_reason' => fake()->description(),
        ];
    }
}
