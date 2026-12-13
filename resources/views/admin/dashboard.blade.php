
@extends('layouts.panel')

@section('title', 'Dashboard')

@section('content')

    {{-- Header Dashboard --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Dashboard Perawatan Kebun</h4>
            <p class="text-secondary small mb-0">
                Ringkasan aktivitas dan kondisi perawatan kebun.
            </p>
        </div>
        <a href="{{ route('admin.schedules.create') }}" class="btn btn-primary mt-3 mt-md-0">
            <i class="bi bi-plus-lg me-2"></i>Buat Jadwal
        </a>
    </div>

    {{-- Statistik --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['Total Blok', $stats['blocks'], 'bi-tree', 'primary'],
            ['Jadwal Aktif', $stats['aktif'], 'bi-calendar-check', 'success'],
            ['Jadwal Menunggu', $stats['menunggu'], 'bi-clock-history', 'warning'],
            ['Selesai Hari Ini', $stats['selesai_hari_ini'], 'bi-check-circle', 'info'],
            ['Pelaksana Aktif', $stats['pelaksana'], 'bi-people', 'secondary']
        ] as [$label, $value, $icon, $color])

            <div class="col-6 col-md-4 col-xl">
                <div class="panel p-3 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-secondary small">{{ $label }}</span>
                        <div class="rounded-3 bg-{{ $color }} bg-opacity-10 text-{{ $color }} p-2">
                            <i class="bi {{ $icon }} fs-5"></i>
                        </div>
                    </div>
                    <div class="stat-num">{{ $value }}</div>
                </div>
            </div>

        @endforeach
    </div>

    <div class="row g-3">

        {{-- Rekap Status --}}
        <div class="col-lg-5">
            <div class="panel h-100">
                <div class="panel-head">
                    <i class="bi bi-bar-chart-line me-2 text-primary"></i>
                    Rekap Status Perawatan
                </div>

                <div class="p-3">
                    @php($total = max($schedules->count(), 1))

                    @foreach($chart as $c)
                        <div class="mb-4">
                            <div class="d-flex justify-content-between small mb-2">
                                <span class="text-secondary">{{ $c['label'] }}</span>
                                <strong>{{ $c['count'] }}</strong>
                            </div>

                            <div class="progress rounded-pill" style="height: 9px">
                                <div
                                    class="progress-bar bg-{{ $c['color'] }} rounded-pill"
                                    style="width: {{ round($c['count'] / $total * 100) }}%">
                                </div>
                            </div>
                        </div>
                    @endforeach

                    @if($schedules->isEmpty())
                        <p class="text-secondary small mb-0">
                            Belum ada jadwal.
                            <a href="{{ route('admin.schedules.create') }}">Buat jadwal pertama</a>.
                        </p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Jadwal Terdekat --}}
        <div class="col-lg-7">
            <div class="panel h-100">
                <div class="panel-head d-flex justify-content-between align-items-center">
                    <span>
                        <i class="bi bi-calendar-event me-2 text-primary"></i>
                        Jadwal Terdekat
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Kegiatan</th>
                                <th>Blok</th>
                                <th>Tenggat</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($upcoming as $s)
                                <tr>
                                    <td class="ps-3">
                                        <a href="{{ route('admin.schedules.show', $s) }}"
                                           class="text-decoration-none fw-semibold">
                                            {{ $s->judul }}
                                        </a>
                                    </td>
                                    <td>{{ $s->block->kode }}</td>
                                    <td>{{ $s->tenggat->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge text-bg-{{ $s->status_color }}">
                                            {{ $s->status_label }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-4">
                                        Tidak ada jadwal aktif.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Riwayat Terbaru --}}
        <div class="col-12">
            <div class="panel">
                <div class="panel-head">
                    <i class="bi bi-clock-history me-2 text-primary"></i>
                    Riwayat Terbaru
                </div>

                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Waktu Selesai</th>
                                <th>Kegiatan</th>
                                <th>Blok</th>
                                <th>Pelaksana</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent as $r)
                                <tr>
                                    <td class="ps-3">
                                        {{ $r->completed_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="fw-semibold">
                                        {{ $r->schedule->judul }}
                                    </td>
                                    <td>{{ $r->schedule->block->kode }}</td>
                                    <td>
                                        <i class="bi bi-person-circle me-1 text-secondary"></i>
                                        {{ $r->user->name }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-4">
                                        Belum ada kegiatan yang diselesaikan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

@endsection
