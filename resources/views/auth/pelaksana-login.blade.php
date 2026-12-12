
@extends('layouts.auth')

@section('title', 'Login Pelaksana')

@section('content')

<h2>Login Pelaksana</h2>

<p class="auth-description">
    Silakan masuk menggunakan ID Pelaksana dan password
    yang diberikan oleh Admin.
</p>

<form method="POST" action="{{ route('pelaksana.login.submit') }}">
    @csrf

    <div class="mb-3">
        <label class="form-label" for="id_pelaksana">
            ID Pelaksana
        </label>

        <div class="input-group">
            <span class="input-group-text">
                <i class="fas fa-id-card"></i>
            </span>

            <input
                type="text"
                id="id_pelaksana"
                name="id_pelaksana"
                value="{{ old('id_pelaksana') }}"
                class="form-control"
                placeholder="Contoh: PLK-001"
                required>
        </div>

        @error('id_pelaksana')
            <div class="text-danger small mt-1">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-4">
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
    </div>

    <button type="submit" class="btn btn-moss w-100">
        <i class="fas fa-sign-in-alt me-2"></i>
        Masuk sebagai Pelaksana
    </button>

</form>

<div class="auth-links mt-4">
    Bukan Pelaksana?
    <a href="{{ route('login') }}">
        Login sebagai Admin
    </a>
</div>

@endsection
