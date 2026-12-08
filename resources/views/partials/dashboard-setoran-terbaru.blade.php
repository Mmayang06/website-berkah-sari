@push('styles')
<style>
    .dash-filter-group {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .dash-filter-btn {
        border: 1px solid rgba(15, 66, 41, 0.12);
        background: #F8FAF9;
        color: #6C7E75;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 0.35rem 0.75rem;
        border-radius: 8px;
        cursor: pointer;
        transition: all .2s;
        font-family: 'Open Sans', sans-serif;
    }
    .dash-filter-btn:hover {
        border-color: var(--primary);
        color: var(--primary);
    }
    .dash-filter-btn.active {
        background: var(--primary);
        border-color: var(--primary);
        color: #fff;
    }
    .badge-table.neutral {
        background: #F4F6F5;
        color: #6C7E75;
    }
    .badge-table.neutral::before {
        background: #8C9B93;
    }
    .table-custom tbody tr.row-clickable {
        cursor: pointer;
    }
    .table-custom tbody tr.row-clickable:hover td {
        background: rgba(52, 142, 56, .06);
    }
</style>
@endpush

<div class="table-card-custom">
    <div class="table-header-control">
        <h6 class="tbl-title">
            Setoran Terbaru
            <span class="fw-normal ms-1" style="font-size:0.8rem; color:#6C7E75;">({{ $bulan }})</span>
        </h6>
        <div class="dash-filter-group" id="statusFilterGroup">
            <button type="button" class="dash-filter-btn active" data-filter="all">Semua</button>
            <button type="button" class="dash-filter-btn" data-filter="belum">Belum disetor</button>
            <button type="button" class="dash-filter-btn" data-filter="sudah">Sudah disetor</button>
        </div>
    </div>

    @if(count($setoran_terbaru) > 0)
    <div class="table-responsive">
        <table class="table-custom" id="tblSetoranTerbaru">
            <thead>
                <tr>
                    <th>Lingkungan</th>
                    <th>Tanggal</th>
                    <th style="text-align:right">Total</th>
                    <th style="text-align:center">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($setoran_terbaru as $s)
                @php
                    $isSudah = ($s->belum_disetor_count == 0 && $s->sudah_disetor_count > 0);
                    $isSebagian = ($s->sudah_disetor_count > 0 && $s->belum_disetor_count > 0);
                    $statusKey = $isSudah ? 'sudah' : 'belum';
                @endphp
                <tr data-status="{{ $statusKey }}"
                    @if(!$isSudah)
                        class="row-clickable"
                        data-href="{{ $penyetoranRoute }}"
                        title="Klik untuk menyetorkan ke Bank Sampah Induk"
                    @endif>
                    <td>
                        <span class="fw-bold" style="color: var(--dark);">{{ $s->nama_lingkungan }}</span>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($s->tanggal)->locale('id')->isoFormat('D MMM YY') }}</td>
                    <td style="text-align:right" class="table-amount">
                        {{ number_format($s->total_berat, 2, ',', '.') }} {{ strtolower($s->satuan) }}
                    </td>
                    <td style="text-align:center">
                        @if($isSudah)
                            <span class="badge-table success">Sudah disetor</span>
                        @elseif($isSebagian)
                            <span class="badge-table pending">Sebagian disetor</span>
                        @else
                            <span class="badge-table neutral">Belum disetor</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="table-footer-control">
        <span class="table-pagination-info" id="setoranTerbaruInfo">Menampilkan {{ count($setoran_terbaru) }} setoran</span>
        <nav aria-label="Page navigation">
            <ul class="pagination mb-0 gap-1" id="setoranTerbaruPagination"></ul>
        </nav>
    </div>
    @else
    <div class="empty-ph">
        <i class="fas fa-inbox" style="display:block;font-size:1.8rem;opacity:.25;margin-bottom:8px;color:var(--primary)"></i>
        Belum ada data setoran bulan ini.
    </div>
    @endif
</div>

@if(count($setoran_terbaru) > 0)
@push('scripts')
<script>
    (function () {
        var activeFilter = 'all';
        var pager = initSparkPagination({
            tableId: 'tblSetoranTerbaru',
            paginationId: 'setoranTerbaruPagination',
            infoId: 'setoranTerbaruInfo',
            perPage: 5,
            itemLabel: 'setoran',
            renumber: false,
            noMatchText: 'Tidak ada data setoran untuk status ini.',
            filterFn: function (row) {
                return activeFilter === 'all' || row.dataset.status === activeFilter;
            }
        });

        document.querySelectorAll('#statusFilterGroup .dash-filter-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.querySelectorAll('#statusFilterGroup .dash-filter-btn').forEach(function (b) {
                    b.classList.remove('active');
                });
                this.classList.add('active');
                activeFilter = this.dataset.filter || 'all';
                pager.refresh(true);
            });
        });

        document.querySelectorAll('#tblSetoranTerbaru tbody tr.row-clickable').forEach(function (row) {
            row.addEventListener('click', function () {
                if (this.dataset.href) {
                    window.location.href = this.dataset.href;
                }
            });
        });
    })();
</script>
@endpush
@endif
