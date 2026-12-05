@extends('layouts.app')
@section('title', 'Registrasi Admin')
@section('content')
<div class="auth-card panel p-4">
    <h2 class="h4 mb-4">Registrasi Admin</h2>
    <form method="POST" action="{{ route('admin.register.submit') }}">
        @csrf
        @foreach([['name','Nama lengkap','text'],['username','Username','text'],['email','Email','email'],['password','Password (min. 8 karakter)','password'],['password_confirmation','Ulangi password','password']] as [$f,$l,$t])
            <div class="mb-3">
                <label class="form-label" for="{{ $f }}">{{ $l }}</label>
                <input id="{{ $f }}" type="{{ $t }}" name="{{ $f }}" value="{{ $t === 'password' ? '' : old($f) }}" class="form-control @error($f) is-invalid @enderror" required>
                @error($f)<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        @endforeach
        <button class="btn btn-moss w-100">Daftar</button>
    </form>
    <div class="small mt-3"><a href="{{ route('login') }}">Sudah punya akun? Masuk</a></div>
</div>
@endsection