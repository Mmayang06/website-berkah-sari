@extends('layouts.pengurus')

@section('title', 'Bank Sampah Induk - Silih Asih')
@section('page-title', 'Bank Sampah Induk')


@section('content')

    <div class="container-fluid py-2">
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4 shadow-sm" role="alert" style="border-radius:10px;">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4 shadow-sm" role="alert" style="border-radius:10px;">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <div class="mb-3">
            <h4 class="mb-1 fw-bold" style="color: var(--dark); font-family: 'Jost', sans-serif;">Daftar Bank Sampah Induk & Pengepul</h4>
            <p class="text-muted mb-0 small">Kelola data mitra bank sampah induk, pengepul, dan pembeli</p>
        </div>

        <div class="d-flex justify-content-end align-items-center flex-wrap gap-2 mb-4">
            <div class="table-search-box" style="width: 250px;">
                <i class="bi bi-search table-search-icon"></i>
                <input type="text" class="table-search-input" id="searchPengepul" placeholder="Cari bank sampah induk...">
            </div>
            <button type="button" class="btn-custom btn-custom-primary text-nowrap" data-bs-toggle="modal" data-bs-target="#modalTambahPengepul" id="btnTambahPengepul">
                <i class="fas fa-plus me-1"></i> Tambah Bank Sampah Induk
            </button>
        </div>

        <div class="row g-4" id="pengepulGrid">
            @if(isset($daftar_pengepul) && $daftar_pengepul->isNotEmpty())
                @foreach($daftar_pengepul as $p)
                    @php
                        $namaLower = strtolower($p->nama_pengepul);
                        $imgSrc = asset('img/icon/pengepul.svg');
                        $fitStyle = 'object-fit: contain; width: 100%; height: 100%;';

                        if (file_exists(public_path('img/icon/pengepul_' . $p->id_pengepul . '.jpg'))) {
                            $imgSrc = asset('img/icon/pengepul_' . $p->id_pengepul . '.jpg');
                        } elseif (file_exists(public_path('img/icon/pengepul_' . $p->id_pengepul . '.jpeg'))) {
                            $imgSrc = asset('img/icon/pengepul_' . $p->id_pengepul . '.jpeg');
                        } elseif (file_exists(public_path('img/icon/pengepul_' . $p->id_pengepul . '.png'))) {
                            $imgSrc = asset('img/icon/pengepul_' . $p->id_pengepul . '.png');
                        } elseif (file_exists(public_path('img/icon/pengepul_' . $p->id_pengepul . '.svg'))) {
                            $imgSrc = asset('img/icon/pengepul_' . $p->id_pengepul . '.svg');
                        } elseif (file_exists(public_path('img/icon/pengepul_' . $p->id_pengepul . '.webp'))) {
                            $imgSrc = asset('img/icon/pengepul_' . $p->id_pengepul . '.webp');
                        } elseif (str_contains($namaLower, 'bersinar')) {
                            $imgSrc = asset('img/icon/bank-sampah-bersinar.jpg');
                        } elseif (str_contains($namaLower, 'great')) {
                            $imgSrc = asset('img/icon/great-bandung.jpg');
                            $fitStyle = 'object-fit: cover; width: 100%; height: 100%; transform: scale(1.35);';
                        } elseif (str_contains($namaLower, 'buyer')) {
                            $imgSrc = asset('img/icon/buyer-internal.jpg');
                            $fitStyle = 'object-fit: cover; width: 100%; height: 100%;';
                        }
                    @endphp
                    <div class="col-lg-4 col-md-6 pengepul-card-item" data-name="{{ strtolower($p->nama_pengepul) }}">
                        <div class="card-spark card-spark-hover h-100 p-4 p-lg-5 position-relative d-flex flex-column align-items-center text-center">
                            <button type="button"
                                class="btn-hapus-pengepul table-btn-action delete position-absolute"
                                style="top: 16px; right: 16px; background-color: #fff5f5; color: #dc2626; border-color: rgba(220,38,38,0.15);"
                                data-id="{{ $p->id_pengepul }}"
                                data-nama="{{ $p->nama_pengepul }}"
                                title="Hapus Bank Sampah Induk">
                                <i class="fas fa-trash-alt" style="font-size: 0.85rem;"></i>
                            </button>
                            <div class="mx-auto mb-3 overflow-hidden d-flex align-items-center justify-content-center"
                                style="width: 84px; height: 84px; border-radius: 50%; background: #F4F6F5; border: 1px solid rgba(15, 66, 41, 0.08); padding: 10px;">
                                <img class="img-fluid rounded-circle" src="{{ $imgSrc }}" alt="{{ $p->nama_pengepul }}" style="{{ $fitStyle }}">
                            </div>
                            <h4 class="mb-2 fw-bold" style="color: var(--dark); font-family: 'Jost', sans-serif;">{{ $p->nama_pengepul }}</h4>
                            <p class="mb-4 text-muted small">Mitra Bank Sampah Induk / Pengepul</p>
                            <a class="btn-custom btn-custom-primary mt-auto text-decoration-none" href="{{ route('pengurus.katalog', $p->id_pengepul) }}">Lihat</a>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-lg-4 col-md-6 pengepul-card-item" data-name="bank sampah bersinar">
                    <div class="card-spark card-spark-hover h-100 p-4 p-lg-5 d-flex flex-column align-items-center text-center">
                        <div class="mx-auto mb-3 overflow-hidden d-flex align-items-center justify-content-center"
                            style="width: 84px; height: 84px; border-radius: 50%; background: #F4F6F5; border: 1px solid rgba(15, 66, 41, 0.08); padding: 10px;">
                            <img class="img-fluid rounded-circle" src="{{ asset('img/icon/bank-sampah-bersinar.jpg') }}" alt="Bank Sampah Bersinar" style="object-fit: contain; width: 100%; height: 100%;">
                        </div>
                        <h4 class="mb-2 fw-bold" style="color: var(--dark); font-family: 'Jost', sans-serif;">Bank Sampah Bersinar</h4>
                        <p class="mb-4 text-muted small">Jl. Terusan Bojongsoang No. 174A, Bandung</p>
                        <a class="btn-custom btn-custom-primary mt-auto text-decoration-none" href="{{ route('pengurus.katalog', 1) }}">Lihat</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 pengepul-card-item" data-name="great bandung">
                    <div class="card-spark card-spark-hover h-100 p-4 p-lg-5 d-flex flex-column align-items-center text-center">
                        <div class="mx-auto mb-3 overflow-hidden d-flex align-items-center justify-content-center"
                            style="width: 84px; height: 84px; border-radius: 50%; background: #F4F6F5; border: 1px solid rgba(15, 66, 41, 0.08); padding: 6px;">
                            <img class="img-fluid rounded-circle" src="{{ asset('img/icon/great-bandung.jpg') }}" alt="Great Bandung" style="object-fit: cover; width: 100%; height: 100%; transform: scale(1.35);">
                        </div>
                        <h4 class="mb-2 fw-bold" style="color: var(--dark); font-family: 'Jost', sans-serif;">Great Bandung</h4>
                        <p class="mb-4 text-muted small">Jl. Kalipah Apo No. 41 / Gg. Bahim No. 6, Kota Bandung</p>
                        <a class="btn-custom btn-custom-primary mt-auto text-decoration-none" href="{{ route('pengurus.katalog', 3) }}">Lihat</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 pengepul-card-item" data-name="pengepul">
                    <div class="card-spark card-spark-hover h-100 p-4 p-lg-5 d-flex flex-column align-items-center text-center">
                        <div class="mx-auto mb-3 overflow-hidden d-flex align-items-center justify-content-center"
                            style="width: 84px; height: 84px; border-radius: 50%; background: #F4F6F5; border: 1px solid rgba(15, 66, 41, 0.08); padding: 6px;">
                            <img class="img-fluid rounded-circle" src="{{ asset('img/icon/pengepul.svg') }}" alt="Pengepul" style="object-fit: contain; width: 100%; height: 100%;">
                        </div>
                        <h4 class="mb-2 fw-bold" style="color: var(--dark); font-family: 'Jost', sans-serif;">Pengepul</h4>
                        <p class="mb-4 text-muted small">Kolektor / pegepul mitra</p>
                        <a class="btn-custom btn-custom-primary mt-auto text-decoration-none" href="{{ route('pengurus.katalog', 2) }}">Lihat</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 pengepul-card-item" data-name="buyer internal">
                    <div class="card-spark card-spark-hover h-100 p-4 p-lg-5 d-flex flex-column align-items-center text-center">
                        <div class="mx-auto mb-3 overflow-hidden d-flex align-items-center justify-content-center"
                            style="width: 84px; height: 84px; border-radius: 50%; background: #F4F6F5; border: 1px solid rgba(15, 66, 41, 0.08); padding: 0;">
                            <img class="img-fluid rounded-circle" src="{{ asset('img/icon/buyer-internal.jpg') }}" alt="Buyer Internal" style="object-fit: cover; width: 100%; height: 100%;">
                        </div>
                        <h4 class="mb-2 fw-bold" style="color: var(--dark); font-family: 'Jost', sans-serif;">Buyer Internal</h4>
                        <p class="mb-4 text-muted small">pengurus / nasabah bank sampah </p>
                        <a class="btn-custom btn-custom-primary mt-auto text-decoration-none" href="{{ route('pengurus.katalog', 4) }}">Lihat</a>
                    </div>
                </div>
            @endif
        </div>

        <div id="pengepulNotFound" class="card-spark text-center py-5 mt-3 text-muted" style="display: none;">
            <i class="bi bi-search d-block mb-2" style="font-size: 1.5rem; opacity: 0.4;"></i>
            Bank sampah induk tidak ditemukan.
        </div>
    </div>

    <div class="modal fade" id="modalTambahPengepul" tabindex="-1" aria-labelledby="modalTambahPengepulLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 620px;">
            <div class="modal-content modal-card-custom">
                <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                    <h5 class="card-title mb-0 d-flex align-items-center gap-2" id="modalTambahPengepulLabel" style="font-family: 'Jost', sans-serif; font-size: 1.15rem; color: var(--dark); font-weight: 700;">
                        <i class="fas fa-truck text-primary fs-5"></i>
                        <span>Tambah Bank Sampah Induk</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="formTambahPengepul" action="{{ route('pengurus.pengepul.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="nama_pengepul" class="form-label-custom">Nama Bank Sampah Induk<span class="text-danger">*</span></label>
                        <input type="text" class="form-control-custom" id="nama_pengepul" name="nama_pengepul" placeholder="Contoh: Bank Sampah Bersinar, UD Maju Jaya" value="{{ old('nama_pengepul') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="alamat_pengepul" class="form-label-custom">Keterangan <span class="badge bg-light text-muted border fw-normal ms-1">Opsional</span></label>
                        <textarea class="form-control-custom" id="alamat_pengepul" name="alamat" rows="2" placeholder="Contoh: isi dengan alamat atau keterangan lainnya">{{ old('alamat') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="logo_pengepul" class="form-label-custom">Upload Logo <span class="badge bg-light text-muted border fw-normal ms-1">Tidak Wajib</span></label>
                        <input type="file" class="form-control-custom" id="logo_pengepul" name="logo" accept="image/*">
                        <span class="text-muted small">Format foto/logo: JPG, JPEG, PNG, atau SVG (Maks. 2MB). Tidak wajib diisi.</span>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <button type="button" class="btn-custom btn-custom-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-custom btn-custom-primary">
                            <i class="fas fa-save me-1"></i> Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalHapusPengepul" tabindex="-1" aria-labelledby="modalHapusPengepulLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 480px;">
            <div class="modal-content modal-card-custom">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                    <h5 class="card-title mb-0 d-flex align-items-center gap-2" id="modalHapusPengepulLabel" style="font-family: 'Jost', sans-serif; font-size: 1.15rem; color: var(--dark); font-weight: 700;">
                        <i class="fas fa-trash-alt text-danger fs-5"></i>
                        <span>Hapus Bank Sampah Induk</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form method="POST" id="formHapusPengepul">
                    @csrf
                    @method('DELETE')

                    <div class="mb-4">
                        <p class="mb-2" style="color: var(--dark); font-size: 0.92rem;">
                            Apakah Anda yakin ingin menghapus mitra <strong id="hapusNamaPengepul"></strong>?
                        </p>
                        <div class="p-3 rounded" style="background-color: #fff5f5; border: 1px solid #fecaca; color: #991b1b; font-size: 0.82rem;">
                            <i class="fas fa-exclamation-circle me-1"></i>
                            Daftar harga katalog milik mitra ini juga akan ikut terhapus dan tindakan ini tidak dapat dibatalkan.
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

@endsection

@push('scripts')
<script>
    function showModalById(id) {
        var modalEl = document.getElementById(id);
        if (!modalEl) return;
        var modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        modal.show();
    }

    document.addEventListener('DOMContentLoaded', function () {
        var btnTambah = document.getElementById('btnTambahPengepul');

        if (btnTambah) {
            btnTambah.addEventListener('click', function (e) {
                e.preventDefault();
                showModalById('modalTambahPengepul');
            });
        }

        document.querySelectorAll('.btn-hapus-pengepul').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var id = this.dataset.id;
                document.getElementById('hapusNamaPengepul').innerText = this.dataset.nama;
                document.getElementById('formHapusPengepul').action = "{{ url('pengurus/pengepul') }}/" + id;
                showModalById('modalHapusPengepul');
            });
        });

        var searchInput = document.getElementById('searchPengepul');
        var notFoundEl = document.getElementById('pengepulNotFound');
        if (searchInput) {
            searchInput.addEventListener('input', function () {
                var q = this.value.trim().toLowerCase();
                var cards = document.querySelectorAll('#pengepulGrid .pengepul-card-item');
                var visible = 0;
                cards.forEach(function (card) {
                    var name = (card.dataset.name || card.textContent || '').toLowerCase();
                    if (q === '' || name.indexOf(q) !== -1) {
                        card.style.display = '';
                        visible++;
                    } else {
                        card.style.display = 'none';
                    }
                });
                if (notFoundEl) {
                    notFoundEl.style.display = (cards.length > 0 && visible === 0) ? '' : 'none';
                }
            });
        }

        @if($errors->any())
        showModalById('modalTambahPengepul');
        @endif
    });
</script>
@endpush
