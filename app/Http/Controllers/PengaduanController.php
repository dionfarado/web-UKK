<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\CatatanPengaduan;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Pengaduan::with('user');

        // Filter berdasarkan role
        if ($user->isPengguna()) {
            $query->where('user_id', $user->id);
        }

        // Filter tambahan
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('prioritas')) {
            $query->where('prioritas', $request->prioritas);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%")
                  ->orWhere('jenis_sarpras', 'like', "%{$search}%");
            });
        }

        $pengaduan = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('pengaduan.index', compact('pengaduan'));
    }

    public function create()
    {
        return view('pengaduan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string|max:2000',
            'lokasi' => 'required|string|max:255',
            'jenis_sarpras' => 'nullable|string|max:255',
            'prioritas' => 'required|in:rendah,sedang,tinggi',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['status'] = 'menunggu';

        // Handle foto upload
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('pengaduan', 'public');
            $validated['foto'] = $path;
        }

        $pengaduan = Pengaduan::create($validated);

        ActivityLog::log('create', 'Membuat pengaduan: ' . $pengaduan->judul);

        return redirect()->route('pengaduan.index')
            ->with('success', 'Pengaduan berhasil diajukan.');
    }

    public function show(Pengaduan $pengaduan)
    {
        $this->authorizeView($pengaduan);
        
        $pengaduan->load(['user', 'catatan.user']);
        
        return view('pengaduan.show', compact('pengaduan'));
    }

    public function updateStatus(Request $request, Pengaduan $pengaduan)
    {
        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai,ditutup',
        ]);

        $oldStatus = $pengaduan->status;
        $pengaduan->update(['status' => $request->status]);

        ActivityLog::log('update', 'Mengubah status pengaduan "' . $pengaduan->judul . '" dari ' . $oldStatus . ' ke ' . $request->status);

        return back()->with('success', 'Status pengaduan berhasil diubah.');
    }

    public function addCatatan(Request $request, Pengaduan $pengaduan)
    {
        $request->validate([
            'catatan' => 'required|string|max:1000',
        ]);

        CatatanPengaduan::create([
            'pengaduan_id' => $pengaduan->id,
            'user_id' => auth()->id(),
            'catatan' => $request->catatan,
        ]);

        ActivityLog::log('update', 'Menambah catatan pada pengaduan: ' . $pengaduan->judul);

        return back()->with('success', 'Catatan berhasil ditambahkan.');
    }

    public function destroy(Pengaduan $pengaduan)
    {
        $this->authorizeView($pengaduan);

        // Hanya bisa dihapus jika masih menunggu
        if ($pengaduan->status !== 'menunggu') {
            return back()->with('error', 'Pengaduan yang sudah diproses tidak dapat dihapus.');
        }

        // Delete foto
        if ($pengaduan->foto) {
            Storage::disk('public')->delete($pengaduan->foto);
        }

        $judul = $pengaduan->judul;
        $pengaduan->delete();

        ActivityLog::log('delete', 'Menghapus pengaduan: ' . $judul);

        return redirect()->route('pengaduan.index')
            ->with('success', 'Pengaduan berhasil dihapus.');
    }

    private function authorizeView(Pengaduan $pengaduan)
    {
        $user = auth()->user();
        if ($user->isPengguna() && $pengaduan->user_id !== $user->id) {
            return redirect()->route('pengaduan.index')
                ->with('error', 'Anda tidak memiliki akses ke data pengaduan tersebut.');
        }
    }
}
