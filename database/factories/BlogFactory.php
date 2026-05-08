<?php

namespace Database\Factories;

use App\Models\Blog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Blog>
 */
class BlogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(6), // Tạo 1 câu 6 từ
            'content' => $this->faker->paragraphs(3, true), // Tạo 3 đoạn văn bản
            'image_feature' => $this->faker->imageUrl(640, 480, 'fashion'), // Link ảnh giả chủ đề thời trang
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
