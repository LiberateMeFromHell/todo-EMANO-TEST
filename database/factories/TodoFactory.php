<?php

namespace Database\Factories;

use App\Models\Todo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Todo>
 */
class TodoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(4),
            'priority' => $this->faker->randomElement(['Normal', 'Medium', 'High']),
            'status' => $this->faker->randomElement(['Pending', 'Completed']),
            'due_date' => $this->faker->optional(0.8)->dateTimeBetween('now', '+1 month'),
        ];
    }
}
