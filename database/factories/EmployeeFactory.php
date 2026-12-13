<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\Position;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'firstname' => fake()->firstName(),
            'email' => fake()->unique()->safeEmail(),
            'lastname' => fake()->lastName(),
            'age' => fake()->numberBetween(25, 50),
            'position_id' => Position::factory(),
        ];
    }
}
