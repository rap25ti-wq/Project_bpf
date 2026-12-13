
@extends('layouts.panel')

@section('title', 'Dashboard Pelaksana')

@section('content')

    {{-- Header --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">
            Halo, {{ auth()->user()->name }}!
        </h4>
        <p class="text-secondary small mb-0">
            Selamat datang di dashboard pelaksana KebunCare.
            Berikut ringkasan aktivitas tugas kamu.
        </p>
    </div>

    {{-- Statistik Tugas --}}
    <div class="row g-3 mb-4">

        @foreach([
            ['Tugas Baru', $stats['baru'], 'baru', 'bi-bell', 'primary'],
            ['Belum Dikerjakan', $stats['menunggu'], 'menunggu', 'bi-clock-history', 'warning'],
            ['Sudah Selesai', $stats['selesai'], 'selesai', 'bi-check-circle', 'success']
        ] as [$label, $value, $filter, $icon, $color])

            <div class="col-12 col-md-4">
                <a href="{{ route('pelaksana.tasks.index', ['filter' => $filter]) }}"
                   class="panel p-3 h-100 d-block text-decoration-none">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-secondary small">{{ $label }}</span>

                        <div class="rounded-3 bg-{{ $color }} bg-opacity-10 text-{{ $color }} p-2">
                            <i class="bi {{ $icon }} fs-5"></i>
                        </div>
                    </div>

                    <div class="stat-num">{{ $value }}</div>

                    <div class="small text-primary mt-2">
                        Lihat tugas
                        <i class="bi bi-arrow-right ms-1"></i>
                    </div>

                </a>
            </div>

        @endforeach

    </div>

    {{-- Notifikasi --}}
    <div class="panel mb-4">

        <div class="panel-head d-flex justify-content-between align-items-center">
            <span>
                <i class="bi bi-bell me-2 text-primary"></i>
                Notifikasi
            </span>

            <span class="badge bg-primary bg-opacity-10 text-primary">
                {{ $notifications->count() }} Notifikasi
            </span>
        </div>

        <div>
            @forelse($notifications as $n)

                <a href="{{ route('pelaksana.tasks.show', $n) }}"
                   class="d-flex justify-content-between align-items-center gap-3 p-3 border-bottom text-decoration-none text-body">

                    <div class="d-flex align-items-start gap-3">

                        <div class="rounded-3 bg-warning bg-opacity-10 text-warning p-2">
                            <i class="bi bi-bell fs-5"></i>
                        </div>

                        <div>
                            <div class="mb-1">
                                <span class="badge text-bg-warning me-1">
                                    {{ $n->is_updated ? 'Diperbarui' : 'Tugas Baru' }}
                                </span>
                            </div>

                            <div class="fw-semibold">
                                {{ $n->schedule->judul }}
                            </div>

                            <div class="small text-secondary mt-1">
                                <i class="bi bi-geo-alt me-1"></i>
                                {{ $n->schedule->block->kode }}

                                <span class="mx-1">·</span>

                                <i class="bi bi-calendar3 me-1"></i>
                                Tenggat {{ $n->schedule->tenggat->format('d/m/Y') }}
                            </div>
                        </div>

                    </div>

                    <span class="small text-primary text-nowrap">
                        Buka <i class="bi bi-arrow-right"></i>
                    </span>

                </a>

            @empty

                <div class="text-center py-5">
                    <i class="bi bi-bell-slash fs-1 text-secondary"></i>
                    <p class="text-secondary mt-2 mb-0">
                        Tidak ada notifikasi baru.
                    </p>
                </div>

            @endforelse
        </div>

    </div>

    {{-- Tenggat Terdekat --}}
    <div class="panel">

        <div class="panel-head d-flex justify-content-between align-items-center">
            <span>
                <i class="bi bi-calendar-event me-2 text-primary"></i>
                Tenggat Terdekat
            </span>

            <a href="{{ route('pelaksana.tasks.index') }}"
               class="small text-decoration-none">
                Lihat Semua
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Kegiatan</th>
                        <th>Blok Kebun</th>
                        <th class="text-end pe-3">Tenggat</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($upcoming as $u)

                        <tr>
                            <td class="ps-3">
                                <a class="fw-semibold text-decoration-none"
                                   href="{{ route('pelaksana.tasks.show', $u) }}">
                                    {{ $u->schedule->judul }}
                                </a>
                            </td>

                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary">
                                    {{ $u->schedule->block->kode }}
                                </span>
                            </td>

                            <td class="text-end pe-3 small">
                                <i class="bi bi-calendar3 me-1 text-secondary"></i>
                                {{ $u->schedule->tenggat->format('d/m/Y') }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="text-center py-5">
                                <i class="bi bi-check-circle fs-1 text-success"></i>
                                <p class="text-secondary mt-2 mb-0">
                                    Semua tugas sudah selesai.
                                </p>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

@endsection
