<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Article;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MyProfileController extends Controller
{
    public function pageMyProfile()
    {
        $user = Auth::user();

        // Ambil semua artikel milik user yang login
        $articles = Article::withCount(['comments', 'likes'])
            ->where('author_id', $user->id)
            ->where('status', 'approved')
            ->latest()
            ->get();

        // Hitung total artikel user
        $totalArticles = $articles->count();

        return view('frontend.profile.my-profile', [
            'user'          => $user,
            'articles'      => $articles,
            'totalArticles' => $totalArticles,
        ]);
    }

    public function pageMyProfileSettings()
    {
        $user = Auth::user();
        return view('frontend.profile.my-profile-settings', compact('user'));
    }

    public function pageMyProfileSettingsEdit(User $user)
    {
        if ($user->id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return view('frontend.profile.edit-profile', compact('user'));
    }

    public function pageMyProfileSettingsUpdate(Request $request, User $user)
    {
        if ($user->id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'about'    => 'nullable|string|max:500',
            'website'  => 'nullable|url|max:255',
            'avatar'   => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // upload avatar baru
        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update([
            'name'    => $request->name,
            'email'   => $request->email,
            'about'   => $request->about,
            'website' => $request->website,
            'avatar'  => $user->avatar,
        ]);

        return redirect()->route('page.my-profile', $user->id)
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
