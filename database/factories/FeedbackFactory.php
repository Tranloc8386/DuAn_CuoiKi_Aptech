<?php

namespace Database\Factories;

use App\Models\Feedback;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Feedback>
 */
class FeedbackFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(), // Thay cho customer_name
            'product_id' => Product::factory(),
            'content' => $this->faker->paragraph(), // Thay cho comment
            'rating' => $this->faker->numberBetween(1, 5),
        ];
    }
}
