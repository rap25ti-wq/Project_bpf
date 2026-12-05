@extends('layouts.app')
@section('title', 'Tugas Saya')
@section('content')
<h1 class="h3 mb-3">Tugas Saya</h1>
<ul class="nav nav-pills mb-3 gap-1">
    @foreach([null => 'Semua', 'baru' => 'Baru', 'menunggu' => 'Belum selesai', 'selesai' => 'Selesai'] as $k => $l)
        <li class="nav-item"><a class="nav-link {{ request('filter') == $k ? 'active bg-success' : 'text-success' }}" href="{{ route('pelaksana.tasks.index', $k ? ['filter' => $k] : []) }}">{{ $l }}</a></li>
    @endforeach
</ul>
<div class="vstack gap-3">
@forelse($items as $a)
    <a href="{{ route('pelaksana.tasks.show', $a) }}" class="panel p-3 text-decoration-none text-body">
        <div class="d-flex justify-content-between gap-2">
            <div>
                @if(is_null($a->read_at))<span class="badge text-bg-warning me-1">{{ $a->is_updated ? 'Diperbarui' : 'Baru' }}</span>@endif
                <strong>{{ $a->schedule->judul }}</strong>
                <div class="small text-secondary">{{ $a->schedule->jenis }} · Blok {{ $a->schedule->block->kode }} ({{ $a->schedule->block->nama }})</div>
            </div>
            <div class="text-end">
                <span class="badge text-bg-{{ $a->status === 'selesai' ? 'success' : 'secondary' }}">{{ $a->status === 'selesai' ? 'Selesai' : 'Belum selesai' }}</span>
                <div class="small text-secondary mt-1">Tenggat {{ $a->schedule->tenggat->format('d/m/Y') }}</div>
            </div>
        </div>
    </a>
@empty
    <div class="panel p-4 text-center text-secondary">Tidak ada tugas di kategori ini.</div>
@endforelse
</div>
<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection