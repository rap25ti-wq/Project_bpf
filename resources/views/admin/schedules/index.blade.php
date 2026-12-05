@extends('layouts.app')
@section('title', 'Jadwal Perawatan')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Jadwal Perawatan</h1>
    <a href="{{ route('admin.schedules.create') }}" class="btn btn-moss">Buat jadwal</a>
</div>
<form class="row g-2 mb-3">
    <div class="col-sm-4 col-md-3">
        <select name="block_id" class="form-select" onchange="this.form.submit()">
            <option value="">Semua blok</option>
            @foreach($blocks as $b)<option value="{{ $b->id }}" @selected(request('block_id') == $b->id)>{{ $b->kode }} - {{ $b->nama }}</option>@endforeach
        </select>
    </div>
    <div class="col-sm-4 col-md-3">
        <select name="jenis" class="form-select" onchange="this.form.submit()">
            <option value="">Semua jenis</option>
            @foreach(\App\Models\Schedule::JENIS as $j)<option @selected(request('jenis') === $j)>{{ $j }}</option>@endforeach
        </select>
    </div>
    <div class="col-sm-4 col-md-3">
        <select name="status" class="form-select" onchange="this.form.submit()">
            <option value="">Semua status</option>
            @foreach(\App\Models\Schedule::STATUS_LABEL as $k => $l)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $l }}</option>@endforeach
        </select>
    </div>
</form>
<div class="panel"><div class="table-responsive">
<table class="table mb-0 align-middle">
    <thead><tr><th>Kegiatan</th><th>Blok</th><th>Periode</th><th>Pelaksana</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($schedules as $s)
        <tr>
            <td><a class="fw-semibold text-decoration-none" href="{{ route('admin.schedules.show', $s) }}">{{ $s->judul }}</a><div class="small text-secondary">{{ $s->jenis }}</div></td>
            <td>{{ $s->block->kode }}</td>
            <td class="small">{{ $s->tanggal->format('d/m/Y') }} – {{ $s->tenggat->format('d/m/Y') }}</td>
            <td class="small">{{ $s->assignments->map(fn($a) => $a->user->name)->join(', ') }}</td>
            <td><span class="badge text-bg-{{ $s->status_color }}">{{ $s->status_label }}</span></td>
            <td class="text-end text-nowrap">
                <a href="{{ route('admin.schedules.edit', $s) }}" class="btn btn-sm btn-outline-moss">Edit</a>
                <form class="d-inline" method="POST" action="{{ route('admin.schedules.destroy', $s) }}" onsubmit="return confirm('Hapus jadwal ini?')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button></form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada jadwal yang sesuai.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $schedules->links('pagination::bootstrap-5') }}</div>
@endsection