@extends('layouts.app')
@section('title', 'Riwayat Perawatan')
@section('content')
<h1 class="h3 mb-3">Riwayat Perawatan</h1>
<form class="mb-3"><div class="input-group" style="max-width:460px">
    <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kegiatan, blok, atau pelaksana">
    <button class="btn btn-outline-moss">Cari</button>
</div></form>
<div class="panel"><div class="table-responsive">
<table class="table mb-0 align-middle">
    <thead><tr><th>Selesai</th><th>Kegiatan</th><th>Blok</th><th>Pelaksana</th><th>Catatan</th><th>Bukti</th></tr></thead>
    <tbody>
    @forelse($items as $i)
        <tr>
            <td class="small text-nowrap">{{ $i->completed_at->format('d/m/Y H:i') }}</td>
            <td>{{ $i->schedule->judul }}<div class="small text-secondary">{{ $i->schedule->jenis }}</div></td>
            <td>{{ $i->schedule->block->kode }}</td>
            <td>{{ $i->user->name }}<div class="small text-secondary">{{ $i->user->id_pelaksana }}</div></td>
            <td class="small" style="max-width:260px">{{ $i->catatan }}</td>
            <td>@if($i->foto_url)<a href="{{ $i->foto_url }}" target="_blank"><img src="{{ $i->foto_url }}" alt="Foto bukti" width="56" height="56" class="rounded object-fit-cover"></a>@endif</td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada riwayat.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection