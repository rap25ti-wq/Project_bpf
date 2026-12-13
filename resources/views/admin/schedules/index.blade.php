
@extends('layouts.panel')

@section('title', 'Jadwal Perawatan')

@section('content')

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Jadwal Perawatan</h4>
            <p class="text-secondary small mb-0">
                Kelola dan pantau seluruh jadwal perawatan kebun.
            </p>
        </div>

        <a href="{{ route('admin.schedules.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Buat Jadwal
        </a>
    </div>

    {{-- Filter Jadwal --}}
    <div class="panel mb-4">
        <div class="panel-head">
            <i class="bi bi-funnel me-2 text-primary"></i>
            Filter Jadwal
        </div>

        <div class="p-3">
            <form method="GET" action="{{ route('admin.schedules.index') }}">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Blok Kebun</label>
                        <select name="block_id" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua blok</option>
                            @foreach($blocks as $b)
                                <option value="{{ $b->id }}"
                                    @selected(request('block_id') == $b->id)>
                                    {{ $b->kode }} - {{ $b->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Jenis Kegiatan</label>
                        <select name="jenis" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua jenis</option>
                            @foreach(\App\Models\Schedule::JENIS as $j)
                                <option value="{{ $j }}"
                                    @selected(request('jenis') === $j)>
                                    {{ $j }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua status</option>
                            @foreach(\App\Models\Schedule::STATUS_LABEL as $k => $l)
                                <option value="{{ $k }}"
                                    @selected(request('status') === $k)>
                                    {{ $l }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                @if(request()->hasAny(['block_id', 'jenis', 'status']))
                    <div class="mt-3">
                        <a href="{{ route('admin.schedules.index') }}"
                           class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset Filter
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    {{-- Tabel Jadwal --}}
    <div class="panel">

        <div class="panel-head d-flex justify-content-between align-items-center">
            <span>
                <i class="bi bi-calendar-check me-2 text-primary"></i>
                Daftar Jadwal Perawatan
            </span>

            <span class="badge bg-primary bg-opacity-10 text-primary">
                {{ $schedules->total() }} Jadwal
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Kegiatan</th>
                        <th>Blok</th>
                        <th>Periode</th>
                        <th>Pelaksana</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($schedules as $s)
                        <tr>
                            <td class="ps-3">
                                <a class="fw-semibold text-decoration-none"
                                   href="{{ route('admin.schedules.show', $s) }}">
                                    {{ $s->judul }}
                                </a>
                                <div class="small text-secondary">
                                    {{ $s->jenis }}
                                </div>
                            </td>

                            <td>
                                <span class="fw-semibold">{{ $s->block->kode }}</span>
                            </td>

                            <td class="small">
                                <div>
                                    <i class="bi bi-calendar3 me-1 text-secondary"></i>
                                    {{ $s->tanggal->format('d/m/Y') }}
                                </div>
                                <div class="text-secondary">
                                    s.d. {{ $s->tenggat->format('d/m/Y') }}
                                </div>
                            </td>

                            <td class="small">
                                {{ $s->assignments->map(fn($a) => $a->user->name)->join(', ') ?: '-' }}
                            </td>

                            <td>
                                <span class="badge rounded-pill text-bg-{{ $s->status_color }}">
                                    {{ $s->status_label }}
                                </span>
                            </td>

                            <td class="text-end pe-3 text-nowrap">
                                <a href="{{ route('admin.schedules.edit', $s) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </a>

                                <form class="d-inline"
                                      method="POST"
                                      action="{{ route('admin.schedules.destroy', $s) }}"
                                      onsubmit="return confirm('Hapus jadwal ini?')">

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
                                <i class="bi bi-calendar-x fs-1 text-secondary"></i>
                                <p class="text-secondary mt-2 mb-0">
                                    Belum ada jadwal yang sesuai.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if($schedules->hasPages())
            <div class="p-3 border-top">
                {{ $schedules->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>

@endsection
