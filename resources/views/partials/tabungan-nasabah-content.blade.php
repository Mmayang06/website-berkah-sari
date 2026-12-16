<div class="filter-card">
    <p class="filter-card-title"><i class="fas fa-filter"></i> Filter Penyaluran &amp; Tabungan</p>
    <form method="GET" action="{{ route('ketua.laporan-bank-sampah') }}" id="filterFormPenyaluran">
        <input type="hidden" name="tab" value="penyaluran">
        <div class="row g-3">
            <div class="col-sm-4">
                <label class="form-label-custom" for="p_bulan">Bulan</label>
                <select class="form-select-custom" name="p_bulan" id="p_bulan" onchange="this.form.submit()">
                    @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->locale('id')->isoFormat('MMMM') }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-4">
                <label class="form-label-custom" for="p_tahun">Tahun</label>
                <select class="form-select-custom" name="p_tahun" id="p_tahun" onchange="this.form.submit()">
                    @foreach(range(now()->year, now()->year - 3) as $y)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-4">
                <label class="form-label-custom" for="p_tipe">Tipe Nasabah</label>
                <select class="form-select-custom" name="p_tipe" id="p_tipe" onchange="this.form.submit()">
                    <option value="" {{ ($tipeFilter ?? '') === '' ? 'selected' : '' }}>Semua Tipe</option>
                    <option value="lingkungan" {{ ($tipeFilter ?? '') === 'lingkungan' ? 'selected' : '' }}>Lingkungan</option>
                    <option value="individu" {{ ($tipeFilter ?? '') === 'individu' ? 'selected' : '' }}>Individual</option>
                </select>
            </div>
        </div>
    </form>
</div>

<div class="table-card-custom">
    <div class="table-header-control">
        <h6 class="tbl-title"><i class="fas fa-wallet"></i> Penyaluran &amp; Tabungan ({{ $namaBulan }} {{ $tahun }})</h6>
        <div class="d-flex gap-2 flex-wrap">
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon"></i>
                <input type="text" class="table-search-input" placeholder="Cari nama nasabah..." id="searchTabungan">
            </div>
            <a href="{{ route('ketua.tabungan-lingkungan.export', ['p_bulan' => $bulan, 'p_tahun' => $tahun, 'p_tipe' => $tipeFilter ?? '']) }}"
               class="btn-table-action"
               title="Unduh Excel format matrix per jenis sampah">
                <i class="fas fa-file-excel text-success"></i> Unduh Excel
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-custom" id="tblTabungan">
            <thead>
                <tr>
                    <th style="width: 40px;">No</th>
                    <th>Nama Nasabah</th>
                    <th>Tipe</th>
                    <th class="text-end">Berat (kg)</th>
                    <th class="text-end">Jelantah (L)</th>
                    <th class="text-end">Hasil Bulan Ini</th>
                    <th class="text-end">Sudah Ditransfer</th>
                    <th style="min-width: 155px;">Status Penyaluran</th>
                    <th class="text-end">Total Tabungan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $i => $row)
                    @php
                        $isContributor = $row->berat > 0 || ($row->liter ?? 0) > 0 || $row->nominal > 0 || $row->saldo_tabungan > 0;
                        $rekTooltip = !empty($row->rekening_transfer_lines) ? 'Rek: ' . implode(' - ', $row->rekening_transfer_lines) : 'Seluruh hasil periode ini sudah ditransfer';
                    @endphp
                    <tr style="{{ $isContributor ? 'background-color: #eef8ef;' : 'color: #8f9e96;' }}">
                        <td style="{{ $isContributor ? 'box-shadow: inset 4px 0 0 #348E38; font-weight: 700; color: var(--dark);' : '' }}">{{ $i + 1 }}</td>
                        <td style="{{ $isContributor ? 'font-weight: 700; color: var(--dark);' : '' }}">{{ $row->nama_lingkungan }}</td>
                        <td>
                            @if(($row->tipe ?? 'lingkungan') === 'individu')
                                <span class="badge-table info">Individual</span>
                            @else
                                <span class="badge-table success">Lingkungan</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap" style="{{ $isContributor ? 'font-weight: 600; color: var(--dark);' : '' }}">
                            {{ $row->berat > 0 ? number_format($row->berat, 2, ',', '.') . ' kg' : '-' }}
                        </td>
                        <td class="text-end text-nowrap" style="{{ $isContributor ? 'font-weight: 600; color: var(--dark);' : '' }}">
                            {{ ($row->liter ?? 0) > 0 ? number_format($row->liter, 2, ',', '.') . ' L' : '-' }}
                        </td>
                        <td class="text-end text-nowrap" style="{{ $isContributor ? 'font-weight: 700; color: var(--dark);' : '' }}">
                            {{ $row->nominal > 0 ? 'Rp ' . number_format($row->nominal, 0, ',', '.') : 'Rp 0' }}
                        </td>
                        <td class="text-end text-nowrap" style="{{ $row->sudah_ditransfer > 0 ? 'font-weight: 600; color: #1d4ed8;' : '' }}">
                            {{ $row->sudah_ditransfer > 0 ? 'Rp ' . number_format($row->sudah_ditransfer, 0, ',', '.') : '-' }}
                        </td>
                        <td>
                            @if($row->nominal > 0)
                                @if($row->is_locked)
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="background-color: #e8f1ff; color: #1d4ed8; border-color: #bfdbfe !important; font-size: 0.78rem; font-weight: 600; padding: 5px 10px;" title="{{ $rekTooltip }}">
                                        <i class="fas fa-lock me-1"></i>Sudah Ditransfer
                                    </span>
                                @else
                                    <form action="{{ route('ketua.tabungan-lingkungan.update-status') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="id_lingkungan" value="{{ $row->id_lingkungan }}">
                                        <input type="hidden" name="bulan" value="{{ $bulan }}">
                                        <input type="hidden" name="tahun" value="{{ $tahun }}">
                                        <input type="hidden" name="p_tipe" value="{{ $tipeFilter ?? '' }}">
                                        @php
                                            $selectClass = match($row->status) {
                                                'Ditabung' => 'text-success fw-bold border-success',
                                                'Didonasikan' => 'text-info fw-bold border-info',
                                                'Ditransfer' => 'text-primary fw-bold border-primary',
                                                default => 'text-secondary border-secondary',
                                            };
                                        @endphp
                                        <select name="status"
                                            data-prev="{{ $row->status }}"
                                            data-lingkungan="{{ $row->id_lingkungan }}"
                                            data-nama="{{ $row->nama_lingkungan }}"
                                            data-nominal="Rp {{ number_format($row->sisa_belum_transfer, 0, ',', '.') }}"
                                            data-norek="{{ $row->no_rekening ?? '' }}"
                                            data-bank="{{ $row->bank_rekening ?? '' }}"
                                            data-atasnama="{{ $row->atas_nama_rekening ?? '' }}"
                                            class="form-select form-select-sm {{ $selectClass }}"
                                            style="border-radius: 6px; font-size: .85rem; width: 150px; cursor: pointer; background-color: #fff;"
                                            onchange="handleStatusChange(this)"
                                            title="Pilih status penyaluran">
                                            <option value="" {{ $row->status === '' ? 'selected' : '' }} disabled>-- Pilih Status --</option>
                                            <option value="Ditabung" {{ $row->status === 'Ditabung' ? 'selected' : '' }}>Ditabung</option>
                                            <option value="Ditransfer" {{ $row->status === 'Ditransfer' ? 'selected' : '' }}>Ditransfer</option>
                                            <option value="Didonasikan" {{ $row->status === 'Didonasikan' ? 'selected' : '' }}>Didonasikan</option>
                                        </select>
                                    </form>
                                @endif
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap {{ $isContributor ? 'fw-bold text-success' : '' }}">Rp {{ number_format($row->saldo_tabungan, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="empty-ph">
                            Belum ada data nasabah.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if(count($items) > 0)
            <tfoot style="background: #F8FAF9; font-weight: 700; border-top: 2px solid rgba(15,66,41,0.1);">
                <tr>
                    <td colspan="3" class="text-center">TOTAL KESELURUHAN</td>
                    <td class="text-end text-nowrap">{{ number_format(collect($items)->sum('berat'), 2, ',', '.') }} kg</td>
                    <td class="text-end text-nowrap">{{ number_format(collect($items)->sum('liter'), 2, ',', '.') }} L</td>
                    <td class="text-end text-nowrap">Rp {{ number_format($totalHasilBulanIni, 0, ',', '.') }}</td>
                    <td class="text-end text-nowrap" style="color: #1d4ed8;">Rp {{ number_format($totalTransferBulanIni, 0, ',', '.') }}</td>
                    <td></td>
                    <td class="text-end text-success text-nowrap">Rp {{ number_format($totalTabunganSemua, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>

    <div class="table-footer-control">
        <span class="table-pagination-info" id="tabunganPageInfo">Menampilkan {{ count($items) }} nasabah</span>
        <nav aria-label="Page navigation">
            <ul class="pagination mb-0 gap-1" id="tabunganPagination"></ul>
        </nav>
    </div>
</div>

<div class="modal fade" id="modalTransferNasabah" tabindex="-1" aria-labelledby="modalTransferNasabahLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <div class="modal-content modal-card-custom">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <h5 class="card-title mb-0" id="modalTransferNasabahLabel" style="font-family: 'Jost', sans-serif; font-size: 1.15rem; color: var(--dark); font-weight: 700;">
                    Input Rekening Transfer Nasabah
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" action="{{ route('ketua.tabungan-lingkungan.update-status') }}" id="formTransferNasabah">
                @csrf
                <input type="hidden" name="id_lingkungan" id="transferIdLingkungan">
                <input type="hidden" name="bulan" value="{{ $bulan }}">
                <input type="hidden" name="tahun" value="{{ $tahun }}">
                <input type="hidden" name="p_tipe" value="{{ $tipeFilter ?? '' }}">
                <input type="hidden" name="status" value="Ditransfer">

                <div class="mb-3 p-3 rounded" style="background: #F8FAF9; border: 1px solid rgba(15, 66, 41, 0.1);">
                    <div class="small text-muted">Nasabah</div>
                    <div class="fw-bold" style="color: var(--dark);" id="transferNamaNasabah">-</div>
                    <div class="small text-muted mt-2">Nominal Transfer</div>
                    <div class="fw-bold text-success" style="font-size: 1.05rem;" id="transferNominal">-</div>
                </div>

                <div class="mb-3">
                    <label for="transferNoRekening" class="form-label-custom">Nomor Rekening <span class="text-danger">*</span></label>
                    <input type="text" class="form-control-custom" id="transferNoRekening" name="no_rekening" placeholder="Contoh: 280-0030-679" maxlength="100" required>
                </div>

                <div class="mb-3">
                    <label for="transferBankRekening" class="form-label-custom">Nama Bank <span class="text-danger">*</span></label>
                    <input type="text" class="form-control-custom" id="transferBankRekening" name="bank_rekening" placeholder="Contoh: BCA / Mandiri / BRI / OCBC" maxlength="60" required>
                </div>

                <div class="mb-4">
                    <label for="transferAtasNamaRekening" class="form-label-custom">Atas Nama <span class="text-danger">*</span></label>
                    <input type="text" class="form-control-custom" id="transferAtasNamaRekening" name="atas_nama_rekening" placeholder="Contoh: Maria Wattarman" maxlength="100" required>
                    <small class="text-muted d-block mt-1" style="font-size: .78rem;">
                        Setelah ditandai Ditransfer, status periode ini akan dikunci kecuali ada setoran baru.
                    </small>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-custom btn-custom-primary">Simpan &amp; Transfer</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    var activeTransferSelect = null;
    var transferModalEl = document.getElementById('modalTransferNasabah');

    function handleStatusChange(selectEl) {
        if (!selectEl.value) return;
        if (selectEl.value === 'Ditransfer') {
            activeTransferSelect = selectEl;
            document.getElementById('transferIdLingkungan').value = selectEl.dataset.lingkungan || '';
            document.getElementById('transferNamaNasabah').textContent = selectEl.dataset.nama || '-';
            document.getElementById('transferNominal').textContent = selectEl.dataset.nominal || 'Rp 0';
            document.getElementById('transferNoRekening').value = selectEl.dataset.norek || '';
            document.getElementById('transferBankRekening').value = selectEl.dataset.bank || '';
            document.getElementById('transferAtasNamaRekening').value = selectEl.dataset.atasnama || '';

            if (transferModalEl && typeof bootstrap !== 'undefined') {
                var modal = bootstrap.Modal.getInstance(transferModalEl) || new bootstrap.Modal(transferModalEl);
                modal.show();
            }
            return;
        }
        selectEl.form.submit();
    }

    if (transferModalEl) {
        transferModalEl.addEventListener('hidden.bs.modal', function () {
            if (activeTransferSelect) {
                activeTransferSelect.value = activeTransferSelect.dataset.prev || '';
                activeTransferSelect = null;
            }
        });
    }

    initSparkPagination({
        tableId: 'tblTabungan',
        paginationId: 'tabunganPagination',
        infoId: 'tabunganPageInfo',
        searchInputId: 'searchTabungan',
        itemLabel: 'nasabah',
        noMatchText: 'Nasabah tidak ditemukan.'
    });
</script>
@endpush
