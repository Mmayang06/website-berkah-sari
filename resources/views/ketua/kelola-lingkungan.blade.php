@extends('layouts.ketua')

@section('title', 'Kelola Lingkungan - Silih Asih')
@section('page-title', 'Kelola Lingkungan')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h4 style="font-family:'Jost',sans-serif; font-weight:700; color:var(--dark); margin:0 0 4px; font-size:1.2rem;">
            Kelola Lingkungan
        </h4>
        <p style="color:#6C7E75; font-size:.85rem; margin:0;">
            Lihat daftar lingkungan terdaftar dan tambahkan lingkungan baru ke dalam sistem.
        </p>
    </div>
    <button type="button" class="btn-action-custom" data-bs-toggle="modal" data-bs-target="#modalTambahLingkungan" id="btnTambahLingkungan">
        <i class="fas fa-plus"></i> Tambah Lingkungan
    </button>
</div>

<div class="table-card-custom mb-4">
    <div class="table-header-control">
        <div class="table-search-box">
            <i class="bi bi-search table-search-icon"></i>
            <input type="text" class="table-search-input" id="searchLingkungan" placeholder="Cari nama lingkungan...">
        </div>
        <div class="table-filter-group">
            <span class="badge bg-light text-dark border px-3 py-2" style="font-size: .8rem; font-weight: 600;">
                Total: <strong id="totalLingkunganCount">{{ count($lingkunganList) }}</strong> Lingkungan
            </span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table-custom" id="tblLingkungan">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama Lingkungan</th>
                    <th style="width: 140px;">Status</th>
                    <th class="text-center" style="width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lingkunganList as $i => $row)
                    <tr class="lingkungan-row" data-item-id="{{ $row->id_lingkungan }}" data-name="{{ strtolower($row->nama_lingkungan) }}">
                        <td class="row-num">{{ $i + 1 }}</td>
                        <td class="fw-bold" style="color: var(--dark);">{{ $row->nama_lingkungan }}</td>
                        <td><span class="badge-table success">Aktif</span></td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <button type="button"
                                    class="table-btn-action btn-edit-lingkungan"
                                    title="Edit lingkungan"
                                    data-id="{{ $row->id_lingkungan }}"
                                    data-nama="{{ $row->nama_lingkungan }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button type="button"
                                    class="table-btn-action delete btn-hapus-lingkungan"
                                    title="Hapus lingkungan"
                                    data-id="{{ $row->id_lingkungan }}"
                                    data-nama="{{ $row->nama_lingkungan }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty-ph">
                            <i class="bi bi-geo-alt d-block mb-2" style="font-size:1.8rem;opacity:.25;color:var(--primary)"></i>
                            Belum ada data lingkungan.
                        </td>
                    </tr>
                @endforelse
                <tr id="rowNoSearchMatch" style="display: none;">
                    <td colspan="4" class="text-center py-4 text-muted">
                        Lingkungan tidak ditemukan.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="table-footer-control">
        <span class="table-pagination-info" id="lingkunganPageInfo">
            Menampilkan {{ count($lingkunganList) }} data lingkungan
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
                    Tambah Lingkungan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" action="{{ route('ketua.kelola-lingkungan.store') }}">
                @csrf

                <div class="mb-4">
                    <label for="nama_lingkungan" class="form-label-custom">
                        Nama Lingkungan <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                        class="form-control-custom {{ $errors->has('nama_lingkungan') ? 'is-invalid-custom' : '' }}"
                        id="nama_lingkungan"
                        name="nama_lingkungan"
                        value="{{ old('nama_lingkungan') }}"
                        placeholder="Contoh: Ignatius 1"
                        maxlength="100"
                        required>
                    <span class="text-muted small d-block mt-1">Masukkan nama lingkungan baru yang akan didaftarkan.</span>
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
                    Edit Nama Lingkungan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" id="formEditLingkungan">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="edit_nama_lingkungan" class="form-label-custom">Nama Lingkungan <span class="text-danger">*</span></label>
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
                    Hapus Lingkungan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" id="formHapusLingkungan">
                @csrf
                @method('DELETE')

                <div class="mb-4">
                    <p class="mb-2" style="color: var(--dark); font-size: 0.92rem;">
                        Apakah Anda yakin ingin menghapus lingkungan <strong id="hapusNamaLingkungan"></strong>?
                    </p>
                    <div class="p-3 rounded" style="background-color: #fff5f5; border: 1px solid #fecaca; color: #991b1b; font-size: 0.82rem;">
                        Lingkungan yang sudah memiliki riwayat donatur atau tabungan tidak dapat dihapus demi menjaga keutuhan laporan.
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

    initSparkPagination({
        tableId: 'tblLingkungan',
        paginationId: 'lingkunganPagination',
        infoId: 'lingkunganPageInfo',
        searchInputId: 'searchLingkungan',
        itemLabel: 'lingkungan',
        noMatchText: 'Lingkungan tidak ditemukan.',
        focusId: @json(session('focus_id'))
    });

    document.querySelectorAll('.btn-edit-lingkungan').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('edit_nama_lingkungan').value = this.dataset.nama;
            document.getElementById('formEditLingkungan').action = "{{ url('ketua/kelola-lingkungan') }}/" + this.dataset.id;
            showModalById('modalEditLingkungan');
        });
    });

    document.querySelectorAll('.btn-hapus-lingkungan').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('hapusNamaLingkungan').textContent = this.dataset.nama;
            document.getElementById('formHapusLingkungan').action = "{{ url('ketua/kelola-lingkungan') }}/" + this.dataset.id;
            showModalById('modalHapusLingkungan');
        });
    });

    var btnTambahLingkungan = document.getElementById('btnTambahLingkungan');
    if (btnTambahLingkungan) {
        btnTambahLingkungan.addEventListener('click', function (e) {
            e.preventDefault();
            showModalById('modalTambahLingkungan');
        });
    }

    @if($errors->has('nama_lingkungan'))
    window.addEventListener('DOMContentLoaded', function () {
        showModalById('modalTambahLingkungan');
    });
    @endif
</script>
@endpush
