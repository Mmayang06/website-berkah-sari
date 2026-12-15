<div style="margin-bottom: 20px;">
    <h4 style="font-family:'Jost',sans-serif; font-weight:700; color:var(--dark); margin:0 0 4px; font-size:1.2rem;">
        Laporan Bank Sampah
    </h4>
    <p style="color:#6C7E75; font-size:.85rem; margin:0;">
        Data rekap setoran bank sampah dari seluruh donatur. Periode: <strong>{{ $labelPeriode }}</strong>
    </p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="summary-card">
            <div class="summary-label">Total Berat Sampah</div>
            <div class="summary-value">{{ number_format($totalBerat, 2, ',', '.') }}</div>
            <div class="summary-unit">Kilogram (kg)</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="summary-card">
            <div class="summary-label">Total Nilai Rupiah (Kotor)</div>
            <div class="summary-value">Rp {{ number_format($totalNilai, 0, ',', '.') }}</div>
            <div class="summary-unit">Penjualan ke Induk (100%)</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="summary-card">
            <div class="summary-label">Dana Bersih Nasabah ({{ $persenPeriode['bersih'] }})</div>
            <div class="summary-value text-success">Rp {{ number_format($totalDanaBersih, 0, ',', '.') }}</div>
            <div class="summary-unit">Potongan {{ $persenPeriode['ops'] }} Operasional: Rp {{ number_format($potonganOperasional, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

@include('partials.laporan-filter-card', ['showLingkungan' => true])

<div class="table-card-custom">
    <div class="table-header-control">
        <h6 class="tbl-title"><i class="fas fa-recycle"></i> Rekap Data Bank Sampah ({{ $labelPeriode }})</h6>
        <div class="d-flex gap-2 flex-wrap">
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon"></i>
                <input type="text" class="table-search-input" placeholder="Cari data..." id="searchTbl">
            </div>
            <a href="{{ route($rolePrefix . '.laporan-bank-sampah.export', request()->all()) }}" class="btn-table-action" title="Unduh format Excel">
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
                        <th>Nasabah</th>
                        <th>{{ $namaBulan[0] }} (Rp)</th>
                        <th>{{ $namaBulan[1] }} (Rp)</th>
                        <th>{{ $namaBulan[2] }} (Rp)</th>
                        <th>Jumlah Total</th>
                        <th class="text-center">Dana Bersih Nasabah ({{ $persenPeriode['bersih'] }})</th>
                    </tr>
                @else
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th>Tanggal</th>
                        <th>Nama Donatur</th>
                        <th>Nasabah</th>
                        <th>Jenis Sampah</th>
                        <th>Berat (kg)</th>
                        <th>Bank Sampah Induk</th>
                        <th class="text-nowrap">Total Nilai</th>
                        <th class="text-center">Dana Bersih Nasabah ({{ $persenPeriode['bersih'] }})</th>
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
                            <td class="text-nowrap">Rp {{ number_format($row->bulan_1, 0, ',', '.') }}</td>
                            <td class="text-nowrap">Rp {{ number_format($row->bulan_2, 0, ',', '.') }}</td>
                            <td class="text-nowrap">Rp {{ number_format($row->bulan_3, 0, ',', '.') }}</td>
                            <td class="fw-bold text-nowrap">Rp {{ number_format($row->total_nilai, 0, ',', '.') }}</td>
                            <td class="fw-bold text-success text-center text-nowrap">Rp {{ number_format($row->dana_bersih, 0, ',', '.') }}</td>
                        </tr>
                    @else
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
                            <td class="fw-bold">{{ $row->nama_donatur }}</td>
                            <td>{{ $row->nama_lingkungan }}</td>
                            <td>{{ $row->jenis_sampah }}</td>
                            <td class="text-nowrap">{{ number_format($row->berat, 2, ',', '.') }} kg</td>
                            <td>
                                @if($row->id_penyetoran && $row->nama_mitra)
                                    <span class="badge bg-success" style="font-weight: 500;">{{ $row->nama_mitra }}</span>
                                @else
                                    <span class="badge bg-light text-muted border" style="font-weight: 500;">Belum disetor</span>
                                @endif
                            </td>
                            @if($row->id_penyetoran && $row->total_nilai > 0)
                                <td class="fw-bold text-nowrap">Rp {{ number_format($row->total_nilai, 0, ',', '.') }}</td>
                                <td class="fw-bold text-success text-center text-nowrap">Rp {{ number_format($row->dana_bersih, 0, ',', '.') }}</td>
                            @else
                                <td class="text-muted">-</td>
                                <td class="text-muted text-center">-</td>
                            @endif
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="{{ $tipe === 'triwulan' ? '8' : '9' }}" class="empty-ph">
                            <i class="fas fa-inbox d-block mb-2" style="font-size:1.8rem;opacity:.2;color:var(--primary)"></i>
                            Belum ada data setoran untuk periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if(count($items) > 0)
            <tfoot style="background: #F8FAF9; font-weight: 700; border-top: 2px solid rgba(15,66,41,0.1);">
                @if($tipe === 'triwulan')
                    <tr>
                        <td colspan="3" class="text-center">TOTAL KESELURUHAN</td>
                        <td class="text-nowrap">Rp {{ number_format($items->sum('bulan_1'), 0, ',', '.') }}</td>
                        <td class="text-nowrap">Rp {{ number_format($items->sum('bulan_2'), 0, ',', '.') }}</td>
                        <td class="text-nowrap">Rp {{ number_format($items->sum('bulan_3'), 0, ',', '.') }}</td>
                        <td class="text-nowrap">Rp {{ number_format($totalNilai, 0, ',', '.') }}</td>
                        <td class="text-success text-center text-nowrap">Rp {{ number_format($totalDanaBersih, 0, ',', '.') }}</td>
                    </tr>
                @else
                    <tr>
                        <td colspan="5" class="text-center">TOTAL KESELURUHAN</td>
                        <td class="text-nowrap">{{ number_format($totalBerat, 2, ',', '.') }} kg</td>
                        <td></td>
                        <td class="text-nowrap">Rp {{ number_format($totalNilai, 0, ',', '.') }}</td>
                        <td class="text-success text-center text-nowrap">Rp {{ number_format($totalDanaBersih, 0, ',', '.') }}</td>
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
