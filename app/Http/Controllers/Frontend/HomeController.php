<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use App\Models\User;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function pageHome()
    {
        $categories = Category::all();
        $articles = Article::withCount(['comments', 'likes'])
            ->where('status', 'approved')
            ->latest()
            ->take(10)
            ->get();

        // Ambil kategori trending
        $trendingCategory = Category::where('slug', 'trending')->first();
        $trending = $trendingCategory
            ? $trendingCategory->articles()->latest()->take(4)->get()
            : collect(); // kalau ga ada, kasih collection kosong

        return view('frontend.home.home', [
            'categories' => $categories,
            'articles' => $articles,
            'trending' => $trending,
        ]);
    }

    public function seeAllNews()
    {
        $categories = Category::all();
        $articles = Article::withCount(['comments', 'likes'])
            ->where('status', 'approved')
            ->latest()
            ->get();

        return view('frontend.home.see-all-news', [
            'categories' => $categories,
            'articles' => $articles,
        ]);
    }

    public function getByCategory($id)
    {
        $articles = Article::withCount(['comments', 'likes'])
            ->where('status', 'approved')
            ->where('category_id', $id)
            ->latest()
            ->take(10)
            ->get();

        return view('components.ui.news-card', compact('articles'));
    }

    public function detailArticle(Article $article)
    {
        // Tambahkan count ke artikel yang sedang dilihat
        $article->loadCount(['comments', 'likes'])->load('tags');

        $latestArticles = Article::withCount(['comments', 'likes'])
            ->where('status', 'approved')
            ->latest()
            ->take(2)
            ->get();

        return view('frontend.detail-article', [
            'article' => $article,
            'latestArticles' => $latestArticles,
        ]);
    }

    public function pageTranding()
    {
        // Ambil kategori trending
        $trendingCategory = Category::where('slug', 'trending')->first();
        $trending = $trendingCategory
            ? $trendingCategory->articles()->latest()->get()
            : collect(); // kalau ga ada, kasih collection kosong

        return view('frontend.home.tranding', [
            'trending' => $trending,
        ]);
    }
}
