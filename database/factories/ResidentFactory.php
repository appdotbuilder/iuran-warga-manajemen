<?php

namespace Database\Factories;

use App\Models\ResidentType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Resident>
 */
class ResidentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'phone' => $this->faker->phoneNumber(),
            'address' => $this->faker->address(),
            'house_number' => $this->faker->buildingNumber(),
            'resident_type_id' => ResidentType::factory(),
            'user_id' => null,
            'is_active' => true,
        ];
    }

    /**
     * Associate the resident with a user.
     */
    public function withUser(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => User::factory()->create(['role' => 'resident'])->id,
        ]);
    }

    /**
     * Indicate that the resident is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}