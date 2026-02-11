@extends('layouts.app')

@section('title', 'Pengembalian')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Proses <span>Pengembalian</span></h1>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <span>Pengembalian</span>
        </div>
    </div>
    <a href="{{ route('pengembalian.create') }}" class="btn btn-primary">
        <i data-lucide="package-check"></i>
        Proses Pengembalian
    </a>
</div>

<div class="card">
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode Pinjam</th>
                        <th>Peminjam</th>
                        <th>Sarpras</th>
                        <th>Tgl Kembali</th>
                        <th>Kondisi</th>
                        <th>Diproses Oleh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengembalian as $item)
                    <tr>
                        <td><strong>{{ $item->peminjaman->kode_peminjaman }}</strong></td>
                        <td>{{ $item->peminjaman->user->name }}</td>
                        <td>{{ $item->peminjaman->sarpras->nama }}</td>
                        <td>{{ $item->tgl_pengembalian->format('d M Y') }}</td>
                        <td>{!! $item->kondisi_badge !!}</td>
                        <td>{{ $item->processor->name }}</td>
                        <td>
                            <a href="{{ route('pengembalian.show', $item) }}" class="btn btn-sm btn-info">
                                <i data-lucide="eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            <div class="empty-state"><p>Belum ada data pengembalian.</p></div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pengembalian->hasPages())
    <div class="card-footer">{{ $pengembalian->links() }}</div>
    @endif
</div>
@endsection

@push('scripts')
<script>lucide.createIcons();</script>
@endpush
