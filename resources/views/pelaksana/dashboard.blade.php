@extends('layouts.app')
@section('title', 'Dashboard Pelaksana')
@section('content')
<h1 class="h3 mb-4">Halo, {{ auth()->user()->name }}</h1>
<div class="row g-3 mb-4">
    @foreach([['Tugas baru',$stats['baru'],'baru'],['Belum dikerjakan',$stats['menunggu'],'menunggu'],['Sudah selesai',$stats['selesai'],'selesai']] as [$l,$v,$f])
        <div class="col-4"><a href="{{ route('pelaksana.tasks.index', ['filter' => $f]) }}" class="panel p-3 d-block text-decoration-none h-100">
            <div class="stat-num">{{ $v }}</div><div class="text-secondary small mt-2">{{ $l }}</div></a></div>
    @endforeach
</div>

<div class="panel mb-3">
    <div class="panel-head">Notifikasi</div>
    @forelse($notifications as $n)
        <a href="{{ route('pelaksana.tasks.show', $n) }}" class="d-flex justify-content-between align-items-center gap-3 px-3 py-3 border-bottom text-decoration-none text-body">
            <div>
                <span class="badge text-bg-warning me-1">{{ $n->is_updated ? 'Diperbarui' : 'Tugas baru' }}</span>
                <strong>{{ $n->schedule->judul }}</strong>
                <div class="small text-secondary">{{ $n->schedule->block->kode }} · tenggat {{ $n->schedule->tenggat->format('d/m/Y') }}</div>
            </div>
            <span class="text-secondary small">Buka</span>
        </a>
    @empty
        <div class="p-4 text-center text-secondary">Tidak ada notifikasi baru.</div>
    @endforelse
</div>

<div class="panel">
    <div class="panel-head">Tenggat terdekat</div>
    <div class="table-responsive"><table class="table mb-0 align-middle">
        <tbody>
        @forelse($upcoming as $u)
            <tr>
                <td><a class="text-decoration-none" href="{{ route('pelaksana.tasks.show', $u) }}">{{ $u->schedule->judul }}</a></td>
                <td>{{ $u->schedule->block->kode }}</td>
                <td class="text-end small">{{ $u->schedule->tenggat->format('d/m/Y') }}</td>
            </tr>
        @empty
            <tr><td class="text-center text-secondary py-4">Semua tugas sudah selesai.</td></tr>
        @endforelse
        </tbody></table></div>
</div>
@endsection