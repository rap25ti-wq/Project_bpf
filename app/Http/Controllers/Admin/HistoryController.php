<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $items = Assignment::with(['schedule.block', 'user'])
            ->where('status', 'selesai')
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w
                ->whereHas('user', fn ($u) => $u->where('name', 'like', "%$v%")->orWhere('id_pelaksana', 'like', "%$v%"))
                ->orWhereHas('schedule', fn ($s) => $s->where('judul', 'like', "%$v%")->orWhere('jenis', 'like', "%$v%"))
                ->orWhereHas('schedule.block', fn ($b) => $b->where('nama', 'like', "%$v%")->orWhere('kode', 'like', "%$v%"))))
            ->latest('completed_at')->paginate(12)->withQueryString();

        return view('admin.history', compact('items'));
    }
}