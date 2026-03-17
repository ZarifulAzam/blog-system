<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            'Laravel',
            'Vue',
            'PHP',
            'JavaScript',
            'Beginner',
            'Tutorial',
            'Tips',
            'News',
        ];

        foreach ($tags as $tag) {
            // ✅ firstOrCreate safe to run multiple times!
            Tag::firstOrCreate(
                ['slug' => Str::slug($tag)],
                ['name' => $tag]
            );
        }
    }
}
