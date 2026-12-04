@extends('layouts.admin')

@section('title', 'Kelola Penulis')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Daftar Penulis / Jurnalis</h4>
    <a href="{{ route('admin.authors.create') }}" class="btn btn-primary btn-sm">+ Tambah Penulis</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Spesialisasi</th>
                    <th>Artikel</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($authors as $author)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $author->name }}</td>
                    <td>{{ $author->email }}</td>
                    <td>{{ $author->specialization ?? '-' }}</td>
                    <td>{{ $author->articles_count }}</td>
                    <td>
                        <a href="{{ route('admin.authors.edit', $author) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.authors.destroy', $author) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus penulis ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">Belum ada data penulis.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $authors->links('pagination::bootstrap-5') }}</div>
@endsection
