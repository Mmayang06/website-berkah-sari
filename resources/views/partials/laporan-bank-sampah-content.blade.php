@php
    $isKetua = ($rolePrefix ?? '') === 'ketua';
    $currTab = $isKetua ? ($activeTab ?? 'laporan') : 'laporan';
@endphp

<div style="margin-bottom: 20px;">
    <h4 style="font-family:'Jost',sans-serif; font-weight:700; color:var(--dark); margin:0 0 4px; font-size:1.2rem;">
        Laporan Dana Nasabah
    </h4>
    <p style="color:#6C7E75; font-size:.85rem; margin:0;">
        Rekap dana bersih nasabah per jenis penimbangan serta pengelolaan penyaluran &amp; tabungan nasabah.
    </p>
</div>

@if($isKetua)
<div class="d-flex flex-wrap gap-2 mb-3">
    <button type="button" id="tabBtnLaporan" class="btn-custom {{ $currTab === 'laporan' ? 'btn-custom-primary' : 'btn-custom-light' }} js-nasabah-tab" data-target="panelLaporan">
        Laporan Penimbangan
    </button>
    <button type="button" id="tabBtnPenyaluran" class="btn-custom {{ $currTab === 'penyaluran' ? 'btn-custom-primary' : 'btn-custom-light' }} js-nasabah-tab" data-target="panelPenyaluran">
        Penyaluran &amp; Tabungan
    </button>
</div>
@endif

<div id="panelLaporan" style="{{ $currTab === 'laporan' ? '' : 'display: none;' }}">
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="summary-card">
                <div class="summary-label">Total Berat Sampah</div>
                <div class="summary-value">{{ number_format($totalBerat, 2, ',', '.') }}</div>
                <div class="summary-unit">Kilogram (kg)</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="summary-card">
                <div class="summary-label">Total Dana Nasabah</div>
                <div class="summary-value text-success">Rp {{ number_format($totalDanaBersih, 0, ',', '.') }}</div>
                <div class="summary-unit">Total dana bersih nasabah &bull; Periode: {{ $labelPeriode }}</div>
            </div>
        </div>
    </div>

    @include('partials.laporan-filter-card', [
        'showLingkungan' => true,
        'includeTabHidden' => $isKetua,
    ])

    @include('partials.laporan-setoran-table-card', [
        'tableTitle' => "Rekap Dana Nasabah ({$labelPeriode})",
        'tableIcon' => 'fas fa-recycle',
        'exportRoute' => route($rolePrefix . '.laporan-bank-sampah.export', request()->all()),
        'unitHeader' => 'Jumlah',
        'defaultUnit' => 'kg',
        'emptyMessage' => 'Belum ada data setoran untuk periode ini.',
    ])
</div>

@if($isKetua)
<div id="panelPenyaluran" style="{{ $currTab === 'penyaluran' ? '' : 'display: none;' }}">
    @include('partials.tabungan-nasabah-content', $penyaluranData ?? [])
</div>

@push('scripts')
<script>
    document.querySelectorAll('.js-nasabah-tab').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var targetId = this.getAttribute('data-target');
            ['panelLaporan', 'panelPenyaluran'].forEach(function (id) {
                var el = document.getElementById(id);
                if (el) el.style.display = (id === targetId) ? '' : 'none';
            });
            document.querySelectorAll('.js-nasabah-tab').forEach(function (b) {
                var active = b.getAttribute('data-target') === targetId;
                b.classList.toggle('btn-custom-primary', active);
                b.classList.toggle('btn-custom-light', !active);
            });
        });
    });
</script>
@endpush
@endif
