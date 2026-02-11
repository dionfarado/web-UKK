@extends('layouts.app')

@section('title', isset($kategori) ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">{{ isset($kategori) ? 'Edit' : 'Tambah' }} <span>Kategori</span></h1>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <a href="{{ route('kategori.index') }}">Kategori</a>
            <span>/</span>
            <span>{{ isset($kategori) ? 'Edit' : 'Tambah' }}</span>
        </div>
    </div>
</div>

<div class="card" style="max-width: 500px;">
    <div class="card-header">
        <h3 class="card-title">
            <i data-lucide="folder-plus"></i>
            Form Kategori
        </h3>
    </div>
    <div class="card-body">
        <form action="{{ isset($kategori) ? route('kategori.update', $kategori) : route('kategori.store') }}" method="POST">
            @csrf
            @if(isset($kategori)) @method('PUT') @endif
            
            <div class="form-group">
                <label for="nama" class="form-label required">Nama Kategori</label>
                <input type="text" id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $kategori->nama ?? '') }}" required>
                @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="3">{{ old('deskripsi', $kategori->deskripsi ?? '') }}</textarea>
                @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="save"></i>
                    {{ isset($kategori) ? 'Update' : 'Simpan' }}
                </button>
                <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>lucide.createIcons();</script>
@endpush
