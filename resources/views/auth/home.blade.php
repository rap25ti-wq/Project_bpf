@extends('layouts.app')
@section('title', 'Selamat datang')
@section('content')
<div class="text-center py-5" style="max-width:640px;margin:0 auto">
    <h1 class="display-5 fw-bold" style="color:var(--moss)">Sistem Manajemen dan Perawatan Kebun</h1>
    <p class="lead text-secondary mt-3">Atur blok, jadwalkan perawatan, dan pantau hasil kerja pelaksana di lapangan.</p>
    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center mt-4">
        <a href="{{ route('login') }}" class="btn btn-moss btn-lg">Masuk sebagai Admin</a>
        <a href="{{ route('pelaksana.login') }}" class="btn btn-outline-moss btn-lg">Masuk sebagai Pelaksana</a>
    </div>
</div>
@endsection