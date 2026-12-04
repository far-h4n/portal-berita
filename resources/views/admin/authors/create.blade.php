@extends('layouts.admin')

@section('title', 'Tambah Penulis')

@section('content')
<div class="card border-0 shadow-sm col-md-6">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Tambah Penulis Baru</h5>
        <form action="{{ route('admin.authors.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Spesialisasi</label>
                <input type="text" name="specialization" value="{{ old('specialization') }}" class="form-control" placeholder="Contoh: Jurnalis Teknologi">
            </div>
            <div class="mb-3">
                <label class="form-label">Biografi Singkat</label>
                <textarea name="bio" rows="3" class="form-control">{{ old('bio') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.authors.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
