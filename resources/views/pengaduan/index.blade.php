@extends('layouts.app')

@section('title', 'Pengaduan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Data <span>Pengaduan</span></h1>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <span>Pengaduan</span>
        </div>
    </div>
    <a href="{{ route('pengaduan.create') }}" class="btn btn-primary">
        <i data-lucide="plus"></i>
        Buat Pengaduan
    </a>
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('pengaduan.index') }}" method="GET" class="d-flex gap-3 flex-wrap align-center">
            <div class="form-group" style="margin-bottom: 0; flex: 1; min-width: 200px;">
                <input type="text" name="search" class="form-control" placeholder="Cari judul, lokasi..." value="{{ request('search') }}">
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <select name="status" class="form-control">
                    <option value="">Semua Status</option>
                    <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="ditutup" {{ request('status') == 'ditutup' ? 'selected' : '' }}>Ditutup</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary"><i data-lucide="search"></i> Filter</button>
            <a href="{{ route('pengaduan.index') }}" class="btn btn-secondary">Reset</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Pelapor</th>
                        <th>Lokasi</th>
                        <th>Prioritas</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengaduan as $item)
                    <tr>
                        <td><strong>{{ Str::limit($item->judul, 40) }}</strong></td>
                        <td>{{ $item->user->name }}</td>
                        <td>{{ $item->lokasi }}</td>
                        <td>{!! $item->prioritas_badge !!}</td>
                        <td>{!! $item->status_badge !!}</td>
                        <td>{{ $item->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('pengaduan.show', $item) }}" class="btn btn-sm btn-info">
                                <i data-lucide="eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            <div class="empty-state"><p>Belum ada data pengaduan.</p></div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pengaduan->hasPages())
    <div class="card-footer">{{ $pengaduan->links() }}</div>
    @endif
</div>
@endsection

@push('scripts')
<script>lucide.createIcons();</script>
@endpush
