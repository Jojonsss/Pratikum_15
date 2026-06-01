<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\TagController;
use App\Models\Category;
use App\Models\Article;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Halaman umum
Route::get('/beranda', function () {
    return view('user.beranda');
});

Route::get('/tentang', function () {
    return view('user.tentang');
});

/*
|--------------------------------------------------------------------------
| Detail Berita Publik
|--------------------------------------------------------------------------
| Untuk tugas mandiri pertemuan 15: /berita/{slug}
*/

Route::get('/berita/{slug}', function ($slug) {
    $article = Article::with(['category', 'tags', 'user.profile'])
        ->where('slug', $slug)
        ->firstOrFail();

    return view('berita.show', compact('article'));
})->name('berita.show');

/*
|--------------------------------------------------------------------------
| Redirect Setelah Login
|--------------------------------------------------------------------------
*/

Route::get('/home', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth'])->name('home');

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Database Basic
|--------------------------------------------------------------------------
*/

Route::get('/database-basic', function () {
    $categories = Category::withCount('articles')->get();

    $articles = Article::with(['category', 'user', 'tags'])
        ->latest()
        ->get();

    return view('database-basic', compact('categories', 'articles'));
})->middleware(['auth'])->name('database.basic');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
| URL: /admin/...
| Nama route tetap: articles.*, categories.*, users.*, tags.*
*/

Route::middleware(['auth'])->prefix('admin')->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Profil Penulis
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // CRUD Pengguna
    Route::resource('users', UserController::class);

    // CRUD Kategori
    Route::resource('categories', CategoryController::class);

    // CRUD Artikel / Berita
    Route::resource('articles', ArticleController::class);

    // CRUD Tag
    Route::resource('tags', TagController::class);
});

/*
|--------------------------------------------------------------------------
| Auth Breeze
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';