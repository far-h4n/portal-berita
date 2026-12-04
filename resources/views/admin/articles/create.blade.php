@extends('layouts.admin')

@section('title', 'Tulis Artikel Baru')

@section('content')
<div class="card border-0 shadow-sm col-lg-8">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Tulis Artikel Berita Baru</h5>
        <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Judul Berita</label>
                <input type="text" name="title" value="{{ old('title') }}" class="form-control" required>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Penulis</label>
                    <select name="author_id" class="form-select" required>
                        <option value="">-- Pilih Penulis --</option>
                        @foreach($authors as $author)
                            <option value="{{ $author->id }}" {{ old('author_id') == $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Ringkasan Singkat (Excerpt)</label>
                <textarea name="excerpt" rows="2" class="form-control" required>{{ old('excerpt') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Isi Berita</label>
                <textarea name="content" rows="7" class="form-control" required>{{ old('content') }}</textarea>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Thumbnail Gambar (Opsional)</label>
                    <input type="file" name="thumbnail" class="form-control" accept="image/*">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status Publikasi</label>
                    <select name="status" class="form-select" required>
                        <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published</option>
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Artikel</button>
            <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
