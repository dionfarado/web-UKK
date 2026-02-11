@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-header" style="margin-bottom: 2.5rem;">
    <div>
        <h1 class="page-title" style="font-weight: 800; font-size: 2.25rem; letter-spacing: -0.04em;">
            Selamat Datang, <span>{{ explode(' ', auth()->user()->name)[0] }}</span>!
        </h1>
        <div class="breadcrumb" style="font-weight: 500; color: var(--gray); font-size: 1rem;">
            <i data-lucide="calendar" style="width: 16px; height: 16px; margin-right: 4px;"></i>
            {{ Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
        </div>
    </div>
    <div style="display: flex; gap: 1rem; align-items: center;">
        <div class="text-right d-none d-md-block" style="text-align: right; line-height: 1.1;">
            <div style="font-size: 0.7rem; color: var(--gray); text-transform: uppercase; font-weight: 700; letter-spacing: 0.05em;">Akses Level</div>
            <div style="font-weight: 800; color: var(--primary); font-size: 1.1rem;">{{ strtoupper(auth()->user()->role) }}</div>
        </div>
        <div class="glass-card" style="width: 52px; height: 52px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; font-weight: 800; color: var(--primary);">
            {{ substr(auth()->user()->name, 0, 1) }}
        </div>
    </div>
</div>

<!-- Bento Grid -->
<div class="bento-grid">
    @if(auth()->user()->isAdmin() || auth()->user()->isPetugas())
    <!-- Summary Cards (Top Row) -->
    <div class="bento-item bento-stats">
        <div class="stat-mini-card" style="background: linear-gradient(135deg, #6366f1, #4f46e5); color: white;">
            <div class="stat-mini-icon" style="background: rgba(255, 255, 255, 0.2); color: white;">
                <i data-lucide="package"></i>
            </div>
            <div>
                <div class="stat-mini-value" style="color: white;">{{ $stats['total_sarpras'] ?? 0 }}</div>
                <div class="stat-mini-label" style="color: rgba(255, 255, 255, 0.8);">Total Aset</div>
            </div>
        </div>
        <div class="stat-mini-card" style="background: linear-gradient(135deg, #10b981, #059669); color: white;">
            <div class="stat-mini-icon" style="background: rgba(255, 255, 255, 0.2); color: white;">
                <i data-lucide="check-circle"></i>
            </div>
            <div>
                <div class="stat-mini-value" style="color: white;">{{ $stats['sarpras_baik'] ?? 0 }}</div>
                <div class="stat-mini-label" style="color: rgba(255, 255, 255, 0.8);">Kondisi Baik</div>
            </div>
        </div>
        <div class="stat-mini-card" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white;">
            <div class="stat-mini-icon" style="background: rgba(255, 255, 255, 0.2); color: white;">
                <i data-lucide="alert-triangle"></i>
            </div>
            <div>
                <div class="stat-mini-value" style="color: white;">{{ ($stats['sarpras_cacat'] ?? 0) + ($stats['sarpras_maintenance'] ?? 0) }}</div>
                <div class="stat-mini-label" style="color: rgba(255, 255, 255, 0.8);">Perlu Rawat</div>
            </div>
        </div>
        <div class="stat-mini-card" style="background: linear-gradient(135deg, #ef4444, #dc2626); color: white;">
            <div class="stat-mini-icon" style="background: rgba(255, 255, 255, 0.2); color: white;">
                <i data-lucide="x-circle"></i>
            </div>
            <div>
                <div class="stat-mini-value" style="color: white;">{{ $stats['sarpras_rusak'] ?? 0 }}</div>
                <div class="stat-mini-label" style="color: rgba(255, 255, 255, 0.8);">Rusak Total</div>
            </div>
        </div>
    </div>

    <!-- Main Chart (Large) -->
    <div class="glass-card bento-item bento-chart-main">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 style="font-weight: 800; font-size: 1.1rem; margin: 0; display: flex; align-items: center; gap: 10px;">
                <i data-lucide="bar-chart-3" style="color: var(--primary);"></i>
                Trend Aktivitas Peminjaman
            </h3>
            <span class="badge badge-light" style="font-size: 0.65rem;">6 BULAN TERAKHIR</span>
        </div>
        <div style="height: 200px;">
            <canvas id="peminjamanChart"></canvas>
        </div>
    </div>

    <!-- Quick Actions (Side) -->
    <div class="glass-card bento-item bento-actions">
        <h3 style="font-weight: 800; font-size: 1.1rem; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 10px;">
            <i data-lucide="zap" style="color: var(--warning);"></i>
            Aksi Cepat
        </h3>
        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
            <a href="{{ route('sarpras.create') }}" class="bento-action-btn">
                <i data-lucide="plus-circle" style="color: var(--primary);"></i>
                <span>Tambah Aset</span>
            </a>
            <a href="{{ route('pengembalian.create') }}" class="bento-action-btn">
                <i data-lucide="package-check" style="color: var(--success);"></i>
                <span>Proses Kembali</span>
            </a>
            <a href="{{ route('laporan.asset-health') }}" class="bento-action-btn">
                <i data-lucide="heart-pulse" style="color: var(--danger);"></i>
                <span>Cek Kesehatan</span>
            </a>
        </div>
    </div>

    <!-- Recent History (Wide) -->
    <div class="glass-card bento-item bento-history">
        <div style="padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--glass-border); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-weight: 800; font-size: 1.1rem; margin: 0; display: flex; align-items: center; gap: 10px;">
                <i data-lucide="clock" style="color: var(--primary);"></i>
                Riwayat Terbaru
            </h3>
            <a href="{{ route('peminjaman.index') }}" class="btn-link">Lihat Semua</a>
        </div>
        <div class="table-responsive">
            <table class="table table-clean">
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Barang</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentPeminjaman as $pinjam)
                    <tr>
                        <td>
                            <div style="font-weight: 700; font-size: 0.85rem;">{{ $pinjam->user->name }}</div>
                            <div style="font-size: 0.7rem; color: var(--gray);">{{ $pinjam->kode_peminjaman }}</div>
                        </td>
                        <td>
                            <div style="font-weight: 600; font-size: 0.85rem;">{{ $pinjam->sarpras->nama }}</div>
                        </td>
                        <td>{!! $pinjam->status_badge !!}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-center p-4">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Condition Prop (Small) -->
    <div class="glass-card bento-item bento-chart-mini">
        <h3 style="font-weight: 800; font-size: 0.95rem; margin-bottom: 1rem; text-align: center;">Proporsi Kondisi</h3>
        <div style="height: 150px; display: flex; align-items: center; justify-content: center;">
            <canvas id="kondisiChart"></canvas>
        </div>
    </div>
    @else
    <!-- Layout for Pengguna (Simple Bento) -->
    <div class="bento-item bento-stats" style="grid-column: span 1;">
        <div class="stat-mini-card" style="background: linear-gradient(135deg, #6366f1, #4f46e5); color: white;">
            <div class="stat-mini-icon" style="background: rgba(255, 255, 255, 0.2); color: white;">
                <i data-lucide="clipboard-list"></i>
            </div>
            <div>
                <div class="stat-mini-value" style="color: white;">{{ $stats['peminjaman_saya'] ?? 0 }}</div>
                <div class="stat-mini-label" style="color: rgba(255, 255, 255, 0.8);">Total Pinjaman</div>
            </div>
        </div>
        <div class="stat-mini-card" style="background: linear-gradient(135deg, #10b981, #059669); color: white;">
            <div class="stat-mini-icon" style="background: rgba(255, 255, 255, 0.2); color: white;">
                <i data-lucide="check-circle"></i>
            </div>
            <div>
                <div class="stat-mini-value" style="color: white;">{{ $stats['peminjaman_aktif'] ?? 0 }}</div>
                <div class="stat-mini-label" style="color: rgba(255, 255, 255, 0.8);">Sedang Dipinjam</div>
            </div>
        </div>
    </div>

    <div class="glass-card bento-item" style="grid-column: span 2; padding: 2rem;">
        <h3 style="font-weight: 800; font-size: 1.25rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 12px;">
            <i data-lucide="sparkles" style="color: var(--primary);"></i>
            Layanan Mandiri
        </h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <a href="{{ route('peminjaman.available') }}" class="btn-action-card">
                <i data-lucide="search"></i>
                <span>Cari Sarpras</span>
            </a>
            <a href="{{ route('peminjaman.create') }}" class="btn-action-card highlight">
                <i data-lucide="plus"></i>
                <span>Pinjam Baru</span>
            </a>
            <a href="{{ route('pengaduan.create') }}" class="btn-action-card danger">
                <i data-lucide="alert-circle"></i>
                <span>Lapor Masalah</span>
            </a>
        </div>
    </div>

    <div class="glass-card bento-item" style="grid-column: span 3;">
        <div style="padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--glass-border); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-weight: 800; font-size: 1.1rem; margin: 0;">Pinjaman Terakhir Anda</h3>
            <a href="{{ route('peminjaman.index') }}" class="btn-link">Semua Pinjaman</a>
        </div>
        <div class="table-responsive">
            <table class="table table-clean">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Tgl Pinjam</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentPeminjaman as $pinjam)
                    <tr>
                        <td style="font-weight: 600;">{{ $pinjam->sarpras->nama }}</td>
                        <td>{{ \Carbon\Carbon::parse($pinjam->tgl_pinjam)->format('d M Y') }}</td>
                        <td>{!! $pinjam->status_badge !!}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-center p-4">Anda belum memiliki riwayat peminjaman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>

<style>
    .glass-card {
        background: var(--glass-bg);
        backdrop-filter: var(--glass-blur);
        -webkit-backdrop-filter: var(--glass-blur);
        border: 1px solid var(--glass-border);
    }

    .page-title {
        color: #FFFFFF !important;
    }

    .breadcrumb {
        color: rgba(255, 255, 255, 0.8) !important;
    }
    .bento-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        grid-auto-rows: min-content;
        gap: 1.25rem;
    }

    .bento-item {
        padding: 1.25rem;
        border-radius: 20px;
    }

    .bento-stats {
        grid-column: span 3;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.25rem;
        padding: 0;
    }

    .bento-chart-main {
        grid-column: span 2;
    }

    .bento-actions {
        grid-column: span 1;
    }

    .bento-history {
        grid-column: span 2;
        padding: 0;
    }

    .bento-chart-mini {
        grid-column: span 1;
    }

    /* Miniature Cards */
    .stat-mini-card {
        padding: 1.25rem;
        border-radius: 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
        border: none;
    }

    .stat-mini-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .stat-mini-value {
        font-size: 1.25rem;
        font-weight: 850;
        line-height: 1.1;
    }

    .stat-mini-label {
        font-size: 0.7rem;
        color: rgba(255, 255, 255, 0.8);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }

    .bento-action-btn {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 0.85rem 1rem;
        background: var(--lighter);
        border: 1px solid rgba(255,255,255,0.05);
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.85rem;
        color: #F8FAFC;
        transition: all 0.2s;
    }

    .bento-action-btn:hover {
        background: var(--white);
        transform: translateX(4px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.5);
        color: var(--primary);
    }

    /* Table Clean */
    .table-clean thead th {
        background: transparent;
        border-bottom: 2px solid var(--lighter);
        color: #FFFFFF;
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-weight: 800;
        padding: 1rem 1.5rem;
    }

    .table-clean tbody td {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid rgba(0,0,0,0.03);
    }

    .btn-link {
        color: var(--primary);
        font-weight: 800;
        font-size: 0.75rem;
        text-decoration: none;
        padding: 4px 12px;
        background: rgba(146, 64, 14, 0.1);
        border-radius: 8px;
    }

    /* User Cards */
    .btn-action-card {
        padding: 1.5rem;
        background: var(--lighter);
        border-radius: 16px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        font-weight: 800;
        color: #FFFFFF;
        border: 1px solid rgba(255,255,255,0.05);
        transition: all 0.3s;
    }

    .btn-action-card i {
        width: 32px;
        height: 32px;
        color: var(--primary);
    }

    .btn-action-card.highlight {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    .btn-action-card.highlight i {
        color: white;
    }

    .btn-action-card.danger i {
        color: var(--danger);
    }

    .btn-action-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    }

    @media (max-width: 1024px) {
        .bento-grid {
            grid-template-columns: 1fr;
        }
        .bento-item, .bento-stats {
            grid-column: span 1 !important;
        }
        .bento-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 640px) {
        .bento-stats {
            grid-template-columns: 1fr;
        }
    }
</style>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    lucide.createIcons();

    @if(auth()->user()->isAdmin() || auth()->user()->isPetugas())
    // Global Chart Config
    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
    Chart.defaults.color = "#94a3b8";
    
    // Peminjaman Chart (Bar Model)
    const peminjamanData = @json($chartData['peminjamanPerBulan']);
    const ctxPinjam = document.getElementById('peminjamanChart').getContext('2d');
    const gradientPinjam = ctxPinjam.createLinearGradient(0, 0, 0, 400);
    gradientPinjam.addColorStop(0, '#6366f1');
    gradientPinjam.addColorStop(1, '#818cf8');

    new Chart(ctxPinjam, {
        type: 'bar',
        data: {
            labels: peminjamanData.map(d => d.bulan),
            datasets: [{
                label: 'Jumlah Peminjaman',
                data: peminjamanData.map(d => d.jumlah),
                backgroundColor: gradientPinjam,
                hoverBackgroundColor: '#4f46e5',
                borderRadius: 8,
                borderSkipped: false,
                barThickness: 18,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    padding: 12,
                    titleFont: { size: 13, weight: '700' },
                    bodyFont: { size: 12 },
                    displayColors: false,
                    borderRadius: 8
                }
            },
            scales: {
                y: { 
                    beginAtZero: true, 
                    grid: { color: 'rgba(255,255,255,0.05)', drawBorder: false },
                    ticks: {
                        stepSize: 1,
                        font: { weight: '600' }
                    }
                },
                x: { 
                    grid: { display: false, drawBorder: false },
                    ticks: {
                        font: { weight: '700' }
                    }
                }
            }
        }
    });

    // Kondisi Chart
    const kondisiData = @json($chartData['kondisiSarpras']);
    new Chart(document.getElementById('kondisiChart'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(kondisiData),
            datasets: [{
                data: Object.values(kondisiData),
                backgroundColor: ['#10b981', '#f59e0b', '#ef4444', '#6366f1'],
                borderWidth: 5,
                borderColor: '#000000',
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '75%',
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true, padding: 20, font: { weight: '800', size: 11 } } }
            }
        }
    });
    @endif
</script>
@endpush

