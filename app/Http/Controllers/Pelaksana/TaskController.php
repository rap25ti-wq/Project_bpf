<?php

namespace App\Http\Controllers\Pelaksana;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function dashboard(Request $request)
    {
        $base = $request->user()->assignments();

        $stats = [
            'baru' => (clone $base)->whereNull('read_at')->count(),
            'menunggu' => (clone $base)->where('status', 'menunggu')->count(),
            'selesai' => (clone $base)->where('status', 'selesai')->count(),
        ];

        $notifications = $request->user()->assignments()->with('schedule.block')
            ->whereNull('read_at')->latest('updated_at')->get();

        $upcoming = $request->user()->assignments()->with('schedule.block')
            ->where('status', 'menunggu')->get()->sortBy('schedule.tenggat')->take(5);

        return view('pelaksana.dashboard', compact('stats', 'notifications', 'upcoming'));
    }

    public function index(Request $request)
    {
        $items = $request->user()->assignments()->with('schedule.block')
            ->when($request->filter === 'baru', fn ($q) => $q->whereNull('read_at'))
            ->when($request->filter === 'menunggu', fn ($q) => $q->where('status', 'menunggu'))
            ->when($request->filter === 'selesai', fn ($q) => $q->where('status', 'selesai'))
            ->latest('updated_at')->paginate(10)->withQueryString();

        return view('pelaksana.tasks', compact('items'));
    }

    public function show(Request $request, Assignment $assignment)
    {
        $this->authorizeOwner($request, $assignment);

        if (is_null($assignment->read_at) || $assignment->is_updated) {
            $assignment->update(['read_at' => now(), 'is_updated' => false]);
        }

        $assignment->load('schedule.block');

        return view('pelaksana.show', compact('assignment'));
    }

    public function complete(Request $request, Assignment $assignment)
    {
        $this->authorizeOwner($request, $assignment);

        if ($assignment->status === 'selesai') {
            return back()->with('error', 'Kegiatan ini sudah ditandai selesai.');
        }

        $data = $request->validate([
            'catatan' => 'required|string|max:1000',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'foto.required' => 'Foto bukti wajib diunggah.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $path = $request->file('foto')->store('bukti', 'public');

        $assignment->update([
            'status' => 'selesai',
            'completed_at' => now(),
            'catatan' => $data['catatan'],
            'foto' => $path,
            'read_at' => $assignment->read_at ?? now(),
            'is_updated' => false,
        ]);

        return redirect()->route('pelaksana.tasks.index')->with('success', 'Kegiatan ditandai selesai. Terima kasih!');
    }

    private function authorizeOwner(Request $request, Assignment $assignment): void
    {
        abort_unless($assignment->user_id === $request->user()->id, 403);
    }
}