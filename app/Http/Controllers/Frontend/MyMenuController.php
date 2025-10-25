<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Tag;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MyMenuController extends Controller
{
    public function pageMyMenu()
    {
        $categories = Category::all();

        // ambil artikel milik user yang sedang login
        $articles = Article::withCount(['comments', 'likes'])
            ->where('status', 'approved')
            ->where('author_id', Auth::id()) // pakai Auth::id()
            ->latest()
            ->get();

        return view('frontend.my-menu.my-menu', [
            'categories' => $categories,
            'articles'   => $articles,
        ]);
    }


    public function pageCreateNews()
    {
        $categories = Category::all();
        return view('frontend.my-menu.create-news', compact('categories'));
    }

    public function store(Request $request)
    {
        // validasi input
        $request->validate([
            'title'       => 'required|string|max:255',
            'body'        => 'required|string|min:20',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'tags'        => 'nullable|string', // tags berupa string dipisah koma
        ]);

        // simpan file gambar kalau ada
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('articles', 'public');
        }

        // buat artikel
        $article = Article::create([
            'title'       => $request->title,
            'slug'        => Str::slug($request->title) . '-' . uniqid(),
            'body'        => $request->body,
            'image'       => $imagePath,
            'category_id' => $request->category_id,
            'author_id'   => Auth::id(),
            'status'      => 'pending',
        ]);

        // simpan tags kalau ada
        if ($request->filled('tags')) {
            $tags = explode(',', $request->tags);

            // pastikan unik & trim spasi
            $tags = array_map('trim', $tags);
            $tags = array_filter($tags);
            $tags = array_unique($tags);

            $tagIds = [];
            foreach ($tags as $tagName) {
                $tag = Tag::firstOrCreate(['name' => $tagName]);
                $tagIds[] = $tag->id;
            }

            // attach tanpa duplikat
            $article->tags()->syncWithoutDetaching($tagIds);
        }

        return redirect()->route('page.my-menu')
            ->with('success', 'Artikel berhasil dibuat dan menunggu persetujuan.');
    }

    public function edit(Article $article)
    {
        if ($article->author_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $categories = Category::all();

        // ambil tags yang sudah dimiliki article, lalu gabungkan jadi string
        $tags = $article->tags->pluck('name')->implode(',');

        return view('frontend.my-menu.edit', compact('article', 'categories', 'tags'));
    }

    public function update(Request $request, Article $article)
    {
        // pastikan hanya author yang bisa update
        if ($article->author_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'body'        => 'required|string|min:20',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'tags'        => 'nullable|string',
        ]);

        // update image kalau ada
        if ($request->hasFile('image')) {
            if ($article->image && Storage::disk('public')->exists($article->image)) {
                Storage::disk('public')->delete($article->image);
            }
            $validated['image'] = $request->file('image')->store('articles', 'public');
        }

        // update artikel
        $article->update([
            'title'       => $validated['title'],
            'slug'        => Str::slug($validated['title']) . '-' . uniqid(),
            'body'        => $validated['body'],
            'category_id' => $validated['category_id'],
            'status'      => 'approved', // balik ke pending kalau diedit
            'image'       => $validated['image'] ?? $article->image,
        ]);

        // update tags
        $tagIds = [];
        if (!empty($validated['tags'])) {
            $tags = explode(',', $validated['tags']);
            $tags = array_map('trim', $tags);
            $tags = array_filter($tags);
            $tags = array_unique($tags);

            foreach ($tags as $tagName) {
                $tag = Tag::firstOrCreate(['name' => $tagName]);
                $tagIds[] = $tag->id;
            }
        }
        $article->tags()->sync($tagIds);

        return redirect()->route('page.my-menu')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $path = $request->file('image')->store('articles', 'public');

        return response()->json([
            'url' => asset('storage/' . $path)
        ]);
    }
}
