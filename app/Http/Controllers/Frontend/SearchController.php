<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('query', '');

        $articles = Article::withCount(['comments', 'likes'])
            ->where('status', 'approved')
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('body', 'like', "%{$query}%");
            })
            ->latest()
            ->take(10)
            ->get();

        // kembalikan view news-card saja
        return view('components.ui.news-card', compact('articles'));
    }

    public function pageSearch()
    {
        $categories = Category::all();
        $articles = Article::withCount(['comments', 'likes'])
            ->where('status', 'approved')
            ->latest()
            ->take(10)
            ->get();

        $totalArticles = Article::where('status', 'approved')->count();

        return view('frontend.search.search', [
            'categories' => $categories,
            'articles' => $articles,
            'totalArticles' => $totalArticles,
        ]);
    }

    public function pageSearchPoeple()
    {
        $users = User::latest()->take(10)->get();
        $totalUsers = User::count();

        return view('frontend.search.search-people', [
            'users' => $users,
            'totalUsers' => $totalUsers,
        ]);
    }

    public function pageSearchHashtag()
    {
        $hashtags = Tag::withCount('articles') // hitung jumlah artikel tiap hashtag
            ->latest()
            ->take(10)
            ->get();
        $totalHashtags = Tag::count();

        return view('frontend.search.search-hashtag', [
            'hashtags' => $hashtags,
            'totalHashtags' => $totalHashtags,
        ]);
    }

    public function pageDetailHashtag(Tag $tag)
    {
        // Jumlah artikel dengan hashtag ini
        $totalArticles = $tag->articles()
            ->where('status', 'approved')
            ->count();

        // 10 artikel dengan like terbanyak (hanya approved)
        $topLikedArticles = $tag->articles()
            ->where('status', 'approved')
            ->withCount(['likes', 'comments']) // hitung likes & comments
            ->orderByDesc('likes_count')
            ->take(10)
            ->get();

        // 10 artikel terbaru (hanya approved)
        $latestArticles = $tag->articles()
            ->where('status', 'approved')
            ->withCount(['likes', 'comments'])
            ->latest()
            ->take(10)
            ->get();

        return view('frontend.search.detail-hashtag', [
            'tag' => $tag,
            'totalArticles' => $totalArticles,
            'topLikedArticles' => $topLikedArticles,
            'latestArticles' => $latestArticles,
        ]);
    }
}
