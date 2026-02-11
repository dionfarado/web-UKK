@extends('layouts.app')

@section('title', 'Kategori Sarpras')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Kategori <span>Sarpras</span></h1>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <span>Kategori</span>
        </div>
    </div>
    <a href="{{ route('kategori.create') }}" class="btn btn-primary">
        <i data-lucide="plus"></i>
        Tambah Kategori
    </a>
</div>

<div class="card">
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Item</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategoris as $index => $kategori)
                    <tr>
                        <td>{{ $kategoris->firstItem() + $index }}</td>
                        <td><strong>{{ $kategori->nama }}</strong></td>
                        <td>{{ Str::limit($kategori->deskripsi, 50) ?? '-' }}</td>
                        <td><span class="badge badge-info">{{ $kategori->sarpras_count }} item</span></td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('kategori.edit', $kategori) }}" class="btn btn-sm btn-warning">
                                    <i data-lucide="edit"></i>
                                </a>
                                <form action="{{ route('kategori.destroy', $kategori) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i data-lucide="trash-2"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            <div class="empty-state">
                                <p>Belum ada data kategori.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($kategoris->hasPages())
    <div class="card-footer">{{ $kategoris->links() }}</div>
    @endif
</div>
@endsection

@push('scripts')
<script>lucide.createIcons();</script>
@endpush
