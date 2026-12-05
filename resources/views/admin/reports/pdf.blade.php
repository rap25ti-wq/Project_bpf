<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Laporan Perawatan Kebun</title>
<style>
    @page { size: A4 landscape; margin: 14mm; }
    body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10.5px; color: #222; }
    h1 { font-size: 17px; margin: 0 0 2px; color: #2f4a3a; }
    .sub { color: #666; margin-bottom: 10px; }
    table.meta td { padding: 1px 12px 1px 0; }
    table.data { width: 100%; border-collapse: collapse; margin-top: 10px; }
    table.data th { background: #2f4a3a; color: #fff; text-align: left; padding: 5px 6px; }
    table.data td { border-bottom: 1px solid #ccd5c8; padding: 5px 6px; vertical-align: top; }
    table.data tr:nth-child(even) td { background: #f5f8f3; }
    .foot { margin-top: 12px; color: #666; font-size: 9.5px; }
</style>
</head>
<body>
    <h1>Laporan Perawatan Kebun</h1>
    <div class="sub">Dicetak {{ now()->format('d/m/Y H:i') }} oleh {{ auth()->user()->name }}</div>
    <table class="meta">
        <tr>@foreach($filters as $k => $v)<td><strong>{{ $k }}:</strong> {{ $v }}</td>@endforeach</tr>
    </table>
    <table class="data">
        <thead><tr><th>No</th><th>Tgl selesai</th><th>Blok</th><th>Jenis</th><th>Kegiatan</th><th>Pelaksana</th><th>Catatan</th><th>Foto</th></tr></thead>
        <tbody>
        @forelse($rows as $r)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $r->completed_at->format('d/m/Y H:i') }}</td>
                <td>{{ $r->schedule->block->kode }} {{ $r->schedule->block->nama }}</td>
                <td>{{ $r->schedule->jenis }}</td>
                <td>{{ $r->schedule->judul }}</td>
                <td>{{ $r->user->id_pelaksana }} {{ $r->user->name }}</td>
                <td>{{ $r->catatan }}</td>
                <td>{{ $r->foto ? 'Ada' : '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="8" style="text-align:center;padding:14px">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="foot">Total kegiatan selesai: {{ $rows->count() }}</div>
    @if($autoprint)<script>window.onload = function () { window.print(); };</script>@endif
</body>
</html>