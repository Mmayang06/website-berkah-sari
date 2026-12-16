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
            <div class="summary-unit">
                {{ $jumlahBelumSetor }} jenis ({{ $totalItemBelumSetor ?? $jumlahBelumSetor }} timbangan)@if(($totalBelumSetorLiter ?? 0) > 0) &bull; {{ number_format($totalBelumSetorLiter, 2, ',', '.') }} L @endif
            </div>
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

<div class="d-flex flex-wrap gap-2 mb-3">
    <button type="button" id="tabBtnSiapSetor" class="btn-custom btn-custom-primary js-penyetoran-tab" data-target="panelSiapSetor">
        Siap Disetor ({{ $jumlahBelumSetor }})
    </button>
    <button type="button" id="tabBtnRiwayat" class="btn-custom btn-custom-light js-penyetoran-tab" data-target="panelRiwayat">
        Riwayat Sudah Disetor ({{ $totalPenyetoran }})
    </button>
</div>

<div id="panelSiapSetor" class="table-card-custom mb-4">
    <div class="table-header-control">
        <h6 class="tbl-title"><i class="fas fa-hourglass-half"></i> Rekap Siap Disetor ke Bank Sampah Induk</h6>
        <div class="d-flex gap-2 flex-wrap align-items-center">
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon"></i>
                <input type="text" class="table-search-input" placeholder="Cari jenis sampah..." id="searchBelumSetor">
            </div>
            <button type="button" class="btn-table-action" data-bs-toggle="modal" data-bs-target="#modalPilihUnduhBsi" title="Unduh daftar Excel sesuai Bank Sampah Induk">
                <i class="fas fa-file-excel text-success"></i> Unduh Daftar BSI
            </button>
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
                    <th>Jenis</th>
                    <th class="text-end">Berat</th>
                    @foreach($daftarPengepul as $p)
                        <th class="text-end text-nowrap">{{ $p->nama_pengepul }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse($setoranBelumSetor as $idx => $item)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $item->jenis_sampah }}</div>
                            <div style="font-size: 0.72rem; color: #6C7E75;">{{ $item->jumlah_item ?? 1 }} timbangan &bull; Belum disetor</div>
                        </td>
                        <td class="text-end fw-bold text-nowrap">{{ number_format($item->berat, 2, ',', '.') }} <small class="text-muted">{{ $item->satuan }}</small></td>
                        @foreach($daftarPengepul as $p)
                            @php
                                $hargaMitra = (float) ($hargaSemuaPengepul[$p->id_pengepul][$item->id_kategori] ?? 0);
                                $jumlahMitra = round((float) $item->berat * $hargaMitra, 0);
                            @endphp
                            <td class="text-end text-nowrap">
                                @if($hargaMitra > 0)
                                    <div class="fw-bold text-success">Rp {{ number_format($jumlahMitra, 0, ',', '.') }}</div>
                                    <div style="font-size: 0.72rem; color: #6C7E75;">@ Rp {{ number_format($hargaMitra, 0, ',', '.') }}/{{ $item->satuan }}</div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ 3 + count($daftarPengepul) }}" class="empty-ph">
                            Semua setoran sudah disetor ke Bank Sampah Induk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if(count($setoranBelumSetor) > 0)
            <tfoot style="background: #F8FAF9; font-weight: 700; border-top: 2px solid rgba(15,66,41,0.1);">
                <tr>
                    <td colspan="2" class="text-center">TOTAL KESELURUHAN</td>
                    <td class="text-end text-nowrap">
                        <div>{{ number_format($totalBelumSetorKg, 2, ',', '.') }} kg</div>
                        @if(($totalBelumSetorLiter ?? 0) > 0)
                            <div style="font-size: 0.78rem; color: #6C7E75;">+ {{ number_format($totalBelumSetorLiter, 2, ',', '.') }} Liter</div>
                        @endif
                    </td>
                    @foreach($daftarPengepul as $p)
                        <td class="text-end text-success text-nowrap">
                            Rp {{ number_format($totalPerPengepul[$p->id_pengepul] ?? 0, 0, ',', '.') }}
                        </td>
                    @endforeach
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

<div id="panelRiwayat" class="table-card-custom" style="display: none;">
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
                    <th class="text-end">Total Berat</th>
                    <th class="text-end">Total Nilai</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarPenyetoran as $idx => $row)
                    <tr class="row-riwayat-penyetoran" data-item-id="{{ $row->id_penyetoran }}" style="cursor: pointer;" title="Klik untuk melihat rincian jenis, berat &amp; harga" data-detail="{{ json_encode($row->detail_payload) }}">
                        <td>{{ $idx + 1 }}</td>
                        <td class="text-nowrap">{{ \Carbon\Carbon::parse($row->tanggal_setor)->format('d/m/Y') }}</td>
                        <td class="fw-bold text-dark">{{ $row->nama_pengepul }}</td>
                        <td class="text-end text-nowrap">
                            {{ number_format($row->total_berat, 2, ',', '.') }}
                            <small class="text-muted">kg</small>
                        </td>
                        <td class="text-end fw-bold text-success text-nowrap">Rp {{ number_format($row->total_pendapatan, 0, ',', '.') }}</td>
                        <td>{{ $row->catatan ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-ph">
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

        <div class="d-flex flex-wrap gap-2 mb-3">
    <button type="button" id="tabBtnSiapSetor" class="btn-custom btn-custom-primary js-penyetoran-tab" data-target="panelSiapSetor">
        Siap Disetor ({{ $jumlahBelumSetor }})
    </button>
    <button type="button" id="tabBtnRiwayat" class="btn-custom btn-custom-light js-penyetoran-tab" data-target="panelRiwayat">
        Riwayat Sudah Disetor ({{ $totalPenyetoran }})
    </button>
</div>

<div id="panelSiapSetor" class="table-card-custom mb-4">
            <div class="table-header-control">
                <h6 class="tbl-title">Rincian per Jenis Sampah</h6>
            </div>
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th style="width: 45px;">No</th>
                            <th>Jenis</th>
                            <th class="text-end">Berat</th>
                            <th class="text-end">Harga (Rp)</th>
                            <th class="text-end">Jumlah (Rp)</th>
                        </tr>
                    </thead>
                    <tbody id="detailItemsBody"></tbody>
                    <tfoot style="background: #F8FAF9; font-weight: 700; border-top: 2px solid rgba(15,66,41,0.1);">
                        <tr>
                            <td colspan="2" class="text-center">TOTAL</td>
                            <td class="text-end" id="detailFooterBerat">0 kg</td>
                            <td></td>
                            <td class="text-end text-success" id="detailFooterNilai">Rp 0</td>
                        </tr>
                    </tfoot>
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

                <div class="border rounded p-2 mb-4" style="max-height: 280px; overflow-y: auto; background: #fafdfa;">
                    <table class="table table-sm align-middle mb-0" id="tblPilihSetoran" style="font-size: 0.85rem;">
                        <thead class="text-muted" style="border-bottom: 2px solid #e2ece2;">
                            <tr>
                                <th style="width: 35px;"></th>
                                <th>Jenis</th>
                                <th class="text-end">Berat</th>
                                <th class="text-end" style="width: 135px;">Harga (Rp)</th>
                                <th class="text-end">Jumlah (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($setoranBelumSetor as $item)
                                <tr class="row-setoran-item" data-kelompok="{{ $item->kelompok }}" data-kategori-id="{{ $item->id_kategori }}" data-berat="{{ (float) $item->berat }}">
                                    <td>
                                        <input class="form-check-input check-item-setoran" type="checkbox" name="id_kategoris[]" value="{{ $item->id_kategori }}" data-berat="{{ (float) $item->berat }}">
                                    </td>
                                    <td class="fw-bold">{{ $item->jenis_sampah }}</td>
                                    <td class="text-end text-nowrap">{{ number_format($item->berat, 2, ',', '.') }} {{ $item->satuan }}</td>
                                    <td>
                                        <input type="number" min="0" step="100" name="harga_satuan[{{ $item->id_kategori }}]" class="form-control form-control-sm text-end input-harga-satuan" placeholder="0" style="border-radius: 6px; font-size: .82rem;">
                                    </td>
                                    <td class="text-end fw-bold text-success text-nowrap row-estimasi-jumlah">Rp 0</td>
                                </tr>
                            @empty
                                <tr id="emptySetoranRow">
                                    <td colspan="5" class="text-center py-4 text-muted">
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

<div class="modal fade" id="modalPilihUnduhBsi" tabindex="-1" aria-labelledby="modalPilihUnduhBsiLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
        <div class="modal-content modal-card-custom">
            <div class="d-flex justify-content-between align-items-start mb-4 pb-3 border-bottom">
                <div>
                    <h5 class="card-title mb-1" id="modalPilihUnduhBsiLabel" style="font-family: 'Jost', sans-serif; font-size: 1.15rem; color: var(--dark); font-weight: 700;">
                        Unduh Daftar untuk Bank Sampah Induk
                    </h5>
                    <div class="text-muted small">Klik salah satu mitra untuk langsung mengunduh file Excel</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="d-grid gap-2 mb-4">
                @foreach($daftarPengepul as $p)
                    <a href="{{ route($rolePrefix . '.penyetoran.export-bsi', ['id_pengepul' => $p->id_pengepul]) }}"
                       class="card-spark card-spark-hover d-flex justify-content-between align-items-center text-decoration-none px-3 py-3 js-close-unduh-bsi"
                       style="border-radius: 12px;">
                        <div>
                            <div class="fw-bold" style="color: var(--dark); font-size: .92rem;">{{ $p->nama_pengepul }}</div>
                            <div style="font-size: .75rem; color: #6C7E75;">
                                Estimasi nilai: <strong class="text-success">Rp {{ number_format($totalPerPengepul[$p->id_pengepul] ?? 0, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                        <span class="btn-table-action" style="pointer-events: none;">
                            <i class="fas fa-file-excel text-success"></i> Unduh
                        </span>
                    </a>
                @endforeach

                <a href="{{ route($rolePrefix . '.penyetoran.export-bsi') }}"
                   class="card-spark card-spark-hover d-flex justify-content-between align-items-center text-decoration-none px-3 py-3 js-close-unduh-bsi"
                   style="border-radius: 12px; background: #F8FAF9;">
                    <div>
                        <div class="fw-bold" style="color: var(--dark); font-size: .9rem;">Daftar Jenis &amp; Berat Saja</div>
                        <div style="font-size: .75rem; color: #6C7E75;">Tanpa kolom harga jual (untuk pencatatan manual)</div>
                    </div>
                    <span class="btn-table-action" style="pointer-events: none;">
                        <i class="fas fa-file-excel text-success"></i> Unduh
                    </span>
                </a>
            </div>

            <div class="d-flex justify-content-end pt-3 border-top">
                <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Tutup</button>
            </div>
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
        var modalMitraSelect = document.getElementById('id_pengepul');
        var modalPilihUnduhEl = document.getElementById('modalPilihUnduhBsi');
        var exportBaseUrl = @json(route($rolePrefix . '.penyetoran.export-bsi'));
        var hargaKatalog = @json($hargaSemuaPengepul ?? []);
        var focusId = @json(session('focus_id'));

        function switchPenyetoranTab(targetId) {
            var panels = ['panelSiapSetor', 'panelRiwayat'];
            panels.forEach(function(id) {
                var el = document.getElementById(id);
                if (el) el.style.display = (id === targetId) ? '' : 'none';
            });
            document.querySelectorAll('.js-penyetoran-tab').forEach(function(btn) {
                var isActive = btn.getAttribute('data-target') === targetId;
                btn.classList.toggle('btn-custom-primary', isActive);
                btn.classList.toggle('btn-custom-light', !isActive);
            });
        }

        document.querySelectorAll('.js-penyetoran-tab').forEach(function(btn) {
            btn.addEventListener('click', function() {
                switchPenyetoranTab(this.getAttribute('data-target'));
            });
        });

        if (focusId) {
            switchPenyetoranTab('panelRiwayat');
        }

        function formatRupiah(num) {
            return 'Rp ' + Math.round(num || 0).toLocaleString('id-ID');
        }

        document.querySelectorAll('.js-close-unduh-bsi').forEach(function(link) {
            link.addEventListener('click', function() {
                if (modalPilihUnduhEl && typeof bootstrap !== 'undefined') {
                    var modal = bootstrap.Modal.getInstance(modalPilihUnduhEl);
                    if (modal) modal.hide();
                }
            });
        });

        function updateModalAmounts() {
            var checked = document.querySelectorAll('.check-item-setoran:checked');
            var totalBerat = 0;
            var totalEstimasi = 0;

            rows.forEach(function(row) {
                var cb = row.querySelector('.check-item-setoran');
                var hargaInput = row.querySelector('.input-harga-satuan');
                var jumlahCell = row.querySelector('.row-estimasi-jumlah');
                var berat = parseFloat(row.getAttribute('data-berat') || 0);
                var harga = parseFloat(hargaInput ? (hargaInput.value || 0) : 0);
                var sub = Math.round(berat * harga);

                if (jumlahCell) {
                    jumlahCell.textContent = formatRupiah(sub);
                }

                if (cb && cb.checked) {
                    totalBerat += berat;
                    totalEstimasi += sub;
                }
            });

            if (checkAll) {
                checkAll.checked = checkboxes.length > 0 && checked.length === checkboxes.length;
            }
            if (counter) {
                counter.textContent = checked.length + ' jenis (' + totalBerat.toFixed(2) + ' kg) • ' + formatRupiah(totalEstimasi);
            }
        }

        function fillModalPricesFromMitra(mitraId) {
            var catalog = mitraId ? (hargaKatalog[mitraId] || {}) : {};
            rows.forEach(function(row) {
                var katId = row.getAttribute('data-kategori-id');
                var hargaInput = row.querySelector('.input-harga-satuan');
                if (hargaInput) {
                    hargaInput.value = catalog[katId] !== undefined ? catalog[katId] : 0;
                }
            });
            updateModalAmounts();
        }

        if (modalMitraSelect) {
            modalMitraSelect.addEventListener('change', function() {
                fillModalPricesFromMitra(this.value);
            });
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
                if (modalMitraSelect && modalMitraSelect.value) {
                    fillModalPricesFromMitra(modalMitraSelect.value);
                } else {
                    updateModalAmounts();
                }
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
                updateModalAmounts();
            });
        }

        checkboxes.forEach(function(cb) {
            cb.addEventListener('change', updateModalAmounts);
        });

        document.querySelectorAll('.input-harga-satuan').forEach(function(inp) {
            inp.addEventListener('input', updateModalAmounts);
        });

        rows.forEach(function(row) {
            row.style.cursor = 'pointer';
            row.addEventListener('click', function(e) {
                if (e.target && e.target.closest('.check-item-setoran, .input-harga-satuan')) return;
                var cb = this.querySelector('.check-item-setoran');
                if (cb) {
                    cb.checked = !cb.checked;
                    updateModalAmounts();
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
                document.getElementById('detailFooterBerat').textContent = detail.total_berat || '0 kg';
                document.getElementById('detailFooterNilai').textContent = detail.total_nilai || 'Rp 0';

                var btnExportDetail = document.getElementById('btnExportDetailBsi');
                if (btnExportDetail && detail.id_penyetoran) {
                    btnExportDetail.href = exportBaseUrl + '?id_penyetoran=' + encodeURIComponent(detail.id_penyetoran);
                }

                var bodyEl = document.getElementById('detailItemsBody');
                bodyEl.textContent = '';

                if (items.length === 0) {
                    var emptyRow = document.createElement('tr');
                    var emptyTd = document.createElement('td');
                    emptyTd.colSpan = 5;
                    emptyTd.className = 'text-center py-4 text-muted';
                    emptyTd.textContent = 'Tidak ada rincian jenis sampah untuk penyetoran ini.';
                    emptyRow.appendChild(emptyTd);
                    bodyEl.appendChild(emptyRow);
                } else {
                    items.forEach(function(item, i) {
                        var r = document.createElement('tr');
                        r.appendChild(buildCell(String(i + 1)));
                        r.appendChild(buildCell(item.jenis || '-', 'fw-bold text-dark'));
                        r.appendChild(buildCell(item.berat || '-', 'text-end fw-bold'));
                        r.appendChild(buildCell(item.harga || 'Rp 0', 'text-end'));
                        r.appendChild(buildCell(item.nilai || '-', 'text-end fw-bold text-success'));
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
