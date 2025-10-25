<?php

namespace Database\Seeders;

use App\Models\Like;
use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LikeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Like
        Like::factory(100)
            ->recycle([User::all(), Article::all()])
            ->create();
    }
}
