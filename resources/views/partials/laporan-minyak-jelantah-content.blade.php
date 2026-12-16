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
                        <th>Nama Nasabah</th>
                        <th>Jenis</th>
                        <th class="text-end">{{ $namaBulan[0] }}</th>
                        <th class="text-end">{{ $namaBulan[1] }}</th>
                        <th class="text-end">{{ $namaBulan[2] }}</th>
                        <th class="text-end">Harga (Rp)</th>
                        <th class="text-end">Total</th>
                    </tr>
                @else
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th>Tanggal</th>
                        <th>Nama Nasabah</th>
                        <th>Jenis</th>
                        <th class="text-end">Volume</th>
                        <th class="text-end">Harga (Rp)</th>
                        <th class="text-end">Total (Rp)</th>
                    </tr>
                @endif
            </thead>
            <tbody>
                @forelse($items as $i => $row)
                    @if($tipe === 'triwulan')
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td class="fw-bold">{{ $row->nama_lingkungan }}</td>
                            <td class="fw-bold text-dark">{{ $row->jenis_sampah }}</td>
                            <td class="text-end text-nowrap">
                                @if(($row->vol_1 ?? 0) > 0 || $row->bulan_1 > 0)
                                    <div class="fw-bold">Rp {{ number_format($row->bulan_1, 0, ',', '.') }}</div>
                                    <div style="font-size: 0.72rem; color: #6C7E75;">{{ number_format($row->vol_1 ?? 0, 2, ',', '.') }} {{ $row->satuan ?? 'L' }}</div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                @if(($row->vol_2 ?? 0) > 0 || $row->bulan_2 > 0)
                                    <div class="fw-bold">Rp {{ number_format($row->bulan_2, 0, ',', '.') }}</div>
                                    <div style="font-size: 0.72rem; color: #6C7E75;">{{ number_format($row->vol_2 ?? 0, 2, ',', '.') }} {{ $row->satuan ?? 'L' }}</div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                @if(($row->vol_3 ?? 0) > 0 || $row->bulan_3 > 0)
                                    <div class="fw-bold">Rp {{ number_format($row->bulan_3, 0, ',', '.') }}</div>
                                    <div style="font-size: 0.72rem; color: #6C7E75;">{{ number_format($row->vol_3 ?? 0, 2, ',', '.') }} {{ $row->satuan ?? 'L' }}</div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">{{ $row->harga_nett_label ?? '-' }}</td>
                            <td class="text-end text-nowrap">
                                <div class="fw-bold text-success">Rp {{ number_format($row->dana_bersih, 0, ',', '.') }}</div>
                                <div style="font-size: 0.72rem; color: #6C7E75;">{{ number_format($row->total_berat, 2, ',', '.') }} {{ $row->satuan ?? 'L' }}</div>
                            </td>
                        </tr>
                    @else
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
                            <td class="fw-bold">{{ $row->nama_lingkungan }}</td>
                            <td>{{ $row->jenis_sampah }}</td>
                            <td class="text-end text-nowrap">{{ number_format($row->berat, 2, ',', '.') }} {{ $row->satuan ?? 'L' }}</td>
                            @if($row->id_penyetoran && $row->total_nilai > 0)
                                <td class="text-end text-nowrap">Rp {{ number_format($row->harga_nett ?? 0, 0, ',', '.') }}</td>
                                <td class="text-end fw-bold text-success text-nowrap">Rp {{ number_format($row->dana_bersih, 0, ',', '.') }}</td>
                            @else
                                <td class="text-end text-muted">-</td>
                                <td class="text-end text-muted">-</td>
                            @endif
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="{{ $tipe === 'triwulan' ? '8' : '7' }}" class="empty-ph">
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
                        <td class="text-end text-nowrap">
                            <div>Rp {{ number_format($items->sum('bulan_1'), 0, ',', '.') }}</div>
                            <div style="font-size: 0.74rem; color: #6C7E75;">{{ number_format($totalVol1 ?? $items->sum('vol_1'), 2, ',', '.') }} L</div>
                        </td>
                        <td class="text-end text-nowrap">
                            <div>Rp {{ number_format($items->sum('bulan_2'), 0, ',', '.') }}</div>
                            <div style="font-size: 0.74rem; color: #6C7E75;">{{ number_format($totalVol2 ?? $items->sum('vol_2'), 2, ',', '.') }} L</div>
                        </td>
                        <td class="text-end text-nowrap">
                            <div>Rp {{ number_format($items->sum('bulan_3'), 0, ',', '.') }}</div>
                            <div style="font-size: 0.74rem; color: #6C7E75;">{{ number_format($totalVol3 ?? $items->sum('vol_3'), 2, ',', '.') }} L</div>
                        </td>
                        <td></td>
                        <td class="text-end text-nowrap">
                            <div class="text-success">Rp {{ number_format($totalDanaBersih, 0, ',', '.') }}</div>
                            <div style="font-size: 0.74rem; color: #6C7E75;">{{ number_format($totalBerat, 2, ',', '.') }} L</div>
                        </td>
                    </tr>
                @else
                    <tr>
                        <td colspan="4" class="text-center">TOTAL KESELURUHAN</td>
                        <td class="text-end text-nowrap">{{ number_format($totalBerat, 2, ',', '.') }} L</td>
                        <td></td>
                        <td class="text-end text-success text-nowrap">Rp {{ number_format($totalDanaBersih, 0, ',', '.') }}</td>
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
