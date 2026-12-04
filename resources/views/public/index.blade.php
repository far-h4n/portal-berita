@extends('layouts.app')

@section('title', 'WartaNusantara - Portal Berita Terkini')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-7">
        <h2 class="fw-bold mb-1">Berita Terkini</h2>
        <p class="text-muted mb-0">Informasi akurat dan terpercaya seputar teknologi, nasional, ekonomi, dan olahraga.</p>
    </div>
    <div class="col-md-5 mt-3 mt-md-0">
        <form action="{{ route('home') }}" method="GET" class="d-flex gap-2">
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari judul berita...">
            <button type="submit" class="btn btn-dark">Cari</button>
        </form>
    </div>
</div>

<div class="mb-4 d-flex flex-wrap gap-2">
    <a href="{{ route('home') }}" class="btn btn-sm {{ !request('category') ? 'btn-dark' : 'btn-outline-dark' }}">Semua</a>
    @foreach($categories as $category)
        <a href="{{ route('home', ['category' => $category->slug]) }}" class="btn btn-sm {{ request('category') === $category->slug ? 'btn-dark' : 'btn-outline-dark' }}">
            {{ $category->name }} ({{ $category->articles_count }})
        </a>
    @endforeach
</div>

<div class="row g-4">
    @forelse($articles as $article)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 card-article">
                @if($article->thumbnail)
                    <img src="{{ asset('storage/' . $article->thumbnail) }}" class="card-img-top" alt="{{ $article->title }}">
                @else
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="bi bi-image fs-1"></i>
                    </div>
                @endif
                <div class="card-body d-flex flex-column">
                    <div class="mb-2">
                        <span class="badge bg-warning text-dark">{{ $article->category->name }}</span>
                        <small class="text-muted ms-2">{{ $article->published_at?->format('d M Y') }}</small>
                    </div>
                    <h5 class="card-title fw-bold">
                        <a href="{{ route('articles.show', $article->slug) }}" class="text-decoration-none text-dark">
                            {{ $article->title }}
                        </a>
                    </h5>
                    <p class="card-text text-muted small flex-grow-1">{{ $article->excerpt }}</p>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top small">
                        <span class="text-muted"><i class="bi bi-person"></i> {{ $article->author->name }}</span>
                        <a href="{{ route('articles.show', $article->slug) }}" class="fw-semibold text-decoration-none">Baca &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">Belum ada artikel berita yang dipublikasikan.</div>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $articles->links('pagination::bootstrap-5') }}
</div>
@endsection
