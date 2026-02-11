<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SARPRAS') - Sistem Manajemen Sarpras</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/lucide@latest/dist/umd/lucide.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @stack('styles')
</head>
<body class="dashboard-body">
    <div class="app-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-brand-icon">
                    <i data-lucide="package"></i>
                </div>
                <div class="sidebar-brand">
                    SIM SARPRAS
                    <span>Sistem Inventaris Sekolah</span>
                </div>
            </div>

            <ul class="sidebar-menu">
                <li class="menu-label">Menu Utama</li>
                <li class="menu-item">
                    <a href="{{ route('dashboard') }}" class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i data-lucide="layout-dashboard"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                @if(auth()->user()->isAdmin())
                <li class="menu-label">Master Data</li>
                <li class="menu-item">
                    <a href="{{ route('users.index') }}" class="menu-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i data-lucide="users"></i>
                        <span>Manajemen User</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('kategori.index') }}" class="menu-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                        <i data-lucide="folder"></i>
                        <span>Kategori Sarpras</span>
                    </a>
                </li>
                @endif

                @if(auth()->user()->isAdmin() || auth()->user()->isPetugas())
                @if(!auth()->user()->isAdmin()) <li class="menu-label">Master Data</li> @endif
                <li class="menu-item">
                    <a href="{{ route('sarpras.index') }}" class="menu-link {{ request()->routeIs('sarpras.*') ? 'active' : '' }}">
                        <i data-lucide="box"></i>
                        <span>Data Sarpras</span>
                    </a>
                </li>
                @endif

                <li class="menu-label">Transaksi</li>
                @if(auth()->user()->isPengguna())
                <li class="menu-item">
                    <a href="{{ route('peminjaman.available') }}" class="menu-link {{ request()->routeIs('peminjaman.available') ? 'active' : '' }}">
                        <i data-lucide="search"></i>
                        <span>Cari Sarpras</span>
                    </a>
                </li>
                @endif
                <li class="menu-item">
                    <a href="{{ route('peminjaman.index') }}" class="menu-link {{ request()->routeIs('peminjaman.index', 'peminjaman.show') ? 'active' : '' }}">
                        <i data-lucide="clipboard-list"></i>
                        <span>Peminjaman</span>
                    </a>
                </li>
                @if(auth()->user()->canProcessReturn())
                <li class="menu-item">
                    <a href="{{ route('pengembalian.index') }}" class="menu-link {{ request()->routeIs('pengembalian.*') ? 'active' : '' }}">
                        <i data-lucide="package-check"></i>
                        <span>Pengembalian</span>
                    </a>
                </li>
                @endif
                <li class="menu-item">
                    <a href="{{ route('pengaduan.index') }}" class="menu-link {{ request()->routeIs('pengaduan.*') ? 'active' : '' }}">
                        <i data-lucide="message-square-warning"></i>
                        <span>Pengaduan</span>
                    </a>
                </li>

                @if(auth()->user()->isAdmin())
                <li class="menu-label">Laporan</li>
                <li class="menu-item">
                    <a href="{{ route('laporan.peminjaman') }}" class="menu-link {{ request()->routeIs('laporan.peminjaman') ? 'active' : '' }}">
                        <i data-lucide="file-text"></i>
                        <span>Laporan Peminjaman</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('laporan.pengaduan') }}" class="menu-link {{ request()->routeIs('laporan.pengaduan') ? 'active' : '' }}">
                        <i data-lucide="file-warning"></i>
                        <span>Laporan Pengaduan</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('laporan.asset-health') }}" class="menu-link {{ request()->routeIs('laporan.asset-health') ? 'active' : '' }}">
                        <i data-lucide="activity"></i>
                        <span>Asset Health</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('laporan.activity-log') }}" class="menu-link {{ request()->routeIs('laporan.activity-log') ? 'active' : '' }}">
                        <i data-lucide="history"></i>
                        <span>Activity Log</span>
                    </a>
                </li>
                @endif
            </ul>

            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar-circle">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="user-details">
                        <div class="user-name">{{ auth()->user()->name }}</div>
                        <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
                    </div>
                </div>
                <a href="{{ route('profile') }}" class="menu-link mt-2">
                    <i data-lucide="user"></i>
                    <span>Profil Saya</span>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="mt-2">
                    @csrf
                    <button type="submit" class="menu-link w-100" style="background: none; border: none; cursor: pointer; text-align: left;">
                        <i data-lucide="log-out"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Flash Messages -->
            @if(session('success'))
            <div class="alert alert-success animate-fade-in">
                <i data-lucide="check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger animate-fade-in">
                <i data-lucide="alert-circle"></i>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger animate-fade-in">
                <i data-lucide="alert-triangle"></i>
                <div>
                    <strong>Terjadi kesalahan:</strong>
                    <ul style="margin: 0.5rem 0 0 1rem;">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // Mobile sidebar toggle
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });

        // Auto-hide alerts after 5 seconds
        document.querySelectorAll('.alert').forEach(function(alert) {
            setTimeout(function() {
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.remove();
                }, 300);
            }, 5000);
        });
    </script>
    @stack('scripts')
</body>
</html>
