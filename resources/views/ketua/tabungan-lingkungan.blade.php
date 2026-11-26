@extends('layouts.ketua')

@section('title', 'Tabungan Lingkungan - Silih Asih')
@section('page-title', 'Tabungan Lingkungan')

@section('content')

<div style="margin-bottom: 20px;">
    <h4 style="font-family:'Jost',sans-serif; font-weight:700; color:var(--dark); margin:0 0 4px; font-size:1.2rem;">
        Tabungan Lingkungan
    </h4>
    <p style="color:#6C7E75; font-size:.85rem; margin:0;">
        Penyaluran hasil bersih bank sampah tiap lingkungan (90% setelah potongan operasional 10%).
    </p>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="filter-card">
    <p class="filter-card-title"><i class="fas fa-filter"></i> Filter Periode</p>
    <form method="GET" action="{{ route('ketua.tabungan-lingkungan') }}" id="filterForm">
        <div class="row g-3">
            <div class="col-sm-6">
                <label class="form-label-custom" for="bulan">Bulan</label>
                <select class="form-select-custom" name="bulan" id="bulan" onchange="this.form.submit()">
                    @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->locale('id')->isoFormat('MMMM') }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6">
                <label class="form-label-custom" for="tahun">Tahun</label>
                <select class="form-select-custom" name="tahun" id="tahun" onchange="this.form.submit()">
                    @foreach(range(now()->year, now()->year - 3) as $y)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </form>
</div>

<div class="table-card-custom">
    <div class="table-header-control">
        <div class="table-search-box">
            <i class="bi bi-search table-search-icon"></i>
            <input type="text" class="table-search-input" placeholder="Cari nama lingkungan..." id="searchTbl">
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="text-muted small">
                Periode: <strong>{{ $namaBulan }} {{ $tahun }}</strong>
            </span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-custom" id="tblTabungan">
            <thead>
                <tr>
                    <th style="width: 40px;">No</th>
                    <th>Nama Lingkungan</th>
                    <th>Berat Sampah</th>
                    <th>Hasil Bulan Ini</th>
                    <th style="min-width: 140px;">Status Penyaluran</th>
                    <th>Total Tabungan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $i => $row)
                    @php
                        $isContributor = $row->berat > 0 || $row->nominal > 0 || $row->saldo_tabungan > 0;
                    @endphp
                    <tr style="{{ $isContributor ? 'background-color: #eef8ef;' : 'color: #8f9e96;' }}">
                        <td style="{{ $isContributor ? 'box-shadow: inset 4px 0 0 #348E38; font-weight: 700; color: var(--dark);' : '' }}">{{ $i + 1 }}</td>
                        <td style="{{ $isContributor ? 'font-weight: 700; color: var(--dark);' : '' }}">{{ $row->nama_lingkungan }}</td>
                        <td style="{{ $isContributor ? 'font-weight: 600; color: var(--dark);' : '' }}">{{ number_format($row->berat, 2, ',', '.') }} kg</td>
                        <td style="{{ $isContributor ? 'font-weight: 700; color: var(--dark);' : '' }}">
                            Rp {{ number_format($row->nominal, 0, ',', '.') }}
                            @if($row->nominal_kotor > 0)
                                <div style="font-size: 0.72rem; font-weight: 500; color: #5f7167;">
                                    Dari kotor Rp {{ number_format($row->nominal_kotor, 0, ',', '.') }} (-10% ops)
                                </div>
                            @endif
                            @if($row->sudah_ditransfer > 0 && $row->sisa_belum_transfer > 0)
                                <div style="font-size: 0.72rem; font-weight: 500; color: #5f7167;">
                                    Sudah ditransfer Rp {{ number_format($row->sudah_ditransfer, 0, ',', '.') }} &bull; Baru Rp {{ number_format($row->sisa_belum_transfer, 0, ',', '.') }}
                                </div>
                            @endif
                        </td>
                        <td>
                            @if($row->nominal > 0)
                                @if($row->is_locked)
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="background-color: #e8f1ff; color: #1d4ed8; border-color: #bfdbfe !important; font-size: 0.78rem; font-weight: 600; padding: 5px 10px;" title="Seluruh hasil periode ini sudah ditransfer (terkunci kecuali ada setoran baru)">
                                        <i class="fas fa-lock me-1"></i>Sudah Ditransfer
                                    </span>
                                @else
                                    <form action="{{ route('ketua.tabungan-lingkungan.update-status') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="id_lingkungan" value="{{ $row->id_lingkungan }}">
                                        <input type="hidden" name="bulan" value="{{ $bulan }}">
                                        <input type="hidden" name="tahun" value="{{ $tahun }}">
                                        @php
                                            $selectClass = match($row->status) {
                                                'Ditabung' => 'text-success fw-bold border-success',
                                                'Ditransfer' => 'text-primary fw-bold border-primary',
                                                default => 'text-secondary border-secondary',
                                            };
                                        @endphp
                                        <select name="status" data-prev="{{ $row->status }}" class="form-select form-select-sm {{ $selectClass }}" style="border-radius: 6px; font-size: .85rem; width: 150px; cursor: pointer; background-color: #fff;" onchange="handleStatusChange(this)" title="Pilih status penyaluran">
                                            <option value="" {{ $row->status === '' ? 'selected' : '' }} disabled>-- Pilih Status --</option>
                                            <option value="Ditabung" {{ $row->status === 'Ditabung' ? 'selected' : '' }}>Ditabung</option>
                                            <option value="Ditransfer" {{ $row->status === 'Ditransfer' ? 'selected' : '' }}>Ditransfer</option>
                                        </select>
                                    </form>
                                @endif
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="{{ $isContributor ? 'fw-bold text-success' : '' }}">Rp {{ number_format($row->saldo_tabungan, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Belum ada data lingkungan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if(count($items) > 0)
            <tfoot style="background: #F8FAF9; font-weight: 700; border-top: 2px solid rgba(15,66,41,0.1);">
                <tr>
                    <td colspan="2" class="text-center">TOTAL KESELURUHAN</td>
                    <td>{{ number_format(collect($items)->sum('berat'), 2, ',', '.') }} kg</td>
                    <td>Rp {{ number_format($totalHasilBulanIni, 0, ',', '.') }}</td>
                    <td></td>
                    <td class="text-success">Rp {{ number_format($totalTabunganSemua, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>

    <div class="table-footer-control">
        <span class="table-pagination-info">Menampilkan {{ count($items) }} lingkungan</span>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function handleStatusChange(selectEl) {
        if (!selectEl.value) return;
        if (selectEl.value === 'Ditransfer') {
            if (!confirm('Tandai hasil periode ini sebagai Sudah Ditransfer? Setelah dipilih, status akan dikunci kecuali ada setoran baru.')) {
                selectEl.value = selectEl.dataset.prev || '';
                return;
            }
        }
        selectEl.form.submit();
    }

    document.getElementById('searchTbl').addEventListener('keyup', function() {
        var val = this.value.toLowerCase();
        document.querySelectorAll('#tblTabungan tbody tr').forEach(function(row) {
            row.style.display = row.textContent.toLowerCase().includes(val) ? '' : 'none';
        });
    });
</script>
@endpush

