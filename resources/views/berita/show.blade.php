<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $article->title }} - Web Berita</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="{{ asset('sbadmin2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('sbadmin2/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        body {
            background: #f8f9fc;
        }

        .article-wrapper {
            max-width: 950px;
            margin: 40px auto;
        }

        .article-image {
            width: 100%;
            max-height: 450px;
            object-fit: cover;
            border-radius: 12px;
        }

        .article-content {
            font-size: 18px;
            line-height: 1.8;
            color: #333;
        }

        .author-box {
            border-left: 5px solid #4e73df;
            background: #f1f5ff;
        }
    </style>
</head>

<body>

<div class="article-wrapper px-3">

    <div class="mb-4">
        <a href="{{ url('/') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">

            @if ($article->image)
                <img src="{{ asset('storage/' . $article->image) }}"
                    class="article-image mb-4"
                    alt="{{ $article->title }}">
            @endif

            <div class="mb-3">
                <span class="badge badge-primary px-3 py-2">
                    {{ $article->category->name ?? 'Tanpa Kategori' }}
                </span>

                @forelse ($article->tags as $tag)
                    <span class="badge badge-light border text-dark px-2 py-2 ml-1">
                        #{{ $tag->name }}
                    </span>
                @empty
                    <span class="badge badge-secondary px-2 py-2 ml-1">
                        No Tags
                    </span>
                @endforelse
            </div>

            <h1 class="font-weight-bold text-dark mb-3">
                {{ $article->title }}
            </h1>

            <p class="text-muted">
                <i class="fas fa-user"></i>
                {{ $article->user->name ?? 'Penulis Tidak Diketahui' }}

                <span class="mx-2">|</span>

                <i class="far fa-calendar-alt"></i>
                {{ $article->created_at->format('d M Y H:i') }} WIB
            </p>

            <hr>

            <div class="article-content">
                {!! nl2br(e($article->content)) !!}
            </div>

        </div>
    </div>

    <div class="card shadow mb-4 author-box">
        <div class="card-body">

            <h5 class="font-weight-bold text-primary mb-3">
                <i class="fas fa-id-card"></i> Profil Penulis
            </h5>

            <div class="row align-items-center">
                <div class="col-md-2 text-center mb-3 mb-md-0">
                    <img src="{{ asset('sbadmin2/img/undraw_profile.svg') }}"
                        class="rounded-circle"
                        style="width: 90px; height: 90px;"
                        alt="Penulis">
                </div>

                <div class="col-md-10">
                    <h5 class="font-weight-bold text-dark mb-1">
                        {{ $article->user->name ?? 'Penulis Tidak Diketahui' }}
                    </h5>

                    <p class="mb-1">
                        <strong>Telepon:</strong>
                        {{ $article->user->profile->phone ?? 'Belum diisi' }}
                    </p>

                    <p class="mb-0">
                        <strong>Biografi:</strong><br>
                        {{ $article->user->profile->bio ?? 'Bio penulis belum tersedia.' }}
                    </p>
                </div>
            </div>

        </div>
    </div>

</div>

<script src="{{ asset('sbadmin2/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('sbadmin2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>