<?php

namespace Database\Factories;

use App\Models\PartnerRegistration;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PartnerRegistration>
 */
class PartnerRegistrationFactory extends Factory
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
            'business_name' => fake()->company(),
            'category' => fake()->randomElement(PartnerRegistration::CATEGORIES),
            'email' => fake()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'status' => 'pending',
        ];
    }
}
