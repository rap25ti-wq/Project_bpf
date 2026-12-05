@extends('layouts.app')
@section('title', 'Akun Pelaksana')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Akun Pelaksana</h1>
    <a href="{{ route('admin.pelaksana.create') }}" class="btn btn-moss">Buat akun pelaksana</a>
</div>
<div class="panel"><div class="table-responsive">
<table class="table mb-0 align-middle">
    <thead><tr><th>ID</th><th>Nama</th><th>Kontak</th><th>Tugas (selesai/total)</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($list as $u)
        <tr>
            <td class="fw-semibold">{{ $u->id_pelaksana }}</td>
            <td>{{ $u->name }}</td>
            <td>{{ $u->phone ?: '-' }}</td>
            <td>{{ $u->selesai_count }} / {{ $u->assignments_count }}</td>
            <td><span class="badge text-bg-{{ $u->is_active ? 'success' : 'secondary' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
            <td class="text-end text-nowrap">
                <a href="{{ route('admin.pelaksana.edit', $u) }}" class="btn btn-sm btn-outline-moss">Edit</a>
                <form class="d-inline" method="POST" action="{{ route('admin.pelaksana.destroy', $u) }}" onsubmit="return confirm('Hapus akun {{ $u->id_pelaksana }}?')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button></form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada akun pelaksana.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $list->links('pagination::bootstrap-5') }}</div>
@endsection