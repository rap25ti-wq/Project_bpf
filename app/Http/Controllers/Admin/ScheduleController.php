<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Block;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $schedules = Schedule::with(['block', 'assignments.user'])
            ->when($request->block_id, fn ($q, $v) => $q->where('block_id', $v))
            ->when($request->jenis, fn ($q, $v) => $q->where('jenis', $v))
            ->orderByDesc('tanggal')->get()
            ->when($request->status, fn ($c, $v) => $c->where('status', $v))
            ->values();

        $page = request('page', 1);
        $schedules = new \Illuminate\Pagination\LengthAwarePaginator(
            $schedules->forPage($page, 10), $schedules->count(), 10, $page,
            ['path' => request()->url(), 'query' => $request->query()]
        );

        return view('admin.schedules.index', [
            'schedules' => $schedules,
            'blocks' => Block::orderBy('kode')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.schedules.form', $this->formData(new Schedule(['tanggal' => today(), 'tenggat' => today()->addDay()])));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $users = $data['users'];
        unset($data['users']);

        $schedule = Schedule::create($data + ['created_by' => $request->user()->id]);
        $schedule->assignments()->createMany(collect($users)->map(fn ($id) => ['user_id' => $id])->all());

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal dibuat dan notifikasi dikirim ke pelaksana.');
    }

    public function show(Schedule $schedule)
    {
        $schedule->load(['block', 'assignments.user']);

        return view('admin.schedules.show', compact('schedule'));
    }

    public function edit(Schedule $schedule)
    {
        $schedule->load('assignments');

        return view('admin.schedules.form', $this->formData($schedule));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $data = $this->validated($request);
        $users = collect($data['users']);
        unset($data['users']);

        $schedule->update($data);

        // Hapus penugasan yang dicabut (hanya yang belum selesai)
        $schedule->assignments()->where('status', 'menunggu')->whereNotIn('user_id', $users)->delete();

        // Pelaksana lama yang belum selesai -> tandai "diperbarui" & notifikasi baru
        $schedule->assignments()->where('status', 'menunggu')->whereIn('user_id', $users)
            ->update(['read_at' => null, 'is_updated' => true]);

        // Pelaksana baru
        $existing = $schedule->assignments()->pluck('user_id');
        $new = $users->diff($existing)->map(fn ($id) => ['user_id' => $id])->all();
        $schedule->assignments()->createMany($new);

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal diperbarui dan pelaksana diberi notifikasi.');
    }

    public function destroy(Schedule $schedule)
    {
        if ($schedule->assignments()->where('status', 'selesai')->exists()) {
            return back()->with('error', 'Jadwal sudah memiliki riwayat penyelesaian, tidak bisa dihapus.');
        }

        $schedule->delete();

        return back()->with('success', 'Jadwal dihapus.');
    }

    private function formData(Schedule $schedule): array
    {
        return [
            'schedule' => $schedule,
            'blocks' => Block::orderBy('kode')->get(),
            'pelaksana' => User::where('role', 'pelaksana')->where('is_active', true)->orderBy('id_pelaksana')->get(),
        ];
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'block_id' => 'required|exists:blocks,id',
            'jenis' => ['required', Rule::in(Schedule::JENIS)],
            'judul' => 'required|string|max:150',
            'instruksi' => 'nullable|string|max:2000',
            'tanggal' => 'required|date',
            'tenggat' => 'required|date|after_or_equal:tanggal',
            'users' => 'required|array|min:1',
            'users.*' => [Rule::exists('users', 'id')->where('role', 'pelaksana')],
        ], [
            'users.required' => 'Pilih minimal satu pelaksana.',
            'tenggat.after_or_equal' => 'Tenggat tidak boleh lebih awal dari tanggal mulai.',
        ]);
    }
}