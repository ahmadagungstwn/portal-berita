<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class BookmarkController extends Controller
{
    public function pageBookmark()
    {
        $user = Auth::user();
        $categories = Category::all();

        $articles = $user->bookmarks()
            ->withCount(['comments', 'likes'])
            ->where('status', 'approved')
            ->latest()
            ->take(10)
            ->get();

        return view('frontend.bookmark.bookmark', [
            'categories' => $categories,
            'articles' => $articles,
        ]);
    }

    public function toggle(Request $request, Article $article)
    {
        $user = $request->user();

        // cek apakah sudah di bookmark
        if ($user->bookmarks()->where('article_id', $article->id)->exists()) {
            // kalau ada -> hapus
            $user->bookmarks()->detach($article->id);
            $status = 'removed';
        } else {
            // kalau belum -> tambahkan
            $user->bookmarks()->attach($article->id);
            $status = 'added';
        }

        return response()->json([
            'status' => $status,
            'article_id' => $article->id,
        ]);
    }

    public function remove(Article $article)
    {
        auth()->user()->bookmarks()->detach($article->id);
        return response()->json(['status' => 'removed']);
    }
}
