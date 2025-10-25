<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            ['name' => 'BreakingNews'],
            ['name' => 'Trending'],
            ['name' => 'Politics'],
            ['name' => 'Technology'],
            ['name' => 'Sports'],
            ['name' => 'Entertainment'],
            ['name' => 'Health'],
            ['name' => 'Education'],
            ['name' => 'Lifestyle'],
            ['name' => 'Finance'],
        ];

        foreach ($tags as $tag) {
            Tag::create([
                'name' => $tag['name'],
            ]);
        }
    }
}
