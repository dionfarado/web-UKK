@extends('layouts.app')

@section('title', isset($sarpra) ? 'Edit Sarpras' : 'Tambah Sarpras')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ isset($sarpra) ? 'Edit' : 'Tambah' }} <span>Sarpras</span></h1>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <a href="{{ route('sarpras.index') }}">Sarpras</a>
            <span>/</span>
            <span>{{ isset($sarpra) ? 'Edit' : 'Tambah' }}</span>
        </div>
    </div>
</div>

<div class="card" style="max-width: 700px;">
    <div class="card-header">
        <h3 class="card-title">
            <i data-lucide="box"></i>
            Form Sarpras
        </h3>
    </div>
    <div class="card-body">
        <form action="{{ isset($sarpra) ? route('sarpras.update', $sarpra) : route('sarpras.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($sarpra)) @method('PUT') @endif
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="nama" class="form-label required">Nama Sarpras</label>
                    <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $sarpra->nama ?? '') }}" required>
                    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="kategori_id" class="form-label required">Kategori</label>
                    <select id="kategori_id" name="kategori_id" class="form-control @error('kategori_id') is-invalid @enderror" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($kategoris as $kat)
                        <option value="{{ $kat->id }}" {{ old('kategori_id', $sarpra->kategori_id ?? '') == $kat->id ? 'selected' : '' }}>{{ $kat->nama }}</option>
                        @endforeach
                    </select>
                    @error('kategori_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="lokasi" class="form-label required">Lokasi</label>
                    <input type="text" id="lokasi" name="lokasi" class="form-control @error('lokasi') is-invalid @enderror" value="{{ old('lokasi', $sarpra->lokasi ?? '') }}" placeholder="Contoh: Lab Komputer 1" required>
                    @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="jumlah_stok" class="form-label required">Jumlah Stok</label>
                    <input type="number" id="jumlah_stok" name="jumlah_stok" class="form-control @error('jumlah_stok') is-invalid @enderror" value="{{ old('jumlah_stok', $sarpra->jumlah_stok ?? 1) }}" min="0" required>
                    @error('jumlah_stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="kondisi" class="form-label required">Kondisi</label>
                    <select id="kondisi" name="kondisi" class="form-control @error('kondisi') is-invalid @enderror" required>
                        <option value="baik" {{ old('kondisi', $sarpra->kondisi ?? '') == 'baik' ? 'selected' : '' }}>Baik</option>
                        <option value="cacat" {{ old('kondisi', $sarpra->kondisi ?? '') == 'cacat' ? 'selected' : '' }}>Cacat (Rusak Ringan)</option>
                        <option value="rusak" {{ old('kondisi', $sarpra->kondisi ?? '') == 'rusak' ? 'selected' : '' }}>Rusak (Rusak Berat)</option>
                        <option value="butuh_maintenance" {{ old('kondisi', $sarpra->kondisi ?? '') == 'butuh_maintenance' ? 'selected' : '' }}>Butuh Maintenance</option>
                    </select>
                    @error('kondisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="tanggal_perolehan" class="form-label">Tanggal Perolehan</label>
                    <input type="date" id="tanggal_perolehan" name="tanggal_perolehan" class="form-control" value="{{ old('tanggal_perolehan', isset($sarpra) && $sarpra->tanggal_perolehan ? $sarpra->tanggal_perolehan->format('Y-m-d') : '') }}">
                </div>

                <div class="form-group">
                    <label for="nilai_perolehan" class="form-label">Nilai Perolehan (Rp)</label>
                    <input type="number" id="nilai_perolehan" name="nilai_perolehan" class="form-control" value="{{ old('nilai_perolehan', $sarpra->nilai_perolehan ?? '') }}" min="0">
                </div>

                <div class="form-group">
                    <label for="foto" class="form-label">Foto</label>
                    <input type="file" id="foto" name="foto" class="form-control" accept="image/*">
                    @if(isset($sarpra) && $sarpra->foto)
                    <small class="text-muted">Foto saat ini tersimpan. Upload baru untuk mengganti.</small>
                    @endif
                </div>
            </div>

            <div class="form-group">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $sarpra->deskripsi ?? '') }}</textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="save"></i>
                    {{ isset($sarpra) ? 'Update' : 'Simpan' }}
                </button>
                <a href="{{ route('sarpras.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>lucide.createIcons();</script>
@endpush
