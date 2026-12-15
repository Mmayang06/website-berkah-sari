<div class="katalog-header">
    <div>
        <h4 class="katalog-title">Katalog Harga - {{ $pengepul->nama_pengepul ?? '-' }}</h4>
        <p class="katalog-sub">Daftar harga jual sampah untuk mitra ini</p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <select class="form-select form-select-sm" style="width: auto; border-radius: 8px; font-size: .85rem;" onchange="location = this.value;">
            @foreach($daftar_pengepul as $dp)
                <option value="{{ route($rolePrefix . '.katalog', $dp->id_pengepul) }}" {{ $pengepul && $dp->id_pengepul == $pengepul->id_pengepul ? 'selected' : '' }}>
                    {{ $dp->nama_pengepul }}
                </option>
            @endforeach
        </select>
        @if($pengepul && $kategori_tersedia->isNotEmpty())
            <button type="button" class="btn-add-primary" id="btnTambahHarga" data-bs-toggle="modal" data-bs-target="#modalTambahHarga">
                <i class="fas fa-plus"></i> Tambah Harga
            </button>
        @endif
    </div>
</div>

<div class="table-card-custom">
    <div class="table-header-control">
        <div class="table-search-box">
            <i class="bi bi-search table-search-icon"></i>
            <input type="text" class="table-search-input" id="searchKatalog" placeholder="Cari jenis sampah...">
        </div>
        <div class="text-muted small">
            <i class="fas fa-calendar-alt me-1 text-primary"></i> Periode: <strong>{{ $defaultPeriode }}</strong>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-custom" id="tblKatalog">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Jenis Sampah</th>
                    <th>Satuan</th>
                    <th>Harga Jual</th>
                    <th>Periode</th>
                    <th class="text-center" style="width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($katalog as $index => $item)
                    <tr data-item-id="{{ $item->id_kategori }}">
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-bold text-dark">{{ $item->jenis }}</td>
                        <td>{{ $item->satuan }}</td>
                        <td class="{{ $item->id_harga ? 'table-amount' : '' }}">
                            @if($item->id_harga)
                                Rp {{ number_format($item->harga_jual, 0, ',', '.') }}
                            @else
                                <span class="badge-table neutral">Belum diatur</span>
                            @endif
                        </td>
                        <td>{{ $item->periode ?: '-' }}</td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1">
                                <button type="button"
                                    class="table-btn-action btn-edit-harga"
                                    title="{{ $item->id_harga ? 'Edit Harga' : 'Tambah Harga' }}"
                                    data-id="{{ $item->id_harga ?? '' }}"
                                    data-kategori="{{ $item->id_kategori }}"
                                    data-jenis="{{ $item->jenis }}"
                                    data-satuan="{{ $item->satuan }}"
                                    data-harga="{{ $item->id_harga ? (int)$item->harga_jual : '' }}"
                                    data-periode="{{ $item->periode ?? $defaultPeriode }}">
                                    <i class="{{ $item->id_harga ? 'bi bi-pencil' : 'fas fa-plus' }}"></i>
                                </button>
                                @if($item->id_harga)
                                    <button type="button"
                                        class="table-btn-action text-danger btn-hapus-harga"
                                        title="Hapus Harga"
                                        data-id="{{ $item->id_harga }}"
                                        data-jenis="{{ $item->jenis }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Belum ada data kategori sampah.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-footer-control">
        <span class="table-pagination-info" id="infoTotal">Menampilkan {{ count($katalog) }} data harga</span>
        <nav aria-label="Page navigation">
            <ul class="pagination mb-0 gap-1" id="katalogPagination"></ul>
        </nav>
    </div>
</div>

@if($pengepul)
<div class="modal fade" id="modalTambahHarga" tabindex="-1" aria-labelledby="modalTambahHargaLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 580px;">
        <div class="modal-content modal-card-custom">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <h5 class="card-title mb-0" id="modalTambahHargaLabel" style="font-family: 'Jost', sans-serif; font-size: 1.15rem; color: var(--dark); font-weight: 700;">
                    Tambah Harga Sampah
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route($rolePrefix . '.katalog.store-harga') }}" method="POST">
                @csrf
                <input type="hidden" name="id_pengepul" value="{{ $pengepul->id_pengepul }}">

                <div class="mb-3">
                    <label class="form-label-custom">Mitra Bank Sampah / Pengepul</label>
                    <input type="text" class="form-control-custom" value="{{ $pengepul->nama_pengepul }}" readonly disabled>
                </div>

                @if($kategori_tersedia->isEmpty())
                    <div class="alert alert-info mb-4 small">
                        Semua jenis sampah sudah memiliki harga di katalog mitra ini. Gunakan tombol edit pada tabel untuk memperbarui harga.
                    </div>
                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Tutup</button>
                    </div>
                @else
                    <div class="mb-3">
                        <label for="tambah_id_kategori" class="form-label-custom">Jenis Sampah <span class="text-danger">*</span></label>
                        <select name="id_kategori" id="tambah_id_kategori" class="form-select-custom" required>
                            <option value="">-- Pilih Jenis Sampah --</option>
                            @foreach($kategori_tersedia as $kat)
                                <option value="{{ $kat->id_kategori }}" {{ old('id_kategori') == $kat->id_kategori ? 'selected' : '' }}>
                                    {{ $kat->jenis }} ({{ $kat->kelompok }} - {{ $kat->satuan }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tambah_periode" class="form-label-custom">Periode <span class="text-danger">*</span></label>
                        <input type="text" class="form-control-custom" id="tambah_periode" name="periode" value="{{ old('periode', $defaultPeriode) }}" placeholder="Contoh: Desember 2026" required>
                    </div>

                    <div class="mb-4">
                        <label for="tambah_harga_jual" class="form-label-custom">Harga Jual (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text" style="border-radius: 8px 0 0 8px; border-color: rgba(15, 66, 41, 0.15); background-color: #f8faf9; font-weight: 600; color: var(--dark);">Rp</span>
                            <input type="number" class="form-control-custom" id="tambah_harga_jual" name="harga_jual" value="{{ old('harga_jual') }}" placeholder="Masukkan harga per satuan..." required min="0" step="1" style="border-radius: 0 8px 8px 0;">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-custom btn-custom-primary">Simpan Harga</button>
                    </div>
                @endif
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditHarga" tabindex="-1" aria-labelledby="modalEditHargaLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 580px;">
        <div class="modal-content modal-card-custom">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <h5 class="card-title mb-0" id="modalEditHargaLabel" style="font-family: 'Jost', sans-serif; font-size: 1.15rem; color: var(--dark); font-weight: 700;">
                    Edit Harga Sampah
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formEditHarga" action="{{ route($rolePrefix . '.katalog.update-harga') }}" method="POST">
                @csrf
                <input type="hidden" name="id_harga" id="edit_id_harga">
                <input type="hidden" name="id_pengepul" value="{{ $pengepul->id_pengepul }}">
                <input type="hidden" name="id_kategori" id="edit_id_kategori">

                <div class="mb-3">
                    <label class="form-label-custom">Mitra Bank Sampah / Pengepul</label>
                    <input type="text" class="form-control-custom" value="{{ $pengepul->nama_pengepul }}" readonly disabled>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-7">
                        <label class="form-label-custom">Jenis Sampah</label>
                        <input type="text" class="form-control-custom" id="edit_jenis" readonly disabled>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label-custom">Satuan</label>
                        <input type="text" class="form-control-custom" id="edit_satuan" readonly disabled>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="edit_periode" class="form-label-custom">Periode <span class="text-danger">*</span></label>
                    <input type="text" class="form-control-custom" id="edit_periode" name="periode" placeholder="Contoh: Oktober 2026" required>
                </div>

                <div class="mb-4">
                    <label for="edit_harga_jual" class="form-label-custom">Harga Jual (Rp) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text" style="border-radius: 8px 0 0 8px; border-color: rgba(15, 66, 41, 0.15); background-color: #f8faf9; font-weight: 600; color: var(--dark);">Rp</span>
                        <input type="number" class="form-control-custom" id="edit_harga_jual" name="harga_jual" placeholder="Masukkan harga..." required min="0" step="1" style="border-radius: 0 8px 8px 0;">
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-custom btn-custom-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<div class="modal fade" id="modalHapusHarga" tabindex="-1" aria-labelledby="modalHapusHargaLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <div class="modal-content modal-card-custom">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                <h5 class="card-title mb-0" id="modalHapusHargaLabel" style="font-family: 'Jost', sans-serif; font-size: 1.15rem; color: var(--dark); font-weight: 700;">
                    Hapus Harga Sampah
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" id="formHapusHarga">
                @csrf
                @method('DELETE')

                <div class="mb-4">
                    <p class="mb-2" style="color: var(--dark); font-size: 0.92rem;">
                        Apakah Anda yakin ingin menghapus harga jenis sampah <strong id="hapusNamaJenisHarga"></strong> dari katalog mitra ini?
                    </p>
                    <div class="p-3 rounded" style="background-color: #fff5f5; border: 1px solid #fecaca; color: #991b1b; font-size: 0.82rem;">
                        Data harga yang sudah dihapus harus diatur ulang jika ingin dipakai pada penyetoran ke mitra ini.
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-custom text-white" style="background-color: #dc2626; border-color: #dc2626;">Hapus Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
@include('partials.searchable-select')
<script>
    var deleteHargaTemplate = @json(route($rolePrefix . '.katalog.destroy-harga', '__ID__'));
    var tambahKatSelect = document.getElementById('tambah_id_kategori');
    if (tambahKatSelect) {
        initSearchableSelect(tambahKatSelect, 'Cari jenis sampah...');
    }

    function showModalById(id) {
        var modalEl = document.getElementById(id);
        if (!modalEl) return;
        var modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        modal.show();
    }

    initSparkPagination({
        tableId: 'tblKatalog',
        paginationId: 'katalogPagination',
        infoId: 'infoTotal',
        searchInputId: 'searchKatalog',
        itemLabel: 'data harga',
        noMatchText: 'Data harga tidak ditemukan.',
        focusId: @json(session('focus_id'))
    });

    var btnTambahHarga = document.getElementById('btnTambahHarga');
    if (btnTambahHarga) {
        btnTambahHarga.addEventListener('click', function(e) {
            e.preventDefault();
            showModalById('modalTambahHarga');
        });
    }

    document.addEventListener('click', function(e) {
        var editBtn = e.target.closest('.btn-edit-harga');
        if (editBtn) {
            e.preventDefault();
            var hasHarga = editBtn.dataset.id !== '';
            document.getElementById('modalEditHargaLabel').textContent = hasHarga ? 'Edit Harga Sampah' : 'Tambah Harga Sampah';
            document.getElementById('edit_id_harga').value = editBtn.dataset.id;
            document.getElementById('edit_id_kategori').value = editBtn.dataset.kategori;
            document.getElementById('edit_jenis').value = editBtn.dataset.jenis;
            document.getElementById('edit_satuan').value = editBtn.dataset.satuan;
            document.getElementById('edit_harga_jual').value = editBtn.dataset.harga;
            document.getElementById('edit_periode').value = editBtn.dataset.periode;
            showModalById('modalEditHarga');
            return;
        }

        var hapusBtn = e.target.closest('.btn-hapus-harga');
        if (hapusBtn) {
            e.preventDefault();
            document.getElementById('hapusNamaJenisHarga').textContent = hapusBtn.dataset.jenis;
            document.getElementById('formHapusHarga').action = deleteHargaTemplate.replace('__ID__', hapusBtn.dataset.id);
            showModalById('modalHapusHarga');
        }
    });

    @if($errors->any() && old('id_kategori'))
    window.addEventListener('DOMContentLoaded', function() {
        showModalById('modalTambahHarga');
    });
    @endif
</script>
@endpush
