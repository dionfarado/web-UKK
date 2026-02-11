@extends('layouts.app')

@section('title', 'Sarpras Tersedia')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Cari <span>Sarpras</span></h1>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <span>Sarpras Tersedia</span>
        </div>
    </div>
</div>

<!-- Search -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('peminjaman.available') }}" method="GET" class="d-flex gap-3 flex-wrap align-center">
            <div class="form-group" style="margin-bottom: 0; flex: 1; min-width: 200px;">
                <input type="text" name="search" class="form-control" placeholder="Cari nama atau kode sarpras..." value="{{ request('search') }}">
            </div>
            <button type="submit" class="btn btn-primary"><i data-lucide="search"></i> Cari</button>
        </form>
    </div>
</div>

<!-- Grid Sarpras -->
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem;">
    @forelse($sarpras as $item)
    <div class="card">
        <div class="card-body">
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                <div style="width: 50px; height: 50px; background: var(--light); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">📦</div>
                <div>
                    <h4 style="margin: 0;">{{ $item->nama }}</h4>
                    <small class="text-muted">{{ $item->kode }}</small>
                </div>
            </div>
            <p><strong>Kategori:</strong> {{ $item->kategori->nama }}</p>
            <p><strong>Lokasi:</strong> {{ $item->lokasi }}</p>
            <p><strong>Stok Tersedia:</strong> <span class="badge badge-success">{{ $item->available_stock }} unit</span></p>
            <p><strong>Kondisi:</strong> {!! $item->kondisi_badge !!}</p>
            <a href="{{ route('peminjaman.create') }}?sarpras_id={{ $item->id }}" class="btn btn-primary btn-block">
                <i data-lucide="clipboard-plus"></i> Pinjam
            </a>
        </div>
    </div>
    @empty
    <div class="card" style="grid-column: 1 / -1;">
        <div class="card-body">
            <div class="empty-state">
                <i data-lucide="package-x" class="empty-state-icon"></i>
                <h3>Tidak Ada Sarpras Tersedia</h3>
                <p>Semua sarpras sedang dipinjam atau dalam kondisi rusak.</p>
            </div>
        </div>
    </div>
    @endforelse
</div>

@if($sarpras->hasPages())
<div class="mt-4">{{ $sarpras->links() }}</div>
@endif
@endsection

@push('scripts')
<script>lucide.createIcons();</script>
@endpush
