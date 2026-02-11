<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\Sarpras;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengembalian::with(['peminjaman.user', 'peminjaman.sarpras', 'processor']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('peminjaman', function ($q) use ($search) {
                $q->where('kode_peminjaman', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi_alat', $request->kondisi);
        }

        if ($request->filled('tgl_dari')) {
            $query->where('tgl_pengembalian', '>=', $request->tgl_dari);
        }

        if ($request->filled('tgl_sampai')) {
            $query->where('tgl_pengembalian', '<=', $request->tgl_sampai);
        }

        $pengembalian = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('pengembalian.index', compact('pengembalian'));
    }

    public function create(Request $request)
    {
        $peminjaman = null;

        if ($request->filled('kode')) {
            $peminjaman = Peminjaman::with(['user', 'sarpras'])
                ->where('kode_peminjaman', $request->kode)
                ->whereIn('status', ['disetujui', 'dipinjam', 'terlambat'])
                ->first();
        }

        // Daftar peminjaman aktif
        $peminjamanAktif = Peminjaman::with(['user', 'sarpras'])
            ->whereIn('status', ['disetujui', 'dipinjam', 'terlambat'])
            ->orderBy('tgl_kembali_rencana')
            ->get();

        $kondisiOptions = Pengembalian::getKondisiOptions();

        return view('pengembalian.create', compact('peminjaman', 'peminjamanAktif', 'kondisiOptions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'peminjaman_id' => 'required|exists:peminjaman,id',
            'kondisi_alat' => 'required|in:baik,cacat,rusak,hilang',
            'deskripsi_kerusakan' => 'nullable|required_if:kondisi_alat,rusak_ringan,rusak_berat|string|max:1000',
            'catatan_petugas' => 'nullable|string|max:500',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $peminjaman = Peminjaman::find($validated['peminjaman_id']);

        // Validasi status peminjaman
        if (!in_array($peminjaman->status, ['disetujui', 'dipinjam', 'terlambat'])) {
            return back()->with('error', 'Peminjaman tidak dalam status yang bisa dikembalikan.');
        }

        // Check if already returned
        if ($peminjaman->pengembalian) {
            return back()->with('error', 'Peminjaman ini sudah dikembalikan sebelumnya.');
        }

        $validated['tgl_pengembalian'] = Carbon::today();
        $validated['processed_by'] = auth()->id();

        // Handle foto upload
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('pengembalian', 'public');
            $validated['foto'] = $path;
        }

        // Create pengembalian
        $pengembalian = Pengembalian::create($validated);

        // Update peminjaman status
        $peminjaman->update([
            'status' => 'dikembalikan',
            'tgl_kembali_actual' => Carbon::today(),
        ]);

        // Update kondisi di Master Sarpras (jika perlu)
        if ($validated['kondisi_alat'] !== 'hilang') {
            $kondisiPriority = ['baik' => 0, 'cacat' => 1, 'butuh_maintenance' => 2, 'rusak' => 3];
            $currentKondisi = $peminjaman->sarpras->kondisi;
            $newKondisi = $validated['kondisi_alat'];

            if ($kondisiPriority[$newKondisi] > $kondisiPriority[$currentKondisi]) {
                $peminjaman->sarpras->update(['kondisi' => $newKondisi]);
            }
        }

        // Update Stok Otomatis: Apapun kondisinya (baik/cacat/rusak/hilang), stok bertambah kembali sesuai permintaan user
        $peminjaman->sarpras->increment('jumlah_stok', $peminjaman->jumlah);

        ActivityLog::log('return', 'Mencatat pengembalian ' . $peminjaman->kode_peminjaman . ' - Kondisi: ' . $validated['kondisi_alat']);

        return redirect()->route('pengembalian.index')
            ->with('success', 'Pengembalian berhasil dicatat. Kondisi alat: ' . ucwords(str_replace('_', ' ', $validated['kondisi_alat'])));
    }

    public function show(Pengembalian $pengembalian)
    {
        $pengembalian->load(['peminjaman.user', 'peminjaman.sarpras', 'processor']);
        
        return view('pengembalian.show', compact('pengembalian'));
    }

    // Scan QR untuk mendapatkan data peminjaman
    public function scanQr(Request $request)
    {
        $kode = $request->kode;
        
        $peminjaman = Peminjaman::with(['user', 'sarpras'])
            ->where('kode_peminjaman', $kode)
            ->first();

        if (!$peminjaman) {
            return response()->json([
                'success' => false,
                'message' => 'Kode peminjaman tidak ditemukan.'
            ]);
        }

        if (!in_array($peminjaman->status, ['disetujui', 'dipinjam', 'terlambat'])) {
            return response()->json([
                'success' => false,
                'message' => 'Status peminjaman: ' . ucfirst($peminjaman->status) . '. Tidak dapat diproses.'
            ]);
        }

        if ($peminjaman->pengembalian) {
            return response()->json([
                'success' => false,
                'message' => 'Peminjaman ini sudah dikembalikan.'
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $peminjaman->id,
                'kode' => $peminjaman->kode_peminjaman,
                'peminjam' => $peminjaman->user->name,
                'sarpras' => $peminjaman->sarpras->nama,
                'jumlah' => $peminjaman->jumlah,
                'tgl_pinjam' => $peminjaman->tgl_pinjam->format('d M Y'),
                'tgl_kembali_rencana' => $peminjaman->tgl_kembali_rencana->format('d M Y'),
                'is_overdue' => $peminjaman->isOverdue(),
            ]
        ]);
    }
}
