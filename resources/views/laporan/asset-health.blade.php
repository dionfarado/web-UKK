@extends('layouts.app')

@section('title', 'Laporan Asset Health')

@section('content')
<div class="page-header" style="margin-bottom: 2.5rem;">
    <div>
        <h1 class="page-title" style="font-weight: 800; font-size: 2.25rem; letter-spacing: -0.04em;">
            Laporan <span class="gradient-text">Asset Health</span>
        </h1>
        <div class="breadcrumb" style="font-weight: 500; color: rgba(255, 255, 255, 0.7); font-size: 1rem;">
            Analisis kondisi, pemeliharaan, dan rekomendasi aset
        </div>
    </div>
    <div class="glass-card" style="padding: 10px 20px; border-radius: 12px; display: flex; align-items: center; gap: 10px; font-weight: 700; color: #FFFFFF;">
        <i data-lucide="calendar"></i>
        {{ now()->translatedFormat('F Y') }}
    </div>
</div>

<!-- Summary Cards -->
<div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem;">
    <div class="glass-card stat-card-premium">
        <div style="background: linear-gradient(135deg, #10b981, #34d399); color: white; width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center;">
            <i data-lucide="check-circle" style="width: 24px;"></i>
        </div>
        <div>
            <div style="font-size: 1.5rem; font-weight: 850; line-height: 1; color: #FFFFFF;">{{ $kondisiSummary['baik'] }}</div>
            <div style="font-size: 0.8rem; color: rgba(255, 255, 255, 0.7); font-weight: 600; margin-top: 4px;">Kondisi Baik</div>
        </div>
    </div>
    <div class="glass-card stat-card-premium">
        <div style="background: linear-gradient(135deg, #f59e0b, #fbbf24); color: white; width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center;">
            <i data-lucide="alert-triangle" style="width: 24px;"></i>
        </div>
        <div>
            <div style="font-size: 1.5rem; font-weight: 850; line-height: 1; color: #FFFFFF;">{{ $kondisiSummary['cacat'] }}</div>
            <div style="font-size: 0.8rem; color: rgba(255, 255, 255, 0.7); font-weight: 600; margin-top: 4px;">Cacat/Ringan</div>
        </div>
    </div>
    <div class="glass-card stat-card-premium">
        <div style="background: linear-gradient(135deg, #ef4444, #f87171); color: white; width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center;">
            <i data-lucide="x-circle" style="width: 24px;"></i>
        </div>
        <div>
            <div style="font-size: 1.5rem; font-weight: 850; line-height: 1; color: #FFFFFF;">{{ $kondisiSummary['rusak'] }}</div>
            <div style="font-size: 0.8rem; color: rgba(255, 255, 255, 0.7); font-weight: 600; margin-top: 4px;">Rusak Berat</div>
        </div>
    </div>
    <div class="glass-card stat-card-premium">
        <div style="background: linear-gradient(135deg, #06b6d4, #22d3ee); color: white; width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center;">
            <i data-lucide="wrench" style="width: 24px;"></i>
        </div>
        <div>
            <div style="font-size: 1.5rem; font-weight: 850; line-height: 1; color: #FFFFFF;">{{ $kondisiSummary['butuh_maintenance'] }}</div>
            <div style="font-size: 0.8rem; color: rgba(255, 255, 255, 0.7); font-weight: 600; margin-top: 4px;">Maintenance</div>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
    <!-- Charts -->
    <div class="glass-card" style="padding: 1.5rem; border-radius: 20px;">
        <h3 style="font-weight: 800; font-size: 1.1rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 8px;">
            <i data-lucide="pie-chart" style="color: var(--primary);"></i>
            Distribusi Kondisi Aset
        </h3>
        <div style="height: 250px;">
            <canvas id="kondisiChart"></canvas>
        </div>
    </div>

    <div class="glass-card" style="padding: 1.5rem; border-radius: 20px;">
        <h3 style="font-weight: 800; font-size: 1.1rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 8px;">
            <i data-lucide="trending-up" style="color: var(--danger);"></i>
            Tren Kerusakan 6 Bulan Terakhir
        </h3>
        <div style="height: 250px;">
            <canvas id="trendChart"></canvas>
        </div>
    </div>
</div>

<!-- Rekomendasi Pintar Section -->
<div class="glass-card" style="padding: 2rem; border-radius: 24px; margin-bottom: 2.5rem; background: linear-gradient(135deg, rgba(146, 64, 14, 0.08), rgba(217, 119, 6, 0.05)); border: 1px solid rgba(146, 64, 14, 0.15);">
    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 1.5rem;">
        <div style="background: var(--primary); color: white; width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
            <i data-lucide="lightbulb" style="width: 20px;"></i>
        </div>
        <h2 style="font-weight: 850; font-size: 1.5rem; margin: 0; color: #FFFFFF;">Rekomendasi <span class="gradient-text">Cerdas</span></h2>
    </div>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
        @forelse($rekomendasi as $rek)
        <div class="glass-card" style="padding: 1.25rem; border-radius: 16px; border-left: 5px solid {{ $rek['urgensi'] == 'Tinggi' ? 'var(--danger)' : 'var(--warning)' }};">
            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span style="font-size: 0.7rem; font-weight: 800; text-transform: uppercase; color: {{ $rek['urgensi'] == 'Tinggi' ? 'var(--danger)' : 'var(--warning)' }}; letter-spacing: 0.05em;">
                    {{ $rek['tipe'] }}
                </span>
                <span class="badge {{ $rek['urgensi'] == 'Tinggi' ? 'badge-danger' : 'badge-warning' }}" style="font-size: 0.65rem;">
                    URGENSI: {{ strtoupper($rek['urgensi']) }}
                </span>
            </div>
            <h4 style="font-weight: 800; margin-bottom: 6px;">{{ $rek['alat'] }}</h4>
            <p style="font-size: 0.85rem; color: var(--secondary); margin-bottom: 0; line-height: 1.5;">{{ $rek['alasan'] }}</p>
        </div>
        @empty
        <div style="grid-column: 1/-1; text-align: center; padding: 2rem; color: var(--gray);">
            <i data-lucide="smile" style="width: 48px; height: 48px; opacity: 0.5; margin-bottom: 1rem;"></i>
            <p style="font-weight: 600;">Semua aset dalam kondisi terkendali. Belum ada rekomendasi mendesak.</p>
        </div>
        @endforelse
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
    <!-- Daftar Aset Bermasalah -->
    <div class="glass-card" style="padding: 0; border-radius: 20px; overflow: hidden;">
        <div style="padding: 1.5rem; border-bottom: 1px solid var(--glass-border); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-weight: 800; font-size: 1.1rem; margin: 0; display: flex; align-items: center; gap: 8px;">
                <i data-lucide="list-x" style="color: var(--danger);"></i>
                Daftar Aset Bermasalah
            </h3>
        </div>
        <div class="table-responsive">
            <table class="table" style="margin-bottom: 0;">
                <thead style="background: rgba(255, 255, 255, 0.03);">
                    <tr>
                        <th style="padding: 1rem; font-size: 0.75rem; color: rgba(255,255,255,0.6);">ASET</th>
                        <th style="padding: 1rem; font-size: 0.75rem; color: rgba(255,255,255,0.6);">KONDISI</th>
                        <th style="padding: 1rem; font-size: 0.75rem; color: rgba(255,255,255,0.6);">DURASI</th>
                        <th style="padding: 1rem; font-size: 0.75rem; color: rgba(255,255,255,0.6);">LOKASI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alatRusak as $item)
                    <tr>
                        <td style="padding: 1rem;">
                            <div style="font-weight: 700;">{{ $item->kode }}</div>
                            <div style="font-size: 0.8rem; color: var(--gray);">{{ $item->nama }}</div>
                        </td>
                        <td style="padding: 1rem;">{!! $item->kondisi_badge !!}</td>
                        <td style="padding: 1rem;">
                            <div style="font-weight: 700; color: {{ $item->durasi_hari > 30 ? 'var(--danger)' : 'var(--dark)' }};">
                                {{ $item->durasi_hari }} Hari
                            </div>
                            <div style="font-size: 0.7rem; color: var(--gray);">Sejak Update</div>
                        </td>
                        <td style="padding: 1rem; font-size: 0.85rem;">{{ $item->lokasi }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align: center; padding: 3rem; color: var(--gray);">Tidak ada aset bermasalah saat ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Top Frequently Damaged -->
    <div class="glass-card" style="padding: 0; border-radius: 20px; overflow: hidden;">
        <div style="padding: 1.5rem; border-bottom: 1px solid var(--glass-border);">
            <h3 style="font-weight: 800; font-size: 1.1rem; margin: 0; display: flex; align-items: center; gap: 8px;">
                <i data-lucide="repeat" style="color: var(--warning);"></i>
                Top 10 Sering Rusak
            </h3>
        </div>
        <div style="padding: 1.5rem;">
            @forelse($topRusak as $index => $item)
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px dashed var(--glass-border);">
                <div style="width: 28px; height: 28px; border-radius: 8px; background: {{ $index < 3 ? 'var(--primary)' : 'var(--light)' }}; color: {{ $index < 3 ? 'white' : 'var(--dark)' }}; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.8rem;">
                    {{ $index + 1 }}
                </div>
                <div style="flex: 1;">
                    <div style="font-weight: 700; font-size: 0.9rem;">{{ $item->nama }}</div>
                    <div style="font-size: 0.75rem; color: var(--gray);">{{ $item->kode }}</div>
                </div>
                <div style="text-align: right;">
                    <div style="font-weight: 800; color: var(--danger);">{{ $item->jumlah_kerusakan }}x</div>
                    <div style="font-size: 0.65rem; color: var(--gray); text-transform: uppercase;">Kerusakan</div>
                </div>
            </div>
            @empty
            <p style="text-align: center; color: var(--gray); padding: 1rem;">Belum ada data historis.</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Alat Hilang Table -->
<div class="glass-card mt-4" style="padding: 0; border-radius: 20px; overflow: hidden;">
    <div style="padding: 1.5rem; border-bottom: 1px solid var(--glass-border);">
        <h3 style="font-weight: 800; font-size: 1.1rem; margin: 0; display: flex; align-items: center; gap: 8px;">
            <i data-lucide="ghost" style="color: var(--secondary);"></i>
            Log Aset Hilang
        </h3>
    </div>
    <div class="table-responsive">
        <table class="table" style="margin-bottom: 0;">
            <thead style="background: rgba(255, 255, 255, 0.03);">
                <tr>
                    <th style="padding: 1rem;">KODE</th>
                    <th style="padding: 1rem;">NAMA ASET</th>
                    <th style="padding: 1rem;">PEMINJAM TERAKHIR</th>
                    <th style="padding: 1rem;">TANGGAL HILANG</th>
                    <th style="padding: 1rem;">KETERANGAN</th>
                </tr>
            </thead>
            <tbody>
                @forelse($alatHilang as $item)
                <tr>
                    <td style="padding: 1rem; font-weight: 700;">{{ $item->kode }}</td>
                    <td style="padding: 1rem;">{{ $item->nama_sarpras }}</td>
                    <td style="padding: 1rem;">{{ $item->peminjam }}</td>
                    <td style="padding: 1rem;">{{ Carbon\Carbon::parse($item->tgl_pengembalian)->translatedFormat('d F Y') }}</td>
                    <td style="padding: 1rem; font-style: italic;">{{ $item->keterangan ?? 'Tidak ada catatan' }}</td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align: center; padding: 2rem; color: var(--gray);">Tidak ada data aset hilang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    lucide.createIcons();

    // Global Chart Config
    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
    Chart.defaults.color = "#E7E5E4";

    // Kondisi Chart
    new Chart(document.getElementById('kondisiChart'), {
        type: 'doughnut',
        data: {
            labels: ['Baik', 'Cacat/Ringan', 'Rusak Berat', 'Maintenance'],
            datasets: [{
                data: [
                    {{ $kondisiSummary['baik'] }}, 
                    {{ $kondisiSummary['cacat'] }}, 
                    {{ $kondisiSummary['rusak'] }}, 
                    {{ $kondisiSummary['butuh_maintenance'] }}
                ],
                backgroundColor: ['#10b981', '#f59e0b', '#ef4444', '#06b6d4'],
                borderWidth: 5,
                borderColor: '#1C1917',
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: { position: 'right', labels: { boxWidth: 12, padding: 15, font: { weight: 'bold' } } }
            }
        }
    });

    // Trend Chart
    const trendData = @json($trendKerusakan);
    const ctxTrend = document.getElementById('trendChart').getContext('2d');
    const gradientTrend = ctxTrend.createLinearGradient(0, 0, 0, 250);
    gradientTrend.addColorStop(0, 'rgba(239, 68, 68, 0.2)');
    gradientTrend.addColorStop(1, 'rgba(239, 68, 68, 0)');

    new Chart(ctxTrend, {
        type: 'line',
        data: {
            labels: trendData.map(d => d.bulan),
            datasets: [{
                label: 'Insiden Kerusakan',
                data: trendData.map(d => d.jumlah),
                borderColor: '#ef4444',
                borderWidth: 3,
                pointBackgroundColor: '#fff',
                pointBorderWidth: 2,
                fill: true,
                backgroundColor: gradientTrend,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.05)', drawBorder: false } },
                x: { grid: { display: false, drawBorder: false } }
            }
        }
    });
</script>
@endpush
