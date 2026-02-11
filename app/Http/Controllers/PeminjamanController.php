<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Sarpras;
use App\Models\ActivityLog;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Peminjaman::with(['user', 'sarpras', 'approver']);

        // Filter berdasarkan role
        if ($user->isPengguna()) {
            $query->where('user_id', $user->id);
        }

        // Filter tambahan
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_peminjaman', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('sarpras', function ($q2) use ($search) {
                      $q2->where('nama', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('tgl_dari')) {
            $query->where('tgl_pinjam', '>=', $request->tgl_dari);
        }

        if ($request->filled('tgl_sampai')) {
            $query->where('tgl_pinjam', '<=', $request->tgl_sampai);
        }

        $peminjaman = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $sarpras = Sarpras::where('kondisi', '!=', 'rusak_berat')
            ->where('jumlah_stok', '>', 0)
            ->with('kategori')
            ->orderBy('nama')
            ->get();

        return view('peminjaman.create', compact('sarpras'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sarpras_id' => 'required|exists:sarpras,id',
            'jumlah' => 'required|integer|min:1',
            'tgl_pinjam' => 'required|date|after_or_equal:today',
            'tgl_kembali_rencana' => 'required|date|after:tgl_pinjam',
            'tujuan' => 'required|string|max:500',
        ]);

        $sarpras = Sarpras::find($validated['sarpras_id']);

        // Check double booking & availability for the selected range
        if (Peminjaman::checkDoubleBooking(
            $validated['sarpras_id'],
            $validated['tgl_pinjam'],
            $validated['tgl_kembali_rencana'],
            $validated['jumlah']
        )) {
            $available = Peminjaman::getAvailableStockForRange(
                $validated['sarpras_id'],
                $validated['tgl_pinjam'],
                $validated['tgl_kembali_rencana']
            );
            return back()->with('error', 'Stok tidak mencukupi untuk rentang tanggal tersebut. Tersedia: ' . $available . ' unit.')
                ->withInput();
        }

        $validated['user_id'] = auth()->id();
        $validated['kode_peminjaman'] = Peminjaman::generateKode();
        $validated['status'] = 'menunggu';

        $peminjaman = Peminjaman::create($validated);

        ActivityLog::log('create', 'Mengajukan peminjaman ' . $peminjaman->kode_peminjaman . ' untuk ' . $sarpras->nama);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil diajukan dengan kode: ' . $peminjaman->kode_peminjaman);
    }

    public function show(Peminjaman $peminjaman)
    {
        $this->authorizeView($peminjaman);
        
        $peminjaman->load(['user', 'sarpras.kategori', 'approver', 'pengembalian.processor']);
        
        return view('peminjaman.show', compact('peminjaman'));
    }

    public function approve(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'menunggu') {
            return back()->with('error', 'Peminjaman tidak dalam status menunggu.');
        }

        $request->validate([
            'aksi' => 'required|in:setuju,tolak',
            'catatan_approval' => 'nullable|string|max:500',
        ]);

        if ($request->aksi === 'setuju') {
            // Check stok tersedia lagi untuk rentang tanggal tersebut
            if (Peminjaman::checkDoubleBooking(
                $peminjaman->sarpras_id,
                $peminjaman->tgl_pinjam,
                $peminjaman->tgl_kembali_rencana,
                $peminjaman->jumlah,
                $peminjaman->id
            )) {
                $available = Peminjaman::getAvailableStockForRange(
                    $peminjaman->sarpras_id,
                    $peminjaman->tgl_pinjam,
                    $peminjaman->tgl_kembali_rencana,
                    $peminjaman->id
                );
                return back()->with('error', 'Stok tidak mencukupi untuk rentang tanggal tersebut. Sisa tersedia: ' . $available);
            }

            $peminjaman->update([
                'status' => 'disetujui',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
                'catatan_approval' => $request->catatan_approval,
            ]);

            // Decrement stok sarpras
            $peminjaman->sarpras->decrement('jumlah_stok', $peminjaman->jumlah);

            ActivityLog::log('approve', 'Menyetujui peminjaman ' . $peminjaman->kode_peminjaman);
            $message = 'Peminjaman berhasil disetujui.';
        } else {
            $peminjaman->update([
                'status' => 'ditolak',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
                'catatan_approval' => $request->catatan_approval,
            ]);

            ActivityLog::log('reject', 'Menolak peminjaman ' . $peminjaman->kode_peminjaman);
            $message = 'Peminjaman ditolak.';
        }

        return back()->with('success', $message);
    }

    public function setDipinjam(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'disetujui') {
            return back()->with('error', 'Peminjaman harus disetujui terlebih dahulu.');
        }

        $peminjaman->update(['status' => 'dipinjam']);

        ActivityLog::log('update', 'Peminjaman ' . $peminjaman->kode_peminjaman . ' - Barang diserahkan ke peminjam');

        return back()->with('success', 'Status peminjaman diubah menjadi Dipinjam.');
    }

    public function cetakBukti(Peminjaman $peminjaman)
    {
        $this->authorizeView($peminjaman);
        
        $peminjaman->load(['user', 'sarpras.kategori', 'approver']);
        
        return view('peminjaman.cetak', compact('peminjaman'));
    }

    private function authorizeView(Peminjaman $peminjaman)
    {
        $user = auth()->user();
        if ($user->isPengguna() && $peminjaman->user_id !== $user->id) {
            return redirect()->route('peminjaman.index')
                ->with('error', 'Anda tidak memiliki akses ke data peminjaman tersebut.');
        }
    }

    // Untuk pengguna melihat daftar sarpras tersedia
    public function available(Request $request)
    {
        $query = Sarpras::with('kategori')
            ->where('kondisi', '!=', 'rusak_berat')
            ->where('jumlah_stok', '>', 0);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('kode', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        $sarpras = $query->orderBy('nama')->paginate(12);

        return view('peminjaman.available', compact('sarpras'));
    }
}
