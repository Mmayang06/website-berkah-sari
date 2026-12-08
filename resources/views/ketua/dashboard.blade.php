@extends('layouts.ketua')

@section('title', 'Dashboard Ketua - Silih Asih')
@section('page-title', 'Dashboard')

@push('styles')
<style>
    .db-wrap { display: flex; flex-direction: column; gap: 24px; }

    .top-row { display: flex; flex-direction: column; gap: 20px; }
    .metric-row { display: grid; grid-template-columns: repeat(5, 1fr); gap: 16px; }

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

    .mid-row { display: grid; grid-template-columns: 1fr; gap: 20px; }

    .chart-card {
        background: #fff;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 2px 20px rgba(0,0,0,.06);
    }
    .card-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 4px;
    }
    .card-title {
        font-family: 'Jost', sans-serif;
        font-weight: 700;
        font-size: 1rem;
        color: var(--dark);
        margin: 0;
    }
    .card-subtitle {
        font-size: 0.75rem;
        color: var(--secondary);
        margin: 0;
    }
    .legend-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin-right: 4px;
    }
    .chart-legend {
        display: flex;
        gap: 16px;
        font-size: 0.75rem;
        color: var(--secondary);
        align-items: center;
    }

    .bar-chart-wrap { margin-top: 20px; }
    .bar-group-row {
        display: flex;
        align-items: flex-end;
        gap: 8px;
        height: 160px;
        border-bottom: 1px solid #f0f5f0;
        padding-bottom: 0;
    }
    .bar-group {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 3px;
        height: 100%;
        justify-content: flex-end;
    }
    .bars { display: flex; gap: 3px; align-items: flex-end; }
    .bar {
        width: 12px;
        border-radius: 3px 3px 0 0;
        transition: opacity .2s;
    }
    .bar:hover { opacity: .75; }
    .bar.b1 { background: var(--dark); }
    .bar.b2 { background: var(--primary); }
    .bar-label { font-size: 0.68rem; color: #aab4ab; margin-top: 5px; }

    @media (max-width: 1200px) {
        .metric-row { grid-template-columns: repeat(3, 1fr); }
    }
    @media (max-width: 768px) {
        .metric-row { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
@php
    $minyak = $koleksi->total_minyak ?? 0;
    $sampah = $koleksi->total_sampah ?? 0;
    $bulan  = now()->locale('id')->isoFormat('MMMM YYYY');
@endphp

<div class="db-wrap">

    <div class="top-row">
        <div class="metric-row">
            <div class="metric-card">
                <div class="metric-top">
                    <span class="metric-label">Total Minyak Jelantah</span>
                    <span style="font-size:0.72rem; color:var(--dark); background:var(--light); padding:2px 8px; border-radius:10px; font-weight:600;">{{ $bulan }}</span>
                </div>
                <div class="metric-value">
                    {{ number_format($minyak, 1, ',', '.') }}
                    <span style="font-size:1rem;font-weight:500;color:var(--secondary)"> L</span>
                </div>
                <div class="metric-change up">
                    <i class="fas fa-tint" style="font-size:.65rem"></i>
                    Setoran bulan ini
                </div>
            </div>

            <div class="metric-card">
                <div class="metric-top">
                    <span class="metric-label">Total Sampah</span>
                    <span style="font-size:0.72rem; color:var(--dark); background:var(--light); padding:2px 8px; border-radius:10px; font-weight:600;">{{ $bulan }}</span>
                </div>
                <div class="metric-value">
                    {{ number_format($sampah, 1, ',', '.') }}
                    <span style="font-size:1rem;font-weight:500;color:var(--secondary)"> kg</span>
                </div>
                <div class="metric-change up">
                    <i class="fas fa-recycle" style="font-size:.65rem"></i>
                    Setoran bulan ini
                </div>
            </div>

            <div class="metric-card">
                <div class="metric-top">
                    <span class="metric-label">Total Uang</span>
                    <span style="font-size:0.72rem; color:var(--dark); background:var(--light); padding:2px 8px; border-radius:10px; font-weight:600;">{{ $bulan }}</span>
                </div>
                <div class="metric-value" style="font-size:1.35rem;">
                    Rp&nbsp;{{ number_format($bersih, 0, ',', '.') }}
                </div>
                <div class="metric-change up">
                    <i class="fas fa-check-circle" style="font-size:.65rem"></i>
                    Setelah potongan ops
                </div>
            </div>

            <div class="metric-card">
                <div class="metric-top">
                    <span class="metric-label">Biaya Operasional</span>
                    <span style="font-size:0.72rem; color:var(--dark); background:var(--light); padding:2px 8px; border-radius:10px; font-weight:600;">{{ $bulan }}</span>
                </div>
                <div class="metric-value" style="font-size:1.35rem;">
                    Rp&nbsp;{{ number_format($ops, 0, ',', '.') }}
                </div>
                <div class="metric-change up">
                    <i class="fas fa-cogs" style="font-size:.65rem"></i>
                    Sisa dana 10% ops
                </div>
            </div>

            <div class="metric-card">
                <div class="metric-top">
                    <span class="metric-label">Tabungan Lingkungan</span>
                </div>
                <div class="metric-value" style="font-size:1.35rem;">
                    Rp&nbsp;{{ number_format($tabungan_lingkungan, 0, ',', '.') }}
                </div>
                <div class="metric-change up">
                    <i class="fas fa-wallet" style="font-size:.65rem"></i>
                    Seluruh lingkungan
                </div>
            </div>
        </div>
    </div>

    @include('partials.dashboard-setoran-terbaru', [
        'setoran_terbaru' => $setoran_terbaru,
        'bulan' => $bulan,
        'penyetoranRoute' => route('ketua.penyetoran'),
    ])

</div>
@endsection
