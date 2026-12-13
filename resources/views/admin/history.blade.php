
@extends('layouts.panel')

@section('title', 'Riwayat Perawatan')

@section('content')

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Riwayat Perawatan</h4>
            <p class="text-secondary small mb-0">
                Lihat catatan seluruh kegiatan perawatan kebun yang telah diselesaikan.
            </p>
        </div>

        <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
            <i class="bi bi-clock-history fs-4"></i>
        </div>
    </div>

    {{-- Pencarian --}}
    <div class="panel mb-4">
        <div class="p-3">
            <form method="GET" action="{{ route('admin.history') }}">
                <div class="input-group" style="max-width: 480px">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search text-secondary"></i>
                    </span>

                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        class="form-control"
                        placeholder="Cari kegiatan, blok, atau pelaksana"
                    >

                    <button type="submit" class="btn btn-primary">
                        Cari
                    </button>

                    @if(request('q'))
                        <a href="{{ route('admin.history') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Riwayat --}}
    <div class="panel">

        <div class="panel-head d-flex justify-content-between align-items-center">
            <span>
                <i class="bi bi-journal-check me-2 text-primary"></i>
                Daftar Riwayat Kegiatan
            </span>

            <span class="badge bg-primary bg-opacity-10 text-primary">
                {{ $items->total() }} Riwayat
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Waktu Selesai</th>
                        <th>Kegiatan</th>
                        <th>Blok</th>
                        <th>Pelaksana</th>
                        <th>Catatan</th>
                        <th>Bukti</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($items as $i)
                        <tr>
                            {{-- Waktu --}}
                            <td class="ps-3 text-nowrap small">
                                <div class="fw-semibold">
                                    {{ $i->completed_at->format('d/m/Y') }}
                                </div>
                                <div class="text-secondary">
                                    <i class="bi bi-clock me-1"></i>
                                    {{ $i->completed_at->format('H:i') }}
                                </div>
                            </td>

                            {{-- Kegiatan --}}
                            <td>
                                <div class="fw-semibold">
                                    {{ $i->schedule->judul }}
                                </div>
                                <div class="small text-secondary">
                                    {{ $i->schedule->jenis }}
                                </div>
                            </td>

                            {{-- Blok --}}
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary">
                                    {{ $i->schedule->block->kode }}
                                </span>
                            </td>

                            {{-- Pelaksana --}}
                            <td>
                                <div class="fw-semibold">
                                    {{ $i->user->name }}
                                </div>
                                <div class="small text-secondary">
                                    ID: {{ $i->user->id_pelaksana }}
                                </div>
                            </td>

                            {{-- Catatan --}}
                            <td style="max-width: 260px">
                                <div class="small text-secondary">
                                    {{ $i->catatan ?: 'Tidak ada catatan' }}
                                </div>
                            </td>

                            {{-- Foto Bukti --}}
                            <td>
                                @if($i->foto_url)
                                    <a href="{{ $i->foto_url }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       title="Lihat foto bukti">

                                        <img
                                            src="{{ $i->foto_url }}"
                                            alt="Foto bukti"
                                            width="60"
                                            height="60"
                                            class="rounded-3 border object-fit-cover"
                                        >
                                    </a>
                                @else
                                    <span class="text-secondary small">
                                        <i class="bi bi-image me-1"></i>
                                        Tidak ada foto
                                    </span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-clock-history fs-1 text-secondary"></i>
                                <p class="text-secondary mt-2 mb-0">
                                    Belum ada riwayat perawatan.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if($items->hasPages())
            <div class="p-3 border-top">
                {{ $items->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>

@endsection
