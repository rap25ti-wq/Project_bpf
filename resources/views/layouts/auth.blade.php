
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | Sistem Monitoring Kebun Sawit</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('template/css/bootstrap.min.css') }}">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;

            background:
                linear-gradient(
                    110deg,
                    rgba(0, 35, 20, 0.82),
                    rgba(0, 45, 25, 0.55)
                ),
                url('{{ asset("template/img/background-sawit.jpg") }}');

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 35px;
        }

        /* CONTAINER UTAMA */

        .auth-container {
            width: 100%;
            max-width: 1250px;
            min-height: 650px;

            display: grid;
            grid-template-columns: 1fr 480px;

            gap: 35px;
            align-items: center;
        }

        /* PANEL KIRI */

        .auth-left {
            color: white;
            padding: 35px;

            min-height: 600px;

            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* LOGO DAN BRAND */

        .brand {
            display: flex;
            align-items: center;
            gap: 15px;

            font-size: 18px;
            font-weight: 700;
            line-height: 1.4;
        }

        .brand i {
            font-size: 42px;
            color: #8de0a5;
        }

        /* KONTEN KIRI */

        .left-content {
            max-width: 650px;
            margin: 40px 0;
        }

        .left-label {
            display: inline-block;

            padding: 9px 18px;

            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.3);

            border-radius: 30px;

            font-size: 12px;
            letter-spacing: 1.5px;

            margin-bottom: 25px;
        }

        .left-content h1 {
            font-size: 48px;
            font-weight: 800;
            line-height: 1.25;

            margin-bottom: 25px;
        }

        .left-content p {
            max-width: 560px;

            color: #e1eee5;

            font-size: 16px;
            line-height: 1.9;
        }

        /* FOOTER KIRI */

        .auth-footer {
            font-size: 12px;
            color: rgba(255,255,255,0.75);
        }

        /* PANEL KANAN */

       .auth-right {
    width: 100%;
    min-height: 600px;

    padding: 45px 40px;

    display: flex;
    align-items: center;
    justify-content: center;

    /* Transparansi putih */
    background: rgba(255, 255, 255, 0.35);

    border: 1px solid rgba(255,255,255,0.35);
    border-radius: 20px;

    box-shadow: 0 20px 60px rgba(0,0,0,0.20);

    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
}

        /* ISI FORM */

        .auth-content {
            width: 100%;
            max-width: 420px;
        }

        /* TOMBOL KEMBALI */

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 12px;

            text-decoration: none;
            color: #263c32;

            margin-bottom: 35px;
            font-size: 13px;
        }

        .back-icon {
            width: 42px;
            height: 42px;

            display: flex;
            align-items: center;
            justify-content: center;

            border: 1px solid #ddd;
            border-radius: 10px;
        }

        .back-link:hover {
            color: #287451;
        }

        /* JUDUL FORM */
/* WARNA TEKS PANEL LOGIN */

.auth-content h2 {
    color: #000000;
}

.auth-description {
    color: #222222;
}

.form-label {
    color: #000000;
}

.form-check-label {
    color: #000000;
}

.back-link {
    color: #000000;
}

.back-link small {
    color: #444444 !important;
}

.auth-links {
    color: #222222;
}

.auth-links a {
    color: #176b42;
}

/* WARNA TEKS INPUT */

.form-control {
    color: #000000;
}

.form-control::placeholder {
    color: #666666;
    opacity: 1;
}

        .input-group-text {
            background: #f4f7f5;

            border-color: #dce2de;

            color: #668072;
        }

        /* TOMBOL LOGIN */

        .btn-moss {
            width: 100%;
            height: 49px;

            background: #287451;
            color: white;

            border: none;
            border-radius: 9px;

            font-size: 15px;
            font-weight: 600;

            transition: 0.3s;
        }

        .btn-moss:hover {
            background: #18583a;
            color: white;

            transform: translateY(-2px);
        }

        /* LINK */

        .auth-links {
            text-align: center;

            font-size: 13px;
            color: #777;
        }

        .auth-links a {
            color: #287451;

            text-decoration: none;
            font-weight: 600;
        }

        .auth-links a:hover {
            text-decoration: underline;
        }

        /* PEMBATAS */

        .auth-divider {
            display: flex;
            align-items: center;
            gap: 12px;

            color: #aaa;
            font-size: 12px;

            margin: 22px 0;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: "";

            flex: 1;
            height: 1px;

            background: #e5e9e6;
        }

        /* RESPONSIVE TABLET */

        @media (max-width: 1000px) {

            body {
                padding: 20px;
            }

            .auth-container {
                grid-template-columns: 1fr 420px;
                gap: 15px;
            }

            .left-content h1 {
                font-size: 36px;
            }

            .auth-left {
                padding: 20px;
            }

            .auth-right {
                padding: 35px 25px;
            }

        }

        /* RESPONSIVE HP */

        @media (max-width: 768px) {

            body {
                padding: 15px;
                background-attachment: scroll;
            }

            .auth-container {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .auth-left {
                min-height: 330px;
                padding: 25px;
            }

            .left-content {
                margin: 35px 0;
            }

            .left-content h1 {
                font-size: 32px;
            }

            .left-content p {
                font-size: 14px;
            }

            .auth-right {
                min-height: auto;
                padding: 35px 25px;
            }

            .back-link {
                margin-bottom: 25px;
            }

        }

        /* RESPONSIVE HP KECIL */

        @media (max-width: 400px) {

            .auth-left {
                min-height: 290px;
            }

            .left-content h1 {
                font-size: 27px;
            }

            .auth-right {
                padding: 30px 18px;
            }

            .auth-content h2 {
                font-size: 25px;
            }

        }

    </style>

    @stack('styles')

</head>

<body>

<div class="auth-container">

    <!-- PANEL KIRI -->

    <div class="auth-left">

        <!-- BRAND -->

        <div class="brand">

            <i class="fas fa-seedling"></i>

            <span>
                Sistem Penjadwalan<br>
                Perawatan Kebun Sawit
            </span>

        </div>


        <!-- KONTEN KIRI -->

        <div class="left-content">

            <span class="left-label">
                SISTEM INFORMASI PERKEBUNAN
            </span>

            <h1>
                PENJADWALAN <br>
                PERAWATAN<br>
                KEBUN SAWIT
            </h1>

            <p>
                Selamat datang di Sistem penjadwalan perawatan 
                Kebun Kelapa Sawit.

                Kelola kegiatan operasional perkebunan,
                pantau aktivitas perawatan, dan
                tingkatkan efisiensi pengelolaan kebun
                secara mudah dan terintegrasi.
            </p>

        </div>


        <!-- FOOTER -->

        <div class="auth-footer">

            &copy; {{ date('Y') }}
            Sistem penjadwalan perawatan Kebun Sawit.

            All rights reserved.

        </div>

    </div>


    <!-- PANEL KANAN -->

    <div class="auth-right">

        <div class="auth-content">

            <!-- TOMBOL KEMBALI -->

            <a href="{{ url('/') }}" class="back-link">

                <span class="back-icon">

                    <i class="fas fa-arrow-left"></i>

                </span>

                <span>

                    <strong>Kembali ke Beranda</strong>

                    <br>

                    <small class="text-secondary">
                        Pilih Hak Akses
                    </small>

                </span>

            </a>


            <!-- KONTEN LOGIN / REGISTER -->

            @yield('content')

        </div>

    </div>

</div>


<!-- JAVASCRIPT -->

<script src="{{ asset('template/js/main.js') }}"></script>

@stack('scripts')

</body>
</html>
