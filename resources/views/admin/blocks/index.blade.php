
@extends('layouts.panel')

@section('title', 'Blok Kebun')

@section('content')

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Blok Kebun</h4>
            <p class="text-secondary small mb-0">
                Kelola data blok dan informasi kebun.
            </p>
        </div>

        <a href="{{ route('admin.blocks.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Tambah Blok
        </a>
    </div>

    {{-- Pencarian --}}
    <div class="panel mb-4">
        <div class="p-3">
            <form method="GET" action="{{ route('admin.blocks.index') }}">
                <div class="input-group" style="max-width: 450px">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search text-secondary"></i>
                    </span>

                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        class="form-control"
                        placeholder="Cari kode, nama, atau komoditas"
                    >

                    <button type="submit" class="btn btn-primary">
                        Cari
                    </button>

                    @if(request('q'))
                        <a href="{{ route('admin.blocks.index') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Blok Kebun --}}
    <div class="panel">

        <div class="panel-head d-flex justify-content-between align-items-center">
            <span>
                <i class="bi bi-tree me-2 text-primary"></i>
                Data Blok Kebun
            </span>

            <span class="badge bg-primary bg-opacity-10 text-primary">
                {{ $blocks->total() }} Blok
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Kode</th>
                        <th>Nama / Lokasi</th>
                        <th>Luas (ha)</th>
                        <th>Komoditas</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($blocks as $b)
                        <tr>
                            <td class="ps-3 fw-semibold">
                                {{ $b->kode }}
                            </td>

                            <td>
                                <div class="fw-semibold">{{ $b->nama }}</div>
                                <div class="small text-secondary">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    {{ $b->lokasi }}
                                </div>
                            </td>

                            <td>
                                {{ number_format($b->luas, 2, ',', '.') }}
                            </td>

                            <td>{{ $b->komoditas }}</td>

                            <td>
                                <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success-subtle">
                                    {{ \App\Models\Block::STATUS[$b->status] ?? $b->status }}
                                </span>
                            </td>

                            <td class="text-end pe-3 text-nowrap">
                                <a href="{{ route('admin.blocks.edit', $b) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </a>

                                <form class="d-inline"
                                      method="POST"
                                      action="{{ route('admin.blocks.destroy', $b) }}"
                                      onsubmit="return confirm('Hapus blok {{ $b->kode }}?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash me-1"></i>Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-tree fs-1 text-secondary"></i>
                                <p class="text-secondary mt-2 mb-0">
                                    Belum ada blok kebun.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if($blocks->hasPages())
            <div class="p-3 border-top">
                {{ $blocks->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>

@endsection
