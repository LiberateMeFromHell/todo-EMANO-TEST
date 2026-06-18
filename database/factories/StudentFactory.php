<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'lastname' => fake()->lastName(),
            'firstname' => fake()->firstName(),
            'middlename' => fake()->optional()->firstName(),
            'address' => fake()->address(),
            'course' => fake()->randomElement(['BSIT', 'BSCS', 'BSIS']),
            'year_level' => fake()->randomElement(['1st', '2nd', '3rd', '4th']),
            'status' => fake()->randomElement([1,0]),
        ];
    }
}
