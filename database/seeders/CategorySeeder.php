<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Technology',
            'Sports',
            'News',
            'Entertainment',
            'Education',
            'Health',
            'Travel',
            'Food',
        ];

        foreach ($categories as $category) {
            // ✅ firstOrCreate checks if exists first!
            // If exists → skip!
            // If not exists → create!
            Category::firstOrCreate(
                ['slug' => Str::slug($category)],
                ['name' => $category]
            );
        }
    }
}
