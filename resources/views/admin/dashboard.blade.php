@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h1 class="h3 mb-4">Dashboard Perawatan Kebun</h1>

<div class="row g-3 mb-4">
    @foreach([['Total blok',$stats['blocks']],['Jadwal aktif',$stats['aktif']],['Jadwal menunggu',$stats['menunggu']],['Tugas selesai hari ini',$stats['selesai_hari_ini']],['Pelaksana aktif',$stats['pelaksana']]] as [$l,$v])
        <div class="col-6 col-lg"><div class="panel p-3 h-100"><div class="stat-num">{{ $v }}</div><div class="text-secondary small mt-2">{{ $l }}</div></div></div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="panel h-100">
            <div class="panel-head">Rekap status perawatan</div>
            <div class="p-3">
                @php($total = max($schedules->count(), 1))
                @foreach($chart as $c)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1"><span>{{ $c['label'] }}</span><strong>{{ $c['count'] }}</strong></div>
                        <div class="progress" style="height:10px"><div class="progress-bar bg-{{ $c['color'] }}" style="width:{{ round($c['count'] / $total * 100) }}%"></div></div>
                    </div>
                @endforeach
                @if($schedules->isEmpty())<p class="text-secondary small mb-0">Belum ada jadwal. <a href="{{ route('admin.schedules.create') }}">Buat jadwal pertama</a>.</p>@endif
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="panel h-100">
            <div class="panel-head">Jadwal terdekat</div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead><tr><th>Kegiatan</th><th>Blok</th><th>Tenggat</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($upcoming as $s)
                        <tr>
                            <td><a href="{{ route('admin.schedules.show', $s) }}" class="text-decoration-none">{{ $s->judul }}</a></td>
                            <td>{{ $s->block->kode }}</td>
                            <td>{{ $s->tenggat->format('d/m/Y') }}</td>
                            <td><span class="badge text-bg-{{ $s->status_color }}">{{ $s->status_label }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-secondary py-4">Tidak ada jadwal aktif.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="panel">
            <div class="panel-head">Riwayat terbaru</div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead><tr><th>Selesai</th><th>Kegiatan</th><th>Blok</th><th>Pelaksana</th></tr></thead>
                    <tbody>
                    @forelse($recent as $r)
                        <tr>
                            <td>{{ $r->completed_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $r->schedule->judul }}</td>
                            <td>{{ $r->schedule->block->kode }}</td>
                            <td>{{ $r->user->name }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada kegiatan yang diselesaikan.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection