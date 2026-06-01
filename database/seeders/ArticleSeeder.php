<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $teknologi = Category::where('slug', 'teknologi')->first();
        $pendidikan = Category::where('slug', 'pendidikan')->first();
        $kampus = Category::where('slug', 'kampus')->first();

        Article::updateOrCreate(
            ['slug' => 'belajar-laravel-database-basic'],
            [
                'category_id' => $teknologi?->id,
                'title' => 'Belajar Laravel Database Basic',
                'content' => 'Laravel menyediakan fitur migration, model, dan seeder untuk memudahkan pengelolaan database.',
                'author' => 'Dimas',
                'status' => 'published',
            ]
        );

        Article::updateOrCreate(
            ['slug' => 'pentingnya-pemrograman-web'],
            [
                'category_id' => $pendidikan?->id,
                'title' => 'Pentingnya Pemrograman Web',
                'content' => 'Pemrograman web menjadi salah satu kemampuan penting dalam pengembangan sistem informasi modern.',
                'author' => 'Dimas',
                'status' => 'published',
            ]
        );

        Article::updateOrCreate(
            ['slug' => 'praktikum-laravel-di-kampus'],
            [
                'category_id' => $kampus?->id,
                'title' => 'Praktikum Laravel di Kampus',
                'content' => 'Mahasiswa mempelajari Laravel mulai dari autentikasi, database, hingga CRUD sederhana.',
                'author' => 'Dimas',
                'status' => 'draft',
            ]
        );
    }
}