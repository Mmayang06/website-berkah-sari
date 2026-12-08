@extends('layouts.petugas_input')

@section('title', 'Pilih Jenis Input - Silih Asih')
@section('page-title', 'Pilih Jenis')

@push('styles')
<style>
    .petugas-sidebar,
    .topbar-toggle,
    .topbar-search {
        display: none !important;
    }

    .petugas-main {
        margin-left: 0 !important;
    }

    .pilih-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 3rem 2rem;
        height: 100%;
        text-decoration: none;
    }

    .pilih-card h2 {
        color: var(--dark);
        font-family: 'Jost', sans-serif;
        font-weight: 700;
        font-size: 1.65rem;
        margin: 0;
    }

    .pilih-icon-box {
        width: 84px;
        height: 84px;
        border-radius: 22px;
        background: #F4F6F5;
        border: 1px solid rgba(15, 66, 41, 0.08);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
    }
</style>
@endpush

@section('content')

    <div class="container-fluid py-5">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-6">
                    <a href="{{ route('petugas.dashboard_bs') }}" class="card-spark card-spark-hover pilih-card">
                        <div class="pilih-icon-box">
                            <i class="fas fa-recycle fa-3x text-primary"></i>
                        </div>
                        <h2>Bank Sampah</h2>
                    </a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <a href="{{ route('petugas.dashboard_mijel') }}" class="card-spark card-spark-hover pilih-card">
                        <div class="pilih-icon-box">
                            <i class="fas fa-oil-can fa-3x text-primary"></i>
                        </div>
                        <h2>Minyak Jelantah</h2>
                    </a>
                </div>
            </div>
        </div>
    </div>

@endsection
