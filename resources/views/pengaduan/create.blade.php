@extends('layouts.app')

@section('title', 'Buat Pengaduan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Buat <span>Pengaduan</span></h1>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <a href="{{ route('pengaduan.index') }}">Pengaduan</a>
            <span>/</span>
            <span>Buat</span>
        </div>
    </div>
</div>

<div class="card" style="max-width: 700px;">
    <div class="card-header">
        <h3 class="card-title"><i data-lucide="message-square-plus"></i> Form Pengaduan</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label for="judul" class="form-label required">Judul Pengaduan</label>
                <input type="text" id="judul" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul') }}" placeholder="Contoh: Proyektor Lab 1 Tidak Menyala" required>
                @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi" class="form-label required">Deskripsi Masalah</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="4" placeholder="Jelaskan detail masalah yang terjadi..." required>{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="lokasi" class="form-label required">Lokasi</label>
                    <input type="text" id="lokasi" name="lokasi" class="form-control @error('lokasi') is-invalid @enderror" value="{{ old('lokasi') }}" placeholder="Contoh: Lab Komputer 1" required>
                    @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="jenis_sarpras" class="form-label">Jenis Sarpras</label>
                    <input type="text" id="jenis_sarpras" name="jenis_sarpras" class="form-control" value="{{ old('jenis_sarpras') }}" placeholder="Contoh: Proyektor">
                </div>
            </div>

            <div class="form-group">
                <label for="prioritas" class="form-label required">Prioritas</label>
                <select id="prioritas" name="prioritas" class="form-control @error('prioritas') is-invalid @enderror" required>
                    <option value="rendah" {{ old('prioritas') == 'rendah' ? 'selected' : '' }}>Rendah - Tidak mendesak</option>
                    <option value="sedang" {{ old('prioritas', 'sedang') == 'sedang' ? 'selected' : '' }}>Sedang - Perlu ditangani</option>
                    <option value="tinggi" {{ old('prioritas') == 'tinggi' ? 'selected' : '' }}>Tinggi - Sangat mendesak</option>
                </select>
                @error('prioritas') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="foto" class="form-label">Foto (opsional)</label>
                <input type="file" id="foto" name="foto" class="form-control" accept="image/*">
                <small class="text-muted">Upload foto untuk dokumentasi masalah</small>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i data-lucide="send"></i> Kirim Pengaduan</button>
                <a href="{{ route('pengaduan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>lucide.createIcons();</script>
@endpush
