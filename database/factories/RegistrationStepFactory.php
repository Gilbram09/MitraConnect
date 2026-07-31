<?php

namespace Database\Factories;

use App\Models\RegistrationStep;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RegistrationStep>
 */
class RegistrationStepFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'step' => fake()->unique()->numberBetween(1, 100),
            'title' => fake()->words(3, true),
            'description' => fake()->sentence(),
        ];
    }
}
