<?php

namespace Database\Seeders;

use App\Models\Bookmark;
use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookmarkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Bookmark::factory(50)
        //     ->recycle([User::all(), Article::all()])
        //     ->create();

        $users = User::all();
        $articles = Article::all();

        // Ambil semua kombinasi unik user_id + article_id
        $pairs = $users->flatMap(
            fn($user) =>
            $articles->map(fn($article) => [
                'user_id'    => $user->id,
                'article_id' => $article->id,
            ])
        )->shuffle();

        // Ambil maksimal 50 pasangan unik
        foreach ($pairs->take(50) as $pair) {
            Bookmark::create($pair);
        }
    }
}
