<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sarpras;
use App\Models\Peminjaman;
use App\Models\Pengaduan;
use App\Models\User;
use App\Models\KategoriSarpras;
use App\Models\Pengembalian;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Statistics for cards
        $stats = $this->getStatistics($user);

        // Recent activities
        $recentPeminjaman = $this->getRecentPeminjaman($user);
        $recentPengaduan = $this->getRecentPengaduan($user);

        // Chart data
        $chartData = $this->getChartData();

        return view('dashboard.index', compact(
            'stats',
            'recentPeminjaman',
            'recentPengaduan',
            'chartData'
        ));
    }

    private function getStatistics($user)
    {
        $stats = [];

        if ($user->isAdmin() || $user->isPetugas()) {
            $stats = [
                'total_sarpras' => Sarpras::count(),
                'sarpras_baik' => Sarpras::where('kondisi', 'baik')->count(),
                'sarpras_cacat' => Sarpras::where('kondisi', 'cacat')->count(),
                'sarpras_rusak' => Sarpras::where('kondisi', 'rusak')->count(),
                'sarpras_maintenance' => Sarpras::where('kondisi', 'butuh_maintenance')->count(),
                'peminjaman_aktif' => Peminjaman::whereIn('status', ['disetujui', 'dipinjam'])->count(),
                'peminjaman_menunggu' => Peminjaman::where('status', 'menunggu')->count(),
                'pengaduan_baru' => Pengaduan::where('status', 'menunggu')->count(),
                'total_users' => User::count(),
                'peminjaman_terlambat' => Peminjaman::where('status', 'dipinjam')
                    ->where('tgl_kembali_rencana', '<', Carbon::today())->count(),
            ];
        } else {
            $stats = [
                'peminjaman_saya' => Peminjaman::where('user_id', $user->id)->count(),
                'peminjaman_aktif' => Peminjaman::where('user_id', $user->id)
                    ->whereIn('status', ['disetujui', 'dipinjam'])->count(),
                'pengaduan_saya' => Pengaduan::where('user_id', $user->id)->count(),
                'pengaduan_proses' => Pengaduan::where('user_id', $user->id)
                    ->where('status', 'diproses')->count(),
            ];
        }

        return $stats;
    }

    private function getRecentPeminjaman($user)
    {
        $query = Peminjaman::with(['user', 'sarpras'])
            ->orderBy('created_at', 'desc')
            ->limit(5);

        if ($user->isPengguna()) {
            $query->where('user_id', $user->id);
        }

        return $query->get();
    }

    private function getRecentPengaduan($user)
    {
        $query = Pengaduan::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5);

        if ($user->isPengguna()) {
            $query->where('user_id', $user->id);
        }

        return $query->get();
    }

    private function getChartData()
    {
        // Peminjaman per bulan (6 bulan terakhir)
        $peminjamanPerBulan = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $count = Peminjaman::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $peminjamanPerBulan[] = [
                'bulan' => $date->format('M Y'),
                'jumlah' => $count
            ];
        }

        // Kondisi sarpras
        $kondisiSarpras = [
            'Baik' => Sarpras::where('kondisi', 'baik')->count(),
            'Cacat' => Sarpras::where('kondisi', 'cacat')->count(),
            'Rusak' => Sarpras::where('kondisi', 'rusak')->count(),
            'Maintenance' => Sarpras::where('kondisi', 'butuh_maintenance')->count(),
        ];

        // Kategori sarpras
        $kategoriSarpras = KategoriSarpras::withCount('sarpras')
            ->orderBy('sarpras_count', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return [
                    'nama' => $item->nama,
                    'jumlah' => $item->sarpras_count
                ];
            });

        return [
            'peminjamanPerBulan' => $peminjamanPerBulan,
            'kondisiSarpras' => $kondisiSarpras,
            'kategoriSarpras' => $kategoriSarpras,
        ];
    }
}
