<div style="margin-bottom: 20px;">
    <h4 style="font-family:'Jost',sans-serif; font-weight:700; color:var(--dark); margin:0 0 4px; font-size:1.2rem;">
        Laporan Minyak Jelantah
    </h4>
    <p style="color:#6C7E75; font-size:.85rem; margin:0;">
        Data rekap setoran minyak jelantah dari seluruh donatur. Periode: <strong>{{ $labelPeriode }}</strong>
    </p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-12">
        <div class="summary-card">
            <div class="summary-label">Total Volume</div>
            <div class="summary-value">{{ number_format($totalBerat, 2, ',', '.') }}</div>
            <div class="summary-unit">Liter (L)</div>
        </div>
    </div>
</div>

@include('partials.laporan-filter-card', ['showLingkungan' => true])

<div class="table-card-custom">
    <div class="table-header-control">
        <h6 class="tbl-title"><i class="fas fa-tint"></i> Rekap Data Minyak Jelantah ({{ $labelPeriode }})</h6>
        <div class="d-flex gap-2 flex-wrap">
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon"></i>
                <input type="text" class="table-search-input" placeholder="Cari data..." id="searchTbl">
            </div>
            <a href="{{ route($rolePrefix . '.laporan-minyak-jelantah.export', request()->all()) }}" class="btn-table-action" title="Unduh format Excel">
                <i class="fas fa-file-excel text-success"></i> Unduh Laporan
            </a>
            <button class="btn-table-action" onclick="window.print()">
                <i class="fas fa-print"></i> Cetak
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-custom" id="tblLaporan">
            <thead>
                @if($tipe === 'triwulan')
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th>Nama Donatur</th>
                        <th>Lingkungan</th>
                        <th>{{ $namaBulan[0] }} (Rp)</th>
                        <th>{{ $namaBulan[1] }} (Rp)</th>
                        <th>{{ $namaBulan[2] }} (Rp)</th>
                    </tr>
                @else
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th>Tanggal</th>
                        <th>Nama Donatur</th>
                        <th>Lingkungan</th>
                        <th>Volume</th>
                    </tr>
                @endif
            </thead>
            <tbody>
                @forelse($items as $i => $row)
                    @if($tipe === 'triwulan')
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td class="fw-bold">{{ $row->nama_donatur }}</td>
                            <td>{{ $row->nama_lingkungan }}</td>
                            <td>Rp {{ number_format($row->bulan_1, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($row->bulan_2, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($row->bulan_3, 0, ',', '.') }}</td>
                        </tr>
                    @else
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
                            <td class="fw-bold">{{ $row->nama_donatur }}</td>
                            <td>{{ $row->nama_lingkungan }}</td>
                            <td>{{ number_format($row->berat, 2, ',', '.') }} L</td>
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="{{ $tipe === 'triwulan' ? '6' : '5' }}" class="empty-ph">
                            <i class="fas fa-inbox d-block mb-2" style="font-size:1.8rem;opacity:.2;color:var(--primary)"></i>
                            Belum ada data setoran minyak jelantah untuk periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if(count($items) > 0)
            <tfoot style="background: #F8FAF9; font-weight: 700; border-top: 2px solid rgba(15,66,41,0.1);">
                @if($tipe === 'triwulan')
                    <tr>
                        <td colspan="3" class="text-center">TOTAL KESELURUHAN</td>
                        <td>Rp {{ number_format($items->sum('bulan_1'), 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($items->sum('bulan_2'), 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($items->sum('bulan_3'), 0, ',', '.') }}</td>
                    </tr>
                @else
                    <tr>
                        <td colspan="4" class="text-center">TOTAL KESELURUHAN</td>
                        <td>{{ number_format($totalBerat, 2, ',', '.') }} L</td>
                    </tr>
                @endif
            </tfoot>
            @endif
        </table>
    </div>

    <div class="table-footer-control">
        <span class="table-pagination-info" id="laporanPageInfo">Menampilkan {{ count($items) }} data</span>
        <nav aria-label="Page navigation">
            <ul class="pagination mb-0 gap-1" id="laporanPagination"></ul>
        </nav>
    </div>
</div>

@push('scripts')
<script>
    initSparkPagination({
        tableId: 'tblLaporan',
        paginationId: 'laporanPagination',
        infoId: 'laporanPageInfo',
        searchInputId: 'searchTbl',
        itemLabel: 'data'
    });
</script>
@endpush
