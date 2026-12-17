<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Panel Pengurus - Silih Asih')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="@yield('description', 'Panel Pengurus Silih Asih')" name="description">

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
            <a href="{{ route('pengurus.dashboard') }}" class="topbar-brand">
                <h1>Silih Asih</h1>
            </a>
        </div>

        <div class="topbar-right">
            <div class="dropdown h-100">
                <div class="topbar-btn d-flex h-100" data-bs-toggle="dropdown" id="profileDropdown"
                    style="gap:12px;cursor:pointer;">
                    <div class="text-end d-none d-sm-block">
                        <div style="font-family:'Jost',sans-serif;font-weight:700;font-size:0.95rem;line-height:1.2;color:#fff;">Pengurus</div>
                        <div style="font-size:0.72rem;color:rgba(255,255,255,0.8);">Pengurus</div>
                    </div>
                    <div class="topbar-avatar" style="background:#fff;color:var(--primary);font-weight:700;">P</div>
                    <i class="fas fa-chevron-down" style="font-size:0.7rem;color:rgba(255,255,255,0.8);"></i>
                </div>
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile" aria-labelledby="profileDropdown">
                    <li class="dropdown-header">SELAMAT DATANG!</li>
                    <li><a class="dropdown-item" href="{{ route('pengurus.akun-saya') }}"><i class="bi bi-person"></i>Akun Saya</a></li>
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

    <div class="admin-shell">
        <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-mobile-header">
            <span class="sidebar-mobile-title">Menu Utama</span>
            <button type="button" class="sidebar-close-btn" id="sidebarClose" aria-label="Tutup menu">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section-label">Utama</div>
            <a href="{{ route('pengurus.dashboard') }}" class="nav-link {{ request()->routeIs('pengurus.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>

            <div class="nav-section-label">Manajemen</div>
            <a href="{{ route('pengurus.pengepul') }}" class="nav-link {{ request()->routeIs('pengurus.pengepul*', 'pengurus.katalog*') ? 'active' : '' }}">
                <i class="fas fa-truck"></i> Bank Sampah Induk
            </a>
            <a href="{{ route('pengurus.penyetoran') }}" class="nav-link {{ request()->routeIs('pengurus.penyetoran*') ? 'active' : '' }}">
                <i class="fas fa-dolly"></i> Penyetoran ke Induk
            </a>
            <a href="{{ route('pengurus.kategori-sampah') }}" class="nav-link {{ request()->routeIs('pengurus.kategori-sampah*', 'pengurus.daftar-kategori*') ? 'active' : '' }}">
                <i class="fas fa-recycle"></i> Kategori Sampah
            </a>

            <div class="nav-section-label">Laporan</div>
            <a href="{{ route('pengurus.laporan-bank-sampah') }}" class="nav-link {{ request()->routeIs('pengurus.laporan-bank-sampah') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i> Laporan Dana Nasabah
            </a>
            <a href="{{ route('pengurus.laporan-minyak-jelantah') }}" class="nav-link {{ request()->routeIs('pengurus.laporan-minyak-jelantah') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i> Laporan Minyak Jelantah
            </a>
            <a href="{{ route('pengurus.laporan-operasional') }}" class="nav-link {{ request()->routeIs('pengurus.laporan-operasional') ? 'active' : '' }}">
                <i class="fas fa-clipboard-list"></i> Laporan Operasional
            </a>
        </nav>
    </aside>

        <div class="admin-main">
            <main class="admin-content">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

    @include('partials.toast-success')
    @include('partials.table-pagination')
    @include('partials.sidebar-toggle')

    @stack('scripts')
</body>

</html>
