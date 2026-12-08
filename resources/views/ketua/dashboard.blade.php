@extends('layouts.ketua')

@section('title', 'Dashboard Ketua - Silih Asih')
@section('page-title', 'Dashboard')

@section('content')
@php
    $minyak = $koleksi->total_minyak ?? 0;
    $sampah = $koleksi->total_sampah ?? 0;
    $bulan  = now()->locale('id')->isoFormat('MMMM YYYY');
@endphp

<div class="db-wrap">

    <div class="top-row">
        <div class="metric-row metric-row-5">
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
