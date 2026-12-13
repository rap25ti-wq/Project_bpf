@extends('layouts.panel')
@section('title', $schedule->judul)
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1">{{ $schedule->judul }}</h1>
        <span class="badge text-bg-{{ $schedule->status_color }}">{{ $schedule->status_label }}</span>
        <span class="text-secondary small ms-2">{{ $schedule->jenis }}</span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.schedules.edit', $schedule) }}" class="btn btn-outline-moss">Edit</a>
        <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="panel p-3">
            <dl class="mb-0">
                <dt class="small text-secondary">Blok</dt><dd>{{ $schedule->block->kode }} – {{ $schedule->block->nama }}</dd>
                <dt class="small text-secondary">Periode</dt><dd>{{ $schedule->tanggal->format('d/m/Y') }} – {{ $schedule->tenggat->format('d/m/Y') }}</dd>
                <dt class="small text-secondary">Instruksi</dt><dd class="mb-0">{!! nl2br(e($schedule->instruksi ?: '-')) !!}</dd>
            </dl>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-head">Progres pelaksana</div>
            <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead><tr><th>Pelaksana</th><th>Status</th><th>Selesai</th><th>Catatan</th><th>Foto</th></tr></thead>
                <tbody>
                @foreach($schedule->assignments as $a)
                    <tr>
                        <td>{{ $a->user->name }}<div class="small text-secondary">{{ $a->user->id_pelaksana }}</div></td>
                        <td><span class="badge text-bg-{{ $a->status === 'selesai' ? 'success' : 'secondary' }}">{{ ucfirst($a->status) }}</span></td>
                        <td class="small">{{ $a->completed_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        <td class="small">{{ $a->catatan ?: '-' }}</td>
                        <td>@if($a->foto_url)<a href="{{ $a->foto_url }}" target="_blank"><img src="{{ $a->foto_url }}" alt="Foto bukti" width="56" height="56" class="rounded object-fit-cover"></a>@else - @endif</td>
                    </tr>
                @endforeach
                </tbody>
            </table></div>
        </div>
    </div>
</div>
@endsection