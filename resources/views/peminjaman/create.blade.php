@extends('layouts.app')

@section('title', 'Ajukan Peminjaman')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Ajukan <span>Peminjaman</span></h1>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <a href="{{ route('peminjaman.index') }}">Peminjaman</a>
            <span>/</span>
            <span>Ajukan</span>
        </div>
    </div>
</div>

<div class="card" style="max-width: 700px;">
    <div class="card-header">
        <h3 class="card-title"><i data-lucide="clipboard-plus"></i> Form Peminjaman</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('peminjaman.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="sarpras_id" class="form-label required">Pilih Sarpras</label>
                <select id="sarpras_id" name="sarpras_id" class="form-control @error('sarpras_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Sarpras --</option>
                    @foreach($sarpras as $item)
                    <option value="{{ $item->id }}" {{ old('sarpras_id') == $item->id ? 'selected' : '' }} data-stok="{{ $item->available_stock }}">
                        {{ $item->nama }} ({{ $item->kode }}) - Stok: {{ $item->available_stock }} - {{ $item->lokasi }}
                    </option>
                    @endforeach
                </select>
                @error('sarpras_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div id="stok-info" class="alert alert-info" style="display: none;">
                Stok tersedia: <strong id="stok-value">0</strong> unit
            </div>

            <div class="form-group">
                <label for="jumlah" class="form-label required">Jumlah</label>
                <input type="number" id="jumlah" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror" value="{{ old('jumlah', 1) }}" min="1" required>
                @error('jumlah') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label for="tgl_pinjam" class="form-label required">Tanggal Pinjam</label>
                    <input type="date" id="tgl_pinjam" name="tgl_pinjam" class="form-control @error('tgl_pinjam') is-invalid @enderror" value="{{ old('tgl_pinjam', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required>
                    @error('tgl_pinjam') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="tgl_kembali_rencana" class="form-label required">Tanggal Kembali</label>
                    <input type="date" id="tgl_kembali_rencana" name="tgl_kembali_rencana" class="form-control @error('tgl_kembali_rencana') is-invalid @enderror" value="{{ old('tgl_kembali_rencana') }}" required>
                    @error('tgl_kembali_rencana') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="tujuan" class="form-label required">Tujuan/Keperluan</label>
                <textarea id="tujuan" name="tujuan" class="form-control @error('tujuan') is-invalid @enderror" rows="3" placeholder="Jelaskan keperluan peminjaman..." required>{{ old('tujuan') }}</textarea>
                @error('tujuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i data-lucide="send"></i> Ajukan</button>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
lucide.createIcons();

document.getElementById('sarpras_id').addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    const stok = selected.dataset.stok || 0;
    document.getElementById('stok-value').textContent = stok;
    document.getElementById('stok-info').style.display = stok > 0 ? 'block' : 'none';
    document.getElementById('jumlah').max = stok;
});
</script>
@endpush
