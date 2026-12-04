@extends('layouts.admin')

@section('title', 'Moderasi Komentar')

@section('content')
<div class="card border-0 shadow-sm col-md-6">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Edit & Moderasi Komentar</h5>
        <form action="{{ route('admin.comments.update', $comment) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Pembaca</label>
                <input type="text" name="reader_name" value="{{ old('reader_name', $comment->reader_name) }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email Pembaca</label>
                <input type="email" name="reader_email" value="{{ old('reader_email', $comment->reader_email) }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Isi Komentar</label>
                <textarea name="body" rows="4" class="form-control" required>{{ old('body', $comment->body) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Status Tampil</label>
                <select name="is_approved" class="form-select">
                    <option value="1" {{ $comment->is_approved ? 'selected' : '' }}>Tampilkan di Artikel</option>
                    <option value="0" {{ !$comment->is_approved ? 'selected' : '' }}>Sembunyikan</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('admin.comments.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
