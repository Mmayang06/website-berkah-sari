@extends('layouts.ketua')

@section('title', 'Kelola Nasabah - Silih Asih')
@section('page-title', 'Kelola Nasabah')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h4 style="font-family:'Jost',sans-serif; font-weight:700; color:var(--dark); margin:0 0 4px; font-size:1.2rem;">
            Kelola Nasabah
        </h4>
        <p style="color:#6C7E75; font-size:.85rem; margin:0;">
            Lihat daftar nasabah terdaftar (Lingkungan maupun Individual) dan tambahkan nasabah baru ke sistem.
        </p>
    </div>
    <button type="button" class="btn-action-custom" data-bs-toggle="modal" data-bs-target="#modalTambahLingkungan" id="btnTambahLingkungan">
        <i class="fas fa-plus"></i> Tambah Nasabah
    </button>
</div>

<div class="table-card-custom mb-4">
    <div class="table-header-control">
        <div class="table-search-box">
            <i class="bi bi-search table-search-icon"></i>
            <input type="text" class="table-search-input" id="searchLingkungan" placeholder="Cari nama nasabah...">
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <select id="filterTipeNasabah" class="form-select form-select-sm" style="width: auto; border-radius: 8px; font-size: .82rem;">
                <option value="">Semua Tipe</option>
                <option value="lingkungan">Lingkungan</option>
                <option value="individu">Individual</option>
            </select>
            <span class="badge bg-light text-dark border px-3 py-2" style="font-size: .8rem; font-weight: 600;">
                Total: <strong id="totalLingkunganCount">{{ count($lingkunganList) }}</strong> Nasabah
            </span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-custom" id="tblLingkungan">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama Nasabah</th>
                    <th style="width: 160px;">Tipe</th>
                    <th style="width: 120px;">Status</th>
                    <th class="text-center" style="width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lingkunganList as $i => $row)
                    @php
                        $tipe = ($row->tipe ?? 'lingkungan') === 'individu' ? 'individu' : 'lingkungan';
                    @endphp
                    <tr class="lingkungan-row" data-item-id="{{ $row->id_lingkungan }}" data-tipe="{{ $tipe }}" data-name="{{ strtolower($row->nama_lingkungan) }}">
                        <td class="row-num">{{ $i + 1 }}</td>
                        <td class="fw-bold" style="color: var(--dark);">{{ $row->nama_lingkungan }}</td>
                        <td>
                            @if($tipe === 'individu')
                                <span class="badge-table info">Individual</span>
                            @else
                                <span class="badge-table success">Lingkungan</span>
                            @endif
                        </td>
                        <td><span class="badge-table success">Aktif</span></td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <button type="button"
                                    class="table-btn-action btn-edit-lingkungan"
                                    title="Edit nasabah"
                                    data-id="{{ $row->id_lingkungan }}"
                                    data-nama="{{ $row->nama_lingkungan }}"
                                    data-tipe="{{ $tipe }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button type="button"
                                    class="table-btn-action delete btn-hapus-lingkungan"
                                    title="Hapus nasabah"
                                    data-id="{{ $row->id_lingkungan }}"
                                    data-nama="{{ $row->nama_lingkungan }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-ph">
                            <i class="fas fa-users d-block mb-2" style="font-size:1.8rem;opacity:.25;color:var(--primary)"></i>
                            Belum ada data nasabah.
                        </td>
                    </tr>
                @endforelse
                <tr id="rowNoSearchMatch" style="display: none;">
                    <td colspan="5" class="text-center py-4 text-muted">
                        Nasabah tidak ditemukan.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="table-footer-control">
        <span class="table-pagination-info" id="lingkunganPageInfo">
            Menampilkan {{ count($lingkunganList) }} data nasabah
        </span>
        <nav aria-label="Page navigation">
            <ul class="pagination mb-0 gap-1" id="lingkunganPagination"></ul>
        </nav>
    </div>
</div>

<div class="modal fade" id="modalTambahLingkungan" tabindex="-1" aria-labelledby="modalTambahLingkunganLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;">
        <div class="modal-content modal-card-custom">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <h5 class="card-title mb-0" id="modalTambahLingkunganLabel" style="font-family: 'Jost', sans-serif; font-size: 1.15rem; color: var(--dark); font-weight: 700;">
                    Tambah Nasabah
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" action="{{ route('ketua.kelola-lingkungan.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="tipe_nasabah" class="form-label-custom">
                        Tipe Nasabah <span class="text-danger">*</span>
                    </label>
                    <select class="form-select-custom" id="tipe_nasabah" name="tipe" required>
                        <option value="lingkungan" {{ old('tipe', 'lingkungan') === 'lingkungan' ? 'selected' : '' }}>Lingkungan</option>
                        <option value="individu" {{ old('tipe') === 'individu' ? 'selected' : '' }}>Individual</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="nama_lingkungan" class="form-label-custom">
                        Nama Nasabah <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                        class="form-control-custom {{ $errors->has('nama_lingkungan') ? 'is-invalid-custom' : '' }}"
                        id="nama_lingkungan"
                        name="nama_lingkungan"
                        value="{{ old('nama_lingkungan') }}"
                        placeholder="Contoh: Ignatius 1 atau Budi Santoso"
                        maxlength="100"
                        required>
                    <span class="text-muted small d-block mt-1">Masukkan nama lingkungan atau nama pribadi nasabah yang akan didaftarkan.</span>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-custom btn-custom-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditLingkungan" tabindex="-1" aria-labelledby="modalEditLingkunganLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <div class="modal-content modal-card-custom">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <h5 class="card-title mb-0" id="modalEditLingkunganLabel" style="font-family: 'Jost', sans-serif; font-size: 1.15rem; color: var(--dark); font-weight: 700;">
                    Edit Nasabah
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" id="formEditLingkungan">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="edit_tipe_nasabah" class="form-label-custom">Tipe Nasabah <span class="text-danger">*</span></label>
                    <select class="form-select-custom" id="edit_tipe_nasabah" name="edit_tipe" required>
                        <option value="lingkungan">Lingkungan</option>
                        <option value="individu">Individual</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="edit_nama_lingkungan" class="form-label-custom">Nama Nasabah <span class="text-danger">*</span></label>
                    <input type="text" class="form-control-custom" id="edit_nama_lingkungan" name="edit_nama_lingkungan" maxlength="100" required>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-custom btn-custom-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalHapusLingkungan" tabindex="-1" aria-labelledby="modalHapusLingkunganLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <div class="modal-content modal-card-custom">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                <h5 class="card-title mb-0" id="modalHapusLingkunganLabel" style="font-family: 'Jost', sans-serif; font-size: 1.15rem; color: var(--dark); font-weight: 700;">
                    Hapus Nasabah
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" id="formHapusLingkungan">
                @csrf
                @method('DELETE')

                <div class="mb-4">
                    <p class="mb-2" style="color: var(--dark); font-size: 0.92rem;">
                        Apakah Anda yakin ingin menghapus nasabah <strong id="hapusNamaLingkungan"></strong>?
                    </p>
                    <div class="p-3 rounded" style="background-color: #fff5f5; border: 1px solid #fecaca; color: #991b1b; font-size: 0.82rem;">
                        Nasabah yang sudah memiliki riwayat setoran atau tabungan tidak dapat dihapus demi menjaga keutuhan laporan.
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

@endsection

@push('scripts')
<script>
    function showModalById(id) {
        var modalEl = document.getElementById(id);
        if (!modalEl) return;
        var modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        modal.show();
    }

    var filterTipeEl = document.getElementById('filterTipeNasabah');
    var nasabahPager = initSparkPagination({
        tableId: 'tblLingkungan',
        paginationId: 'lingkunganPagination',
        infoId: 'lingkunganPageInfo',
        searchInputId: 'searchLingkungan',
        itemLabel: 'nasabah',
        noMatchText: 'Nasabah tidak ditemukan.',
        focusId: @json(session('focus_id')),
        filterFn: function (row) {
            var selectedTipe = filterTipeEl ? filterTipeEl.value : '';
            return selectedTipe === '' || row.dataset.tipe === selectedTipe;
        }
    });

    if (filterTipeEl) {
        filterTipeEl.addEventListener('change', function () {
            nasabahPager.refresh(true);
        });
    }

    document.addEventListener('click', function (e) {
        var editBtn = e.target.closest('.btn-edit-lingkungan');
        if (editBtn) {
            document.getElementById('edit_nama_lingkungan').value = editBtn.dataset.nama;
            document.getElementById('edit_tipe_nasabah').value = editBtn.dataset.tipe || 'lingkungan';
            document.getElementById('formEditLingkungan').action = "{{ url('ketua/kelola-lingkungan') }}/" + editBtn.dataset.id;
            showModalById('modalEditLingkungan');
            return;
        }

        var hapusBtn = e.target.closest('.btn-hapus-lingkungan');
        if (hapusBtn) {
            document.getElementById('hapusNamaLingkungan').textContent = hapusBtn.dataset.nama;
            document.getElementById('formHapusLingkungan').action = "{{ url('ketua/kelola-lingkungan') }}/" + hapusBtn.dataset.id;
            showModalById('modalHapusLingkungan');
        }
    });

    var btnTambahLingkungan = document.getElementById('btnTambahLingkungan');
    if (btnTambahLingkungan) {
        btnTambahLingkungan.addEventListener('click', function (e) {
            e.preventDefault();
            showModalById('modalTambahLingkungan');
        });
    }

    @if($errors->any())
    window.addEventListener('DOMContentLoaded', function () {
        showModalById('modalTambahLingkungan');
    });
    @endif
</script>
@endpush
