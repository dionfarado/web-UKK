@extends('layouts.app')

@section('title', 'Data Sarpras')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Data <span>Sarpras</span></h1>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <span>Sarpras</span>
        </div>
    </div>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('sarpras.create') }}" class="btn btn-primary">
        <i data-lucide="plus"></i>
        Tambah Sarpras
    </a>
    @endif
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('sarpras.index') }}" method="GET" class="d-flex gap-3 flex-wrap align-center">
            <div class="form-group" style="margin-bottom: 0; flex: 1; min-width: 200px;">
                <input type="text" name="search" class="form-control" placeholder="Cari nama, kode, lokasi..." value="{{ request('search') }}">
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <select name="kategori" class="form-control">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kat)
                    <option value="{{ $kat->id }}" {{ request('kategori') == $kat->id ? 'selected' : '' }}>{{ $kat->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <select name="kondisi" class="form-control">
                    <option value="">Semua Kondisi</option>
                    <option value="baik" {{ request('kondisi') == 'baik' ? 'selected' : '' }}>Baik</option>
                    <option value="cacat" {{ request('kondisi') == 'cacat' ? 'selected' : '' }}>Cacat</option>
                    <option value="rusak" {{ request('kondisi') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                    <option value="butuh_maintenance" {{ request('kondisi') == 'butuh_maintenance' ? 'selected' : '' }}>Butuh Maintenance</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">
                <i data-lucide="search"></i>
                Filter
            </button>
            <a href="{{ route('sarpras.index') }}" class="btn btn-secondary">Reset</a>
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
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Stok</th>
                        <th>Kondisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sarpras as $item)
                    <tr>
                        <td><strong>{{ $item->kode }}</strong></td>
                        <td>{{ $item->nama }}</td>
                        <td><span class="badge badge-secondary">{{ $item->kategori->nama }}</span></td>
                        <td>{{ $item->lokasi }}</td>
                        <td>
                            <span class="badge {{ $item->jumlah_stok > 0 ? 'badge-success' : 'badge-danger' }}">
                                {{ $item->jumlah_stok }} unit
                            </span>
                        </td>
                        <td>{!! $item->kondisi_badge !!}</td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('sarpras.show', $item) }}" class="btn btn-sm btn-info">
                                    <i data-lucide="eye"></i>
                                </a>
                                @if(auth()->user()->isAdmin())
                                <a href="{{ route('sarpras.edit', $item) }}" class="btn btn-sm btn-warning">
                                    <i data-lucide="edit"></i>
                                </a>
                                <form action="{{ route('sarpras.destroy', $item) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus sarpras ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i data-lucide="trash-2"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            <div class="empty-state">
                                <p>Belum ada data sarpras.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($sarpras->hasPages())
    <div class="card-footer">{{ $sarpras->links() }}</div>
    @endif
</div>
@endsection

@push('scripts')
<script>lucide.createIcons();</script>
@endpush
