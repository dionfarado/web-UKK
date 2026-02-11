@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Detail <span>Peminjaman</span></h1>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <a href="{{ route('peminjaman.index') }}">Peminjaman</a>
            <span>/</span>
            <span>{{ $peminjaman->kode_peminjaman }}</span>
        </div>
    </div>
    <div class="d-flex gap-2">
        @if(in_array($peminjaman->status, ['disetujui', 'dipinjam']))
        <a href="{{ route('peminjaman.cetak', $peminjaman) }}" class="btn btn-primary" target="_blank">
            <i data-lucide="printer"></i> Cetak Bukti
        </a>
        @endif
        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
            <i data-lucide="arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Informasi Peminjaman</h3>
            {!! $peminjaman->status_badge !!}
        </div>
        <div class="card-body">
            <table class="table">
                <tr><th style="width: 150px;">Kode</th><td><strong>{{ $peminjaman->kode_peminjaman }}</strong></td></tr>
                <tr><th>Peminjam</th><td>{{ $peminjaman->user->name }} ({!! $peminjaman->user->role_badge !!})</td></tr>
                <tr><th>Sarpras</th><td>{{ $peminjaman->sarpras->nama }} ({{ $peminjaman->sarpras->kode }})</td></tr>
                <tr><th>Jumlah</th><td>{{ $peminjaman->jumlah }} unit</td></tr>
                <tr><th>Tgl Pinjam</th><td>{{ $peminjaman->tgl_pinjam->format('d M Y') }}</td></tr>
                <tr><th>Tgl Kembali</th><td>{{ $peminjaman->tgl_kembali_rencana->format('d M Y') }}</td></tr>
                <tr><th>Tujuan</th><td>{{ $peminjaman->tujuan }}</td></tr>
                <tr><th>Diajukan</th><td>{{ $peminjaman->created_at->format('d M Y H:i') }}</td></tr>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Status & Approval</h3>
        </div>
        <div class="card-body">
            @if($peminjaman->approved_by)
            <table class="table">
                <tr><th style="width: 150px;">Diproses Oleh</th><td>{{ $peminjaman->approver->name }}</td></tr>
                <tr><th>Waktu Proses</th><td>{{ $peminjaman->approved_at->format('d M Y H:i') }}</td></tr>
                <tr><th>Catatan</th><td>{{ $peminjaman->catatan_approval ?? '-' }}</td></tr>
            </table>
            @endif

            @if($peminjaman->pengembalian)
            <hr>
            <h4>Informasi Pengembalian</h4>
            <table class="table">
                <tr><th style="width: 150px;">Tgl Kembali</th><td>{{ $peminjaman->pengembalian->tgl_pengembalian->format('d M Y') }}</td></tr>
                <tr><th>Kondisi Alat</th><td>{!! $peminjaman->pengembalian->kondisi_badge !!}</td></tr>
                <tr><th>Deskripsi</th><td>{{ $peminjaman->pengembalian->deskripsi_kerusakan ?? '-' }}</td></tr>
                <tr><th>Catatan Petugas</th><td>{{ $peminjaman->pengembalian->catatan_petugas ?? '-' }}</td></tr>
                <tr><th>Diproses Oleh</th><td>{{ $peminjaman->pengembalian->processor->name }}</td></tr>
            </table>
            @endif

            @if($peminjaman->status == 'menunggu' && auth()->user()->canApprove())
            <hr>
            <h4>Proses Persetujuan</h4>
            <form action="{{ route('peminjaman.approve', $peminjaman) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Catatan (opsional)</label>
                    <textarea name="catatan_approval" class="form-control" rows="2"></textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" name="aksi" value="setuju" class="btn btn-success">
                        <i data-lucide="check"></i> Setujui
                    </button>
                    <button type="submit" name="aksi" value="tolak" class="btn btn-danger">
                        <i data-lucide="x"></i> Tolak
                    </button>
                </div>
            </form>
            @endif

            @if($peminjaman->status == 'disetujui' && auth()->user()->canProcessReturn())
            <hr>
            <form action="{{ route('peminjaman.dipinjam', $peminjaman) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary btn-block" onclick="return confirm('Konfirmasi barang telah diserahkan ke peminjam?')">
                    <i data-lucide="package"></i> Tandai Barang Diserahkan
                </button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>lucide.createIcons();</script>
@endpush
