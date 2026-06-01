<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
         | Migration aman untuk tabel profiles.
         | Jika tabel belum ada, buat lengkap.
         | Jika tabel sudah ada, tambahkan kolom yang belum tersedia.
         */

        if (!Schema::hasTable('profiles')) {
            Schema::create('profiles', function (Blueprint $table) {
                $table->id();

                $table->foreignId('user_id')
                    ->unique()
                    ->constrained('users')
                    ->cascadeOnDelete();

                $table->text('bio')->nullable();
                $table->string('avatar')->nullable();
                $table->string('phone')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('profiles', function (Blueprint $table) {
                if (!Schema::hasColumn('profiles', 'user_id')) {
                    $table->foreignId('user_id')
                        ->nullable()
                        ->unique()
                        ->after('id')
                        ->constrained('users')
                        ->cascadeOnDelete();
                }

                if (!Schema::hasColumn('profiles', 'bio')) {
                    $table->text('bio')->nullable()->after('user_id');
                }

                if (!Schema::hasColumn('profiles', 'avatar')) {
                    $table->string('avatar')->nullable()->after('bio');
                }

                if (!Schema::hasColumn('profiles', 'phone')) {
                    $table->string('phone')->nullable()->after('avatar');
                }
            });
        }
    }

    public function down(): void
    {
        /*
         | Jangan drop tabel profiles agar data user/profil tidak hilang.
         */
    }
};