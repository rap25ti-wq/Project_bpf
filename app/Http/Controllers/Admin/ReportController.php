<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Block;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.reports.index', [
            'rows' => $this->query($request)->get(),
            'blocks' => Block::orderBy('kode')->get(),
            'pelaksana' => User::where('role', 'pelaksana')->orderBy('id_pelaksana')->get(),
            'jenisList' => Schedule::JENIS,
        ]);
    }

    public function pdf(Request $request)
    {
        $data = [
            'rows' => $this->query($request)->get(),
            'filters' => [
                'Periode' => ($request->from ?: 'awal').' s/d '.($request->to ?: 'sekarang'),
                'Blok' => $request->block_id ? Block::find($request->block_id)?->nama : 'Semua',
                'Pelaksana' => $request->user_id ? User::find($request->user_id)?->name : 'Semua',
                'Jenis' => $request->jenis ?: 'Semua',
            ],
            'autoprint' => false,
        ];

        // Unduh PDF langsung bila paket barryvdh/laravel-dompdf terpasang
        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            return \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.reports.pdf', $data)
                ->setPaper('a4', 'landscape')
                ->download('laporan-perawatan-'.now()->format('Ymd-His').'.pdf');
        }

        // Cadangan: halaman siap cetak -> pilih "Save as PDF" di dialog print browser
        return view('admin.reports.pdf', $data + ['autoprint' => true]);
    }

    private function query(Request $r)
    {
        return Assignment::with(['schedule.block', 'user'])
            ->where('status', 'selesai')
            ->when($r->from, fn ($q, $v) => $q->whereDate('completed_at', '>=', $v))
            ->when($r->to, fn ($q, $v) => $q->whereDate('completed_at', '<=', $v))
            ->when($r->block_id, fn ($q, $v) => $q->whereHas('schedule', fn ($s) => $s->where('block_id', $v)))
            ->when($r->user_id, fn ($q, $v) => $q->where('user_id', $v))
            ->when($r->jenis, fn ($q, $v) => $q->whereHas('schedule', fn ($s) => $s->where('jenis', $v)))
            ->orderBy('completed_at');
    }
}