@extends('layouts.app')
@section('title', 'Login Admin')
@section('content')
<div class="auth-card panel p-4">
    <h2 class="h4 mb-1">Login Admin</h2>
    <p class="text-secondary small mb-4">Masuk dengan email atau username.</p>
    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="login">Email atau username</label>
            <input id="login" name="login" value="{{ old('login') }}" class="form-control @error('login') is-invalid @enderror" autofocus required>
            @error('login')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Ingat saya</label></div>
        <button class="btn btn-moss w-100">Masuk</button>
    </form>
    <hr>
    <div class="small d-flex justify-content-between">
        <a href="{{ route('admin.register') }}">Daftar akun admin</a>
        <a href="{{ route('pelaksana.login') }}">Saya pelaksana</a>
    </div>
</div>
@endsection