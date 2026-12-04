@extends('layouts.admin')

@section('title', 'Moderasi Komentar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Moderasi Komentar Pembaca</h4>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Pembaca</th>
                    <th>Artikel</th>
                    <th>Komentar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($comments as $comment)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <div class="fw-semibold">{{ $comment->reader_name }}</div>
                        <small class="text-muted">{{ $comment->reader_email }}</small>
                    </td>
                    <td>{{ Str::limit($comment->article->title, 35) }}</td>
                    <td>{{ Str::limit($comment->body, 50) }}</td>
                    <td>
                        <span class="badge {{ $comment->is_approved ? 'bg-success' : 'bg-secondary' }}">
                            {{ $comment->is_approved ? 'Tampil' : 'Disembunyikan' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.comments.edit', $comment) }}" class="btn btn-warning btn-sm">Moderasi</a>
                        <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus komentar ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">Belum ada komentar masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $comments->links('pagination::bootstrap-5') }}</div>
@endsection
