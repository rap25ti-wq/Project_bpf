@extends('layouts.panel')
@section('title', $assignment->schedule->judul)
@section('content')
@php($s = $assignment->schedule)
<a href="{{ route('pelaksana.tasks.index') }}" class="small text-decoration-none">← Kembali ke daftar tugas</a>
<div class="row g-3 mt-1">
    <div class="col-lg-6">
        <div class="panel p-4">
            <h1 class="h4">{{ $s->judul }}</h1>
            <span class="badge text-bg-{{ $assignment->status === 'selesai' ? 'success' : 'secondary' }} mb-3">{{ $assignment->status === 'selesai' ? 'Selesai' : 'Belum selesai' }}</span>
            <dl class="mb-0">
                <dt class="small text-secondary">Jenis kegiatan</dt><dd>{{ $s->jenis }}</dd>
                <dt class="small text-secondary">Blok kebun</dt><dd>{{ $s->block->kode }} – {{ $s->block->nama }}<br><span class="small text-secondary">{{ $s->block->lokasi }} · {{ $s->block->komoditas }} · {{ number_format($s->block->luas, 2, ',', '.') }} ha</span></dd>
                <dt class="small text-secondary">Jadwal</dt><dd>{{ $s->tanggal->format('d/m/Y') }} sampai {{ $s->tenggat->format('d/m/Y') }}</dd>
                <dt class="small text-secondary">Instruksi</dt><dd class="mb-0">{!! nl2br(e($s->instruksi ?: 'Tidak ada instruksi khusus.')) !!}</dd>
            </dl>
        </div>
    </div>
    <div class="col-lg-6">
        @if($assignment->status === 'selesai')
            <div class="panel p-4">
                <h2 class="h5">Hasil kerja</h2>
                <p class="small text-secondary">Diselesaikan {{ $assignment->completed_at->format('d/m/Y H:i') }}</p>
                <p>{!! nl2br(e($assignment->catatan)) !!}</p>
                @if($assignment->foto_url)<a href="{{ $assignment->foto_url }}" target="_blank"><img src="{{ $assignment->foto_url }}" alt="Foto bukti" class="img-fluid rounded"></a>@endif
            </div>
        @else
            <form method="POST" action="{{ route('pelaksana.tasks.complete', $assignment) }}" enctype="multipart/form-data" class="panel p-4">
                @csrf
                <h2 class="h5 mb-3">Tandai selesai</h2>
                <div class="mb-3">
                    <label class="form-label" for="catatan">Catatan hasil kerja / kondisi lapangan</label>
                    <textarea id="catatan" name="catatan" rows="4" class="form-control @error('catatan') is-invalid @enderror" required>{{ old('catatan') }}</textarea>
                    @error('catatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="foto">Foto bukti</label>
                    <input id="foto" type="file" name="foto" accept="image/png,image/jpeg" class="form-control @error('foto') is-invalid @enderror" required>
                    @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text">Format JPG atau PNG, maksimal 2 MB.</div>
                </div>
                <button class="btn btn-moss w-100">Simpan sebagai selesai</button>
            </form>
        @endif
    </div>
</div>
@endsection