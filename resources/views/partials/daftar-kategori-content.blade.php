<div class="katalog-header">
    <div>
        <h4 class="katalog-title">Daftar Kategori - {{ $title_kategori }}</h4>
        <p class="katalog-sub">Daftar jenis kategori sampah yang terdaftar di sistem</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <select class="form-select form-select-sm" style="width: auto; border-radius: 8px; font-size: .85rem;" onchange="location = this.value;">
            <option value="{{ route($rolePrefix . '.daftar-kategori', 'sampah') }}" {{ $jenis == 'sampah' ? 'selected' : '' }}>Bank Sampah</option>
            <option value="{{ route($rolePrefix . '.daftar-kategori', 'minyak-jelantah') }}" {{ $jenis == 'minyak-jelantah' ? 'selected' : '' }}>Minyak Jelantah</option>
        </select>
        @if($jenis !== 'minyak-jelantah')
            <button type="button" class="btn-action-custom" data-bs-toggle="modal" data-bs-target="#modalTambahJenis" id="btnTambahJenis">
                <i class="fas fa-plus"></i> Tambah Jenis Sampah
            </button>
        @endif
    </div>
</div>

<div class="table-card-custom">
    <div class="table-header-control">
        <div class="table-search-box">
            <i class="bi bi-search table-search-icon"></i>
            <input type="text" class="table-search-input" id="searchKategori" placeholder="Cari jenis sampah...">
        </div>
        <div class="text-muted small">
            Total: <strong>{{ count($kategori) }} Jenis</strong>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-custom" id="tblKategori">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th style="width: 170px;">Jenis Sampah</th>
                    <th>Keterangan</th>
                    <th style="width: 90px;">Satuan</th>
                    <th class="text-center" style="width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategori as $index => $item)
                    <tr data-item-id="{{ $item->id_kategori }}">
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-bold text-dark">{{ $item->jenis }}</td>
                        <td style="font-size: .85rem; color: #525368; line-height: 1.5;">{{ $item->keterangan ?? '-' }}</td>
                        <td>{{ $item->satuan }}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <button type="button"
                                    class="table-btn-action btn-edit-kategori"
                                    title="Edit jenis sampah"
                                    data-id="{{ $item->id_kategori }}"
                                    data-jenis="{{ $item->jenis }}"
                                    data-satuan="{{ $item->satuan }}"
                                    data-keterangan="{{ $item->keterangan }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                @if($jenis !== 'minyak-jelantah')
                                    <button type="button"
                                        class="table-btn-action delete btn-hapus-kategori"
                                        title="Hapus jenis sampah"
                                        data-id="{{ $item->id_kategori }}"
                                        data-jenis="{{ $item->jenis }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            Belum ada data kategori sampah.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-footer-control">
        <span class="table-pagination-info" id="infoTotal">Menampilkan {{ count($kategori) }} kategori</span>
        <nav aria-label="Page navigation">
            <ul class="pagination mb-0 gap-1" id="kategoriPagination"></ul>
        </nav>
    </div>
</div>

<div class="modal fade" id="modalTambahJenis" tabindex="-1" aria-labelledby="modalTambahJenisLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 580px;">
        <div class="modal-content modal-card-custom">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <h5 class="card-title mb-0" id="modalTambahJenisLabel" style="font-family: 'Jost', sans-serif; font-size: 1.15rem; color: var(--dark); font-weight: 700;">
                    Tambah Jenis Sampah
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route($rolePrefix . '.kategori-sampah.store') }}" method="POST">
                @csrf
                <input type="hidden" name="kelompok" value="{{ $kelompok }}">

                <div class="mb-3">
                    <label for="input_jenis" class="form-label-custom">Jenis Sampah <span class="text-danger">*</span></label>
                    <input type="text" class="form-control-custom" id="input_jenis" name="jenis" placeholder="Contoh: Plastik Bening, Kardus Box" value="{{ old('jenis') }}" required>
                </div>

                <div class="mb-3">
                    <label for="input_satuan" class="form-label-custom">Satuan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control-custom" id="input_satuan" name="satuan" placeholder="Contoh: kg, liter, pcs" value="{{ old('satuan') }}" required>
                </div>

                <div class="mb-4">
                    <label for="input_keterangan" class="form-label-custom">Keterangan</label>
                    <textarea class="form-control-custom" id="input_keterangan" name="keterangan" rows="3" placeholder="Contoh: Ketentuan, contoh sampah, atau catatan">{{ old('keterangan') }}</textarea>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-custom btn-custom-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditJenis" tabindex="-1" aria-labelledby="modalEditJenisLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 580px;">
        <div class="modal-content modal-card-custom">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <h5 class="card-title mb-0" id="modalEditJenisLabel" style="font-family: 'Jost', sans-serif; font-size: 1.15rem; color: var(--dark); font-weight: 700;">
                    Edit Jenis Sampah
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" id="formEditJenis">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="edit_jenis" class="form-label-custom">Jenis Sampah <span class="text-danger">*</span></label>
                    <input type="text" class="form-control-custom" id="edit_jenis" name="edit_jenis" maxlength="100" required>
                </div>

                <div class="mb-3">
                    <label for="edit_satuan" class="form-label-custom">Satuan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control-custom" id="edit_satuan" name="edit_satuan" maxlength="50" required>
                </div>

                <div class="mb-4">
                    <label for="edit_keterangan" class="form-label-custom">Keterangan</label>
                    <textarea class="form-control-custom" id="edit_keterangan" name="edit_keterangan" rows="3"></textarea>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-custom btn-custom-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalHapusJenis" tabindex="-1" aria-labelledby="modalHapusJenisLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <div class="modal-content modal-card-custom">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                <h5 class="card-title mb-0" id="modalHapusJenisLabel" style="font-family: 'Jost', sans-serif; font-size: 1.15rem; color: var(--dark); font-weight: 700;">
                    Hapus Jenis Sampah
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" id="formHapusJenis">
                @csrf
                @method('DELETE')

                <div class="mb-4">
                    <p class="mb-2" style="color: var(--dark); font-size: 0.92rem;">
                        Apakah Anda yakin ingin menghapus jenis sampah <strong id="hapusNamaJenis"></strong>?
                    </p>
                    <div class="p-3 rounded" style="background-color: #fff5f5; border: 1px solid #fecaca; color: #991b1b; font-size: 0.82rem;">
                        Jenis sampah yang sudah dipakai pada riwayat setoran atau katalog harga pengepul tidak dapat dihapus.
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-custom text-white" style="background-color: #dc2626; border-color: #dc2626;">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    initSparkPagination({
        tableId: 'tblKategori',
        paginationId: 'kategoriPagination',
        infoId: 'infoTotal',
        searchInputId: 'searchKategori',
        itemLabel: 'kategori',
        noMatchText: 'Kategori tidak ditemukan.',
        focusId: @json(session('focus_id'))
    });

    document.addEventListener('DOMContentLoaded', function () {
        var updateRouteTemplate = @json(route($rolePrefix . '.kategori-sampah.update', '__ID__'));
        var deleteRouteTemplate = @json(route($rolePrefix . '.kategori-sampah.destroy', '__ID__'));

        function showModalById(id) {
            var el = document.getElementById(id);
            if (!el) return;
            var modal = bootstrap.Modal.getInstance(el) || new bootstrap.Modal(el);
            modal.show();
        }

        var btnTambah = document.getElementById('btnTambahJenis');
        if (btnTambah) {
            btnTambah.addEventListener('click', function (e) {
                e.preventDefault();
                showModalById('modalTambahJenis');
            });
        }

        document.addEventListener('click', function (e) {
            var editBtn = e.target.closest('.btn-edit-kategori');
            if (editBtn) {
                var id = editBtn.dataset.id;
                document.getElementById('edit_jenis').value = editBtn.dataset.jenis || '';
                document.getElementById('edit_satuan').value = editBtn.dataset.satuan || '';
                document.getElementById('edit_keterangan').value = editBtn.dataset.keterangan || '';
                document.getElementById('formEditJenis').action = updateRouteTemplate.replace('__ID__', id);
                showModalById('modalEditJenis');
                return;
            }

            var hapusBtn = e.target.closest('.btn-hapus-kategori');
            if (hapusBtn) {
                var id = hapusBtn.dataset.id;
                document.getElementById('hapusNamaJenis').textContent = hapusBtn.dataset.jenis || '';
                document.getElementById('formHapusJenis').action = deleteRouteTemplate.replace('__ID__', id);
                showModalById('modalHapusJenis');
            }
        });

        @if($errors->hasAny(['jenis', 'satuan', 'kelompok', 'keterangan']))
        showModalById('modalTambahJenis');
        @endif
    });
</script>
@endpush
