@extends('layouts.panel')
@section('title', $schedule->exists ? 'Edit jadwal' : 'Buat jadwal')
@section('content')
@php($selected = old('users', $schedule->exists ? $schedule->assignments->pluck('user_id')->all() : []))
<h1 class="h3 mb-3">{{ $schedule->exists ? 'Edit jadwal perawatan' : 'Buat jadwal perawatan' }}</h1>
<form method="POST" class="panel p-4" style="max-width:780px"
      action="{{ $schedule->exists ? route('admin.schedules.update', $schedule) : route('admin.schedules.store') }}">
    @csrf
    @if($schedule->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="block_id">Blok kebun</label>
            <select id="block_id" name="block_id" class="form-select @error('block_id') is-invalid @enderror" required>
                <option value="">Pilih blok…</option>
                @foreach($blocks as $b)<option value="{{ $b->id }}" @selected(old('block_id', $schedule->block_id) == $b->id)>{{ $b->kode }} - {{ $b->nama }} ({{ $b->komoditas }})</option>@endforeach
            </select>
            @error('block_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="jenis">Jenis kegiatan</label>
            <select id="jenis" name="jenis" class="form-select @error('jenis') is-invalid @enderror" required>
                @foreach(\App\Models\Schedule::JENIS as $j)<option @selected(old('jenis', $schedule->jenis) === $j)>{{ $j }}</option>@endforeach
            </select>
        </div>
        <div class="col-12">
            <label class="form-label" for="judul">Nama kegiatan</label>
            <input id="judul" name="judul" value="{{ old('judul', $schedule->judul) }}" class="form-control @error('judul') is-invalid @enderror" required>
            @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label" for="instruksi">Instruksi kerja</label>
            <textarea id="instruksi" name="instruksi" rows="3" class="form-control">{{ old('instruksi', $schedule->instruksi) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="tanggal">Tanggal mulai</label>
            <input id="tanggal" type="date" name="tanggal" value="{{ old('tanggal', optional($schedule->tanggal)->format('Y-m-d')) }}" class="form-control @error('tanggal') is-invalid @enderror" required>
            @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="tenggat">Tenggat waktu</label>
            <input id="tenggat" type="date" name="tenggat" value="{{ old('tenggat', optional($schedule->tenggat)->format('Y-m-d')) }}" class="form-control @error('tenggat') is-invalid @enderror" required>
            @error('tenggat')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label">Tugaskan ke pelaksana</label>
            <div class="border rounded p-2 @error('users') border-danger @enderror">
                @forelse($pelaksana as $p)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="users[]" id="u{{ $p->id }}" value="{{ $p->id }}" @checked(in_array($p->id, $selected))>
                        <label class="form-check-label" for="u{{ $p->id }}">{{ $p->id_pelaksana }} – {{ $p->name }}</label>
                    </div>
                @empty
                    <div class="text-secondary small p-1">Belum ada pelaksana aktif. <a href="{{ route('admin.pelaksana.create') }}">Buat akun pelaksana</a> dulu.</div>
                @endforelse
            </div>
            @error('users')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            @if($schedule->exists)<div class="form-text">Pelaksana yang sudah menyelesaikan tugas tidak terpengaruh. Pelaksana lain akan menerima notifikasi pembaruan.</div>@endif
        </div>
    </div>
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-moss">Simpan jadwal</button>
        <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
@endsection