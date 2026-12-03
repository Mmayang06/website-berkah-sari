@extends('layouts.pengurus')

@section('title', 'Katalog Harga - ' . ($pengepul->nama_pengepul ?? 'Mitra'))
@section('page-title', 'Katalog Harga')


@section('content')

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show mb-4 shadow-sm" role="alert">
    <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show mb-4 shadow-sm" role="alert">
    <i class="fas fa-exclamation-triangle me-2"></i>
    <ul class="mb-0 ps-3">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="katalog-header">
    <div>
        <h4 class="katalog-title">Katalog Harga - {{ $pengepul->nama_pengepul ?? '-' }}</h4>
        <p class="katalog-sub">Daftar harga jual sampah untuk mitra ini</p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <select class="form-select form-select-sm" style="width: auto; border-radius: 8px; font-size: .85rem;" onchange="location = this.value;">
            @foreach($daftar_pengepul as $dp)
                <option value="{{ route('pengurus.katalog', $dp->id_pengepul) }}" {{ $pengepul && $dp->id_pengepul == $pengepul->id_pengepul ? 'selected' : '' }}>
                    {{ $dp->nama_pengepul }}
                </option>
            @endforeach
        </select>
        @if($pengepul)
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
            <i class="fas fa-calendar-alt me-1 text-primary"></i> Periode: <strong>{{ $katalog->first()->periode ?? '-' }}</strong>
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
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-bold text-dark">{{ $item->jenis }}</td>
                        <td>{{ $item->satuan }}</td>
                        <td class="table-amount">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                        <td>{{ $item->periode }}</td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1">
                                <button type="button"
                                    class="table-btn-action btn-edit-harga"
                                    title="Edit Harga"
                                    data-id="{{ $item->id_harga }}"
                                    data-jenis="{{ $item->jenis }}"
                                    data-satuan="{{ $item->satuan }}"
                                    data-harga="{{ (int)$item->harga_jual }}"
                                    data-periode="{{ $item->periode }}"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditHarga">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button type="button"
                                    class="table-btn-action text-danger btn-hapus-harga"
                                    title="Hapus Harga"
                                    data-id="{{ $item->id_harga }}"
                                    data-jenis="{{ $item->jenis }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Belum ada data harga untuk mitra ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-footer-control">
        <span id="infoTotal">Menampilkan {{ count($katalog) }} data</span>
        <span>Mitra: <strong>{{ $pengepul->nama_pengepul ?? '-' }}</strong></span>
    </div>
</div>

@if($pengepul)
<div class="modal fade" id="modalTambahHarga" tabindex="-1" aria-labelledby="modalTambahHargaLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 580px;">
        <div class="modal-content modal-card-custom">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <h5 class="card-title mb-0 d-flex align-items-center gap-2" id="modalTambahHargaLabel" style="font-family: 'Jost', sans-serif; font-size: 1.15rem; color: var(--dark); font-weight: 700;">
                    <i class="fas fa-plus-circle text-primary fs-5"></i>
                    <span>Tambah Harga Sampah</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('pengurus.katalog.store-harga') }}" method="POST">
                @csrf
                <input type="hidden" name="id_pengepul" value="{{ $pengepul->id_pengepul }}">

                <div class="mb-3">
                    <label class="form-label-custom">Mitra Bank Sampah / Pengepul</label>
                    <input type="text" class="form-control-custom" value="{{ $pengepul->nama_pengepul }}" readonly disabled>
                </div>

                @if($kategori_tersedia->isEmpty())
                    <div class="alert alert-info mb-4 small">
                        <i class="fas fa-info-circle me-1"></i>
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
                        <button type="submit" class="btn-custom btn-custom-primary">
                            <i class="fas fa-save me-1"></i> Simpan Harga
                        </button>
                    </div>
                @endif
            </form>
        </div>
    </div>
</div>
@endif

<div class="modal fade" id="modalEditHarga" tabindex="-1" aria-labelledby="modalEditHargaLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 580px;">
        <div class="modal-content modal-card-custom">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <h5 class="card-title mb-0 d-flex align-items-center gap-2" id="modalEditHargaLabel" style="font-family: 'Jost', sans-serif; font-size: 1.15rem; color: var(--dark); font-weight: 700;">
                    <i class="fas fa-edit text-primary fs-5"></i>
                    <span>Edit Harga Sampah</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formEditHarga" action="{{ route('pengurus.katalog.update-harga') }}" method="POST">
                @csrf
                <input type="hidden" name="id_harga" id="edit_id_harga">

                <div class="mb-3">
                    <label class="form-label-custom">Mitra Bank Sampah / Pengepul</label>
                    <input type="text" class="form-control-custom" value="{{ $pengepul->nama_pengepul ?? '-' }}" readonly disabled>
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
                    <button type="submit" class="btn-custom btn-custom-primary">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalHapusHarga" tabindex="-1" aria-labelledby="modalHapusHargaLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
        <div class="modal-content modal-card-custom">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                <h5 class="card-title mb-0 d-flex align-items-center gap-2" id="modalHapusHargaLabel" style="font-family: 'Jost', sans-serif; font-size: 1.15rem; color: var(--dark); font-weight: 700;">
                    <i class="fas fa-trash-alt text-danger fs-5"></i>
                    <span>Hapus Harga Sampah</span>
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
                        <i class="fas fa-exclamation-circle me-1"></i>
                        Data harga yang sudah dihapus harus ditambahkan ulang jika ingin dipakai pada penyetoran ke mitra ini.
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-custom text-white" style="background-color: #dc2626; border-color: #dc2626;">
                        <i class="fas fa-trash-alt me-1"></i> Hapus Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
@include('partials.searchable-select')
<script>
    initSearchableSelect(document.getElementById('tambah_id_kategori'), 'Cari jenis sampah...');

    function showModalById(id) {
        var modalEl = document.getElementById(id);
        if (!modalEl) return;
        var modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        modal.show();
    }

    document.getElementById('searchKatalog').addEventListener('keyup', function() {
        let val = this.value.toLowerCase();
        let rows = document.querySelectorAll('#tblKatalog tbody tr');
        let visible = 0;
        rows.forEach(function(r) {
            let text = r.innerText.toLowerCase();
            if (text.includes(val)) {
                r.style.display = '';
                visible++;
            } else {
                r.style.display = 'none';
            }
        });
        document.getElementById('infoTotal').innerText = 'Menampilkan ' + visible + ' data';
    });

    var btnTambahHarga = document.getElementById('btnTambahHarga');
    if (btnTambahHarga) {
        btnTambahHarga.addEventListener('click', function(e) {
            e.preventDefault();
            showModalById('modalTambahHarga');
        });
    }

    document.querySelectorAll('.btn-edit-harga').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('edit_id_harga').value = this.dataset.id;
            document.getElementById('edit_jenis').value = this.dataset.jenis;
            document.getElementById('edit_satuan').value = this.dataset.satuan;
            document.getElementById('edit_harga_jual').value = this.dataset.harga;
            document.getElementById('edit_periode').value = this.dataset.periode;

            showModalById('modalEditHarga');
        });
    });

    document.querySelectorAll('.btn-hapus-harga').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('hapusNamaJenisHarga').innerText = this.dataset.jenis;
            document.getElementById('formHapusHarga').action = "{{ url('pengurus/katalog/hapus-harga') }}/" + this.dataset.id;
            showModalById('modalHapusHarga');
        });
    });

    @if($errors->any() && old('id_kategori'))
    window.addEventListener('DOMContentLoaded', function() {
        showModalById('modalTambahHarga');
    });
    @endif
</script>
@endpush

@endsection
