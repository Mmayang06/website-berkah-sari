@extends('layouts.ketua')

@section('title', 'Kelola Lingkungan - Silih Asih')
@section('page-title', 'Kelola Lingkungan')

@push('styles')
<style>
    .card.border-light {
        border-radius: 14px;
        border: 1px solid rgba(15, 66, 41, .06) !important;
        box-shadow: 0 2px 8px rgba(15, 66, 41, .03) !important;
    }
    .form-control-custom.is-invalid-custom {
        border-color: #dc2626;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, .08);
    }
    .form-feedback-custom {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: .78rem;
        margin-top: 6px;
        font-weight: 500;
    }
    .form-feedback-custom.invalid-custom {
        color: #dc2626;
    }
    .table-btn-action.delete:hover {
        background-color: #dc2626;
        border-color: #dc2626;
        color: #fff;
    }
    .table-footer-control .pagination .page-link {
        border-radius: 8px;
        color: var(--dark);
        font-size: .82rem;
        font-weight: 600;
        padding: .35rem .7rem;
        background: #F8FAF9;
    }
    .table-footer-control .pagination .page-item.active .page-link {
        background: var(--primary);
        color: #fff;
    }
    .table-footer-control .pagination .page-item.disabled .page-link {
        opacity: .45;
        pointer-events: none;
    }
</style>
@endpush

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

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show mb-4 shadow-sm" role="alert">
    <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

{{-- Daftar Lingkungan (Template Basic Tables) --}}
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
                    <tr class="lingkungan-row" data-name="{{ strtolower($row->nama_lingkungan) }}">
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

{{-- Modal Tambah Lingkungan (Template UI Forms) --}}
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
                    @if($errors->has('nama_lingkungan'))
                        <div class="form-feedback-custom invalid-custom">
                            <span>{{ $errors->first('nama_lingkungan') }}</span>
                        </div>
                    @else
                        <span class="text-muted small d-block mt-1">Masukkan nama lingkungan baru yang akan didaftarkan.</span>
                    @endif
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-custom btn-custom-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Edit Lingkungan --}}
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

{{-- Modal Hapus Lingkungan --}}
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

    (function () {
        var perPage = 10;
        var currentPage = 1;
        var allRows = Array.prototype.slice.call(document.querySelectorAll('#tblLingkungan tbody tr.lingkungan-row'));
        var searchInput = document.getElementById('searchLingkungan');
        var paginationEl = document.getElementById('lingkunganPagination');
        var infoEl = document.getElementById('lingkunganPageInfo');
        var noMatchRow = document.getElementById('rowNoSearchMatch');

        function renderTable() {
            var q = (searchInput ? searchInput.value : '').trim().toLowerCase();
            var filtered = allRows.filter(function (row) {
                return q === '' || (row.dataset.name || '').indexOf(q) !== -1;
            });

            var total = filtered.length;
            var totalPages = Math.max(1, Math.ceil(total / perPage));
            if (currentPage > totalPages) currentPage = totalPages;

            var start = (currentPage - 1) * perPage;
            var end = start + perPage;

            allRows.forEach(function (row) {
                row.style.display = 'none';
            });

            filtered.slice(start, end).forEach(function (row, idx) {
                row.style.display = '';
                var numCell = row.querySelector('.row-num');
                if (numCell) numCell.textContent = start + idx + 1;
            });

            if (noMatchRow) {
                noMatchRow.style.display = (allRows.length > 0 && total === 0) ? '' : 'none';
            }

            if (infoEl) {
                if (total === 0) {
                    infoEl.textContent = 'Menampilkan 0 data lingkungan';
                } else {
                    infoEl.textContent = 'Menampilkan ' + (start + 1) + ' - ' + Math.min(end, total) + ' dari ' + total + ' lingkungan';
                }
            }

            if (paginationEl) {
                paginationEl.innerHTML = '';
                if (totalPages > 1) {
                    var prevLi = document.createElement('li');
                    prevLi.className = 'page-item' + (currentPage === 1 ? ' disabled' : '');
                    prevLi.innerHTML = '<a class="page-link border-0" href="#"><i class="bi bi-chevron-left"></i></a>';
                    prevLi.addEventListener('click', function (e) {
                        e.preventDefault();
                        if (currentPage > 1) { currentPage--; renderTable(); }
                    });
                    paginationEl.appendChild(prevLi);

                    for (var p = 1; p <= totalPages; p++) {
                        (function (pageNum) {
                            var li = document.createElement('li');
                            li.className = 'page-item' + (pageNum === currentPage ? ' active' : '');
                            li.innerHTML = '<a class="page-link border-0" href="#">' + pageNum + '</a>';
                            li.addEventListener('click', function (e) {
                                e.preventDefault();
                                currentPage = pageNum;
                                renderTable();
                            });
                            paginationEl.appendChild(li);
                        })(p);
                    }

                    var nextLi = document.createElement('li');
                    nextLi.className = 'page-item' + (currentPage === totalPages ? ' disabled' : '');
                    nextLi.innerHTML = '<a class="page-link border-0" href="#"><i class="bi bi-chevron-right"></i></a>';
                    nextLi.addEventListener('click', function (e) {
                        e.preventDefault();
                        if (currentPage < totalPages) { currentPage++; renderTable(); }
                    });
                    paginationEl.appendChild(nextLi);
                }
            }
        }

        if (searchInput) {
            searchInput.addEventListener('keyup', function () {
                currentPage = 1;
                renderTable();
            });
        }

        renderTable();
    })();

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
