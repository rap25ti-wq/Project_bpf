
@extends('layouts.panel')

@section('title', 'Akun Pelaksana')

@section('content')

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Akun Pelaksana</h4>
            <p class="text-secondary small mb-0">
                Kelola akun dan aktivitas petugas perawatan kebun.
            </p>
        </div>

        <a href="{{ route('admin.pelaksana.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus me-2"></i>
            Buat Akun Pelaksana
        </a>
    </div>

    {{-- Statistik singkat --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="panel p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-secondary small mb-2">Total Pelaksana</div>
                        <div class="stat-num">{{ $list->total() }}</div>
                    </div>
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Pelaksana --}}
    <div class="panel">

        <div class="panel-head d-flex justify-content-between align-items-center">
            <span>
                <i class="bi bi-person-lines-fill me-2 text-primary"></i>
                Daftar Pelaksana
            </span>

            <span class="badge bg-primary bg-opacity-10 text-primary">
                {{ $list->total() }} Akun
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th class="ps-3">ID Pelaksana</th>
                        <th>Nama</th>
                        <th>Kontak</th>
                        <th>Tugas Selesai / Total</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($list as $u)
                        <tr>
                            <td class="ps-3 fw-semibold">
                                {{ $u->id_pelaksana }}
                            </td>

                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-2">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <span class="fw-semibold">{{ $u->name }}</span>
                                </div>
                            </td>

                            <td>
                                <i class="bi bi-telephone me-1 text-secondary"></i>
                                {{ $u->phone ?: '-' }}
                            </td>

                            <td>
                                <span class="fw-semibold text-success">
                                    {{ $u->selesai_count }}
                                </span>
                                /
                                {{ $u->assignments_count }}
                            </td>

                            <td>
                                @if($u->is_active)
                                    <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success-subtle">
                                        <i class="bi bi-check-circle me-1"></i>Aktif
                                    </span>
                                @else
                                    <span class="badge rounded-pill bg-secondary bg-opacity-10 text-secondary border">
                                        <i class="bi bi-x-circle me-1"></i>Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="text-end pe-3 text-nowrap">
                                <a href="{{ route('admin.pelaksana.edit', $u) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </a>

                                <form class="d-inline"
                                      method="POST"
                                      action="{{ route('admin.pelaksana.destroy', $u) }}"
                                      onsubmit="return confirm('Hapus akun {{ $u->id_pelaksana }}?')">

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
                                <i class="bi bi-people fs-1 text-secondary"></i>
                                <p class="text-secondary mt-2 mb-0">
                                    Belum ada akun pelaksana.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if($list->hasPages())
            <div class="p-3 border-top">
                {{ $list->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>

@endsection
