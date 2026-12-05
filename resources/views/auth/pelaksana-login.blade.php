@extends('layouts.app')
@section('title', 'Login Pelaksana')
@section('content')
<div class="auth-card panel p-4">
    <h2 class="h4 mb-1">Login Pelaksana</h2>
    <p class="text-secondary small mb-4">Gunakan ID dan password dari Admin.</p>
    <form method="POST" action="{{ route('pelaksana.login.submit') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="id_pelaksana">ID Pelaksana</label>
            <input id="id_pelaksana" name="id_pelaksana" value="{{ old('id_pelaksana') }}" placeholder="PLK-001" class="form-control @error('id_pelaksana') is-invalid @enderror" autofocus required>
            @error('id_pelaksana')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <input id="password" type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-moss w-100">Masuk</button>
    </form>
    <hr>
    <div class="small"><a href="{{ route('login') }}">Saya admin</a></div>
</div>
@endsection