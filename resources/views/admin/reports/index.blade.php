
@extends('layouts.panel')

@section('title', 'Laporan Perawatan')

@section('content')

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Laporan Perawatan</h4>
            <p class="text-secondary small mb-0">
                Lihat dan cetak laporan aktivitas perawatan kebun.
            </p>
        </div>

        <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
            <i class="bi bi-file-earmark-bar-graph fs-4"></i>
        </div>
    </div>

    {{-- Filter Laporan --}}
    <div class="panel mb-4">

        <div class="panel-head">
            <i class="bi bi-funnel me-2 text-primary"></i>
            Filter Laporan
        </div>

        <div class="p-3">
            <form method="GET"
                  action="{{ route('admin.reports.index') }}"
                  id="filter">

                <div class="row g-3">

                    {{-- Tanggal Mulai --}}
                    <div class="col-6 col-md-2">
                        <label class="form-label small fw-semibold" for="from">
                            Dari Tanggal
                        </label>
                        <input
                            id="from"
                            type="date"
                            name="from"
                            value="{{ request('from') }}"
                            class="form-control"
                        >
                    </div>

                    {{-- Tanggal Akhir --}}
                    <div class="col-6 col-md-2">
                        <label class="form-label small fw-semibold" for="to">
                            Sampai Tanggal
                        </label>
                        <input
                            id="to"
                            type="date"
                            name="to"
                            value="{{ request('to') }}"
                            class="form-control"
                        >
                    </div>

                    {{-- Blok --}}
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold" for="block_id">
                            Blok Kebun
                        </label>

                        <select id="block_id" name="block_id" class="form-select">
                            <option value="">Semua Blok</option>

                            @foreach($blocks as $b)
                                <option value="{{ $b->id }}"
                                    @selected(request('block_id') == $b->id)>
                                    {{ $b->kode }} - {{ $b->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Pelaksana --}}
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold" for="user_id">
                            Pelaksana
                        </label>

                        <select id="user_id" name="user_id" class="form-select">
                            <option value="">Semua Pelaksana</option>

                            @foreach($pelaksana as $p)
                                <option value="{{ $p->id }}"
                                    @selected(request('user_id') == $p->id)>
                                    {{ $p->id_pelaksana }} - {{ $p->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Jenis --}}
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold" for="jenis">
                            Jenis Kegiatan
                        </label>

                        <select id="jenis" name="jenis" class="form-select">
                            <option value="">Semua Jenis</option>

                            @foreach($jenisList as $j)
                                <option value="{{ $j }}"
                                    @selected(request('jenis') === $j)>
                                    {{ $j }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                {{-- Tombol --}}
                <div class="d-flex flex-wrap gap-2 mt-4">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-2"></i>
                        Tampilkan Laporan
                    </button>

                    <a href="{{ route('admin.reports.index') }}"
                       class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise me-2"></i>
                        Reset
                    </a>

                    <a href="{{ route('admin.reports.pdf', request()->query()) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn btn-outline-primary ms-md-auto">
                        <i class="bi bi-file-earmark-pdf me-2"></i>
                        Unduh / Cetak PDF
                    </a>

                </div>

            </form>
        </div>
    </div>

    {{-- Tabel Laporan --}}
    <div class="panel">

        <div class="panel-head d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>
                <i class="bi bi-table me-2 text-primary"></i>
                Data Laporan Perawatan
            </span>

            <span class="badge bg-primary bg-opacity-10 text-primary">
                {{ $rows->count() }} Kegiatan Ditemukan
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th class="ps-3">No.</th>
                        <th>Tanggal Selesai</th>
                        <th>Blok</th>
                        <th>Jenis</th>
                        <th>Kegiatan</th>
                        <th>Pelaksana</th>
                        <th>Catatan</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($rows as $r)
                        <tr>
                            <td class="ps-3 text-secondary">
                                {{ $loop->iteration }}
                            </td>

                            <td class="text-nowrap small">
                                <div class="fw-semibold">
                                    {{ $r->completed_at->format('d/m/Y') }}
                                </div>
                                <div class="text-secondary">
                                    {{ $r->completed_at->format('H:i') }}
                                </div>
                            </td>

                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary">
                                    {{ $r->schedule->block->kode }}
                                </span>
                            </td>

                            <td>
                                <span class="small">
                                    {{ $r->schedule->jenis }}
                                </span>
                            </td>

                            <td class="fw-semibold">
                                {{ $r->schedule->judul }}
                            </td>

                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-person-circle text-secondary"></i>
                                    {{ $r->user->name }}
                                </div>
                            </td>

                            <td class="small text-secondary" style="max-width: 250px">
                                {{ $r->catatan ?: 'Tidak ada catatan' }}
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-file-earmark-x fs-1 text-secondary"></i>

                                <p class="text-secondary mt-2 mb-0">
                                    Tidak ada data untuk filter ini.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

@endsection
