@php
    $monthNames = collect(range(1, 12))->mapWithKeys(fn ($m) => [
        $m => \Carbon\Carbon::create()->month($m)->locale('id')->isoFormat('MMMM'),
    ]);
    $yearOptions = range(now()->year + 1, now()->year - 4);
    $slots = [
        ['label' => 'Bulan 1', 'mKey' => 'm1', 'yKey' => 'y1', 'mVal' => $m1, 'yVal' => $y1],
        ['label' => 'Bulan 2', 'mKey' => 'm2', 'yKey' => 'y2', 'mVal' => $m2, 'yVal' => $y2],
        ['label' => 'Bulan 3', 'mKey' => 'm3', 'yKey' => 'y3', 'mVal' => $m3, 'yVal' => $y3],
    ];
    $allowTriwulan = $allowTriwulan ?? true;
    $isTriwulan = $allowTriwulan && $tipe === 'triwulan';
@endphp

<div class="filter-card">
    <p class="filter-card-title"><i class="fas fa-filter"></i> Filter Laporan</p>
    <form method="GET" action="{{ url()->current() }}" id="filterForm">
        @if($includeTabHidden ?? false)
            <input type="hidden" name="tab" value="laporan">
        @endif
        @if(!$allowTriwulan)
            <input type="hidden" name="tipe" value="bulan">
        @endif
        <div class="row g-3 align-items-end">
            @if($allowTriwulan)
                <div class="col-sm-6 {{ ($showLingkungan ?? false) ? 'col-lg-3' : 'col-lg-4' }}">
                    <label class="form-label-custom" for="filter-tipe">Tipe Periode</label>
                    <select class="form-select-custom" name="tipe" id="filter-tipe" onchange="togglePeriodeInputs()">
                        <option value="bulan" {{ !$isTriwulan ? 'selected' : '' }}>Per Bulan</option>
                        <option value="triwulan" {{ $isTriwulan ? 'selected' : '' }}>Per 3 Bulan</option>
                    </select>
                </div>
            @endif

            <div class="col-sm-6 {{ $allowTriwulan ? (($showLingkungan ?? false) ? 'col-lg-3' : 'col-lg-4') : (($showLingkungan ?? false) ? 'col-lg-4' : 'col-lg-6') }}" id="wrapper-bulan" style="{{ $isTriwulan ? 'display:none;' : '' }}">
                <label class="form-label-custom" for="filter-bulan">Bulan</label>
                <select class="form-select-custom" name="bulan" id="filter-bulan">
                    @foreach($monthNames as $m => $mLabel)
                        <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>{{ $mLabel }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-6 {{ $allowTriwulan ? (($showLingkungan ?? false) ? 'col-lg-2' : 'col-lg-4') : (($showLingkungan ?? false) ? 'col-lg-4' : 'col-lg-6') }}" id="wrapper-tahun" style="{{ $isTriwulan ? 'display:none;' : '' }}">
                <label class="form-label-custom" for="filter-tahun">Tahun</label>
                <select class="form-select-custom" name="tahun" id="filter-tahun">
                    @foreach($yearOptions as $y)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>

            @if($showLingkungan ?? false)
                <div class="col-sm-6 col-lg-4">
                    <label class="form-label-custom" for="filter-lingkungan">Nasabah</label>
                    <select class="form-select-custom" name="lingkungan" id="filter-lingkungan">
                        <option value="">Semua Nasabah</option>
                        @foreach($daftarLingkungan as $lingk)
                            <option value="{{ $lingk }}" {{ ($lingkungan ?? '') === $lingk ? 'selected' : '' }}>
                                {{ $lingk }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            @if($allowTriwulan)
                <div class="col-12" id="wrapper-triwulan" style="{{ $isTriwulan ? '' : 'display:none;' }}">
                    <div class="row g-3">
                        @foreach($slots as $slot)
                            <div class="col-md-4">
                                <label class="form-label-custom" for="filter-{{ $slot['mKey'] }}">{{ $slot['label'] }}</label>
                                <div class="d-flex gap-2">
                                    <select class="form-select-custom" name="{{ $slot['mKey'] }}" id="filter-{{ $slot['mKey'] }}" style="flex: 1 1 auto;">
                                        @foreach($monthNames as $m => $mLabel)
                                            <option value="{{ $m }}" {{ $slot['mVal'] == $m ? 'selected' : '' }}>{{ $mLabel }}</option>
                                        @endforeach
                                    </select>
                                    <select class="form-select-custom" name="{{ $slot['yKey'] }}" id="filter-{{ $slot['yKey'] }}" style="width: 105px; flex: 0 0 105px;">
                                        @foreach($yearOptions as $y)
                                            <option value="{{ $y }}" {{ $slot['yVal'] == $y ? 'selected' : '' }}>{{ $y }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </form>
</div>

@push('scripts')
<script>
    function togglePeriodeInputs() {
        var tipeEl = document.getElementById('filter-tipe');
        if (!tipeEl) return;
        var isTriwulan = tipeEl.value === 'triwulan';
        var wb = document.getElementById('wrapper-bulan');
        var wt = document.getElementById('wrapper-tahun');
        var wtri = document.getElementById('wrapper-triwulan');
        if (wb) wb.style.display = isTriwulan ? 'none' : 'block';
        if (wt) wt.style.display = isTriwulan ? 'none' : 'block';
        if (wtri) wtri.style.display = isTriwulan ? 'block' : 'none';
    }

    (function () {
        var filterForm = document.getElementById('filterForm');
        if (!filterForm) return;
        filterForm.querySelectorAll('select').forEach(function (sel) {
            sel.addEventListener('change', function () {
                filterForm.submit();
            });
        });
    })();
</script>
@endpush
