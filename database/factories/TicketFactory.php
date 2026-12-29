<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'description' => fake()->text(),
            'status' => fake()->randomElement(['new', 'assigned', 'in_progress', 'resolved', 'closed']),
            'category_id' => Category::factory(),
            'user_id' => User::factory(),
            'technician_id' => User::factory(),
            'resolved_at' => fake()->dateTime(),
        ];
    }
}
