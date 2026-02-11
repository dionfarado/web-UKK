@extends('layouts.app')

@section('title', 'Detail Pengaduan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Detail <span>Pengaduan</span></h1>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <a href="{{ route('pengaduan.index') }}">Pengaduan</a>
            <span>/</span>
            <span>Detail</span>
        </div>
    </div>
    <a href="{{ route('pengaduan.index') }}" class="btn btn-secondary">
        <i data-lucide="arrow-left"></i> Kembali
    </a>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
    <div>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ $pengaduan->judul }}</h3>
                <div class="d-flex gap-2">
                    {!! $pengaduan->prioritas_badge !!}
                    {!! $pengaduan->status_badge !!}
                </div>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr><th style="width: 150px;">Pelapor</th><td>{{ $pengaduan->user->name }}</td></tr>
                    <tr><th>Lokasi</th><td>{{ $pengaduan->lokasi }}</td></tr>
                    <tr><th>Jenis Sarpras</th><td>{{ $pengaduan->jenis_sarpras ?? '-' }}</td></tr>
                    <tr><th>Tanggal Lapor</th><td>{{ $pengaduan->created_at->format('d M Y H:i') }}</td></tr>
                </table>
                
                <h4 class="mt-4">Deskripsi:</h4>
                <p>{{ $pengaduan->deskripsi }}</p>

                @if($pengaduan->foto)
                <h4 class="mt-4">Foto:</h4>
                <img src="{{ Storage::url($pengaduan->foto) }}" alt="Foto Pengaduan" style="max-width: 100%; border-radius: 8px;">
                @endif
            </div>
        </div>

        <!-- Catatan/Tindak Lanjut -->
        <div class="card mt-4">
            <div class="card-header">
                <h3 class="card-title"><i data-lucide="message-circle"></i> Catatan & Tindak Lanjut</h3>
            </div>
            <div class="card-body">
                @if($pengaduan->catatan->count() > 0)
                <div style="max-height: 400px; overflow-y: auto;">
                    @foreach($pengaduan->catatan as $catatan)
                    <div class="p-3 mb-3 rounded" style="background: var(--light);">
                        <div class="d-flex justify-between align-center mb-2">
                            <strong>{{ $catatan->user->name }}</strong>
                            <small class="text-muted">{{ $catatan->created_at->format('d M Y H:i') }}</small>
                        </div>
                        <p style="margin: 0;">{{ $catatan->catatan }}</p>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-muted">Belum ada catatan.</p>
                @endif

                @if(auth()->user()->canApprove())
                <hr>
                <form action="{{ route('pengaduan.addCatatan', $pengaduan) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Tambah Catatan</label>
                        <textarea name="catatan" class="form-control" rows="2" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm"><i data-lucide="plus"></i> Tambah Catatan</button>
                </form>
                @endif
            </div>
        </div>
    </div>

    <!-- Sidebar Actions -->
    <div>
        @if(auth()->user()->canApprove())
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Ubah Status</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('pengaduan.updateStatus', $pengaduan) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <select name="status" class="form-control">
                            <option value="menunggu" {{ $pengaduan->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                            <option value="diproses" {{ $pengaduan->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="selesai" {{ $pengaduan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="ditutup" {{ $pengaduan->status == 'ditutup' ? 'selected' : '' }}>Ditutup</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Update Status</button>
                </form>
            </div>
        </div>
        @endif

        <div class="card mt-4">
            <div class="card-header">
                <h3 class="card-title">Timeline</h3>
            </div>
            <div class="card-body">
                <div class="d-flex gap-2 align-center mb-3">
                    <span class="badge badge-success">●</span>
                    <div>
                        <strong>Dibuat</strong><br>
                        <small class="text-muted">{{ $pengaduan->created_at->format('d M Y H:i') }}</small>
                    </div>
                </div>
                @if($pengaduan->status != 'menunggu')
                <div class="d-flex gap-2 align-center">
                    <span class="badge badge-info">●</span>
                    <div>
                        <strong>Status: {{ ucfirst($pengaduan->status) }}</strong><br>
                        <small class="text-muted">{{ $pengaduan->updated_at->format('d M Y H:i') }}</small>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>lucide.createIcons();</script>
@endpush
