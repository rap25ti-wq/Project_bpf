@extends('layouts.app')
@section('title', 'Blok Kebun')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Blok Kebun</h1>
    <a href="{{ route('admin.blocks.create') }}" class="btn btn-moss">Tambah blok</a>
</div>
<form class="mb-3"><div class="input-group" style="max-width:420px">
    <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kode, nama, atau komoditas">
    <button class="btn btn-outline-moss">Cari</button>
</div></form>
<div class="panel"><div class="table-responsive">
<table class="table mb-0 align-middle">
    <thead><tr><th>Kode</th><th>Nama / lokasi</th><th>Luas (ha)</th><th>Komoditas</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($blocks as $b)
        <tr>
            <td class="fw-semibold">{{ $b->kode }}</td>
            <td>{{ $b->nama }}<div class="small text-secondary">{{ $b->lokasi }}</div></td>
            <td>{{ number_format($b->luas, 2, ',', '.') }}</td>
            <td>{{ $b->komoditas }}</td>
            <td><span class="badge text-bg-light border">{{ \App\Models\Block::STATUS[$b->status] ?? $b->status }}</span></td>
            <td class="text-end text-nowrap">
                <a href="{{ route('admin.blocks.edit', $b) }}" class="btn btn-sm btn-outline-moss">Edit</a>
                <form class="d-inline" method="POST" action="{{ route('admin.blocks.destroy', $b) }}" onsubmit="return confirm('Hapus blok {{ $b->kode }}?')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button></form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada blok kebun.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $blocks->links('pagination::bootstrap-5') }}</div>
@endsection