<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PelaksanaController extends Controller
{
    public function index()
    {
        $list = User::where('role', 'pelaksana')->withCount([
            'assignments',
            'assignments as selesai_count' => fn ($q) => $q->where('status', 'selesai'),
        ])->orderBy('id_pelaksana')->paginate(10);

        return view('admin.pelaksana.index', ['list' => $list]);
    }

    public function create()
    {
        return view('admin.pelaksana.form', [
            'user' => new User(['is_active' => true, 'id_pelaksana' => $this->nextId()]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_pelaksana' => 'required|string|max:30|unique:users,id_pelaksana',
            'name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:30',
            'password' => 'required|string|min:6',
            'is_active' => 'nullable|boolean',
        ]);

        User::create([
            ...$data,
            'id_pelaksana' => strtoupper(trim($data['id_pelaksana'])),
            'is_active' => $request->boolean('is_active'),
            'role' => 'pelaksana',
        ]);

        return redirect()->route('admin.pelaksana.index')->with('success', 'Akun pelaksana berhasil dibuat.');
    }

    public function edit(User $pelaksana)
    {
        abort_unless($pelaksana->isPelaksana(), 404);

        return view('admin.pelaksana.form', ['user' => $pelaksana]);
    }

    public function update(Request $request, User $pelaksana)
    {
        abort_unless($pelaksana->isPelaksana(), 404);

        $data = $request->validate([
            'id_pelaksana' => ['required', 'string', 'max:30', Rule::unique('users', 'id_pelaksana')->ignore($pelaksana)],
            'name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:30',
            'password' => 'nullable|string|min:6',
        ]);

        $data['id_pelaksana'] = strtoupper(trim($data['id_pelaksana']));
        $data['is_active'] = $request->boolean('is_active');
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $pelaksana->update($data);

        return redirect()->route('admin.pelaksana.index')->with('success', 'Akun pelaksana diperbarui.');
    }

    public function destroy(User $pelaksana)
    {
        abort_unless($pelaksana->isPelaksana(), 404);

        if ($pelaksana->assignments()->exists()) {
            return back()->with('error', 'Pelaksana sudah punya tugas/riwayat. Nonaktifkan akunnya saja agar riwayat tetap utuh.');
        }

        $pelaksana->delete();

        return back()->with('success', 'Akun pelaksana dihapus.');
    }

    private function nextId(): string
    {
        $n = User::where('role', 'pelaksana')->count() + 1;
        do {
            $id = 'PLK-'.str_pad($n++, 3, '0', STR_PAD_LEFT);
        } while (User::where('id_pelaksana', $id)->exists());

        return $id;
    }
}