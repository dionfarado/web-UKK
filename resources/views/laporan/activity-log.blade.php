@extends('layouts.app')

@section('title', 'Audit Trail - Activity Log')

@section('content')
<div class="page-header" style="margin-bottom: 2.5rem;">
    <div>
        <h1 class="page-title" style="font-weight: 800; font-size: 2.25rem; letter-spacing: -0.04em;">
            Audit <span class="gradient-text">Trail</span>
        </h1>
        <div class="breadcrumb" style="font-weight: 500; color: rgba(255, 255, 255, 0.7); font-size: 1rem;">
            Log aktivitas sistem untuk pemantauan keamanan dan audit
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="glass-card mb-4" style="padding: 1.5rem; border-radius: 20px;">
    <form action="{{ route('laporan.activity-log') }}" method="GET" class="d-flex gap-4 flex-wrap align-items-end">
        <div class="form-group mb-0" style="flex: 1; min-width: 150px;">
            <label class="form-label" style="font-weight: 700; font-size: 0.85rem; color: #FFFFFF;">DARI TANGGAL</label>
            <input type="date" name="tgl_dari" class="form-control" value="{{ request('tgl_dari') }}" style="border-radius: 10px; border: 1px solid var(--glass-border); background: rgba(255,255,255,0.05); color: white;">
        </div>
        <div class="form-group mb-0" style="flex: 1; min-width: 150px;">
            <label class="form-label" style="font-weight: 700; font-size: 0.85rem; color: #FFFFFF;">SAMPAI TANGGAL</label>
            <input type="date" name="tgl_sampai" class="form-control" value="{{ request('tgl_sampai') }}" style="border-radius: 10px; border: 1px solid var(--glass-border); background: rgba(255,255,255,0.05); color: white;">
        </div>
        <div class="form-group mb-0" style="flex: 1; min-width: 150px;">
            <label class="form-label" style="font-weight: 700; font-size: 0.85rem; color: #FFFFFF;">AKSI</label>
            <select name="aksi" class="form-control" style="border-radius: 10px; border: 1px solid var(--glass-border); background: rgba(255,255,255,0.05); color: white;">
                <option value="" style="background: var(--white);">Semua Aksi</option>
                @foreach($aksiList as $aksi)
                    <option value="{{ $aksi }}" {{ request('aksi') == $aksi ? 'selected' : '' }} style="background: var(--white);">{{ ucfirst($aksi) }}</option>
                @endforeach
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary" style="padding: 10px 24px; border-radius: 12px; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                <i data-lucide="search" style="width: 18px;"></i> FILTER
            </button>
            <a href="{{ route('laporan.activity-log') }}" class="btn btn-secondary" style="padding: 10px 18px; border-radius: 12px; font-weight: 700;">RESET</a>
        </div>
    </form>
</div>

<!-- Table Card -->
<div class="glass-card" style="padding: 0; border-radius: 20px; overflow: hidden;">
    <div class="table-responsive">
        <table class="table" style="margin-bottom: 0;">
            <thead style="background: rgba(255, 255, 255, 0.03);">
                <tr>
                    <th style="padding: 1.25rem 1.5rem; font-size: 0.75rem; color: rgba(255,255,255,0.6); text-transform: uppercase; letter-spacing: 0.05em;">Waktu</th>
                    <th style="padding: 1.25rem 1.5rem; font-size: 0.75rem; color: rgba(255,255,255,0.6); text-transform: uppercase; letter-spacing: 0.05em;">Pengguna</th>
                    <th style="padding: 1.25rem 1.5rem; font-size: 0.75rem; color: rgba(255,255,255,0.6); text-transform: uppercase; letter-spacing: 0.05em;">Aksi</th>
                    <th style="padding: 1.25rem 1.5rem; font-size: 0.75rem; color: rgba(255,255,255,0.6); text-transform: uppercase; letter-spacing: 0.05em;">Keterangan</th>
                    <th style="padding: 1.25rem 1.5rem; font-size: 0.75rem; color: rgba(255,255,255,0.6); text-transform: uppercase; letter-spacing: 0.05em;">Meta</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td style="padding: 1.25rem 1.5rem;">
                        <div class="d-flex flex-column">
                            <span style="font-weight: 800; color: #FFFFFF;">{{ $log->created_at->translatedFormat('d M Y') }}</span>
                            <small style="color: rgba(255,255,255,0.6); font-weight: 600;">{{ $log->created_at->format('H:i:s') }}</small>
                        </div>
                    </td>
                    <td style="padding: 1.25rem 1.5rem;">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width: 36px; height: 36px; background: linear-gradient(135deg, var(--primary), #D97706); color: white; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.9rem; box-shadow: 0 4px 10px rgba(146, 64, 14, 0.2);">
                                {{ substr($log->user->name ?? '?', 0, 1) }}
                            </div>
                            <div class="d-flex flex-column">
                                <span style="font-weight: 700; font-size: 0.95rem; color: #FFFFFF;">{{ $log->user->name ?? 'System' }}</span>
                                <span style="font-size: 0.75rem; color: rgba(255,255,255,0.6);">{{ $log->user->role ?? 'N/A' }}</span>
                            </div>
                        </div>
                    </td>
                    <td style="padding: 1.25rem 1.5rem;">
                        @php
                            $colorMap = [
                                'login' => ['text' => '#10b981', 'bg' => 'rgba(16, 185, 129, 0.1)'],
                                'logout' => ['text' => '#64748b', 'bg' => 'rgba(100, 116, 139, 0.1)'],
                                'create' => ['text' => '#B45309', 'bg' => 'rgba(180, 83, 9, 0.15)'],
                                'update' => ['text' => '#f59e0b', 'bg' => 'rgba(245, 158, 11, 0.1)'],
                                'delete' => ['text' => '#ef4444', 'bg' => 'rgba(239, 68, 68, 0.1)'],
                                'approve' => ['text' => '#10b981', 'bg' => 'rgba(16, 185, 129, 0.1)'],
                                'reject' => ['text' => '#ef4444', 'bg' => 'rgba(239, 68, 68, 0.1)'],
                                'return' => ['text' => '#06b6d4', 'bg' => 'rgba(6, 182, 212, 0.1)'],
                            ];
                            $style = $colorMap[$log->aksi] ?? ['text' => '#6366f1', 'bg' => 'rgba(99, 102, 241, 0.1)'];
                        @endphp
                        <span style="padding: 6px 14px; border-radius: 8px; font-size: 0.75rem; font-weight: 800; color: {{ $style['text'] }}; background: {{ $style['bg'] }}; text-transform: uppercase; letter-spacing: 0.05em;">
                            {{ $log->aksi }}
                        </span>
                    </td>
                    <td style="padding: 1.25rem 1.5rem;">
                        <span style="font-weight: 500; font-size: 0.95rem; color: rgba(255,255,255,0.9); line-height: 1.5;">{{ $log->deskripsi }}</span>
                    </td>
                    <td style="padding: 1.25rem 1.5rem;">
                        <div style="font-size: 0.7rem; color: rgba(255,255,255,0.5); display: flex; flex-direction: column; gap: 2px;">
                            <span style="display: flex; align-items: center; gap: 4px;"><i data-lucide="monitor" style="width: 12px;"></i> {{ Str::limit($log->user_agent, 20) }}</span>
                            <span style="display: flex; align-items: center; gap: 4px;"><i data-lucide="map-pin" style="width: 12px;"></i> {{ $log->ip_address }}</span>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center" style="padding: 4rem;">
                        <div class="d-flex flex-column align-items-center opacity-50">
                            <i data-lucide="clipboard-list" style="width: 48px; height: 48px; margin-bottom: 1rem;"></i>
                            <span style="font-weight: 600;">Tidak ada catatan aktivitas.</span>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($logs->hasPages())
    <div style="padding: 1.5rem; border-top: 1px solid var(--glass-border); background: rgba(255, 255, 255, 0.02);">
        {{ $logs->links() }}
    </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
    lucide.createIcons();
</script>
@endpush
