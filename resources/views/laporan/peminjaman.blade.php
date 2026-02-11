@extends('layouts.app')

@section('title', 'Laporan Peminjaman')

@section('content')
<div class="page-header" style="margin-bottom: 2.5rem;">
    <div>
        <h1 class="page-title" style="font-weight: 800; font-size: 2.25rem; letter-spacing: -0.04em;">
            Laporan <span class="gradient-text">Peminjaman</span>
        </h1>
        <div class="breadcrumb" style="font-weight: 500; color: rgba(255, 255, 255, 0.7); font-size: 1rem;">
            Ringkasan data transaksi peminjaman sarana dan prasarana
        </div>
    </div>
</div>

<div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem;">
    <div class="glass-card" style="padding: 1.5rem; border-radius: 20px; display: flex; align-items: center; gap: 1rem;">
        <div class="stat-icon" style="background: rgba(146, 64, 14, 0.1); color: var(--primary); width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
            <i data-lucide="clipboard-list"></i>
        </div>
        <div>
            <div style="font-size: 1.5rem; font-weight: 850; color: #FFFFFF;">{{ $summary['total'] }}</div>
            <div style="font-size: 0.75rem; color: rgba(255,255,255,0.6); font-weight: 600;">Total Transaksi</div>
        </div>
    </div>
    <div class="glass-card" style="padding: 1.5rem; border-radius: 20px; display: flex; align-items: center; gap: 1rem;">
        <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981; width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
            <i data-lucide="check-circle-2"></i>
        </div>
        <div>
            <div style="font-size: 1.5rem; font-weight: 850; color: #FFFFFF;">{{ $summary['dikembalikan'] }}</div>
            <div style="font-size: 0.75rem; color: rgba(255,255,255,0.6); font-weight: 600;">Selesai</div>
        </div>
    </div>
    <div class="glass-card" style="padding: 1.5rem; border-radius: 20px; display: flex; align-items: center; gap: 1rem;">
        <div class="stat-icon" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b; width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
            <i data-lucide="clock"></i>
        </div>
        <div>
            <div style="font-size: 1.5rem; font-weight: 850; color: #FFFFFF;">{{ $summary['dipinjam'] + $summary['disetujui'] }}</div>
            <div style="font-size: 0.75rem; color: rgba(255,255,255,0.6); font-weight: 600;">Berlangsung</div>
        </div>
    </div>
    <div class="glass-card" style="padding: 1.5rem; border-radius: 20px; display: flex; align-items: center; gap: 1rem;">
        <div class="stat-icon" style="background: rgba(239, 68, 68, 0.1); color: #ef4444; width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
            <i data-lucide="x-circle"></i>
        </div>
        <div>
            <div style="font-size: 1.5rem; font-weight: 850; color: #FFFFFF;">{{ $summary['ditolak'] }}</div>
            <div style="font-size: 0.75rem; color: rgba(255,255,255,0.6); font-weight: 600;">Ditolak</div>
        </div>
    </div>
</div>

<div class="glass-card mb-4" style="padding: 1.5rem; border-radius: 20px;">
    <form action="{{ route('laporan.peminjaman') }}" method="GET" class="d-flex gap-4 flex-wrap align-items-end">
        <div class="form-group mb-0" style="flex: 1; min-width: 150px;">
            <label class="form-label" style="font-weight: 700; font-size: 0.85rem; color: #FFFFFF;">DARI TANGGAL</label>
            <input type="date" name="tgl_dari" class="form-control" value="{{ request('tgl_dari') }}" style="border-radius: 10px; border: 1px solid var(--glass-border); background: rgba(255,255,255,0.05); color: white;">
        </div>
        <div class="form-group mb-0" style="flex: 1; min-width: 150px;">
            <label class="form-label" style="font-weight: 700; font-size: 0.85rem; color: #FFFFFF;">SAMPAI TANGGAL</label>
            <input type="date" name="tgl_sampai" class="form-control" value="{{ request('tgl_sampai') }}" style="border-radius: 10px; border: 1px solid var(--glass-border); background: rgba(255,255,255,0.05); color: white;">
        </div>
        <div class="form-group mb-0" style="flex: 1; min-width: 150px;">
            <label class="form-label" style="font-weight: 700; font-size: 0.85rem; color: #FFFFFF;">STATUS</label>
            <select name="status" class="form-control" style="border-radius: 10px; border: 1px solid var(--glass-border); background: rgba(255,255,255,0.05); color: white;">
                <option value="" style="background: var(--white);">Semua Status</option>
                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }} style="background: var(--white);">Menunggu</option>
                <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }} style="background: var(--white);">Disetujui</option>
                <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }} style="background: var(--white);">Dipinjam</option>
                <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }} style="background: var(--white);">Dikembalikan</option>
                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }} style="background: var(--white);">Ditolak</option>
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary" style="padding: 10px 24px; border-radius: 12px; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                <i data-lucide="search" style="width: 18px;"></i> FILTER
            </button>
            <a href="{{ route('laporan.peminjaman') }}" class="btn btn-secondary" style="padding: 10px 18px; border-radius: 12px; font-weight: 700;">RESET</a>
        </div>
    </form>
</div>

<div class="glass-card" style="padding: 0; border-radius: 20px; overflow: hidden;">
    <div class="table-responsive">
        <table class="table" style="margin-bottom: 0;">
            <thead style="background: rgba(255, 255, 255, 0.03);">
                <tr>
                    <th style="padding: 1.25rem 1.5rem; font-size: 0.75rem; color: rgba(255,255,255,0.6); text-transform: uppercase; letter-spacing: 0.05em;">Kode</th>
                    <th style="padding: 1.25rem 1.5rem; font-size: 0.75rem; color: rgba(255,255,255,0.6); text-transform: uppercase; letter-spacing: 0.05em;">Peminjam</th>
                    <th style="padding: 1.25rem 1.5rem; font-size: 0.75rem; color: rgba(255,255,255,0.6); text-transform: uppercase; letter-spacing: 0.05em;">Sarpras</th>
                    <th style="padding: 1.25rem 1.5rem; font-size: 0.75rem; color: rgba(255,255,255,0.6); text-transform: uppercase; letter-spacing: 0.05em;">Tgl Pinjam</th>
                    <th style="padding: 1.25rem 1.5rem; font-size: 0.75rem; color: rgba(255,255,255,0.6); text-transform: uppercase; letter-spacing: 0.05em;">Status</th>
                    <th style="padding: 1.25rem 1.5rem; font-size: 0.75rem; color: rgba(255,255,255,0.6); text-transform: uppercase; letter-spacing: 0.05em;">Tgl Kembali</th>
                </tr>
            </thead>
                <tbody>
                    @forelse($data as $item)
                    <tr>
                        <td style="padding: 1.25rem 1.5rem;"><strong>{{ $item->kode_peminjaman }}</strong></td>
                        <td style="padding: 1.25rem 1.5rem;">{{ $item->user->name }}</td>
                        <td style="padding: 1.25rem 1.5rem;">{{ $item->sarpras->nama }}</td>
                        <td style="padding: 1.25rem 1.5rem;">{{ $item->tgl_pinjam->format('d/m/Y') }}</td>
                        <td style="padding: 1.25rem 1.5rem;">
                            @php
                                $statusBadge = match($item->status) {
                                    'menunggu' => 'badge-warning',
                                    'disetujui' => 'badge-info',
                                    'dipinjam' => 'badge-primary',
                                    'dikembalikan' => 'badge-success',
                                    'ditolak' => 'badge-danger',
                                    default => 'badge-secondary'
                                };
                            @endphp
                            <span class="badge {{ $statusBadge }}">{{ ucfirst($item->status) }}</span>
                        </td>
                        <td style="padding: 1.25rem 1.5rem;">
                            @if($item->pengembalian)
                                {{ $item->pengembalian->tgl_pengembalian->format('d/m/Y') }}
                            @else
                                <span class="text-muted" style="color: rgba(255,255,255,0.3) !important;">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="text-muted">Tidak ada data peminjaman ditemukan.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
