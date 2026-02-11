@extends('layouts.app')

@section('title', 'Peminjaman')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Data <span>Peminjaman</span></h1>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <span>Peminjaman</span>
        </div>
    </div>
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
        <i data-lucide="plus"></i>
        Ajukan Peminjaman
    </a>
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('peminjaman.index') }}" method="GET" class="d-flex gap-3 flex-wrap align-center">
            <div class="form-group" style="margin-bottom: 0; flex: 1; min-width: 200px;">
                <input type="text" name="search" class="form-control" placeholder="Cari kode, nama..." value="{{ request('search') }}">
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <select name="status" class="form-control">
                    <option value="">Semua Status</option>
                    <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary"><i data-lucide="search"></i> Filter</button>
            <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Reset</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Peminjam</th>
                        <th>Sarpras</th>
                        <th>Jumlah</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $item)
                    <tr>
                        <td><strong>{{ $item->kode_peminjaman }}</strong></td>
                        <td>{{ $item->user->name }}</td>
                        <td>{{ $item->sarpras->nama }}</td>
                        <td>{{ $item->jumlah }}</td>
                        <td>{{ $item->tgl_pinjam->format('d M Y') }}</td>
                        <td>{{ $item->tgl_kembali_rencana->format('d M Y') }}</td>
                        <td>{!! $item->status_badge !!}</td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('peminjaman.show', $item) }}" class="btn btn-sm btn-info">
                                    <i data-lucide="eye"></i>
                                </a>
                                @if($item->status == 'disetujui' || $item->status == 'dipinjam')
                                <a href="{{ route('peminjaman.cetak', $item) }}" class="btn btn-sm btn-primary" target="_blank">
                                    <i data-lucide="printer"></i>
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">
                            <div class="empty-state"><p>Belum ada data peminjaman.</p></div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($peminjaman->hasPages())
    <div class="card-footer">{{ $peminjaman->links() }}</div>
    @endif
</div>
@endsection

@push('scripts')
<script>lucide.createIcons();</script>
@endpush
