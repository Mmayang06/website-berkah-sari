@extends('layouts.petugas_input')

@section('title', 'Input Bank Sampah - Silih Asih')
@section('brand_title', 'Silih Asih')
@section('page-title', 'Input Bank Sampah')

@section('content')

<div style="margin-bottom: 20px;">
    <h4 style="font-family:'Jost',sans-serif; font-weight:700; color:var(--dark); margin:0 0 4px; font-size:1.25rem;">
        Input Bank Sampah
    </h4>
    <p style="color:#6C7E75; font-size:.85rem; margin:0;">
        Input setoran bank sampah nasabah hari ini ({{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}).
    </p>
</div>

<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="summary-card">
            <div class="summary-label">Total Berat Sampah</div>
            <div class="summary-value text-primary">
                <span id="rekap-berat">{{ number_format($rekapHariIni->total_berat, 2, ',', '.') }}</span>
                <span style="font-size:1rem; font-weight:500; color:var(--secondary)">kg</span>
            </div>
            <div class="summary-unit">Total kilogram terkumpul hari ini</div>
        </div>
    </div>
</div>

<div id="alertBox" style="display: none;" class="mb-3"></div>

<div class="row g-4">
    <div class="col-12 col-lg-5">
        <div class="card border-light shadow-sm p-4">
            <h5 class="card-title mb-4" style="font-family:'Jost',sans-serif; font-weight:700; color:var(--dark);">
                Form Input Bank Sampah
            </h5>

            <form id="formQuickEntry">
                @csrf
                <div class="mb-3">
                    <label for="input-tanggal" class="form-label-custom">Tanggal Setoran</label>
                    <input type="date" class="form-control-custom" id="input-tanggal" name="tanggal" value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="mb-3">
                    <label for="select-lingkungan" class="form-label-custom">Nasabah</label>
                    <select class="form-select-custom" id="select-lingkungan" name="id_lingkungan" required autofocus>
                        <option value="">Pilih Nasabah</option>
                        @foreach($daftarLingkungan as $l)
                            <option value="{{ $l->id_lingkungan }}">
                                {{ $l->nama_lingkungan }} ({{ ($l->tipe ?? 'lingkungan') === 'individu' ? 'Individual' : 'Lingkungan' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="select-kategori" class="form-label-custom">Jenis Sampah</label>
                    <select class="form-select-custom" id="select-kategori" name="id_kategori" required>
                        <option value="" data-satuan="kg">Pilih Jenis Sampah</option>
                        @foreach($kategori as $k)
                            <option value="{{ $k->id_kategori }}" data-satuan="{{ $k->satuan }}">
                                {{ $k->jenis }} ({{ $k->satuan }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="input-berat" class="form-label-custom">Berat Sampah (<span id="lbl-satuan">kg</span>)</label>
                    <input type="number" step="0.01" min="0.01" class="form-control-custom" id="input-berat" name="berat" placeholder="Masukkan berat (contoh: 2.5)" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 mt-2" id="btnSimpan" style="font-family:'Jost',sans-serif; font-weight:600; border-radius:8px;">
                    Simpan Setoran
                </button>
            </form>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="card border-light shadow-sm p-4">
            <h5 class="card-title mb-4" style="font-family:'Jost',sans-serif; font-weight:700; color:var(--dark);">
                Daftar Setoran Hari Ini
            </h5>

            <div class="table-responsive">
                <table class="table-custom" id="tblSetoranHariIni">
                    <thead>
                        <tr>
                            <th style="width: 40px;">No</th>
                            <th>Nasabah</th>
                            <th>Jenis Sampah</th>
                            <th style="text-align: right;">Berat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($setoranHariIni as $i => $row)
                            <tr id="row-{{ $row->id_setoran }}">
                                <td>{{ $i + 1 }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $row->nama_lingkungan }}</div>
                                </td>
                                <td>{{ $row->jenis_sampah }}</td>
                                <td style="text-align: right;" class="fw-bold">
                                    {{ number_format($row->berat, 2, ',', '.') }} {{ $row->satuan }}
                                </td>
                            </tr>
                        @empty
                            <tr id="row-empty">
                                <td colspan="4" class="text-center py-4 text-muted">
                                    Belum ada data setoran hari ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="table-footer-control px-0 pb-0 mt-2">
                <span class="table-pagination-info" id="setoranPageInfo">Menampilkan {{ count($setoranHariIni) }} setoran</span>
                <nav aria-label="Page navigation">
                    <ul class="pagination mb-0 gap-1" id="setoranPagination"></ul>
                </nav>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
@include('partials.searchable-select')
<script>
    initSearchableSelect(document.getElementById('select-lingkungan'), 'Cari nasabah...', 'Nasabah tidak ditemukan.');
    initSearchableSelect(document.getElementById('select-kategori'), 'Cari jenis sampah...', 'Jenis sampah tidak ditemukan.');

    $('#select-kategori').on('change', function() {
        var satuan = $('#select-kategori option:selected').data('satuan') || 'kg';
        $('#lbl-satuan').text(satuan);
    });

    var setoranPager = initSparkPagination({
        tableId: 'tblSetoranHariIni',
        paginationId: 'setoranPagination',
        infoId: 'setoranPageInfo',
        itemLabel: 'setoran'
    });

    function showNotif(pesan, tipe) {
        if (typeof window.showActionToast === 'function') {
            $('#alertBox').hide().empty();
            window.showActionToast(pesan, tipe === 'danger' ? 'error' : 'success');
            return;
        }
        var html = `
            <div class="alert alert-${tipe} alert-dismissible fade show" role="alert">
                ${pesan}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
        $('#alertBox').html(html).slideDown(200);
        setTimeout(function() {
            $('#alertBox').slideUp(300);
        }, 3000);
    }

    $('#formQuickEntry').on('submit', function(e) {
        e.preventDefault();

        var btn = $('#btnSimpan');
        btn.prop('disabled', true).text('Menyimpan...');

        $.ajax({
            url: "{{ route('petugas.store') }}",
            type: "POST",
            data: $(this).serialize(),
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(res) {
                btn.prop('disabled', false).text('Simpan Setoran');

                if (res.status === 'success') {
                    $('#row-empty').remove();

                    var existingRow = $('#row-' + res.data.id_setoran);
                    var noCol = existingRow.length ? existingRow.find('td:first').text() : '•';
                    var barisBaru = `
                        <tr id="row-${res.data.id_setoran}">
                            <td>${noCol}</td>
                            <td>
                                <div class="fw-bold text-dark">${res.data.nama_lingkungan}</div>
                            </td>
                            <td>${res.data.jenis_sampah}</td>
                            <td style="text-align: right;" class="fw-bold">${res.data.berat} ${res.data.satuan}</td>
                        </tr>
                    `;

                    if (existingRow.length) {
                        existingRow.replaceWith(barisBaru);
                    } else {
                        $('#tblSetoranHariIni tbody').prepend(barisBaru);
                    }
                    if (setoranPager) setoranPager.refresh(true);

                    $('#rekap-berat').text(res.rekap.total_berat);

                    $('#input-berat').val('');
                    $('#select-lingkungan').siblings('.ss-trigger').focus();

                    showNotif(res.message, 'success');
                }
            },
            error: function(xhr) {
                btn.prop('disabled', false).text('Simpan Setoran');
                var err = 'Gagal menyimpan data setoran.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    err = xhr.responseJSON.message;
                }
                showNotif(err, 'danger');
            }
        });
    });

    $('#input-berat').on('blur', function() {
        var val = parseFloat($(this).val());
        if (!isNaN(val)) $(this).val(val.toFixed(2));
    });
</script>
@endpush
