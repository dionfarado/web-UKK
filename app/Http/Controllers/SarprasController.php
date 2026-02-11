<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sarpras;
use App\Models\KategoriSarpras;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Storage;

class SarprasController extends Controller
{
    public function index(Request $request)
    {
        $query = Sarpras::with('kategori');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('kode', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        $sarpras = $query->orderBy('nama')->paginate(10);
        $kategoris = KategoriSarpras::orderBy('nama')->get();

        return view('sarpras.index', compact('sarpras', 'kategoris'));
    }

    public function create()
    {
        $kategoris = KategoriSarpras::orderBy('nama')->get();
        return view('sarpras.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori_sarpras,id',
            'lokasi' => 'required|string|max:255',
            'jumlah_stok' => 'required|integer|min:0',
            'kondisi' => 'required|in:baik,cacat,rusak,butuh_maintenance',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'tanggal_perolehan' => 'nullable|date',
            'nilai_perolehan' => 'nullable|numeric|min:0',
        ]);

        // Generate kode
        $validated['kode'] = Sarpras::generateKode($validated['kategori_id']);

        // Handle foto upload
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('sarpras', 'public');
            $validated['foto'] = $path;
        }

        $sarpras = Sarpras::create($validated);

        ActivityLog::log('create', 'Menambahkan sarpras: ' . $sarpras->nama . ' (' . $sarpras->kode . ')');

        return redirect()->route('sarpras.index')
            ->with('success', 'Sarpras berhasil ditambahkan dengan kode: ' . $sarpras->kode);
    }

    public function show(Sarpras $sarpra)
    {
        $sarpra->load(['kategori', 'peminjaman.user', 'peminjaman.pengembalian']);
        return view('sarpras.show', compact('sarpra'));
    }

    public function edit(Sarpras $sarpra)
    {
        $kategoris = KategoriSarpras::orderBy('nama')->get();
        return view('sarpras.edit', compact('sarpra', 'kategoris'));
    }

    public function update(Request $request, Sarpras $sarpra)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategori_sarpras,id',
            'lokasi' => 'required|string|max:255',
            'jumlah_stok' => 'required|integer|min:0',
            'kondisi' => 'required|in:baik,cacat,rusak,butuh_maintenance',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'tanggal_perolehan' => 'nullable|date',
            'nilai_perolehan' => 'nullable|numeric|min:0',
        ]);

        // Handle foto upload
        if ($request->hasFile('foto')) {
            // Delete old foto
            if ($sarpra->foto) {
                Storage::disk('public')->delete($sarpra->foto);
            }
            $path = $request->file('foto')->store('sarpras', 'public');
            $validated['foto'] = $path;
        }

        $sarpra->update($validated);

        ActivityLog::log('update', 'Mengupdate sarpras: ' . $sarpra->nama . ' (' . $sarpra->kode . ')');

        return redirect()->route('sarpras.index')
            ->with('success', 'Sarpras berhasil diupdate.');
    }

    public function destroy(Sarpras $sarpra)
    {
        // Check if sarpras has active peminjaman
        $activePeminjaman = $sarpra->peminjaman()
            ->whereIn('status', ['menunggu', 'disetujui', 'dipinjam'])
            ->count();

        if ($activePeminjaman > 0) {
            return back()->with('error', 'Sarpras tidak dapat dihapus karena masih ada peminjaman aktif.');
        }

        // Delete foto
        if ($sarpra->foto) {
            Storage::disk('public')->delete($sarpra->foto);
        }

        $nama = $sarpra->nama;
        $kode = $sarpra->kode;
        $sarpra->delete();

        ActivityLog::log('delete', 'Menghapus sarpras: ' . $nama . ' (' . $kode . ')');

        return redirect()->route('sarpras.index')
            ->with('success', 'Sarpras berhasil dihapus.');
    }

    // API untuk mendapatkan stok tersedia
    public function checkAvailability(Request $request)
    {
        $sarpras = Sarpras::find($request->sarpras_id);
        
        if (!$sarpras) {
            return response()->json(['available' => 0]);
        }

        return response()->json([
            'available' => $sarpras->available_stock,
            'total' => $sarpras->jumlah_stok,
            'kondisi' => $sarpras->kondisi,
        ]);
    }
}
