<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Panel Petugas - Silih Asih')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="@yield('description', 'Panel Petugas Input Silih Asih')" name="description">

    <link href="{{ asset('img/favicon.ico') }}" rel="icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700&family=Open+Sans:wght@400;500&display=swap" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    @include('partials.shared-styles', ['roleLayout' => 'petugas'])

    @stack('styles')
</head>

<body>

    <div style="background-color: var(--dark); height: 35px; width: 100%;"></div>

    <header class="petugas-topbar">
        <div class="topbar-left">
            @if(request()->routeIs('petugas.dashboard_bs', 'petugas.dashboard_mijel'))
                <a href="{{ route('petugas.pilih') }}" class="topbar-brand" title="Kembali ke Pilih Input">
                    <h1>@yield('brand_title', 'Silih Asih')</h1>
                </a>
            @else
                <span class="topbar-brand">
                    <h1>@yield('brand_title', 'Silih Asih')</h1>
                </span>
            @endif
            @yield('topbar_action')
        </div>

        <div class="topbar-right">
            <div class="dropdown h-100">
                <div class="topbar-btn d-flex h-100" data-bs-toggle="dropdown" id="petugasProfileDropdown"
                    style="gap:12px;cursor:pointer;">
                    <div class="text-end d-none d-sm-block">
                        <div style="font-family:'Jost',sans-serif;font-weight:700;font-size:0.95rem;line-height:1.2;color:#fff;">Petugas</div>
                        <div style="font-size:0.72rem;color:rgba(255,255,255,0.8);">Petugas Input</div>
                    </div>
                    <div class="topbar-avatar" style="background:#fff;color:var(--primary);font-weight:700;">P</div>
                    <i class="fas fa-chevron-down" style="font-size:0.7rem;color:rgba(255,255,255,0.8);"></i>
                </div>
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile" aria-labelledby="petugasProfileDropdown">
                    <li class="dropdown-header">SELAMAT DATANG!</li>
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

    <div class="petugas-main">
        <main class="petugas-content">
            @yield('content')
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

    @include('partials.toast-success')
    @include('partials.table-pagination')

    @stack('scripts')
</body>

</html>
