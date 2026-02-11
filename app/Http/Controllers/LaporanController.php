<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Pengaduan;
use App\Models\Sarpras;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function peminjaman(Request $request)
    {
        $query = Peminjaman::with(['user', 'sarpras', 'pengembalian']);

        if ($request->filled('tgl_dari')) {
            $query->where('tgl_pinjam', '>=', $request->tgl_dari);
        }

        if ($request->filled('tgl_sampai')) {
            $query->where('tgl_pinjam', '<=', $request->tgl_sampai);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $data = $query->orderBy('created_at', 'desc')->get();

        // Summary statistics
        $summary = [
            'total' => $data->count(),
            'menunggu' => $data->where('status', 'menunggu')->count(),
            'disetujui' => $data->where('status', 'disetujui')->count(),
            'dipinjam' => $data->where('status', 'dipinjam')->count(),
            'dikembalikan' => $data->where('status', 'dikembalikan')->count(),
            'ditolak' => $data->where('status', 'ditolak')->count(),
        ];

        return view('laporan.peminjaman', compact('data', 'summary'));
    }

    public function pengaduan(Request $request)
    {
        $query = Pengaduan::with('user');

        if ($request->filled('tgl_dari')) {
            $query->whereDate('created_at', '>=', $request->tgl_dari);
        }

        if ($request->filled('tgl_sampai')) {
            $query->whereDate('created_at', '<=', $request->tgl_sampai);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $data = $query->orderBy('created_at', 'desc')->get();

        // Summary statistics
        $summary = [
            'total' => $data->count(),
            'menunggu' => $data->where('status', 'menunggu')->count(),
            'diproses' => $data->where('status', 'diproses')->count(),
            'selesai' => $data->where('status', 'selesai')->count(),
            'ditutup' => $data->where('status', 'ditutup')->count(),
        ];

        return view('laporan.pengaduan', compact('data', 'summary'));
    }

    public function assetHealth(Request $request)
    {
        // Daftar alat bermasalah (Rusak/Cacat/Maintenance)
        $alatRusak = Sarpras::with('kategori')
            ->whereIn('kondisi', ['cacat', 'rusak', 'butuh_maintenance'])
            ->orderByRaw("FIELD(kondisi, 'rusak', 'butuh_maintenance', 'cacat')")
            ->get();

        // Cari durasi kerusakan (proxy dari updated_at)
        foreach ($alatRusak as $item) {
            $item->durasi_hari = $item->updated_at->diffInDays(Carbon::now());
        }

        // Top 10 alat paling sering rusak (berdasarkan pengembalian dengan kondisi cacat/rusak)
        $topRusak = DB::table('pengembalian')
            ->join('peminjaman', 'pengembalian.peminjaman_id', '=', 'peminjaman.id')
            ->join('sarpras', 'peminjaman.sarpras_id', '=', 'sarpras.id')
            ->whereIn('pengembalian.kondisi_alat', ['cacat', 'rusak'])
            ->select('sarpras.id', 'sarpras.kode', 'sarpras.nama', 'sarpras.lokasi',
                DB::raw('COUNT(*) as jumlah_kerusakan'))
            ->groupBy('sarpras.id', 'sarpras.kode', 'sarpras.nama', 'sarpras.lokasi')
            ->orderByDesc('jumlah_kerusakan')
            ->limit(10)
            ->get();

        // Alat hilang (Stok berkurang tapi record ada di pengembalian)
        $alatHilang = DB::table('pengembalian')
            ->join('peminjaman', 'pengembalian.peminjaman_id', '=', 'peminjaman.id')
            ->join('sarpras', 'peminjaman.sarpras_id', '=', 'sarpras.id')
            ->join('users', 'peminjaman.user_id', '=', 'users.id')
            ->where('pengembalian.kondisi_alat', 'hilang')
            ->select(
                'sarpras.kode', 
                'sarpras.nama as nama_sarpras', 
                'users.name as peminjam',
                'pengembalian.tgl_pengembalian',
                'pengembalian.deskripsi_kerusakan as keterangan'
            )
            ->orderByDesc('pengembalian.tgl_pengembalian')
            ->get();

        // Summary kondisi sarpras
        $kondisiSummary = [
            'baik' => Sarpras::where('kondisi', 'baik')->count(),
            'cacat' => Sarpras::where('kondisi', 'cacat')->count(),
            'rusak' => Sarpras::where('kondisi', 'rusak')->count(),
            'butuh_maintenance' => Sarpras::where('kondisi', 'butuh_maintenance')->count(),
            'total' => Sarpras::count(),
        ];

        // Statistik pengembalian per kondisi
        $pengembalianStats = Pengembalian::select('kondisi_alat', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('kondisi_alat')
            ->pluck('jumlah', 'kondisi_alat')
            ->toArray();

        // Trend kerusakan 6 bulan terakhir
        $trendKerusakan = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $count = Pengembalian::whereIn('kondisi_alat', ['cacat', 'rusak', 'hilang'])
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $trendKerusakan[] = [
                'bulan' => $date->translatedFormat('M Y'),
                'jumlah' => $count
            ];
        }

        // Logika Rekomendasi Cerdas
        $rekomendasi = [];
        foreach ($topRusak as $item) {
            $sarpras = Sarpras::find($item->id);
            if ($item->jumlah_kerusakan > 5) {
                $rekomendasi[] = [
                    'tipe' => 'Ganti Baru',
                    'alat' => $item->nama,
                    'alasan' => 'Frekuensi kerusakan sangat tinggi (>5 kali). Biaya pemeliharaan kemungkinan melebihi nilai aset.',
                    'urgensi' => 'Tinggi'
                ];
            } elseif ($item->jumlah_kerusakan > 2) {
                $rekomendasi[] = [
                    'tipe' => 'Maintenance Rutin',
                    'alat' => $item->nama,
                    'alasan' => 'Mulai sering mengalami kendala. Perlu pengecekan berkala setiap bulan.',
                    'urgensi' => 'Sedang'
                ];
            }
        }

        // Rekomendasi berdasarkan stok
        $runningOut = Sarpras::where('jumlah_stok', '<', 3)->where('kondisi', 'baik')->get();
        foreach ($runningOut as $item) {
            $rekomendasi[] = [
                'tipe' => 'Pengadaan',
                'alat' => $item->nama,
                'alasan' => 'Stok alat kondisi baik sisa ' . $item->jumlah_stok . '. Perlu pengadaan untuk menjaga ketersediaan.',
                'urgensi' => 'Sedang'
            ];
        }

        return view('laporan.asset-health', compact(
            'alatRusak',
            'topRusak',
            'alatHilang',
            'kondisiSummary',
            'pengembalianStats',
            'trendKerusakan',
            'rekomendasi'
        ));
    }

    public function activityLog(Request $request)
    {
        $query = ActivityLog::with('user');

        if ($request->filled('tgl_dari')) {
            $query->whereDate('created_at', '>=', $request->tgl_dari);
        }

        if ($request->filled('tgl_sampai')) {
            $query->whereDate('created_at', '<=', $request->tgl_sampai);
        }

        if ($request->filled('aksi')) {
            $query->where('aksi', $request->aksi);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(20);

        // Get unique aksi for filter
        $aksiList = ActivityLog::select('aksi')->distinct()->pluck('aksi');

        return view('laporan.activity-log', compact('logs', 'aksiList'));
    }
}
