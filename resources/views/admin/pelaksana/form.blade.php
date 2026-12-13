@extends('layouts.panel')
@section('title', $user->exists ? 'Edit pelaksana' : 'Buat akun pelaksana')
@section('content')
<h1 class="h3 mb-3">{{ $user->exists ? 'Edit pelaksana '.$user->id_pelaksana : 'Buat akun pelaksana' }}</h1>
<form method="POST" class="panel p-4" style="max-width:620px"
      action="{{ $user->exists ? route('admin.pelaksana.update', $user) : route('admin.pelaksana.store') }}">
    @csrf
    @if($user->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-5">
            <label class="form-label" for="id_pelaksana">ID Pelaksana</label>
            <input id="id_pelaksana" name="id_pelaksana" value="{{ old('id_pelaksana', $user->id_pelaksana) }}" class="form-control @error('id_pelaksana') is-invalid @enderror" required>
            @error('id_pelaksana')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-7">
            <label class="form-label" for="name">Nama lengkap</label>
            <input id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="phone">No. kontak</label>
            <input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="password">Password {{ $user->exists ? '(kosongkan jika tidak diubah)' : '' }}</label>
            <input id="password" type="text" name="password" autocomplete="off" class="form-control @error('password') is-invalid @enderror" {{ $user->exists ? '' : 'required' }}>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="form-text">Min. 6 karakter. Berikan ke pelaksana bersama ID-nya.</div>
        </div>
        <div class="col-12">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" @checked(old('is_active', $user->is_active))>
                <label class="form-check-label" for="is_active">Akun aktif (bisa login)</label>
            </div>
        </div>
    </div>
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.pelaksana.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
@endsection