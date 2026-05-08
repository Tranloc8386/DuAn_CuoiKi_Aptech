<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
        CategorySeeder::class, // Chạy trước để có ID danh mục
        ProductSeeder::class,  // Chạy sau để lấy ID danh mục gắn vào sản phẩm
        BlogSeeder::class,     // Chạy độc lập
        FeedbackSeeder::class, // Chạy sau khi đã có sản phẩm
    ]);
    }
}
