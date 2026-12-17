@php
    $isVolumeOnly = (bool) ($volumeOnly ?? false);
    $emptyColspan = $tipe === 'triwulan' ? ($isVolumeOnly ? 6 : 7) : ($isVolumeOnly ? 5 : 8);
    $bulanGroups = $tipe === 'triwulan'
        ? collect()
        : collect($groupedItems ?? collect($items)->groupBy(fn ($item) => ((int) ($item->id_lingkungan ?? 0)) . '|' . ($item->nama_lingkungan ?? '-'))
            ->map(function ($rows) {
                $first = $rows->first();
                return (object) [
                    'id_lingkungan' => (int) ($first->id_lingkungan ?? 0),
                    'nama_lingkungan' => $first->nama_lingkungan ?? '-',
                    'tipe_nasabah' => $first->tipe_nasabah ?? 'lingkungan',
                    'rekening_lines' => $first->rekening_lines ?? ['-'],
                    'rekening_is_account' => $first->rekening_is_account ?? false,
                    'rekening_text' => $first->rekening_text ?? '-',
                    'rows' => $rows->values(),
                    'total_berat' => (float) $rows->sum('berat'),
                    'dana_bersih' => (float) $rows->sum('dana_bersih'),
                ];
            })->values());
@endphp

<style>
    #tblLaporan tbody.nasabah-group {
        border-bottom: 2px solid rgba(15, 66, 41, 0.12);
    }
    #tblLaporan tbody.nasabah-group.spark-search-hidden,
    #tblLaporan tbody.nasabah-group.spark-page-hidden {
        display: none;
    }
</style>

<div class="table-card-custom">
    <div class="table-header-control">
        <h6 class="tbl-title"><i class="{{ $tableIcon }}"></i> {{ $tableTitle }}</h6>
        <div class="d-flex gap-2 flex-wrap">
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon"></i>
                <input type="text" class="table-search-input" placeholder="Cari data..." id="searchTbl">
            </div>
            <a href="{{ $exportRoute }}" class="btn-table-action" title="Unduh format Excel">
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
                        <th class="text-end">{{ $namaBulan[0] }}</th>
                        <th class="text-end">{{ $namaBulan[1] }}</th>
                        <th class="text-end">{{ $namaBulan[2] }}</th>
                        @if($isVolumeOnly)
                            <th class="text-end">Total Volume</th>
                        @else
                            <th class="text-end">Jumlah</th>
                            <th>Rekening / Keterangan</th>
                        @endif
                    </tr>
                @else
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th>Nama Nasabah</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th class="text-end">{{ $unitHeader }}</th>
                        @if(!$isVolumeOnly)
                            <th class="text-end">Harga (Rp)</th>
                            <th class="text-end">Total (Rp)</th>
                            <th>Rekening / Keterangan</th>
                        @endif
                    </tr>
                @endif
            </thead>

            @if($tipe === 'triwulan')
                <tbody>
                    @forelse($items as $i => $row)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>
                                <div class="fw-bold">{{ $row->nama_lingkungan }}</div>
                                <div style="font-size: 0.72rem; color: #6C7E75;">
                                    {{ ($row->tipe_nasabah ?? 'lingkungan') === 'individu' ? 'Individual' : 'Lingkungan' }}
                                </div>
                            </td>
                            @if($isVolumeOnly)
                                <td class="text-end text-nowrap">
                                    @if(($row->vol_1 ?? 0) > 0)
                                        <span class="fw-bold">{{ number_format($row->vol_1, 2, ',', '.') }} {{ $defaultUnit }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-end text-nowrap">
                                    @if(($row->vol_2 ?? 0) > 0)
                                        <span class="fw-bold">{{ number_format($row->vol_2, 2, ',', '.') }} {{ $defaultUnit }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-end text-nowrap">
                                    @if(($row->vol_3 ?? 0) > 0)
                                        <span class="fw-bold">{{ number_format($row->vol_3, 2, ',', '.') }} {{ $defaultUnit }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-end fw-bold text-success text-nowrap">
                                    {{ number_format($row->total_berat ?? 0, 2, ',', '.') }} {{ $defaultUnit }}
                                </td>
                            @else
                                <td class="text-end text-nowrap">
                                    @if($row->bulan_1 > 0)
                                        <span class="fw-bold">Rp {{ number_format($row->bulan_1, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-end text-nowrap">
                                    @if($row->bulan_2 > 0)
                                        <span class="fw-bold">Rp {{ number_format($row->bulan_2, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-end text-nowrap">
                                    @if($row->bulan_3 > 0)
                                        <span class="fw-bold">Rp {{ number_format($row->bulan_3, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-end fw-bold text-success text-nowrap">
                                    Rp {{ number_format($row->dana_bersih, 0, ',', '.') }}
                                </td>
                                <td style="line-height: 1.35;">
                                    @foreach(($row->rekening_lines ?? ['-']) as $lineIdx => $line)
                                        @if($row->rekening_is_account ?? false)
                                            <div class="{{ $lineIdx === 0 ? 'fw-bold text-dark' : '' }}"
                                                 style="{{ $lineIdx === 2 ? 'font-size: 0.76rem; color: #6C7E75;' : 'font-size: 0.84rem;' }}">
                                                {{ $line }}
                                            </div>
                                        @else
                                            <div style="font-size: 0.84rem; color: #6C7E75;">{{ $line }}</div>
                                        @endif
                                    @endforeach
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $emptyColspan }}" class="empty-ph">
                                <i class="fas fa-inbox d-block mb-2" style="font-size:1.8rem;opacity:.2;color:var(--primary)"></i>
                                {{ $emptyMessage }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            @else
                @forelse($bulanGroups as $gIdx => $group)
                    @php
                        $detailCount = count($group->rows);
                        $hasSubtotal = $detailCount > 1;
                        $span = $detailCount + ($hasSubtotal ? 1 : 0);
                    @endphp
                    <tbody class="nasabah-group">
                        @foreach($group->rows as $rIdx => $row)
                            <tr>
                                @if($rIdx === 0)
                                    <td rowspan="{{ $span }}" class="align-top row-num fw-bold">{{ $gIdx + 1 }}</td>
                                    <td rowspan="{{ $span }}" class="align-top">
                                        <div class="fw-bold">{{ $group->nama_lingkungan }}</div>
                                        <div style="font-size: 0.72rem; color: #6C7E75;">
                                            {{ ($group->tipe_nasabah ?? 'lingkungan') === 'individu' ? 'Individual' : 'Lingkungan' }}
                                        </div>
                                    </td>
                                @endif
                                <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
                                <td>{{ $row->jenis_sampah }}</td>
                                <td class="text-end text-nowrap">{{ number_format($row->berat, 2, ',', '.') }} {{ $row->satuan ?? $defaultUnit }}</td>
                                @if(!$isVolumeOnly)
                                    @if($row->id_penyetoran && $row->total_nilai > 0)
                                        <td class="text-end text-nowrap">Rp {{ number_format($row->harga_nett ?? 0, 0, ',', '.') }}</td>
                                        <td class="text-end fw-bold text-success text-nowrap">Rp {{ number_format($row->dana_bersih, 0, ',', '.') }}</td>
                                    @else
                                        <td class="text-end text-muted">-</td>
                                        <td class="text-end text-muted">-</td>
                                    @endif
                                    @if($rIdx === 0)
                                        <td rowspan="{{ $span }}" class="align-top" style="line-height: 1.35;">
                                            @foreach(($group->rekening_lines ?? ['-']) as $lineIdx => $line)
                                                @if($group->rekening_is_account ?? false)
                                                    <div class="{{ $lineIdx === 0 ? 'fw-bold text-dark' : '' }}"
                                                         style="{{ $lineIdx === 2 ? 'font-size: 0.76rem; color: #6C7E75;' : 'font-size: 0.84rem;' }}">
                                                        {{ $line }}
                                                    </div>
                                                @else
                                                    <div style="font-size: 0.84rem; color: #6C7E75;">{{ $line }}</div>
                                                @endif
                                            @endforeach
                                        </td>
                                    @endif
                                @endif
                            </tr>
                        @endforeach
                        @if($hasSubtotal)
                            <tr style="background: #F4F8F5; font-weight: 700;">
                                <td colspan="2" style="color: var(--dark); font-size: 0.82rem;">Subtotal ({{ $detailCount }} setoran)</td>
                                <td class="text-end text-nowrap" style="font-size: 0.84rem;">{{ number_format($group->total_berat, 2, ',', '.') }} {{ $defaultUnit }}</td>
                                @if(!$isVolumeOnly)
                                    <td></td>
                                    <td class="text-end text-success text-nowrap" style="font-size: 0.86rem;">
                                        @if($group->dana_bersih > 0)
                                            Rp {{ number_format($group->dana_bersih, 0, ',', '.') }}
                                        @else
                                            <span class="text-muted fw-normal">-</span>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @endif
                    </tbody>
                @empty
                    <tbody>
                        <tr>
                            <td colspan="{{ $emptyColspan }}" class="empty-ph">
                                <i class="fas fa-inbox d-block mb-2" style="font-size:1.8rem;opacity:.2;color:var(--primary)"></i>
                                {{ $emptyMessage }}
                            </td>
                        </tr>
                    </tbody>
                @endforelse
                <tbody id="laporanGroupEmptySearch" style="display: none;">
                    <tr>
                        <td colspan="{{ $emptyColspan }}" class="text-center py-4 text-muted">Data tidak ditemukan.</td>
                    </tr>
                </tbody>
            @endif

            @if(count($items) > 0)
            <tfoot style="background: #F8FAF9; font-weight: 700; border-top: 2px solid rgba(15,66,41,0.1);">
                @if($tipe === 'triwulan')
                    <tr>
                        <td colspan="2" class="text-center">TOTAL KESELURUHAN</td>
                        @if($isVolumeOnly)
                            <td class="text-end text-nowrap">{{ number_format($items->sum('vol_1'), 2, ',', '.') }} {{ $defaultUnit }}</td>
                            <td class="text-end text-nowrap">{{ number_format($items->sum('vol_2'), 2, ',', '.') }} {{ $defaultUnit }}</td>
                            <td class="text-end text-nowrap">{{ number_format($items->sum('vol_3'), 2, ',', '.') }} {{ $defaultUnit }}</td>
                            <td class="text-end text-success text-nowrap">{{ number_format($totalBerat, 2, ',', '.') }} {{ $defaultUnit }}</td>
                        @else
                            <td class="text-end text-nowrap">Rp {{ number_format($items->sum('bulan_1'), 0, ',', '.') }}</td>
                            <td class="text-end text-nowrap">Rp {{ number_format($items->sum('bulan_2'), 0, ',', '.') }}</td>
                            <td class="text-end text-nowrap">Rp {{ number_format($items->sum('bulan_3'), 0, ',', '.') }}</td>
                            <td class="text-end text-success text-nowrap">Rp {{ number_format($totalDanaBersih, 0, ',', '.') }}</td>
                            <td></td>
                        @endif
                    </tr>
                @else
                    <tr>
                        <td colspan="4" class="text-center">TOTAL KESELURUHAN</td>
                        <td class="text-end text-nowrap">{{ number_format($totalBerat, 2, ',', '.') }} {{ $defaultUnit }}</td>
                        @if(!$isVolumeOnly)
                            <td></td>
                            <td class="text-end text-success text-nowrap">Rp {{ number_format($totalDanaBersih, 0, ',', '.') }}</td>
                            <td></td>
                        @endif
                    </tr>
                @endif
            </tfoot>
            @endif
        </table>
    </div>

    <div class="table-footer-control">
        <span class="table-pagination-info" id="laporanPageInfo">
            Menampilkan {{ $tipe === 'triwulan' ? count($items) : count($bulanGroups) }} {{ $tipe === 'triwulan' ? 'data' : 'nasabah' }}
        </span>
        <nav aria-label="Page navigation">
            <ul class="pagination mb-0 gap-1" id="laporanPagination"></ul>
        </nav>
    </div>
</div>

@push('scripts')
@if($tipe === 'triwulan')
<script>
    initSparkPagination({
        tableId: 'tblLaporan',
        paginationId: 'laporanPagination',
        infoId: 'laporanPageInfo',
        searchInputId: 'searchTbl',
        itemLabel: 'data'
    });
</script>
@else
<script>
    (function () {
        var table = document.getElementById('tblLaporan');
        var paginationEl = document.getElementById('laporanPagination');
        var infoEl = document.getElementById('laporanPageInfo');
        var searchInput = document.getElementById('searchTbl');
        var emptySearchBody = document.getElementById('laporanGroupEmptySearch');
        if (!table) return;

        var groups = Array.prototype.slice.call(table.querySelectorAll('tbody.nasabah-group'));
        var perPage = 10;
        var currentPage = 1;

        function buildPageList(totalPages, current) {
            if (totalPages <= 7) {
                var arr = [];
                for (var i = 1; i <= totalPages; i++) arr.push(i);
                return arr;
            }
            var pages = [1];
            var left = Math.max(2, current - 1);
            var right = Math.min(totalPages - 1, current + 1);
            if (left > 2) pages.push('...');
            for (var j = left; j <= right; j++) pages.push(j);
            if (right < totalPages - 1) pages.push('...');
            pages.push(totalPages);
            return pages;
        }

        function renderGroups() {
            var q = (searchInput ? searchInput.value : '').trim().toLowerCase();
            var filtered = [];

            groups.forEach(function (tbody) {
                var match = q === '' || (tbody.textContent || '').toLowerCase().indexOf(q) !== -1;
                if (match) {
                    tbody.classList.remove('spark-search-hidden');
                    filtered.push(tbody);
                } else {
                    tbody.classList.add('spark-search-hidden');
                    tbody.classList.remove('spark-page-hidden');
                }
            });

            var total = filtered.length;
            var totalPages = Math.max(1, Math.ceil(total / perPage));
            if (currentPage > totalPages) currentPage = totalPages;

            var start = (currentPage - 1) * perPage;
            var end = start + perPage;

            filtered.forEach(function (tbody, idx) {
                if (idx >= start && idx < end) {
                    tbody.classList.remove('spark-page-hidden');
                    var numCell = tbody.querySelector('.row-num');
                    if (numCell) numCell.textContent = idx + 1;
                } else {
                    tbody.classList.add('spark-page-hidden');
                }
            });

            if (emptySearchBody) {
                emptySearchBody.style.display = (groups.length > 0 && total === 0) ? '' : 'none';
            }

            if (infoEl) {
                infoEl.textContent = total === 0
                    ? 'Menampilkan 0 nasabah'
                    : 'Menampilkan ' + (start + 1) + ' - ' + Math.min(end, total) + ' dari ' + total + ' nasabah';
            }

            if (paginationEl) {
                paginationEl.innerHTML = '';
                if (total > 0) {
                    var prevLi = document.createElement('li');
                    prevLi.className = 'page-item' + (currentPage === 1 ? ' disabled' : '');
                    prevLi.innerHTML = '<a class="page-link border-0" href="#"><i class="bi bi-chevron-left"></i></a>';
                    prevLi.addEventListener('click', function (e) {
                        e.preventDefault();
                        if (currentPage > 1) { currentPage--; renderGroups(); }
                    });
                    paginationEl.appendChild(prevLi);

                    buildPageList(totalPages, currentPage).forEach(function (item) {
                        var li = document.createElement('li');
                        if (item === '...') {
                            li.className = 'page-item disabled';
                            li.innerHTML = '<span class="page-link border-0">...</span>';
                        } else {
                            li.className = 'page-item' + (item === currentPage ? ' active' : '');
                            li.innerHTML = '<a class="page-link border-0" href="#">' + item + '</a>';
                            li.addEventListener('click', function (e) {
                                e.preventDefault();
                                currentPage = item;
                                renderGroups();
                            });
                        }
                        paginationEl.appendChild(li);
                    });

                    var nextLi = document.createElement('li');
                    nextLi.className = 'page-item' + (currentPage === totalPages ? ' disabled' : '');
                    nextLi.innerHTML = '<a class="page-link border-0" href="#"><i class="bi bi-chevron-right"></i></a>';
                    nextLi.addEventListener('click', function (e) {
                        e.preventDefault();
                        if (currentPage < totalPages) { currentPage++; renderGroups(); }
                    });
                    paginationEl.appendChild(nextLi);
                }
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                currentPage = 1;
                renderGroups();
            });
        }

        renderGroups();
    })();
</script>
@endif
@endpush
