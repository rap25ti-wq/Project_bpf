
@extends('layouts.auth')

@section('title', 'Registrasi Admin')

@section('content')

<h2>Registrasi Administrator</h2>

<p class="auth-description">
    Silakan lengkapi formulir berikut untuk membuat
    akun Administrator baru.
</p>

<form method="POST" action="{{ route('admin.register.submit') }}">
    @csrf

    <!-- NAMA LENGKAP -->
    <div class="mb-3">
        <label class="form-label" for="name">
            Nama Lengkap
        </label>

        <div class="input-group">
            <span class="input-group-text">
                <i class="fas fa-user"></i>
            </span>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                class="form-control @error('name') is-invalid @enderror"
                placeholder="Masukkan nama lengkap"
                required>
        </div>

        @error('name')
            <div class="text-danger small mt-1">
                {{ $message }}
            </div>
        @enderror
    </div>

    <!-- USERNAME -->
    <div class="mb-3">
        <label class="form-label" for="username">
            Username
        </label>

        <div class="input-group">
            <span class="input-group-text">
                <i class="fas fa-at"></i>
            </span>

            <input
                type="text"
                id="username"
                name="username"
                value="{{ old('username') }}"
                class="form-control @error('username') is-invalid @enderror"
                placeholder="Masukkan username"
                required>
        </div>

        @error('username')
            <div class="text-danger small mt-1">
                {{ $message }}
            </div>
        @enderror
    </div>

    <!-- EMAIL -->
    <div class="mb-3">
        <label class="form-label" for="email">
            Email
        </label>

        <div class="input-group">
            <span class="input-group-text">
                <i class="far fa-envelope"></i>
            </span>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                class="form-control @error('email') is-invalid @enderror"
                placeholder="Masukkan alamat email"
                required>
        </div>

        @error('email')
            <div class="text-danger small mt-1">
                {{ $message }}
            </div>
        @enderror
    </div>

    <!-- PASSWORD -->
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
                class="form-control @error('password') is-invalid @enderror"
                placeholder="Minimal 8 karakter"
                required>
        </div>

        @error('password')
            <div class="text-danger small mt-1">
                {{ $message }}
            </div>
        @enderror
    </div>

    <!-- KONFIRMASI PASSWORD -->
    <div class="mb-4">
        <label class="form-label" for="password_confirmation">
            Konfirmasi Password
        </label>

        <div class="input-group">
            <span class="input-group-text">
                <i class="fas fa-lock"></i>
            </span>

            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                class="form-control"
                placeholder="Ulangi password"
                required>
        </div>
    </div>

    <!-- TOMBOL DAFTAR -->
    <button type="submit" class="btn btn-moss w-100">
        <i class="fas fa-user-plus me-2"></i>
        Daftar Akun Admin
    </button>

</form>

<!-- LINK LOGIN -->
<div class="auth-links mt-4">

    Sudah memiliki akun Admin?

    <a href="{{ route('login') }}">
        Login sekarang
    </a>

    <div class="auth-divider">
        Atau
    </div>

    <a href="{{ url('/') }}">
        <i class="fas fa-arrow-left me-1"></i>
        Kembali ke Beranda
    </a>

</div>

@endsection
