<div style="margin-bottom: 20px;">
    <h4 style="font-family:'Jost',sans-serif; font-weight:700; color:var(--dark); margin:0 0 4px; font-size:1.2rem;">
        Laporan Minyak Jelantah
    </h4>
    <p style="color:#6C7E75; font-size:.85rem; margin:0;">
        Data rekap dana bersih nasabah dari setoran minyak jelantah. Periode: <strong>{{ $labelPeriode }}</strong>
    </p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="summary-card">
            <div class="summary-label">Total Volume</div>
            <div class="summary-value">{{ number_format($totalBerat, 2, ',', '.') }}</div>
            <div class="summary-unit">Liter (L)</div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="summary-card">
            <div class="summary-label">Total Dana Nasabah</div>
            <div class="summary-value text-success">Rp {{ number_format($totalDanaBersih, 0, ',', '.') }}</div>
            <div class="summary-unit">Total dana bersih nasabah</div>
        </div>
    </div>
</div>

@include('partials.laporan-filter-card', ['showLingkungan' => true])

@include('partials.laporan-setoran-table-card', [
    'tableTitle' => "Rekap Data Minyak Jelantah ({$labelPeriode})",
    'tableIcon' => 'fas fa-tint',
    'exportRoute' => route($rolePrefix . '.laporan-minyak-jelantah.export', request()->all()),
    'unitHeader' => 'Volume',
    'defaultUnit' => 'L',
    'emptyMessage' => 'Belum ada data setoran minyak jelantah untuk periode ini.',
])
