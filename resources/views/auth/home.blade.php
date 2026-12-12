@extends('layouts.landing')

@section('title', 'Selamat Datang')

@push('styles')
<style>
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        min-height: 100vh;
        font-family: Arial, sans-serif;
        background: #f5f6f1;
    }

   
.home-container {
    width: 100%;
    max-width: 1500px;
    min-height: 100vh;
    margin: 0 auto;

    display: grid;
    grid-template-columns: 1.2fr 0.8fr;

    padding: 35px;
    gap: 0;
}

.home-left {
    background: #fff;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 55px 45px;
    border-radius: 18px 0 0 18px;
    min-width: 0;
    width: 100%;
}

.home-right {
    background:
        linear-gradient(rgba(8, 65, 39, .76),
                        rgba(8, 65, 39, .85)),
        url('{{ asset("template/img/background-sawit.jpg") }}');

    background-size: cover;
    background-position: center;

    color: white;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 55px;
    border-radius: 0 18px 18px 0;
    min-width: 0;
}

.home-heading {
    text-align: center;
    margin-bottom: 40px;
    width: 100%;
}

.home-heading h2 {
    color: #174d34;
    font-weight: 700;
    font-size: 30px;
    white-space: normal;
}

.home-heading p {
    color: #777;
    margin-top: 12px;
    line-height: 1.6;
}

.access-wrapper {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
    width: 100%;
    max-width: 700px;
}

.access-card {
    border: 1px solid #dce5dd;
    border-radius: 15px;
    padding: 30px 18px;
    text-align: center;
    background: white;
    transition: .3s;
    min-width: 0;
}

.access-card h4 {
    color: #174d34;
    font-weight: 700;
    font-size: 20px;
}

.access-card p {
    color: #777;
    font-size: 13px;
    min-height: 55px;
    line-height: 1.6;
}

.btn-access {
    display: block;
    background: #287447;
    color: white;
    padding: 12px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    line-height: 1.5;
}

@media (max-width: 850px) {
    .home-container {
        grid-template-columns: 1fr;
        padding: 15px;
    }

    .home-left {
        border-radius: 15px 15px 0 0;
        padding: 40px 20px;
    }

    .home-right {
        border-radius: 0 0 15px 15px;
        padding: 40px 30px;
    }
}

@media (max-width: 500px) {
    .access-wrapper {
        grid-template-columns: 1fr;
    }

    .home-heading h2 {
        font-size: 24px;
    }

    .home-right h1 {
        font-size: 28px;
    }
}

</style>
@endpush

@section('content')

<div class="home-container">

    <!-- BAGIAN KIRI -->
    <div class="home-left">

        <div class="home-heading">
            <h2>Silakan Pilih Hak Akses</h2>

            <p>
                Pilih peran Anda untuk masuk ke sistem
                monitoring dan perawatan kebun sawit.
            </p>
        </div>

        <div class="access-wrapper">

            <!-- ADMIN -->
            <div class="access-card">

                <div class="access-icon">
                    <i class="fas fa-user-gear"></i>
                </div>

                <h4>Administrator</h4>

                <p>
                    Kelola pengguna, data kebun, jadwal
                    perawatan, dan konfigurasi sistem.
                </p>

                <a href="{{ route('login') }}" class="btn-access">
                    <i class="fas fa-check-circle me-2"></i>
                    Pilih sebagai Administrator
                </a>

            </div>

            <!-- PELAKSANA -->
            <div class="access-card">

                <div class="access-icon">
                    <i class="fas fa-helmet-safety"></i>
                </div>

                <h4>Pelaksana</h4>

                <p>
                    Akses tugas harian, input data monitoring
                    dan laporan perawatan.
                </p>

                <a href="{{ route('pelaksana.login') }}" class="btn-access">
                    <i class="fas fa-check-circle me-2"></i>
                    Pilih sebagai Pelaksana
                </a>

            </div>

        </div>

    </div>

    <!-- BAGIAN KANAN -->
    <div class="home-right">

        <div class="brand-icon">
            <i class="fas fa-seedling"></i>
        </div>

        <h1>
            Sistem Monitoring dan Perawatan Kebun Sawit
        </h1>

        <p>
            Sistem cerdas untuk pengelolaan dan perawatan
            perkebunan kelapa sawit yang efisien,
            terintegrasi, dan berkelanjutan.
        </p>

        <div class="home-footer">
            &copy; {{ date('Y') }}
            Sistem Monitoring Kebun Sawit.
            All rights reserved.
        </div>

    </div>

</div>

@endsection
