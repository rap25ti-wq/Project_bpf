@extends('layouts.app')
@section('title', 'Laporan Perawatan')
@section('content')
<h1 class="h3 mb-3">Laporan Perawatan</h1>
<form method="GET" class="panel p-3 mb-3" id="filter">
    <div class="row g-3 align-items-end">
        <div class="col-6 col-md-2"><label class="form-label small" for="from">Dari tanggal</label><input id="from" type="date" name="from" value="{{ request('from') }}" class="form-control"></div>
        <div class="col-6 col-md-2"><label class="form-label small" for="to">Sampai tanggal</label><input id="to" type="date" name="to" value="{{ request('to') }}" class="form-control"></div>
        <div class="col-md-3"><label class="form-label small" for="block_id">Blok kebun</label>
            <select id="block_id" name="block_id" class="form-select"><option value="">Semua</option>
                @foreach($blocks as $b)<option value="{{ $b->id }}" @selected(request('block_id') == $b->id)>{{ $b->kode }} - {{ $b->nama }}</option>@endforeach
            </select></div>
        <div class="col-md-3"><label class="form-label small" for="user_id">Pelaksana</label>
            <select id="user_id" name="user_id" class="form-select"><option value="">Semua</option>
                @foreach($pelaksana as $p)<option value="{{ $p->id }}" @selected(request('user_id') == $p->id)>{{ $p->id_pelaksana }} - {{ $p->name }}</option>@endforeach
            </select></div>
        <div class="col-md-2"><label class="form-label small" for="jenis">Jenis kegiatan</label>
            <select id="jenis" name="jenis" class="form-select"><option value="">Semua</option>
                @foreach($jenisList as $j)<option @selected(request('jenis') === $j)>{{ $j }}</option>@endforeach
            </select></div>
    </div>
    <div class="mt-3 d-flex flex-wrap gap-2">
        <button class="btn btn-moss">Tampilkan</button>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary">Reset</a>
        <a href="{{ route('admin.reports.pdf', request()->query()) }}" target="_blank" class="btn btn-outline-moss ms-md-auto">Unduh / cetak PDF</a>
    </div>
</form>

<div class="panel">
    <div class="panel-head">{{ $rows->count() }} kegiatan ditemukan</div>
    <div class="table-responsive">
    <table class="table mb-0 align-middle">
        <thead><tr><th>#</th><th>Tanggal selesai</th><th>Blok</th><th>Jenis</th><th>Kegiatan</th><th>Pelaksana</th><th>Catatan</th></tr></thead>
        <tbody>
        @forelse($rows as $r)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td class="small text-nowrap">{{ $r->completed_at->format('d/m/Y H:i') }}</td>
                <td>{{ $r->schedule->block->kode }}</td>
                <td>{{ $r->schedule->jenis }}</td>
                <td>{{ $r->schedule->judul }}</td>
                <td>{{ $r->user->name }}</td>
                <td class="small">{{ $r->catatan }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-secondary py-4">Tidak ada data untuk filter ini.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</div>
@endsection