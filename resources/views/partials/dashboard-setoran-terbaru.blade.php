<div class="table-card-custom">
    <div class="table-header-control">
        <h6 class="tbl-title">
            Setoran Terbaru
            <span class="fw-normal ms-1" style="font-size:0.8rem; color:#6C7E75;">({{ $bulan }})</span>
        </h6>
    </div>

    @if(count($setoran_terbaru) > 0)
    <div class="table-responsive">
        <table class="table-custom" id="tblSetoranTerbaru">
            <thead>
                <tr>
                    <th>Nasabah</th>
                    <th>Tanggal</th>
                    <th style="text-align:right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($setoran_terbaru as $s)
                <tr>
                    <td>
                        <span class="fw-bold" style="color: var(--dark);">{{ $s->nama_lingkungan }}</span>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($s->tanggal)->locale('id')->isoFormat('D MMM YY') }}</td>
                    <td style="text-align:right" class="table-amount">
                        {{ number_format($s->total_berat, 2, ',', '.') }} {{ strtolower($s->satuan) }}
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
    initSparkPagination({
        tableId: 'tblSetoranTerbaru',
        paginationId: 'setoranTerbaruPagination',
        infoId: 'setoranTerbaruInfo',
        perPage: 5,
        itemLabel: 'setoran',
        renumber: false
    });
</script>
@endpush
@endif
