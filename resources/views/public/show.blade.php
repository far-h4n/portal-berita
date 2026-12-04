@extends('layouts.app')

@section('title', $article->title . ' - WartaNusantara')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <article class="card border-0 shadow-sm p-4 mb-4">
            <div class="mb-2">
                <span class="badge bg-warning text-dark">{{ $article->category->name }}</span>
                <span class="text-muted small ms-2">
                    Ditulis oleh <strong>{{ $article->author->name }}</strong> &bull; {{ $article->published_at?->format('d M Y, H:i') }}
                </span>
            </div>
            <h1 class="fw-bold mb-3">{{ $article->title }}</h1>

            @if($article->thumbnail)
                <img src="{{ asset('storage/' . $article->thumbnail) }}" class="img-fluid rounded mb-4" alt="{{ $article->title }}">
            @endif

            <div class="fs-6 lh-lg">
                {!! nl2br(e($article->content)) !!}
            </div>
        </article>

        <div class="card border-0 shadow-sm p-4">
            <h5 class="fw-bold mb-3">Komentar Pembaca ({{ $article->comments->count() }})</h5>

            <form action="{{ route('comments.store', $article) }}" method="POST" class="mb-4">
                @csrf
                <div class="row g-2 mb-2">
                    <div class="col-md-6">
                        <input type="text" name="reader_name" value="{{ old('reader_name') }}" class="form-control @error('reader_name') is-invalid @enderror" placeholder="Nama Anda" required>
                        @error('reader_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <input type="email" name="reader_email" value="{{ old('reader_email') }}" class="form-control @error('reader_email') is-invalid @enderror" placeholder="Email Anda" required>
                        @error('reader_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="mb-2">
                    <textarea name="body" rows="3" class="form-control @error('body') is-invalid @enderror" placeholder="Tulis komentar Anda..." required>{{ old('body') }}</textarea>
                    @error('body') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-dark btn-sm">Kirim Komentar</button>
            </form>

            @forelse($article->comments as $comment)
                <div class="border-top py-3">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $comment->reader_name }}</strong>
                        <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                    </div>
                    <p class="mb-0 mt-1 text-secondary">{{ $comment->body }}</p>
                </div>
            @empty
                <p class="text-muted small mb-0">Belum ada komentar. Jadilah yang pertama berkomentar!</p>
            @endforelse
        </div>
    </div>

    <div class="col-lg-4 mt-4 mt-lg-0">
        <div class="card border-0 shadow-sm p-3 mb-3">
            <h6 class="fw-bold">Tentang Penulis</h6>
            <p class="mb-1 fw-semibold">{{ $article->author->name }}</p>
            <p class="text-muted small mb-1">{{ $article->author->specialization }}</p>
            <p class="small mb-0">{{ $article->author->bio }}</p>
        </div>

        <div class="card border-0 shadow-sm p-3">
            <h6 class="fw-bold mb-2">Kategori Berita</h6>
            <ul class="list-group list-group-flush">
                @foreach($categories as $cat)
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <a href="{{ route('home', ['category' => $cat->slug]) }}" class="text-decoration-none text-dark">{{ $cat->name }}</a>
                        <span class="badge bg-secondary rounded-pill">{{ $cat->articles_count }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
