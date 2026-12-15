<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h4 class="mb-1 fw-bold" style="color: var(--dark); font-family: 'Jost', sans-serif;">Penyetoran ke Bank Sampah Induk</h4>
        <p class="text-muted mb-0 small">Rekap per jenis sampah yang siap disalurkan dan dicocokkan ke mitra bank sampah induk</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="summary-card">
            <div class="summary-label">Belum Disetor</div>
            <div class="summary-value text-warning">{{ number_format($totalBelumSetorKg, 2, ',', '.') }}</div>
            <div class="summary-unit">{{ $jumlahBelumSetor }} jenis ({{ $totalItemBelumSetor ?? $jumlahBelumSetor }} timbangan)</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="summary-card">
            <div class="summary-label">Total Penyetoran</div>
            <div class="summary-value">{{ $totalPenyetoran }}</div>
            <div class="summary-unit">Transaksi penyaluran</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="summary-card">
            <div class="summary-label">Sampah Disalurkan</div>
            <div class="summary-value text-primary">{{ number_format($totalSampahKg, 2, ',', '.') }}</div>
            <div class="summary-unit">Kilogram (kg)</div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="summary-card">
            <div class="summary-label">Total Nilai Penjualan</div>
            <div class="summary-value text-success" style="font-size: 1.35rem;">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
            <div class="summary-unit">Total pendapatan dari mitra</div>
        </div>
    </div>
</div>

<div class="table-card-custom mb-4">
    <div class="table-header-control">
        <h6 class="tbl-title"><i class="fas fa-hourglass-half"></i> Rekap Siap Disetor ke Bank Sampah Induk</h6>
        <div class="d-flex gap-2 flex-wrap align-items-center">
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon"></i>
                <input type="text" class="table-search-input" placeholder="Cari jenis sampah..." id="searchBelumSetor">
            </div>
            <a href="{{ route($rolePrefix . '.penyetoran.export-bsi') }}" class="btn-table-action" title="Unduh daftar untuk pencocokan dengan BSI">
                <i class="fas fa-file-excel text-success"></i> Unduh Daftar BSI
            </a>
            <button type="button" class="btn-add-primary" id="btnOpenModalPenyetoran" {{ count($setoranBelumSetor) === 0 ? 'disabled' : '' }}>
                Catat Penyetoran
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-custom" id="tblBelumSetor">
            <thead>
                <tr>
                    <th style="width: 40px;">No</th>
                    <th>Jenis Sampah</th>
                    <th>Jumlah Timbangan</th>
                    <th>Total Berat / Volume</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($setoranBelumSetor as $idx => $item)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td class="fw-bold text-dark">{{ $item->jenis_sampah }}</td>
                        <td>{{ $item->jumlah_item ?? 1 }} timbangan</td>
                        <td class="fw-bold">{{ number_format($item->berat, 2, ',', '.') }} <small class="text-muted">{{ $item->satuan }}</small></td>
                        <td class="text-center">
                            <span class="badge-table neutral">Belum disetor</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-ph">
                            Semua setoran sudah disetor ke Bank Sampah Induk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if(count($setoranBelumSetor) > 0)
            <tfoot style="background: #F8FAF9; font-weight: 700; border-top: 2px solid rgba(15,66,41,0.1);">
                <tr>
                    <td colspan="2" class="text-center">TOTAL KESELURUHAN</td>
                    <td>{{ $totalItemBelumSetor ?? collect($setoranBelumSetor)->sum('jumlah_item') }} timbangan</td>
                    <td>{{ number_format($totalBelumSetorKg, 2, ',', '.') }} kg</td>
                    <td></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>

    <div class="table-footer-control">
        <span class="table-pagination-info" id="belumSetorPageInfo">Menampilkan {{ count($setoranBelumSetor) }} jenis sampah</span>
        <nav aria-label="Page navigation">
            <ul class="pagination mb-0 gap-1" id="belumSetorPagination"></ul>
        </nav>
    </div>
</div>

<div class="table-card-custom">
    <div class="table-header-control">
        <h6 class="tbl-title"><i class="fas fa-truck"></i> Riwayat Penyetoran ke Bank Sampah Induk</h6>
        <div class="table-search-box">
            <i class="bi bi-search table-search-icon"></i>
            <input type="text" class="table-search-input" placeholder="Cari penyetoran..." id="searchRiwayat">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-custom" id="tblRiwayatPenyetoran">
            <thead>
                <tr>
                    <th style="width: 40px;">No</th>
                    <th>Tanggal Setor</th>
                    <th>Bank Sampah Induk</th>
                    <th>Total Volume</th>
                    <th>Total Nilai</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarPenyetoran as $idx => $row)
                    <tr class="row-riwayat-penyetoran" data-item-id="{{ $row->id_penyetoran }}" style="cursor: pointer;" title="Klik untuk melihat detail penyetoran" data-detail="{{ json_encode($row->detail_payload) }}">
                        <td>{{ $idx + 1 }}</td>
                        <td>{{ \Carbon\Carbon::parse($row->tanggal_setor)->format('d/m/Y') }}</td>
                        <td class="fw-bold text-dark">{{ $row->nama_pengepul }}</td>
                        <td>
                            {{ number_format($row->total_berat, 2, ',', '.') }}
                            <small class="text-muted">kg</small>
                        </td>
                        <td class="fw-bold text-success">Rp {{ number_format($row->total_pendapatan, 0, ',', '.') }}</td>
                        <td>{{ $row->catatan ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fas fa-truck d-block mb-2" style="font-size:2rem; opacity:0.3; color:var(--primary);"></i>
                            Belum ada riwayat penyetoran ke Bank Sampah Induk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-footer-control">
        <span class="table-pagination-info" id="riwayatPageInfo">Menampilkan {{ count($daftarPenyetoran) }} riwayat</span>
        <nav aria-label="Page navigation">
            <ul class="pagination mb-0 gap-1" id="riwayatPagination"></ul>
        </nav>
    </div>
</div>

<div class="modal fade" id="modalDetailPenyetoran" tabindex="-1" aria-labelledby="modalDetailPenyetoranLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-card-custom">
            <div class="d-flex justify-content-between align-items-start mb-4 pb-3 border-bottom">
                <div>
                    <h5 class="card-title mb-1" id="modalDetailPenyetoranLabel" style="font-family: 'Jost', sans-serif; font-size: 1.15rem; color: var(--dark); font-weight: 700;">
                        Detail Penyetoran ke Bank Sampah Induk
                    </h5>
                    <div class="text-muted small" id="detailSubtitle"></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="summary-card">
                        <div class="summary-label">Bank Sampah Induk</div>
                        <div class="summary-value" id="detailPengepul" style="font-size: 1.05rem;">-</div>
                        <div class="summary-unit" id="detailTanggalSetor">-</div>
                    </div>
                </div>
                <div class="col-md-4">
                <div class="summary-card">
                    <div class="summary-label">Total Volume</div>
                    <div class="summary-value text-primary" id="detailTotalBerat" style="font-size: 1.25rem;">0 kg</div>
                    <div class="summary-unit" id="detailJumlahItem">0 jenis sampah</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="summary-card">
                    <div class="summary-label">Total Nilai</div>
                    <div class="summary-value text-success" id="detailTotalNilai" style="font-size: 1.25rem;">Rp 0</div>
                    <div class="summary-unit" id="detailCatatan">-</div>
                </div>
            </div>
        </div>

        <div class="table-card-custom mb-4">
            <div class="table-header-control">
                <h6 class="tbl-title">Rincian per Jenis Sampah</h6>
            </div>
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th style="width: 45px;">No</th>
                            <th>Jenis Sampah</th>
                            <th>Volume / Berat</th>
                            <th>Nilai</th>
                        </tr>
                    </thead>
                    <tbody id="detailItemsBody"></tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
            <a href="#" id="btnExportDetailBsi" class="btn-custom btn-custom-light">
                <i class="fas fa-file-excel text-success me-1"></i> Unduh Excel BSI
            </a>
            <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Tutup</button>
        </div>
    </div>
</div>
</div>

<div class="modal fade" id="modalPenyetoran" tabindex="-1" aria-labelledby="modalPenyetoranLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-card-custom">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <h5 class="card-title mb-0" id="modalPenyetoranLabel" style="font-family: 'Jost', sans-serif; font-size: 1.15rem; color: var(--dark); font-weight: 700;">
                    Catat Penyetoran ke Bank Sampah Induk
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" action="{{ route($rolePrefix . '.penyetoran.store') }}" id="formPenyetoran">
                @csrf
                <input type="hidden" name="kelompok" value="Sampah">

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label-custom" for="tanggal_setor">Tanggal Penyetoran <span class="text-danger">*</span></label>
                        <input type="date" class="form-control-custom" id="tanggal_setor" name="tanggal_setor" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-custom" for="id_pengepul">Bank Sampah Induk / Pembeli <span class="text-danger">*</span></label>
                        <select class="form-select-custom" id="id_pengepul" name="id_pengepul" required>
                            <option value="">Pilih Bank Sampah Induk</option>
                            @foreach($daftarPengepul as $p)
                                <option value="{{ $p->id_pengepul }}">{{ $p->nama_pengepul }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label-custom" for="catatan">Catatan (Opsional)</label>
                    <input type="text" class="form-control-custom" id="catatan" name="catatan" placeholder="Contoh: Pengangkutan rit 1 oleh truk BSB">
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4 mb-2">
                    <span class="form-label-custom mb-0">Pilih Jenis Sampah yang Disalurkan:</span>
                    <div class="d-flex align-items-center gap-2">
                        <div class="form-check m-0">
                            <input class="form-check-input" type="checkbox" id="checkAllSetoran">
                            <label class="form-check-label small" for="checkAllSetoran">Pilih Semua</label>
                        </div>
                        <span class="badge bg-light text-dark border small" id="counterTerpilih">0 jenis dipilih</span>
                    </div>
                </div>

                <div class="border rounded p-2 mb-4" style="max-height: 260px; overflow-y: auto; background: #fafdfa;">
                    <table class="table table-sm align-middle mb-0" id="tblPilihSetoran" style="font-size: 0.85rem;">
                        <thead class="text-muted" style="border-bottom: 2px solid #e2ece2;">
                            <tr>
                                <th style="width: 35px;"></th>
                                <th>Jenis Sampah</th>
                                <th>Jumlah Timbangan</th>
                                <th class="text-end">Total Berat / Volume</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($setoranBelumSetor as $item)
                                <tr class="row-setoran-item" data-kelompok="{{ $item->kelompok }}">
                                    <td>
                                        <input class="form-check-input check-item-setoran" type="checkbox" name="id_kategoris[]" value="{{ $item->id_kategori }}" data-berat="{{ $item->berat }}">
                                    </td>
                                    <td class="fw-bold">{{ $item->jenis_sampah }}</td>
                                    <td>{{ $item->jumlah_item ?? 1 }} timbangan</td>
                                    <td class="text-end fw-bold">{{ number_format($item->berat, 2, ',', '.') }} {{ $item->satuan }}</td>
                                </tr>
                            @empty
                                <tr id="emptySetoranRow">
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        Tidak ada data setoran yang belum disetor.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-custom btn-custom-primary" id="btnSubmitPenyetoran">Simpan Penyetoran</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var checkAll = document.getElementById('checkAllSetoran');
        var counter = document.getElementById('counterTerpilih');
        var rows = document.querySelectorAll('.row-setoran-item');
        var checkboxes = document.querySelectorAll('.check-item-setoran');
        var modalPenyetoranEl = document.getElementById('modalPenyetoran');
        var exportBaseUrl = @json(route($rolePrefix . '.penyetoran.export-bsi'));

        function updateCounter() {
            var checked = document.querySelectorAll('.check-item-setoran:checked');
            var totalBerat = 0;
            checked.forEach(function(cb) {
                totalBerat += parseFloat(cb.getAttribute('data-berat') || 0);
            });
            if (checkAll) {
                checkAll.checked = checkboxes.length > 0 && checked.length === checkboxes.length;
            }
            if (counter) {
                counter.textContent = checked.length + ' jenis dipilih (' + totalBerat.toFixed(2) + ' kg)';
            }
        }

        function openPenyetoranModal() {
            if (modalPenyetoranEl && typeof bootstrap !== 'undefined') {
                var modal = bootstrap.Modal.getInstance(modalPenyetoranEl) || new bootstrap.Modal(modalPenyetoranEl);
                modal.show();
            }
        }

        var btnOpen = document.getElementById('btnOpenModalPenyetoran');
        if (btnOpen) {
            btnOpen.addEventListener('click', function() {
                checkboxes.forEach(function(cb) { cb.checked = true; });
                updateCounter();
                openPenyetoranModal();
            });
        }

        if (checkAll) {
            checkAll.addEventListener('change', function() {
                var isChecked = this.checked;
                rows.forEach(function(row) {
                    var cb = row.querySelector('.check-item-setoran');
                    if (cb) cb.checked = isChecked;
                });
                updateCounter();
            });
        }

        checkboxes.forEach(function(cb) {
            cb.addEventListener('change', updateCounter);
        });

        rows.forEach(function(row) {
            row.style.cursor = 'pointer';
            row.addEventListener('click', function(e) {
                if (e.target && e.target.classList.contains('check-item-setoran')) return;
                var cb = this.querySelector('.check-item-setoran');
                if (cb) {
                    cb.checked = !cb.checked;
                    updateCounter();
                }
            });
        });

        function buildCell(text, className) {
            var td = document.createElement('td');
            td.textContent = text;
            if (className) td.className = className;
            return td;
        }

        var tbodyRiwayat = document.querySelector('#tblRiwayatPenyetoran tbody');
        if (tbodyRiwayat) {
            tbodyRiwayat.addEventListener('click', function(e) {
                if (e.target.closest('form, button, a')) return;
                var tr = e.target.closest('tr.row-riwayat-penyetoran');
                if (!tr) return;

                var detail = JSON.parse(tr.getAttribute('data-detail') || '{}');
                var items = Array.isArray(detail.items) ? detail.items : [];

                document.getElementById('detailSubtitle').textContent = (detail.pengepul || '-') + ' - ' + (detail.tanggal_setor || '-');
                document.getElementById('detailPengepul').textContent = detail.pengepul || '-';
                document.getElementById('detailTanggalSetor').textContent = 'Tanggal setor: ' + (detail.tanggal_setor || '-');
                document.getElementById('detailTotalBerat').textContent = detail.total_berat || '0 kg';
                document.getElementById('detailJumlahItem').textContent = items.length + ' jenis sampah';
                document.getElementById('detailTotalNilai').textContent = detail.total_nilai || 'Rp 0';
                document.getElementById('detailCatatan').textContent = 'Catatan: ' + (detail.catatan || '-');

                var btnExportDetail = document.getElementById('btnExportDetailBsi');
                if (btnExportDetail && detail.id_penyetoran) {
                    btnExportDetail.href = exportBaseUrl + '?id_penyetoran=' + encodeURIComponent(detail.id_penyetoran);
                }

                var bodyEl = document.getElementById('detailItemsBody');
                bodyEl.textContent = '';

                if (items.length === 0) {
                    var emptyRow = document.createElement('tr');
                    var emptyTd = document.createElement('td');
                    emptyTd.colSpan = 4;
                    emptyTd.className = 'text-center py-4 text-muted';
                    emptyTd.textContent = 'Tidak ada rincian jenis sampah untuk penyetoran ini.';
                    emptyRow.appendChild(emptyTd);
                    bodyEl.appendChild(emptyRow);
                } else {
                    items.forEach(function(item, i) {
                        var r = document.createElement('tr');
                        r.appendChild(buildCell(String(i + 1)));
                        r.appendChild(buildCell(item.jenis || '-', 'fw-bold text-dark'));
                        r.appendChild(buildCell(item.berat || '-', 'fw-bold'));
                        r.appendChild(buildCell(item.nilai || '-', 'fw-bold text-success'));
                        bodyEl.appendChild(r);
                    });
                }

                var modalEl = document.getElementById('modalDetailPenyetoran');
                if (modalEl && typeof bootstrap !== 'undefined') {
                    var modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                    modal.show();
                }
            });
        }

        initSparkPagination({
            tableId: 'tblBelumSetor',
            paginationId: 'belumSetorPagination',
            infoId: 'belumSetorPageInfo',
            searchInputId: 'searchBelumSetor',
            itemLabel: 'jenis sampah',
            noMatchText: 'Jenis sampah tidak ditemukan.'
        });

        initSparkPagination({
            tableId: 'tblRiwayatPenyetoran',
            paginationId: 'riwayatPagination',
            infoId: 'riwayatPageInfo',
            searchInputId: 'searchRiwayat',
            itemLabel: 'riwayat',
            noMatchText: 'Riwayat penyetoran tidak ditemukan.',
            focusId: @json(session('focus_id'))
        });
    });
</script>
@endpush
