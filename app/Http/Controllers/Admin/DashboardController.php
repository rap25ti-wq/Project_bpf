<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Block;
use App\Models\Schedule;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $schedules = Schedule::with('assignments')->get();
        $byStatus = $schedules->groupBy('status')->map->count();

        $stats = [
            'blocks' => Block::count(),
            'pelaksana' => User::where('role', 'pelaksana')->where('is_active', true)->count(),
            'aktif' => $schedules->where('status', '!=', 'selesai')->count(),
            'menunggu' => $byStatus->get('menunggu', 0),
            'selesai_hari_ini' => Assignment::where('status', 'selesai')->whereDate('completed_at', today())->count(),
        ];

        $chart = collect(Schedule::STATUS_LABEL)->map(fn ($label, $key) => [
            'label' => $label,
            'color' => Schedule::STATUS_COLOR[$key],
            'count' => $byStatus->get($key, 0),
        ]);

        $recent = Assignment::with(['schedule.block', 'user'])
            ->where('status', 'selesai')->latest('completed_at')->limit(8)->get();

        $upcoming = $schedules->where('status', '!=', 'selesai')->sortBy('tenggat')->take(6)->load('block');

        return view('admin.dashboard', compact('stats', 'chart', 'recent', 'upcoming', 'schedules'));
    }
}