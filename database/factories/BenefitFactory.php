<?php

namespace Database\Factories;

use App\Models\Benefit;
use App\Support\Icons;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Benefit>
 */
class BenefitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'icon' => fake()->randomElement(array_keys(Icons::OPTIONS)),
            'title' => fake()->words(3, true),
            'description' => fake()->sentence(),
        ];
    }
}
