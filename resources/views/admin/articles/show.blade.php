@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Berita</h1>

        <a href="{{ route('articles.index') }}" class="btn btn-secondary btn-sm shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">

            @if ($article->image)
                <div class="mb-4 text-center">
                    <img src="{{ asset('storage/' . $article->image) }}"
                        class="img-fluid rounded shadow-sm"
                        style="max-height: 350px; object-fit: cover;"
                        alt="Sampul Berita">
                </div>
            @endif

            <h3 class="font-weight-bold text-dark">
                {{ $article->title }}
            </h3>

            <p class="text-muted">
                <i class="fas fa-folder mr-1"></i>
                {{ $article->category->name ?? '-' }}

                |
                <i class="fas fa-user mr-1"></i>
                {{ $article->user->name ?? '-' }}

                |
                <i class="far fa-calendar-alt mr-1"></i>
                {{ $article->created_at->format('d M Y H:i') }} WIB
            </p>

            <div class="mb-3">
                @forelse ($article->tags as $tag)
                    <span class="badge badge-primary mr-1">
                        #{{ $tag->name }}
                    </span>
                @empty
                    <span class="badge badge-secondary">
                        No tags
                    </span>
                @endforelse
            </div>

            <hr>

            <div class="text-dark">
                {!! nl2br(e($article->content)) !!}
            </div>

            <hr>

            <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-warning">
                Edit
            </a>

            <a href="{{ route('articles.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>

</div>
@endsection