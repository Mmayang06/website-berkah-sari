<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Admin Panel - Silih Asih')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="@yield('description', 'Panel Admin Silih Asih')" name="description">

    <link href="{{ asset('img/favicon.ico') }}" rel="icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700&family=Open+Sans:wght@400;500&display=swap" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    @include('partials.shared-styles', ['roleLayout' => 'admin'])

    @stack('styles')
</head>

<body>

    <div class="no-print" style="background-color: var(--dark); height: 35px; width: 100%;"></div>

    <header class="admin-topbar">
        <div class="topbar-left">
            <button type="button" class="topbar-menu-toggle d-lg-none" id="sidebarToggle" aria-label="Buka menu" aria-expanded="false">
                <i class="fas fa-bars"></i>
            </button>
            <a href="{{ route('ketua.dashboard') }}" class="topbar-brand">
                <h1>Silih Asih</h1>
            </a>
        </div>

        <div class="topbar-right">
            <div class="dropdown h-100">
                <div class="topbar-btn d-flex h-100" data-bs-toggle="dropdown" id="profileDropdown"
                    style="gap:12px;cursor:pointer;">
                    <div class="text-end d-none d-sm-block">
                        <div style="font-family:'Jost',sans-serif;font-weight:700;font-size:0.95rem;line-height:1.2;color:#fff;">Ketua</div>
                        <div style="font-size:0.72rem;color:rgba(255,255,255,0.8);">Ketua</div>
                    </div>
                    <div class="topbar-avatar" style="background:#fff;color:var(--primary);font-weight:700;">K</div>
                    <i class="fas fa-chevron-down" style="font-size:0.7rem;color:rgba(255,255,255,0.8);"></i>
                </div>
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile" aria-labelledby="profileDropdown">
                    <li class="dropdown-header">SELAMAT DATANG!</li>
                    <li><a class="dropdown-item" href="{{ route('ketua.akun-saya') }}"><i class="bi bi-person"></i>Akun Saya</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('portal.logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i>Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-mobile-header">
            <span class="sidebar-mobile-title">Menu Utama</span>
            <button type="button" class="sidebar-close-btn" id="sidebarClose" aria-label="Tutup menu">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section-label">Utama</div>
            <a href="{{ route('ketua.dashboard') }}" class="nav-link {{ request()->routeIs('ketua.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>

            <div class="nav-section-label">Manajemen</div>
            <a href="{{ route('ketua.kelola-user') }}" class="nav-link {{ request()->routeIs('ketua.kelola-user*') ? 'active' : '' }}">
                <i class="fas fa-user-cog"></i> Kelola User
            </a>
            <a href="{{ route('ketua.kelola-lingkungan') }}" class="nav-link {{ request()->routeIs('ketua.kelola-lingkungan*') ? 'active' : '' }}">
                <i class="fas fa-map-marker-alt"></i> Kelola Lingkungan
            </a>
            <a href="{{ route('ketua.pengepul') }}" class="nav-link {{ request()->routeIs('ketua.pengepul*', 'ketua.katalog*') ? 'active' : '' }}">
                <i class="fas fa-truck"></i> Bank Sampah Induk
            </a>
            <a href="{{ route('ketua.penyetoran') }}" class="nav-link {{ request()->routeIs('ketua.penyetoran*') ? 'active' : '' }}">
                <i class="fas fa-dolly"></i> Penyetoran ke Induk
            </a>
            <a href="{{ route('ketua.kategori-sampah') }}" class="nav-link {{ request()->routeIs('ketua.kategori-sampah*', 'ketua.daftar-kategori*') ? 'active' : '' }}">
                <i class="fas fa-recycle"></i> Kategori Sampah
            </a>
            <a href="{{ route('ketua.tabungan-lingkungan') }}" class="nav-link {{ request()->routeIs('ketua.tabungan-lingkungan*') ? 'active' : '' }}">
                <i class="fas fa-wallet"></i> Tabungan Lingkungan
            </a>

            <div class="nav-section-label">Laporan</div>
            <a href="{{ route('ketua.laporan-bank-sampah') }}" class="nav-link {{ request()->routeIs('ketua.laporan-bank-sampah') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i> Laporan Bank Sampah
            </a>
            <a href="{{ route('ketua.laporan-minyak-jelantah') }}" class="nav-link {{ request()->routeIs('ketua.laporan-minyak-jelantah') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i> Laporan Minyak Jelantah
            </a>
            <a href="{{ route('ketua.laporan-operasional') }}" class="nav-link {{ request()->routeIs('ketua.laporan-operasional') ? 'active' : '' }}">
                <i class="fas fa-clipboard-list"></i> Laporan Operasional
            </a>
            <a href="{{ route('ketua.laporan-arus-kas') }}" class="nav-link {{ request()->routeIs('ketua.laporan-arus-kas*', 'ketua.laporan-rekonsiliasi*') ? 'active' : '' }}">
                <i class="fas fa-money-bill-wave"></i> Laporan Arus Kas
            </a>
        </nav>
    </aside>

    <div class="admin-main">
        <main class="admin-content">
            @yield('content')
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

    @include('partials.toast-success')
    @include('partials.table-pagination')
    @include('partials.sidebar-toggle')

    @stack('scripts')
</body>

</html>
