<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Perawatan Kebun') · Kebun</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700&family=Public+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --moss:#2f4a3a; --moss-2:#3e6149; --soil:#7a5c3e; --leaf:#8fb339; --bg:#f2f4ee; --bs-body-font-family:'Public Sans',system-ui,sans-serif; }
        body { background:var(--bg); color:#26302a; }
        h1,h2,h3,h4,h5,.brand { font-family:'Bricolage Grotesque',sans-serif; letter-spacing:-.01em; }
        .topbar { background:var(--moss); }
        .topbar .nav-link { color:#d5e2d2; border-radius:.4rem; padding:.4rem .8rem; }
        .topbar .nav-link:hover { color:#fff; background:rgba(255,255,255,.08); }
        .topbar .nav-link.active { color:#fff; background:var(--moss-2); }
        .brand { color:#fff; font-size:1.2rem; text-decoration:none; }
        .btn-moss { --bs-btn-bg:var(--moss); --bs-btn-border-color:var(--moss); --bs-btn-color:#fff; --bs-btn-hover-bg:var(--moss-2); --bs-btn-hover-border-color:var(--moss-2); --bs-btn-hover-color:#fff; --bs-btn-active-bg:var(--moss-2); --bs-btn-active-color:#fff; }
        .btn-outline-moss { --bs-btn-color:var(--moss); --bs-btn-border-color:var(--moss); --bs-btn-hover-bg:var(--moss); --bs-btn-hover-border-color:var(--moss); --bs-btn-hover-color:#fff; }
        .panel { background:#fff; border:1px solid #dfe5da; border-radius:.6rem; }
        .panel-head { padding:.9rem 1.1rem; border-bottom:1px solid #e8ede4; font-weight:600; }
        .stat-num { font-family:'Bricolage Grotesque',sans-serif; font-size:2.1rem; line-height:1; font-weight:700; color:var(--moss); }
        .table > :not(caption) > * > * { padding:.7rem 1rem; }
        .table thead th { background:#f7f9f4; font-weight:600; color:#4a5a4e; font-size:.88rem; border-bottom-width:1px; }
        .auth-card { max-width:430px; margin:4rem auto; }
        :focus-visible { outline:3px solid #8fb339; outline-offset:2px; }
        @media print { .topbar,.no-print { display:none !important; } }
    </style>
</head>
<body>
@auth
    @php($me = auth()->user())
    <nav class="topbar navbar navbar-expand-lg navbar-dark no-print">
        <div class="container">
            <a class="brand me-4" href="{{ route('home') }}">Kebun<span style="color:var(--leaf)">Care</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav me-auto gap-1">
                    @if($me->isAdmin())
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.blocks.*') ? 'active' : '' }}" href="{{ route('admin.blocks.index') }}">Blok Kebun</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.schedules.*') ? 'active' : '' }}" href="{{ route('admin.schedules.index') }}">Jadwal</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.pelaksana.*') ? 'active' : '' }}" href="{{ route('admin.pelaksana.index') }}">Pelaksana</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.history') ? 'active' : '' }}" href="{{ route('admin.history') }}">Riwayat</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">Laporan</a></li>
                    @else
                        @php($unread = $me->assignments()->whereNull('read_at')->count())
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('pelaksana.dashboard') ? 'active' : '' }}" href="{{ route('pelaksana.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pelaksana.tasks.*') ? 'active' : '' }}" href="{{ route('pelaksana.tasks.index') }}">
                                Tugas Saya
                                @if($unread > 0)<span class="badge rounded-pill text-bg-warning ms-1">{{ $unread }} baru</span>@endif
                            </a>
                        </li>
                    @endif
                </ul>
                <div class="d-flex align-items-center gap-3 text-white-50 small">
                    <span>{{ $me->name }} <span class="text-white">({{ $me->isAdmin() ? 'Admin' : $me->id_pelaksana }})</span></span>
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="btn btn-sm btn-outline-light">Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
@endauth

<main class="container py-4">
    @if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>@endif
    @if(session('error'))<div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>@endif
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>