<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\SearchController;
use App\Http\Controllers\Frontend\BookmarkController;
use App\Http\Controllers\Frontend\MyMenuController;
use App\Http\Controllers\Frontend\MyProfileController;
use App\Http\Controllers\Frontend\UserAuthController;


Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/', [HomeController::class, 'pageHome'])->name('page.home');
    Route::get('/page/tranding', [HomeController::class, 'pageTranding'])->name('page.tranding');
    Route::get('/page/see-all', [HomeController::class, 'seeAllNews'])->name('page.see-all');
    Route::get('/search', [HomeController::class, 'search']);
    Route::get('/articles/category/{id}', [HomeController::class, 'getByCategory'])->name('articles.byCategory');
    Route::get('/articles/{article:slug}', [HomeController::class, 'detailArticle'])->name('article.detail');

    // Search routes
    Route::get('/page/search', [SearchController::class, 'pageSearch'])->name('page.search');
    Route::get('/page/search/poeple', [SearchController::class, 'pageSearchPoeple'])->name('page.search-people');
    Route::get('/page/search/hashtag', [SearchController::class, 'pageSearchHashtag'])->name('page.search-hashtag');
    Route::get('/page/detail/{tag:name}', [SearchController::class, 'pageDetailHashtag'])->name('page.detail-hashtag');

    // Bookmark routes
    Route::get('/page/bookmark', [BookmarkController::class, 'pageBookmark'])->name('page.my-bookmark');
    Route::post('/bookmark/{article}', [BookmarkController::class, 'toggle'])->name('bookmark.toggle');
    Route::delete('/bookmark/{article}', [BookmarkController::class, 'remove'])->name('bookmark.remove');

    // My Menu routes
    Route::get('/page/my-menu', [MyMenuController::class, 'pageMyMenu'])->name('page.my-menu');
    Route::get('/page/my-menu/create', [MyMenuController::class, 'pageCreateNews'])->name('page.create-news');
    Route::post('/my-menu/store', [MyMenuController::class, 'store'])->name('frontend.my-menu.store');
    // Edit & Update
    Route::get('/page/my-menu/{article:slug}/edit', [MyMenuController::class, 'edit'])->name('frontend.my-menu.edit');
    Route::put('/page/my-menu/{article}', [MyMenuController::class, 'update'])->name('frontend.my-menu.update');


    // My Profile
    Route::get('/page/my-profile', [MyProfileController::class, 'pageMyProfile'])->name('page.my-profile');
    Route::get('/page/my-profile-settings', [MyProfileController::class, 'pageMyProfileSettings'])->name('page.my-profile-settings');

    Route::get('/page/my-profile-settings/{user}/edit', [MyProfileController::class, 'pageMyProfileSettingsEdit'])
        ->name('page.my-profile-settings.edit');
    Route::put('/page/my-profile-settings/{user}', [MyProfileController::class, 'pageMyProfileSettingsUpdate'])
        ->name('page.my-profile-settings.update');
    Route::post('/upload-image', [MyMenuController::class, 'uploadImage'])->name('upload.image');
});

// -------------------------
// Backend Routes (admin)
// -------------------------
// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::get('/dashboard', function () {
//         return view('dashboard');
//     })->name('dashboard');

// Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
// Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
// Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });


require __DIR__ . '/auth.php';
