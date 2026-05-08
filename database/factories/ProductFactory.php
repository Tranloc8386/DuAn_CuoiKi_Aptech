<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(), // Tự tạo 1 Category mới khi tạo Product
            'product_name' => $this->faker->words(3, true),
            'price' => $this->faker->randomFloat(2, 100, 1000), // Giá từ 100 đến 1000
            'description' => $this->faker->paragraph(),
            'material' => $this->faker->randomElement(['Cotton', 'Silk', 'Polyester', 'Wool']), // Thêm dòng này

        ];
    }
}
