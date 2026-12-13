
@extends('layouts.panel')

@section('title', 'Tugas Saya')

@section('content')

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tugas Saya</h4>
            <p class="text-secondary small mb-0">
                Lihat dan kelola tugas perawatan kebun yang diberikan kepada kamu.
            </p>
        </div>

        <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
            <i class="bi bi-list-task fs-4"></i>
        </div>
    </div>

    {{-- Filter Tugas --}}
    <div class="panel mb-4">
        <div class="panel-head">
            <i class="bi bi-funnel me-2 text-primary"></i>
            Filter Tugas
        </div>

        <div class="p-3">
            <ul class="nav nav-pills flex-wrap gap-2">

                @foreach([
                    null => 'Semua',
                    'baru' => 'Baru',
                    'menunggu' => 'Belum Selesai',
                    'selesai' => 'Selesai'
                ] as $k => $label)

                    <li class="nav-item">
                        <a
                            class="nav-link {{ request('filter') == $k ? 'active' : 'text-secondary' }}"
                            href="{{ route('pelaksana.tasks.index', $k ? ['filter' => $k] : []) }}"
                        >
                            @if($k === 'baru')
                                <i class="bi bi-bell me-1"></i>
                            @elseif($k === 'menunggu')
                                <i class="bi bi-clock me-1"></i>
                            @elseif($k === 'selesai')
                                <i class="bi bi-check-circle me-1"></i>
                            @else
                                <i class="bi bi-grid me-1"></i>
                            @endif

                            {{ $label }}
                        </a>
                    </li>

                @endforeach

            </ul>
        </div>
    </div>

    {{-- Daftar Tugas --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Daftar Tugas</h6>

        <span class="badge bg-primary bg-opacity-10 text-primary">
            {{ $items->total() }} Tugas
        </span>
    </div>

    <div class="vstack gap-3">

        @forelse($items as $a)

            <a
                href="{{ route('pelaksana.tasks.show', $a) }}"
                class="panel p-3 p-md-4 text-decoration-none text-body"
            >

                <div class="d-flex flex-wrap justify-content-between gap-3">

                    {{-- Informasi Tugas --}}
                    <div class="d-flex gap-3">

                        <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3 align-self-start">
                            <i class="bi bi-clipboard-check fs-4"></i>
                        </div>

                        <div>

                            <div class="mb-2">

                                @if(is_null($a->read_at))
                                    <span class="badge text-bg-warning me-1">
                                        <i class="bi bi-bell me-1"></i>
                                        {{ $a->is_updated ? 'Diperbarui' : 'Tugas Baru' }}
                                    </span>
                                @endif

                            </div>

                            <h6 class="fw-bold mb-1">
                                {{ $a->schedule->judul }}
                            </h6>

                            <div class="small text-secondary mb-2">
                                {{ $a->schedule->jenis }}
                            </div>

                            <div class="d-flex flex-wrap gap-3 small text-secondary">

                                <span>
                                    <i class="bi bi-geo-alt me-1"></i>
                                    {{ $a->schedule->block->kode }}
                                    ({{ $a->schedule->block->nama }})
                                </span>

                                <span>
                                    <i class="bi bi-calendar3 me-1"></i>
                                    Tenggat:
                                    {{ $a->schedule->tenggat->format('d/m/Y') }}
                                </span>

                            </div>

                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="d-flex flex-column align-items-start align-items-md-end gap-2">

                        @if($a->status === 'selesai')
                            <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success-subtle">
                                <i class="bi bi-check-circle me-1"></i>
                                Selesai
                            </span>
                        @else
                            <span class="badge rounded-pill bg-warning bg-opacity-10 text-warning border border-warning-subtle">
                                <i class="bi bi-clock me-1"></i>
                                Belum Selesai
                            </span>
                        @endif

                        <span class="small text-primary">
                            Lihat Detail
                            <i class="bi bi-arrow-right ms-1"></i>
                        </span>

                    </div>

                </div>

            </a>

        @empty

            <div class="panel p-5 text-center">

                <i class="bi bi-clipboard-x fs-1 text-secondary"></i>

                <h6 class="fw-bold mt-3">
                    Tidak Ada Tugas
                </h6>

                <p class="text-secondary small mb-0">
                    Tidak ada tugas di kategori ini.
                </p>

            </div>

        @endforelse

    </div>

    {{-- Pagination --}}
    @if($items->hasPages())
        <div class="mt-4">
            {{ $items->links('pagination::bootstrap-5') }}
        </div>
    @endif

@endsection
