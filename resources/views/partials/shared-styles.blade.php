<style>
    :root {
        --primary: #348E38;
        --secondary: #525368;
        --light: #E8F5E9;
        --dark: #0F4229;
        --sidebar-width: 270px;
    }

    body {
        font-family: 'Open Sans', sans-serif;
        background-color: #f5f8f5;
    }

    /* Topbar bersama */
    .topbar-left {
        display: flex;
        align-items: center;
        height: 100%;
        gap: 0;
    }

    .topbar-menu-toggle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        margin-left: 14px;
        border: 1px solid rgba(15, 66, 41, 0.12);
        border-radius: 10px;
        background: #f5f8f5;
        color: var(--dark);
        font-size: 1.05rem;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .topbar-menu-toggle:hover {
        background: var(--light);
    }

    .topbar-brand {
        display: flex;
        align-items: center;
        padding: 0 30px;
        text-decoration: none;
        height: 100%;
    }

    .topbar-right {
        display: flex;
        align-items: center;
        height: 100%;
    }

    .topbar-avatar {
        width: 40px;
        height: 40px;
        background: var(--light);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        font-weight: 700;
        font-size: 1.1rem;
    }

    .topbar-btn {
        background: var(--primary);
        color: var(--light);
        height: 100%;
        display: flex;
        align-items: center;
        padding: 0 30px;
        text-decoration: none;
        font-weight: 500;
        transition: .5s;
    }

    .topbar-btn:hover {
        background: var(--primary);
        color: var(--light);
    }

    /* Menu dropdown profil */
    .dropdown-menu-profile {
        width: 210px;
        background-color: #FFFFFF !important;
        border: 1px solid rgba(11, 19, 15, 0.08) !important;
        border-radius: 16px !important;
        box-shadow: 0 10px 25px -5px rgba(11, 19, 15, 0.08), 0 8px 10px -6px rgba(11, 19, 15, 0.04) !important;
        padding: 0.5rem 0 !important;
        margin-top: 0.5rem !important;
    }
    .dropdown-menu-profile .dropdown-header {
        font-size: 0.725rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #6C7E75;
        padding: 0.65rem 1.25rem 0.35rem;
    }
    .dropdown-menu-profile .dropdown-item {
        font-size: 0.85rem;
        font-weight: 600;
        color: #0B130F;
        padding: 0.65rem 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        transition: all 0.2s ease-in-out;
    }
    .dropdown-menu-profile .dropdown-item i {
        font-size: 1.05rem;
        color: #6C7E75;
        transition: color 0.2s;
    }
    .dropdown-menu-profile .dropdown-item:hover {
        background-color: #F4F6F5;
        color: #072F1F;
    }
    .dropdown-menu-profile .dropdown-item:hover i {
        color: #072F1F;
    }
    .dropdown-menu-profile .dropdown-item.text-danger,
    .dropdown-menu-profile .dropdown-item.text-danger i {
        color: #DC2626 !important;
    }
    .dropdown-menu-profile .dropdown-item.text-danger:hover {
        background-color: #fef2f2;
        color: #991b1b !important;
    }
    .dropdown-menu-profile .dropdown-divider {
        border-color: rgba(11, 19, 15, 0.08);
        margin: 0.4rem 0;
    }

@if(($roleLayout ?? 'admin') === 'admin')
    /* Layout ketua & pengurus */
    body {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }
    .admin-topbar {
        background: #ffffff;
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        z-index: 1050;
        box-shadow: 0 0 15px rgba(0,0,0,.08);
    }
    .topbar-brand h1 {
        color: var(--dark);
        margin: 0;
        font-family: 'Jost', sans-serif;
        font-weight: 700;
        font-size: 2.2rem;
    }

    .admin-shell {
        flex: 1 0 auto;
        display: flex;
        align-items: stretch;
    }
    .admin-sidebar {
        width: var(--sidebar-width);
        flex: 0 0 var(--sidebar-width);
        background: #ffffff;
        border-right: 1px solid #d4e9d5;
        z-index: 1000;
        display: flex;
        flex-direction: column;
        transition: transform .3s ease;
    }
    .admin-sidebar .sidebar-nav {
        position: sticky;
        top: 80px;
        padding-top: 20px;
        padding-bottom: 20px;
    }
    .nav-section-label {
        font-size: 0.65rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: #a8c4aa;
        padding: 16px 24px 4px;
        font-family: 'Open Sans', sans-serif;
    }
    .sidebar-nav .nav-link {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 24px;
        color: var(--dark);
        font-size: 0.875rem;
        font-weight: 500;
        font-family: 'Open Sans', sans-serif;
        transition: .5s;
        text-decoration: none;
    }
    .sidebar-nav .nav-link i {
        width: 16px;
        text-align: center;
        color: #a8c4aa;
        transition: .5s;
    }
    .sidebar-nav .nav-link:hover, .sidebar-nav .nav-link.active {
        color: var(--primary);
        background: var(--light);
    }
    .sidebar-nav .nav-link:hover i, .sidebar-nav .nav-link.active i {
        color: var(--primary);
    }
    .sidebar-nav .nav-link.active {
        font-weight: 600;
        border-right: 3px solid var(--primary);
    }

    .admin-main {
        flex: 1 1 auto;
        min-width: 0;
        display: flex;
        flex-direction: column;
    }
    .admin-content {
        flex: 1;
        padding: 28px 30px;
    }
    .sidebar-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(11, 19, 15, 0.45);
        z-index: 1051;
    }
    .sidebar-backdrop.show {
        display: block;
    }
    .sidebar-mobile-header {
        display: none;
        align-items: center;
        justify-content: space-between;
        padding: 4px 20px 14px;
        margin-bottom: 4px;
        border-bottom: 1px solid #e6f0e6;
    }
    .sidebar-mobile-title {
        font-family: 'Jost', sans-serif;
        font-weight: 700;
        font-size: 1.25rem;
        color: var(--dark);
    }
    .sidebar-close-btn {
        width: 34px;
        height: 34px;
        border: none;
        border-radius: 8px;
        background: #f5f8f5;
        color: var(--dark);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    @media (max-width: 991.98px) {
        .admin-shell {
            display: block;
            min-height: calc(100vh - 80px);
        }
        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            padding-top: 16px;
            z-index: 1052;
            overflow-y: auto;
            transform: translateX(-100%);
            box-shadow: 4px 0 24px rgba(0, 0, 0, 0.14);
        }
        .admin-sidebar .sidebar-nav {
            position: static;
            max-height: none;
            overflow-y: visible;
            padding-top: 0;
        }
        .admin-sidebar.show { transform: translateX(0); }
        .sidebar-mobile-header { display: flex; }
        .admin-main { width: 100%; }
    }
@else
    /* Layout petugas input */
    .petugas-topbar {
        background: #ffffff;
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        z-index: 1050;
        box-shadow: 0 0 15px rgba(0,0,0,.08);
    }
    .topbar-brand h1 {
        color: var(--dark);
        margin: 0;
        font-family: 'Jost', sans-serif;
        font-weight: 700;
        font-size: 1.5rem;
        white-space: nowrap;
    }
    .btn-switch-module {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        background: var(--light);
        color: var(--dark);
        border: 1.5px solid #c8e6c9;
        border-radius: 50px;
        padding: 7px 18px;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        margin: 0 10px;
    }
    .btn-switch-module i.icon-module {
        color: var(--primary);
        font-size: 1rem;
    }
    .btn-switch-module:hover {
        background: var(--primary);
        color: #ffffff;
        border-color: var(--primary);
        box-shadow: 0 4px 14px rgba(52, 142, 56, 0.25);
        transform: translateY(-1px);
    }
    .btn-switch-module:hover i {
        color: #ffffff !important;
    }
    .petugas-main {
        margin-left: 0;
        min-height: calc(100vh - 80px);
        display: flex;
        flex-direction: column;
    }
    .petugas-content {
        flex: 1;
        padding: 28px 30px;
    }
@endif

    @media (max-width: 991.98px) {
        .topbar-brand {
            padding: 0 14px;
        }
        .topbar-brand h1 {
            font-size: 1.45rem;
        }
        .topbar-btn {
            padding: 0 16px;
        }
        .admin-content,
        .petugas-content {
            padding: 20px 16px;
        }
    }

    /* Modal & form */
    .modal { z-index: 1060 !important; }
    .modal-backdrop { z-index: 1055 !important; }
    .modal-card-custom {
        background: #ffffff;
        border: 1px solid rgba(15, 66, 41, 0.1);
        border-radius: 14px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.18);
        padding: 1.75rem;
    }
    .form-label-custom {
        display: inline-block;
        font-size: .85rem;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: .45rem;
        font-family: 'Open Sans', sans-serif;
    }
    .form-control-custom {
        display: block;
        width: 100%;
        padding: .55rem 1rem;
        font-size: .875rem;
        font-weight: 500;
        line-height: 1.5;
        color: var(--dark);
        background-color: #fff;
        border: 1px solid rgba(15, 66, 41, 0.12);
        border-radius: 8px;
        transition: border-color .2s, box-shadow .2s;
        font-family: 'Open Sans', sans-serif;
    }
    .form-control-custom:focus {
        border-color: var(--primary);
        outline: 0;
        box-shadow: 0 0 0 3px rgba(52, 142, 56, 0.09);
    }
    .form-control-custom::placeholder {
        color: #8c9b93;
        opacity: 0.8;
    }
    .form-control-custom[readonly], .form-control-custom:disabled {
        background-color: #f8faf9;
        border-color: rgba(15, 66, 41, 0.06);
        color: #6C7E75;
        cursor: not-allowed;
    }
    .form-select-custom {
        display: block;
        width: 100%;
        padding: .55rem 2.25rem .55rem 1rem;
        font-size: .875rem;
        font-weight: 500;
        line-height: 1.5;
        color: var(--dark);
        background: #fff url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%230F4229' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") no-repeat right 1rem center / 12px 10px;
        border: 1px solid rgba(15, 66, 41, 0.12);
        border-radius: 8px;
        transition: border-color .2s, box-shadow .2s;
        appearance: none;
        font-family: 'Open Sans', sans-serif;
    }
    .form-select-custom:focus {
        border-color: var(--primary);
        outline: 0;
        box-shadow: 0 0 0 3px rgba(52, 142, 56, 0.09);
    }

    /* Tombol */
    .btn-custom {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        font-weight: 600;
        padding: 0.55rem 1.25rem;
        border-radius: 8px;
        border: 1px solid transparent;
        transition: all 0.2s;
        cursor: pointer;
        text-decoration: none;
        line-height: 1.5;
        font-family: 'Jost', sans-serif;
    }
    .btn-custom:active { transform: scale(0.98); }
    .btn-custom-primary {
        background-color: var(--primary) !important;
        border-color: var(--primary) !important;
        color: #fff !important;
    }
    .btn-custom-primary:hover {
        background-color: var(--dark) !important;
        border-color: var(--dark) !important;
        color: #fff !important;
    }
    .btn-custom-light {
        background-color: #fff;
        border: 1px solid rgba(15, 66, 41, 0.15);
        color: #6C7E75;
    }
    .btn-custom-light:hover {
        background-color: #F8FAF9;
        color: var(--dark);
        border-color: rgba(15, 66, 41, 0.25);
    }
    .btn-add-primary, .btn-action-custom {
        background: var(--primary);
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: .48rem 1rem;
        font-weight: 700;
        font-size: .85rem;
        font-family: 'Jost', sans-serif;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        transition: all .2s;
        text-decoration: none;
    }
    .btn-add-primary:hover, .btn-action-custom:hover {
        background: var(--dark);
        color: #fff;
    }

    /* Header halaman & kartu filter/ringkasan */
    .katalog-header {
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    .katalog-title {
        font-family: 'Jost', sans-serif;
        font-weight: 700;
        color: var(--dark);
        margin: 0;
        font-size: 1.25rem;
    }
    .katalog-sub {
        color: #6C7E75;
        font-size: .85rem;
        margin: 2px 0 0;
    }
    .filter-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid rgba(15, 66, 41, .06);
        box-shadow: 0 2px 8px rgba(15, 66, 41, .03);
        padding: 20px 24px;
        margin-bottom: 20px;
    }
    .filter-card-title {
        font-family: 'Jost', sans-serif;
        font-weight: 700;
        font-size: .92rem;
        color: var(--dark);
        margin: 0 0 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .filter-card-title i { color: var(--primary); }
    .btn-filter-custom {
        background: var(--primary);
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: .55rem 1.25rem;
        font-weight: 700;
        font-size: .875rem;
        font-family: 'Jost', sans-serif;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .4rem;
        transition: all .2s;
        white-space: nowrap;
    }
    .btn-filter-custom:hover {
        background: var(--dark);
        color: #fff;
    }
    .btn-reset-custom {
        background: #fff;
        color: var(--dark);
        border: 1px solid rgba(15, 66, 41, .15);
        border-radius: 8px;
        padding: .55rem 1rem;
        font-weight: 600;
        font-size: .875rem;
        cursor: pointer;
        transition: all .2s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-family: 'Open Sans', sans-serif;
        white-space: nowrap;
    }
    .btn-reset-custom:hover {
        background: #f5f8f5;
        color: var(--dark);
    }

    .summary-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid rgba(15, 66, 41, .06);
        box-shadow: 0 2px 8px rgba(15, 66, 41, .03);
        padding: 18px 20px;
    }
    .summary-label {
        font-size: .72rem;
        color: #6C7E75;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .05em;
        margin-bottom: 6px;
    }
    .summary-value {
        font-family: 'Jost', sans-serif;
        font-weight: 800;
        font-size: 1.6rem;
        color: var(--dark);
        line-height: 1;
    }
    .summary-unit {
        font-size: .85rem;
        font-weight: 500;
        color: #6C7E75;
    }

    /* Dashboard metrik */
    .db-wrap { display: flex; flex-direction: column; gap: 24px; }
    .top-row { display: flex; flex-direction: column; gap: 20px; }
    .metric-row { display: grid; gap: 16px; }
    .metric-row-5 { grid-template-columns: repeat(5, 1fr); }
    .metric-row-4 { grid-template-columns: repeat(4, 1fr); gap: 20px; }
    .metric-card {
        background: #fff;
        border-radius: 12px;
        padding: 22px 20px;
        box-shadow: 0 2px 20px rgba(0,0,0,.06);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 170px;
        position: relative;
    }
    .metric-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }
    .metric-label {
        color: var(--secondary);
        font-size: 0.8rem;
        font-weight: 500;
    }
    .date-period-pill {
        background-color: #FFFFFF;
        border: 1px solid rgba(11, 19, 15, 0.08);
        border-radius: 50rem;
        padding: 0.55rem 1.25rem;
        font-size: 0.85rem;
        font-weight: 600;
        color: #0B130F;
        display: inline-flex;
        align-items: center;
        gap: 0.65rem;
        box-shadow: 0 1px 2px rgba(11, 19, 15, 0.04);
        cursor: default;
        user-select: none;
    }
    .metric-value {
        font-family: 'Jost', sans-serif;
        font-weight: 700;
        font-size: 1.6rem;
        color: var(--dark);
        line-height: 1;
        margin: 10px 0 6px;
    }
    .metric-change {
        font-size: 0.73rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 4px;
        white-space: nowrap;
    }
    .metric-change.up { color: var(--primary); }
    @media (max-width: 1200px) {
        .metric-row-5 { grid-template-columns: repeat(3, 1fr); }
    }
    @media (max-width: 1100px) {
        .metric-row-4 { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 768px) {
        .metric-row-5 { grid-template-columns: 1fr; }
    }
    @media (max-width: 640px) {
        .metric-row-4 { grid-template-columns: 1fr; }
    }

    /* Tabel & pagination */
    .table-card-custom {
        background: #fff;
        border-radius: 14px;
        border: 1px solid rgba(15, 66, 41, .06);
        box-shadow: 0 2px 8px rgba(15, 66, 41, .03);
        overflow: hidden;
    }
    .table-header-control {
        background: #fff;
        padding: 1.25rem;
        border-bottom: 1px solid rgba(15, 66, 41, .06);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
    }
    .tbl-title {
        font-family: 'Jost', sans-serif;
        font-weight: 700;
        font-size: .95rem;
        color: var(--dark);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .tbl-title i { color: var(--primary); }
    .table-search-box {
        position: relative;
        max-width: 280px;
        flex-grow: 1;
    }
    .table-search-input {
        width: 100%;
        padding: .48rem 1rem .48rem 2.25rem;
        font-size: .85rem;
        border-radius: 8px;
        border: 1px solid rgba(15, 66, 41, .1);
        background: #FDFDFD;
        transition: all .2s;
        font-family: 'Open Sans', sans-serif;
    }
    .table-search-input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(52, 142, 56, .08);
    }
    .table-search-icon {
        position: absolute;
        left: .75rem;
        top: 50%;
        transform: translateY(-50%);
        color: #6C7E75;
        font-size: .85rem;
    }
    .btn-table-action {
        background: #fff;
        border: 1px solid rgba(15, 66, 41, .1);
        color: var(--dark);
        font-size: .85rem;
        font-weight: 600;
        padding: .48rem 1rem;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        transition: all .2s;
        cursor: pointer;
        text-decoration: none;
    }
    .btn-table-action:hover {
        background: #F8FAF9;
        border-color: var(--primary);
    }
    .table-amount {
        font-weight: 700;
        color: var(--dark);
        font-family: 'Jost', sans-serif;
    }
    .table-btn-action {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        border: 1px solid rgba(15, 66, 41, 0.12);
        background-color: #fff;
        color: var(--dark);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all .2s;
        cursor: pointer;
    }
    .table-btn-action:hover {
        background-color: var(--primary);
        color: #fff;
        border-color: var(--primary);
    }
    .table-btn-action.delete:hover {
        background-color: #EF4444;
        border-color: #EF4444;
        color: #fff;
    }
    .table-custom {
        width: 100%;
        border-collapse: collapse;
        vertical-align: middle;
    }
    .table-custom th, .table-custom td {
        padding: .9rem 1.25rem;
        border-bottom: 1px solid rgba(15, 66, 41, .05);
    }
    .table-custom th {
        background: #F8FAF9;
        color: #6C7E75;
        font-size: .72rem;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: .05em;
        border-bottom: 1px solid rgba(15, 66, 41, .08);
        white-space: nowrap;
    }
    .table-custom tbody tr { transition: background .2s; }
    .table-custom tbody tr:hover { background: rgba(52, 142, 56, .025); }
    .table-custom tbody tr:last-child td { border-bottom: none; }
    .table-footer-control {
        background: #fff;
        padding: 1rem 1.25rem;
        border-top: 1px solid rgba(15, 66, 41, .06);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
    }
    .table-pagination-info {
        font-size: .83rem;
        color: #6C7E75;
        font-family: 'Open Sans', sans-serif;
    }
    .table-footer-control .pagination .page-link {
        border-radius: 8px;
        color: var(--dark);
        font-size: .82rem;
        font-weight: 600;
        padding: .35rem .7rem;
        background: #F8FAF9;
        border: none;
    }
    .table-footer-control .pagination .page-item.active .page-link {
        background: var(--primary);
        color: #fff;
    }
    .table-footer-control .pagination .page-item.disabled .page-link {
        opacity: .45;
        pointer-events: none;
    }
    tr.spark-search-hidden,
    tr.spark-page-hidden {
        display: none;
    }
    tr.spark-row-highlight {
        background: rgba(52, 142, 56, .1) !important;
    }
    .empty-ph {
        padding: 48px;
        text-align: center;
        color: #6C7E75;
        font-size: .875rem;
        font-family: 'Open Sans', sans-serif;
    }

    /* Badge status */
    .badge-table {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        padding: .25rem .65rem;
        font-size: .72rem;
        font-weight: 700;
        border-radius: 50rem;
    }
    .badge-table::before {
        content: '';
        display: inline-block;
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }
    .badge-table.success { background: rgba(34, 197, 94, .1); color: #22C55E; }
    .badge-table.success::before { background: #22C55E; }
    .badge-table.pending { background: rgba(249, 115, 22, .1); color: #F97316; }
    .badge-table.pending::before { background: #F97316; }
    .badge-table.purple { background: rgba(139, 92, 246, .1); color: #8B5CF6; }
    .badge-table.purple::before { background: #8B5CF6; }
    .badge-table.failed { background: rgba(239, 68, 68, .1); color: #EF4444; }
    .badge-table.failed::before { background: #EF4444; }
    .badge-table.info { background: rgba(59, 130, 246, .1); color: #3B82F6; }
    .badge-table.info::before { background: #3B82F6; }
    .badge-table.neutral { background: #F4F6F5; color: #6C7E75; }
    .badge-table.neutral::before { background: #8C9B93; }

    /* Kartu konten */
    .card-spark {
        background: #FFFFFF;
        border: 1px solid rgba(15, 66, 41, 0.08);
        border-radius: 16px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
        transition: all 0.25s ease;
    }
    .card-spark-hover:hover {
        box-shadow: 0 8px 24px rgba(5, 28, 18, 0.06);
        border-color: rgba(52, 142, 56, 0.25);
        transform: translateY(-2px);
    }

@if(($roleLayout ?? 'admin') === 'admin')
    /* Cetak laporan */
    @page {
        size: A4 portrait;
        margin: 10mm;
    }
    @media print {
        body {
            display: block !important;
            min-height: auto !important;
            background: #fff !important;
            font-size: 9pt;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .no-print,
        .admin-topbar,
        .admin-sidebar,
        .sidebar-backdrop,
        .filter-card,
        .table-search-box,
        .btn-table-action,
        .btn-add-primary,
        #btnTambahPengeluaran,
        .table-footer-control,
        .alert,
        .modal {
            display: none !important;
        }
        .admin-shell {
            display: block !important;
            min-height: auto !important;
        }
        .admin-main {
            display: block !important;
            width: 100% !important;
            min-height: auto !important;
        }
        .admin-content {
            padding: 0 !important;
        }
        .row.g-3.mb-4 {
            display: flex !important;
            flex-wrap: nowrap !important;
            gap: 8px !important;
            margin-bottom: 12px !important;
        }
        .row.g-3.mb-4 > [class*="col-"] {
            flex: 1 1 0 !important;
            width: auto !important;
            max-width: none !important;
            padding: 0 !important;
        }
        .summary-card {
            padding: 8px 10px !important;
            border-radius: 6px !important;
            border: 1px solid #d5dfd5 !important;
            box-shadow: none !important;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .summary-label { font-size: 0.65rem !important; margin-bottom: 2px !important; }
        .summary-value { font-size: 1rem !important; }
        .summary-unit { font-size: 0.68rem !important; }
        .table-card-custom {
            overflow: visible !important;
            border: 1px solid #d5dfd5 !important;
            border-radius: 6px !important;
            box-shadow: none !important;
        }
        .table-header-control {
            padding: 8px 10px !important;
        }
        .tbl-title { font-size: 0.85rem !important; }
        .table-responsive {
            overflow: visible !important;
        }
        .table-custom {
            width: 100% !important;
            font-size: 0.72rem !important;
            border-collapse: collapse !important;
        }
        .table-custom thead {
            display: table-header-group;
        }
        .table-custom tfoot {
            display: table-row-group;
        }
        .table-custom tr,
        .table-custom tbody.nasabah-group {
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .table-custom th, .table-custom td {
            padding: 5px 6px !important;
            overflow-wrap: break-word;
            word-break: break-word;
        }
        .table-custom th {
            white-space: normal !important;
            font-size: 0.65rem !important;
        }
        tr.spark-page-hidden {
            display: table-row !important;
        }
        tbody.nasabah-group.spark-page-hidden,
        #tblLaporan tbody.nasabah-group.spark-page-hidden {
            display: table-row-group !important;
        }
    }
@endif
</style>
