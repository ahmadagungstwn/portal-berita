<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use App\Models\Tag;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ambil semua tag setelah di-seed
        $tags = Tag::all();
        $category = Category::all();
        // Article::factory(50)
        //     ->recycle([Category::all(), User::all()])
        //     ->create();

        // bikin 50 artikel
        Article::factory(60)
            ->recycle([$category, User::all()])
            ->create()
            ->each(function ($article) use ($tags) {
                // attach random 2-5 tag ke setiap artikel
                $article->tags()->attach(
                    $tags->random(rand(2, 5))->pluck('id')->toArray()
                );
            });
    }
}
