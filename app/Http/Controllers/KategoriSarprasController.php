<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KategoriSarpras;
use App\Models\ActivityLog;

class KategoriSarprasController extends Controller
{
    public function index(Request $request)
    {
        $query = KategoriSarpras::withCount('sarpras');

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        $kategoris = $query->orderBy('nama')->paginate(10);

        return view('kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:kategori_sarpras',
            'deskripsi' => 'nullable|string',
            'icon' => 'nullable|string|max:50',
        ]);

        $kategori = KategoriSarpras::create($validated);

        ActivityLog::log('create', 'Menambahkan kategori: ' . $kategori->nama);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(KategoriSarpras $kategori)
    {
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, KategoriSarpras $kategori)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:kategori_sarpras,nama,' . $kategori->id,
            'deskripsi' => 'nullable|string',
            'icon' => 'nullable|string|max:50',
        ]);

        $kategori->update($validated);

        ActivityLog::log('update', 'Mengupdate kategori: ' . $kategori->nama);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil diupdate.');
    }

    public function destroy(KategoriSarpras $kategori)
    {
        if ($kategori->sarpras()->count() > 0) {
            return back()->with('error', 'Kategori "' . $kategori->nama . '" tidak dapat dihapus karena masih digunakan oleh ' . $kategori->sarpras()->count() . ' item sarpras. Silakan pindahkan atau hapus item tersebut terlebih dahulu.');
        }

        $nama = $kategori->nama;
        $kategori->delete();

        ActivityLog::log('delete', 'Menghapus kategori: ' . $nama);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
