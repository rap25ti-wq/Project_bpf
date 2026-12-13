
@extends('layouts.landing')

@section('title', 'Selamat Datang')

@push('styles')
<style>
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
        background: #eef0e7;
    }

    /* =========================
       BAGIAN UTAMA
    ========================= */

    .home-screen {
        width: 100%;
        min-height: 100vh;
        background: #eef0e7;
        overflow: hidden;
    }

    /* =========================
       BAGIAN HERO / ATAS
    ========================= */

    .home-intro {
        position: relative;
        min-height: 500px;
        padding: 35px 8% 40px;
        color: white;

        background:
            linear-gradient(
                90deg,
                rgba(4, 36, 25, .91),
                rgba(5, 48, 31, .76)
            ),
            url('{{ asset("template/img/background-sawit.jpg") }}');

        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;

        display: flex;
        flex-direction: column;
    }

    /* HEADER */

    .home-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid rgba(255,255,255,.15);
        padding-bottom: 20px;
    }

    .home-brand {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .home-brand-icon {
        color: #91d69d;
        font-size: 38px;
    }

    .home-brand-name {
        font-size: 21px;
        font-weight: 800;
        color: white;
    }

    .home-brand-description {
        color: #d4e4d8;
        font-size: 12px;
        margin-top: 3px;
    }

    .home-eyebrow {
        padding: 10px 22px;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 30px;
        background: rgba(255,255,255,.12);
        color: white;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    /* HERO CONTENT */

    .home-copy {
        max-width: 650px;
        margin-top: 65px;
        margin-bottom: 25px;
    }

    .home-copy h1 {
        font-size: clamp(38px, 4vw, 50px);
        font-weight: 900;
        line-height: 1.08;
        text-transform: uppercase;
        color: white;
        margin: 0 0 22px;
    }

    .home-copy h1 span {
        display: block;
        color: #9bd477;
    }

    .home-copy p {
        max-width: 620px;
        font-size: 16px;
        line-height: 1.8;
        color: #e6eee7;
        margin: 0;
    }

    .home-footer {
        margin-top: auto;
        padding-top: 10px;
        font-size: 12px;
        color: rgba(255,255,255,.75);
    }

    /* =========================
       BAGIAN BAWAH
    ========================= */

    .access-section {
        width: 100%;
        min-height: 245px;
        padding: 28px 8%;

        display: grid;
        grid-template-columns: .9fr 1.3fr .9fr;
        gap: 35px;
        align-items: center;

        background: #eef0e7;
    }

    /* KOTAK INFORMASI */

    .access-note {
        background: #fff;
        padding: 20px;
        border-radius: 13px;
        border: 1px solid #e0e4dc;
        box-shadow: 0 5px 18px rgba(0,0,0,.05);
    }

    .access-note-icon {
        color: #287447;
        font-size: 21px;
        margin-bottom: 12px;
    }

    .access-note p {
        color: #59635a;
        font-size: 12px;
        line-height: 1.6;
        margin: 0 0 8px;
    }

    .access-note p:last-child {
        margin-bottom: 0;
    }

    /* KARTU AKSES */

    .access-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .access-card {
        background: #fff;
        border: 1px solid #e1e5de;
        border-radius: 14px;
        padding: 22px 15px 18px;
        text-align: center;
        box-shadow: 0 5px 18px rgba(0,0,0,.06);
        transition: .3s ease;
    }

    .access-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0,0,0,.1);
    }

    .access-icon {
        width: 50px;
        height: 50px;
        margin: 0 auto 12px;
        border-radius: 50%;
        background: #edf4ed;
        color: #397a52;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 23px;
    }

    .access-card h3 {
        color: #303c32;
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 10px;
    }

    .access-card p {
        color: #68716a;
        font-size: 11px;
        line-height: 1.6;
        min-height: 55px;
        margin: 0 0 14px;
    }

    /* TOMBOL */

    .btn-access {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;

        width: 100%;
        padding: 10px 12px;

        background: #347d50;
        color: white;
        border-radius: 8px;

        text-decoration: none;
        font-size: 12px;
        font-weight: 700;

        transition: .3s;
    }

    .btn-access:hover {
        background: #205c39;
        color: white;
    }

    /* JUDUL HAK AKSES */

    .access-heading {
        text-align: left;
    }

    .mini-label {
        display: inline-block;
        padding: 7px 13px;
        background: #fff;
        border-radius: 30px;
        color: #526354;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .7px;
        margin-bottom: 12px;
    }

    .access-heading h2 {
        color: #304b38;
        font-size: 25px;
        font-weight: 800;
        margin: 0 0 12px;
    }

    .access-heading p {
        color: #68716a;
        font-size: 12px;
        line-height: 1.7;
        margin: 0;
    }

    /* =========================
       TABLET
    ========================= */

    @media (max-width: 1000px) {

        .home-intro {
            min-height: 460px;
            padding: 30px 5%;
        }

        .access-section {
            padding: 30px 5%;
            grid-template-columns: 1fr 1.5fr;
        }

        .access-heading {
            grid-column: 1 / -1;
            grid-row: 1;
            text-align: center;
        }

        .access-note {
            grid-column: 1;
        }

        .access-list {
            grid-column: 2;
        }
    }

    /* =========================
       MOBILE
    ========================= */

    @media (max-width: 600px) {

        .home-intro {
            min-height: 470px;
            padding: 25px 22px;
            background-position: center;
        }

        .home-header {
            align-items: flex-start;
            gap: 15px;
            flex-direction: column;
        }

        .home-brand-name {
            font-size: 19px;
        }

        .home-eyebrow {
            font-size: 10px;
            padding: 8px 13px;
        }

        .home-copy {
            margin-top: 45px;
        }

        .home-copy h1 {
            font-size: 34px;
        }

        .home-copy p {
            font-size: 13px;
        }

        .home-footer {
            font-size: 10px;
        }

        .access-section {
            display: flex;
            flex-direction: column;
            padding: 30px 20px;
            gap: 22px;
        }

        .access-heading {
            order: 1;
            text-align: center;
        }

        .access-list {
            order: 2;
            width: 100%;
            grid-template-columns: 1fr;
        }

        .access-note {
            order: 3;
            width: 100%;
        }

        .access-card {
            padding: 25px 20px;
        }

        .access-card p {
            min-height: auto;
        }
    }

</style>
@endpush


@section('content')

<main class="home-screen">

    {{-- BAGIAN ATAS --}}
    <section class="home-intro">

        {{-- HEADER --}}
        <div class="home-header">

            <div class="home-brand">

                <div class="home-brand-icon">
                    <i class="fas fa-seedling"></i>
                </div>

                <div>
                    <div class="home-brand-name">
                        KebunCare
                    </div>

                    <div class="home-brand-description">
                        Sistem Penjadwalan Perkebunan Sawit
                    </div>
                </div>

            </div>

            <div class="home-eyebrow">
                <i class="fas fa-leaf"></i>
                SISTEM INFORMASI PERKEBUNAN
            </div>

        </div>

        {{-- JUDUL --}}
        <div class="home-copy">

            <h1>
                Penjadwalan <br>
                Perawatan
                <span>Kebun Sawit</span>
            </h1>

            <p>
                Selamat datang di KebunCare. Kelola kegiatan
                operasional perkebunan, pantau aktivitas
                perawatan, dan tingkatkan efisiensi
                pengelolaan kebun kelapa sawit secara
                mudah dan terintegrasi.
            </p>

        </div>

        {{-- FOOTER --}}
        <div class="home-footer">
            &copy; {{ date('Y') }} KebunCare.
            Sistem Informasi Penjadwalan perawatan 
            Kebun Sawit. All rights reserved.
        </div>

    </section>


    {{-- BAGIAN BAWAH --}}
    <section class="access-section">

        {{-- INFORMASI KEAMANAN --}}
        <div class="access-note">

            <div class="access-note-icon">
                <i class="fas fa-shield-alt"></i>
            </div>

            <p>
                Gunakan akun sesuai hak akses yang diberikan.
            </p>

            <p>
                Data dan menu yang tersedia menyesuaikan
                peran Anda.
            </p>

        </div>


        {{-- KARTU PILIHAN AKSES --}}
        <div class="access-list">

            {{-- ADMINISTRATOR --}}
            <article class="access-card">

                <div class="access-icon">
                    <i class="fas fa-user-gear"></i>
                </div>

                <h3>Administrator</h3>

                <p>
                    Kelola pengguna, data blok kebun,
                    jadwal perawatan, dan laporan sistem.
                </p>

                <a href="{{ route('login') }}"
                   class="btn-access">

                    Masuk
                    <i class="fas fa-arrow-right"></i>

                </a>

            </article>


            {{-- PELAKSANA --}}
            <article class="access-card">

                <div class="access-icon">
                    <i class="fas fa-seedling"></i>
                </div>

                <h3>Pelaksana</h3>

                <p>
                    Lihat tugas harian, laporkan hasil
                    pekerjaan, dan unggah foto bukti.
                </p>

                <a href="{{ route('pelaksana.login') }}"
                   class="btn-access">

                    Masuk
                    <i class="fas fa-arrow-right"></i>

                </a>

            </article>

        </div>


        {{-- JUDUL HAK AKSES --}}
        <div class="access-heading">

            <span class="mini-label">
                SELAMAT DATANG
            </span>

            <h2>Pilih Hak Akses</h2>

            <p>
                Pilih peran Anda untuk melanjutkan
                ke sistem KebunCare.
            </p>

        </div>

    </section>

</main>

@endsection
