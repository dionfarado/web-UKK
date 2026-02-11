@extends('layouts.app')

@section('title', 'Detail Sarpras')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Detail <span>Sarpras</span></h1>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <a href="{{ route('sarpras.index') }}">Sarpras</a>
            <span>/</span>
            <span>{{ $sarpra->kode }}</span>
        </div>
    </div>
    <a href="{{ route('sarpras.index') }}" class="btn btn-secondary">
        <i data-lucide="arrow-left"></i>
        Kembali
    </a>
</div>

<div style="display: grid; grid-template-columns: 350px 1fr; gap: 1.5rem;">
    <div class="card">
        <div class="card-body text-center">
            @if($sarpra->foto)
            <img src="{{ Storage::url($sarpra->foto) }}" alt="{{ $sarpra->nama }}" style="max-width: 100%; border-radius: 8px; margin-bottom: 1rem;">
            @else
            <div style="width: 150px; height: 150px; background: var(--light); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 3rem;">📦</div>
            @endif
            <h2>{{ $sarpra->nama }}</h2>
            <p class="text-muted">{{ $sarpra->kode }}</p>
            {!! $sarpra->kondisi_badge !!}
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Informasi Detail</h3>
        </div>
        <div class="card-body">
            <table class="table">
                <tr><th style="width: 200px;">Kode</th><td>{{ $sarpra->kode }}</td></tr>
                <tr><th>Nama</th><td>{{ $sarpra->nama }}</td></tr>
                <tr><th>Kategori</th><td><span class="badge badge-secondary">{{ $sarpra->kategori->nama }}</span></td></tr>
                <tr><th>Lokasi</th><td>{{ $sarpra->lokasi }}</td></tr>
                <tr><th>Jumlah Stok</th><td><span class="badge badge-info">{{ $sarpra->jumlah_stok }} unit</span></td></tr>
                <tr><th>Stok Tersedia</th><td><span class="badge badge-success">{{ $sarpra->available_stock }} unit</span></td></tr>
                <tr><th>Kondisi</th><td>{!! $sarpra->kondisi_badge !!}</td></tr>
                <tr><th>Tanggal Perolehan</th><td>{{ $sarpra->tanggal_perolehan ? $sarpra->tanggal_perolehan->format('d M Y') : '-' }}</td></tr>
                <tr><th>Nilai Perolehan</th><td>{{ $sarpra->nilai_perolehan ? 'Rp ' . number_format($sarpra->nilai_perolehan, 0, ',', '.') : '-' }}</td></tr>
                <tr><th>Deskripsi</th><td>{{ $sarpra->deskripsi ?? '-' }}</td></tr>
            </table>
        </div>
    </div>
</div>

<!-- Riwayat Peminjaman -->
<div class="card mt-4">
    <div class="card-header">
        <h3 class="card-title"><i data-lucide="history"></i> Riwayat Peminjaman</h3>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($sarpra->peminjaman->count() > 0)
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Peminjam</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th>Kondisi Saat Kembali</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sarpra->peminjaman->take(10) as $pinjam)
                    <tr>
                        <td>{{ $pinjam->kode_peminjaman }}</td>
                        <td>{{ $pinjam->user->name }}</td>
                        <td>{{ $pinjam->tgl_pinjam->format('d M Y') }}</td>
                        <td>{{ $pinjam->tgl_kembali_actual ? $pinjam->tgl_kembali_actual->format('d M Y') : $pinjam->tgl_kembali_rencana->format('d M Y') }}</td>
                        <td>{!! $pinjam->status_badge !!}</td>
                        <td>{!! $pinjam->pengembalian ? $pinjam->pengembalian->kondisi_badge : '-' !!}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-state" style="padding: 2rem;"><p>Belum ada riwayat peminjaman.</p></div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>lucide.createIcons();</script>
@endpush
