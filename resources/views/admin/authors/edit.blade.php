@extends('layouts.admin')

@section('title', 'Edit Penulis')

@section('content')
<div class="card border-0 shadow-sm col-md-6">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Edit Data Penulis</h5>
        <form action="{{ route('admin.authors.update', $author) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $author->name) }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email', $author->email) }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Spesialisasi</label>
                <input type="text" name="specialization" value="{{ old('specialization', $author->specialization) }}" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Biografi Singkat</label>
                <textarea name="bio" rows="3" class="form-control">{{ old('bio', $author->bio) }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('admin.authors.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
