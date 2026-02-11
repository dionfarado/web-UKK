@extends('layouts.app')

@section('title', 'Detail Pengembalian')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Detail <span>Pengembalian</span></h1>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <a href="{{ route('pengembalian.index') }}">Pengembalian</a>
            <span>/</span>
            <span>Detail</span>
        </div>
    </div>
    <a href="{{ route('pengembalian.index') }}" class="btn btn-secondary">
        <i data-lucide="arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i data-lucide="clipboard-check"></i>
            Informasi Pengembalian
        </h3>
        <span class="badge badge-success">Selesai</span>
    </div>
    <div class="card-body">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div>
                <h4 style="margin-bottom: 1rem; color: var(--primary);">Data Peminjaman</h4>
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 150px;">Kode Peminjaman</th>
                        <td>{{ $pengembalian->peminjaman->kode_peminjaman }}</td>
                    </tr>
                    <tr>
                        <th>Peminjam</th>
                        <td>{{ $pengembalian->peminjaman->user->name }}</td>
                    </tr>
                    <tr>
                        <th>Barang</th>
                        <td>{{ $pengembalian->peminjaman->sarpras->nama }} ({{ $pengembalian->peminjaman->sarpras->kode }})</td>
                    </tr>
                    <tr>
                        <th>Jumlah</th>
                        <td>{{ $pengembalian->peminjaman->jumlah }} unit</td>
                    </tr>
                    <tr>
                        <th>Tanggal Pinjam</th>
                        <td>{{ \Carbon\Carbon::parse($pengembalian->peminjaman->tgl_pinjam)->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <th>Rencana Kembali</th>
                        <td>{{ \Carbon\Carbon::parse($pengembalian->peminjaman->tgl_kembali_rencana)->format('d M Y') }}</td>
                    </tr>
                </table>
            </div>

            <div>
                <h4 style="margin-bottom: 1rem; color: var(--primary);">Data Pengembalian</h4>
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 150px;">Tanggal Kembali</th>
                        <td>{{ \Carbon\Carbon::parse($pengembalian->tgl_pengembalian)->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <th>Petugas Penerima</th>
                        <td>{{ $pengembalian->processor ? $pengembalian->processor->name : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Kondisi Akhir</th>
                        <td>
                            @if($pengembalian->kondisi_alat == 'baik')
                                <span class="badge badge-success">Baik</span>
                            @elseif($pengembalian->kondisi_alat == 'cacat')
                                <span class="badge badge-warning">Cacat Ringan</span>
                            @elseif($pengembalian->kondisi_alat == 'rusak')
                                <span class="badge badge-danger">Rusak</span>
                            @elseif($pengembalian->kondisi_alat == 'hilang')
                                <span class="badge badge-danger">Hilang</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Denda</th>
                        <td>{{ $pengembalian->denda > 0 ? 'Rp ' . number_format($pengembalian->denda, 0, ',', '.') : '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        @if($pengembalian->deskripsi_kerusakan || $pengembalian->catatan_petugas)
        <hr style="margin: 2rem 0; border-color: var(--light);">
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            @if($pengembalian->deskripsi_kerusakan)
            <div>
                <h5 style="font-weight: 600; margin-bottom: 0.5rem;">Deskripsi Kerusakan</h5>
                <p class="text-muted" style="background: var(--light); padding: 1rem; border-radius: 8px;">
                    {{ $pengembalian->deskripsi_kerusakan }}
                </p>
            </div>
            @endif

            @if($pengembalian->catatan_petugas)
            <div>
                <h5 style="font-weight: 600; margin-bottom: 0.5rem;">Catatan Petugas</h5>
                <p class="text-muted" style="background: var(--light); padding: 1rem; border-radius: 8px;">
                    {{ $pengembalian->catatan_petugas }}
                </p>
            </div>
            @endif
        </div>
        @endif

        @if($pengembalian->foto)
        <div style="margin-top: 2rem;">
            <h4 style="margin-bottom: 1rem;">Foto Bukti Pengembalian</h4>
            <div style="padding: 1rem; background: var(--light); border-radius: 12px; display: inline-block;">
                <img src="{{ Storage::url($pengembalian->foto) }}" alt="Foto Pengembalian" style="max-height: 400px; border-radius: 8px;">
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    lucide.createIcons();
</script>
@endpush
