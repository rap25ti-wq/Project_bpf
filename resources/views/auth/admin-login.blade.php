
@extends('layouts.auth')

@section('title', 'Login Admin')

@section('content')

<h2>Login Administrator</h2>

<p class="auth-description">
    Silakan masuk menggunakan email atau username
    dan password akun Admin Anda.
</p>

<form method="POST" action="{{ route('admin.login.submit') }}">
    @csrf

    <div class="mb-3">

        <label class="form-label" for="login">
            Email atau Username
        </label>

        <div class="input-group">
            <span class="input-group-text">
                <i class="far fa-envelope"></i>
            </span>

            <input
                type="text"
                id="login"
                name="login"
                value="{{ old('login') }}"
                class="form-control @error('login') is-invalid @enderror"
                placeholder="Masukkan email atau username"
                autofocus
                required>
        </div>

        @error('login')
            <div class="text-danger small mt-1">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="mb-3">

        <label class="form-label" for="password">
            Password
        </label>

        <div class="input-group">
            <span class="input-group-text">
                <i class="fas fa-lock"></i>
            </span>

            <input
                type="password"
                id="password"
                name="password"
                class="form-control"
                placeholder="Masukkan password"
                required>
        </div>

        @error('password')
            <div class="text-danger small mt-1">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div class="form-check">
            <input
                class="form-check-input"
                type="checkbox"
                name="remember"
                id="remember">

            <label class="form-check-label small" for="remember">
                Ingat saya
            </label>
        </div>

    </div>

    <button type="submit" class="btn btn-moss w-100">
        <i class="fas fa-sign-in-alt me-2"></i>
        Masuk sebagai Admin
    </button>

</form>

<div class="auth-links mt-3">

    Belum memiliki akun Admin?
    <a href="{{ route('admin.register') }}">
        Daftar sekarang
    </a>

    <div class="auth-divider">
        Atau
    </div>

    Bukan Administrator?
    <a href="{{ route('pelaksana.login') }}">
        Login sebagai Pelaksana
    </a>

</div>

@endsection
