@extends('layouts.app')

@section('title', 'Proses Pengembalian')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Proses <span>Pengembalian</span></h1>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <a href="{{ route('pengembalian.index') }}">Pengembalian</a>
            <span>/</span>
            <span>Proses</span>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
    <!-- Form Input Kode -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i data-lucide="scan"></i> Scan/Input Kode Peminjaman</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('pengembalian.create') }}" method="GET">
                <div class="form-group">
                    <label class="form-label">Kode Peminjaman</label>
                    <input type="text" name="kode" class="form-control" placeholder="Masukkan atau scan kode..." value="{{ request('kode') }}" autofocus>
                </div>
                <button type="submit" class="btn btn-primary"><i data-lucide="search"></i> Cari</button>
            </form>

            @if($peminjamanAktif->count() > 0)
            <hr>
            <h4>Atau Pilih dari Daftar:</h4>
            <div style="max-height: 300px; overflow-y: auto;">
                @foreach($peminjamanAktif as $p)
                <a href="{{ route('pengembalian.create', ['kode' => $p->kode_peminjaman]) }}" class="d-block p-3 mb-2 rounded" style="background: var(--light); text-decoration: none;">
                    <strong>{{ $p->kode_peminjaman }}</strong><br>
                    <small>{{ $p->user->name }} - {{ $p->sarpras->nama }}</small><br>
                    <small class="text-muted">Jatuh tempo: {{ $p->tgl_kembali_rencana->format('d M Y') }}
                        @if($p->isOverdue()) <span class="badge badge-danger">Terlambat</span> @endif
                    </small>
                </a>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    <!-- Form Pengembalian -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i data-lucide="clipboard-check"></i> Form Pengembalian</h3>
        </div>
        <div class="card-body">
            @if($peminjaman)
            <div class="alert alert-info">
                <strong>Data Peminjaman Ditemukan!</strong>
            </div>
            
            <table class="table mb-4">
                <tr><th>Kode</th><td>{{ $peminjaman->kode_peminjaman }}</td></tr>
                <tr><th>Peminjam</th><td>{{ $peminjaman->user->name }}</td></tr>
                <tr><th>Sarpras</th><td>{{ $peminjaman->sarpras->nama }}</td></tr>
                <tr><th>Jumlah</th><td>{{ $peminjaman->jumlah }} unit</td></tr>
                <tr><th>Tgl Pinjam</th><td>{{ $peminjaman->tgl_pinjam->format('d M Y') }}</td></tr>
                <tr><th>Jatuh Tempo</th><td>
                    {{ $peminjaman->tgl_kembali_rencana->format('d M Y') }}
                    @if($peminjaman->isOverdue()) <span class="badge badge-danger">TERLAMBAT</span> @endif
                </td></tr>
            </table>

            <form action="{{ route('pengembalian.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="peminjaman_id" value="{{ $peminjaman->id }}">

                <div class="form-group">
                    <label class="form-label required">Kondisi Alat Saat Dikembalikan</label>
                    <select name="kondisi_alat" class="form-control @error('kondisi_alat') is-invalid @enderror" required id="kondisi_alat">
                        @foreach($kondisiOptions as $val => $label)
                        <option value="{{ $val }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('kondisi_alat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group" id="kerusakan-group" style="display: none;">
                    <label class="form-label">Deskripsi Kerusakan</label>
                    <textarea name="deskripsi_kerusakan" class="form-control" rows="3" placeholder="Jelaskan kerusakan yang terjadi..."></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Foto Kondisi (opsional)</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                </div>

                <div class="form-group">
                    <label class="form-label">Catatan Petugas</label>
                    <textarea name="catatan_petugas" class="form-control" rows="2"></textarea>
                </div>

                <button type="submit" class="btn btn-success btn-block">
                    <i data-lucide="check-circle"></i> Proses Pengembalian
                </button>
            </form>
            @else
            <div class="empty-state">
                <i data-lucide="scan" class="empty-state-icon"></i>
                <h3>Masukkan Kode Peminjaman</h3>
                <p>Scan QR code pada bukti peminjaman atau input kode secara manual.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
lucide.createIcons();

document.getElementById('kondisi_alat')?.addEventListener('change', function() {
    const kerusakanGroup = document.getElementById('kerusakan-group');
    if (this.value === 'cacat' || this.value === 'rusak' || this.value === 'hilang') {
        kerusakanGroup.style.display = 'block';
    } else {
        kerusakanGroup.style.display = 'none';
    }
});
</script>
@endpush
