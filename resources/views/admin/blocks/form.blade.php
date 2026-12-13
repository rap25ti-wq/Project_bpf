@extends('layouts.panel')
@section('title', $block->exists ? 'Edit blok' : 'Tambah blok')
@section('content')
<h1 class="h3 mb-3">{{ $block->exists ? 'Edit blok '.$block->kode : 'Tambah blok kebun' }}</h1>
<form method="POST" class="panel p-4" style="max-width:720px"
      action="{{ $block->exists ? route('admin.blocks.update', $block) : route('admin.blocks.store') }}">
    @csrf
    @if($block->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label" for="kode">Kode blok</label>
            <input id="kode" name="kode" value="{{ old('kode', $block->kode) }}" class="form-control @error('kode') is-invalid @enderror" required>
            @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-8">
            <label class="form-label" for="nama">Nama blok</label>
            <input id="nama" name="nama" value="{{ old('nama', $block->nama) }}" class="form-control @error('nama') is-invalid @enderror" required>
            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label" for="lokasi">Lokasi</label>
            <input id="lokasi" name="lokasi" value="{{ old('lokasi', $block->lokasi) }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="luas">Luas area (hektar)</label>
            <input id="luas" type="number" step="0.01" min="0" name="luas" value="{{ old('luas', $block->luas) }}" class="form-control @error('luas') is-invalid @enderror" required>
            @error('luas')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label" for="komoditas">Jenis tanaman</label>
            <input id="komoditas" name="komoditas" value="{{ old('komoditas', $block->komoditas) }}" class="form-control @error('komoditas') is-invalid @enderror" required>
            @error('komoditas')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label" for="status">Status</label>
            <select id="status" name="status" class="form-select">
                @foreach(\App\Models\Block::STATUS as $k => $l)
                    <option value="{{ $k }}" @selected(old('status', $block->status) === $k)>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12">
            <label class="form-label" for="catatan">Catatan</label>
            <textarea id="catatan" name="catatan" rows="3" class="form-control">{{ old('catatan', $block->catatan) }}</textarea>
        </div>
    </div>
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.blocks.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
@endsection