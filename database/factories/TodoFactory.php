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
            'title' => fake()->sentence(4),
            'priority' => fake()->randomElement(['normal', 'medium', 'high']),
            'is_completed' => fake()->boolean(30),
            'due_date' => fake()->optional(0.8)->dateTimeBetween('now', '+1 month')?->format('Y-m-d'),
        ];
    }
}
