<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Block;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BlockController extends Controller
{
    public function index(Request $request)
    {
        $blocks = Block::withCount('schedules')
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w
                ->where('kode', 'like', "%$v%")->orWhere('nama', 'like', "%$v%")->orWhere('komoditas', 'like', "%$v%")))
            ->orderBy('kode')->paginate(10)->withQueryString();

        return view('admin.blocks.index', compact('blocks'));
    }

    public function create()
    {
        return view('admin.blocks.form', ['block' => new Block(['status' => 'aktif'])]);
    }

    public function store(Request $request)
    {
        Block::create($this->validated($request));

        return redirect()->route('admin.blocks.index')->with('success', 'Blok kebun berhasil ditambahkan.');
    }

    public function edit(Block $block)
    {
        return view('admin.blocks.form', compact('block'));
    }

    public function update(Request $request, Block $block)
    {
        $block->update($this->validated($request, $block));

        return redirect()->route('admin.blocks.index')->with('success', 'Blok kebun berhasil diperbarui.');
    }

    public function destroy(Block $block)
    {
        if ($block->schedules()->exists()) {
            return back()->with('error', 'Blok tidak bisa dihapus karena sudah memiliki jadwal/riwayat perawatan. Ubah statusnya saja.');
        }

        $block->delete();

        return back()->with('success', 'Blok kebun dihapus.');
    }

    private function validated(Request $request, ?Block $block = null): array
    {
        return $request->validate([
            'kode' => ['required', 'string', 'max:30', Rule::unique('blocks', 'kode')->ignore($block)],
            'nama' => 'required|string|max:100',
            'lokasi' => 'nullable|string|max:150',
            'luas' => 'required|numeric|min:0',
            'komoditas' => 'required|string|max:100',
            'status' => ['required', Rule::in(array_keys(Block::STATUS))],
            'catatan' => 'nullable|string|max:1000',
        ]);
    }
}