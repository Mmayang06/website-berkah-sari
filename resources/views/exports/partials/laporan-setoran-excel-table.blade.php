@php
    $isVolumeOnly = (bool) ($volumeOnly ?? false);
    $colCount = $tipe === 'triwulan' ? ($isVolumeOnly ? 6 : 7) : ($isVolumeOnly ? 5 : 8);
    $bulanGroups = $tipe === 'triwulan'
        ? collect()
        : collect($groupedItems ?? collect($items)->groupBy(fn ($item) => ((int) ($item->id_lingkungan ?? 0)) . '|' . ($item->nama_lingkungan ?? '-'))
            ->map(function ($rows) {
                $first = $rows->first();
                return (object) [
                    'nama_lingkungan' => $first->nama_lingkungan ?? '-',
                    'rekening_text' => $first->rekening_text ?? '-',
                    'rows' => $rows->values(),
                    'total_berat' => (float) $rows->sum('berat'),
                    'dana_bersih' => (float) $rows->sum('dana_bersih'),
                ];
            })->values());
@endphp
<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        table { border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; }
        th { background-color: #348E38; color: #ffffff; border: 1px solid #444; padding: 8px; font-weight: bold; }
        td { border: 1px solid #999; padding: 6px; vertical-align: middle; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bg-subtotal { background-color: #F3F7F3; font-weight: bold; }
        .bg-total { background-color: #E8F5E9; font-weight: bold; }
        .title { font-size: 14pt; font-weight: bold; color: #0F4229; }
        .sub { font-size: 10pt; color: #555; }
    </style>
</head>
<body>
    <table>
        <tr>
            <td colspan="{{ $colCount }}" class="title">{{ $excelTitle }}</td>
        </tr>
        <tr>
            <td colspan="{{ $colCount }}" class="sub">Periode: {{ $labelPeriode }}</td>
        </tr>
        <tr>
            <td colspan="{{ $colCount }}"></td>
        </tr>
    </table>

    <table>
        <thead>
            @if($tipe === 'triwulan')
                <tr>
                    <th style="width: 40px;">No</th>
                    <th>Nama Nasabah</th>
                    @if($isVolumeOnly)
                        <th>{{ $namaBulan[0] }} (L)</th>
                        <th>{{ $namaBulan[1] }} (L)</th>
                        <th>{{ $namaBulan[2] }} (L)</th>
                        <th>Total Volume (L)</th>
                    @else
                        <th>{{ $namaBulan[0] }} (Rp)</th>
                        <th>{{ $namaBulan[1] }} (Rp)</th>
                        <th>{{ $namaBulan[2] }} (Rp)</th>
                        <th>Jumlah (Rp)</th>
                        <th>Rekening / Keterangan</th>
                    @endif
                </tr>
            @else
                <tr>
                    <th style="width: 40px;">No</th>
                    <th>Nama Nasabah</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>{{ $unitHeader }}</th>
                    @if(!$isVolumeOnly)
                        <th>Harga (Rp)</th>
                        <th>Total (Rp)</th>
                        <th>Rekening / Keterangan</th>
                    @endif
                </tr>
            @endif
        </thead>
        <tbody>
            @if($tipe === 'triwulan')
                @forelse($items as $i => $row)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td>{{ $row->nama_lingkungan }}</td>
                        @if($isVolumeOnly)
                            <td class="text-right">{{ number_format($row->vol_1 ?? 0, 2, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($row->vol_2 ?? 0, 2, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($row->vol_3 ?? 0, 2, ',', '.') }}</td>
                            <td class="text-right" style="font-weight: bold;">{{ number_format($row->total_berat ?? 0, 2, ',', '.') }}</td>
                        @else
                            <td class="text-right">{{ number_format($row->bulan_1, 0, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($row->bulan_2, 0, ',', '.') }}</td>
                            <td class="text-right">{{ number_format($row->bulan_3, 0, ',', '.') }}</td>
                            <td class="text-right" style="font-weight: bold;">{{ number_format($row->dana_bersih, 0, ',', '.') }}</td>
                            <td>{!! nl2br(e($row->rekening_text ?? '-')) !!}</td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $colCount }}" class="text-center">Tidak ada data untuk periode ini</td>
                    </tr>
                @endforelse
            @else
                @forelse($bulanGroups as $gIdx => $group)
                    @php
                        $detailCount = count($group->rows);
                        $hasSubtotal = $detailCount > 1;
                        $span = $detailCount + ($hasSubtotal ? 1 : 0);
                    @endphp
                    @foreach($group->rows as $rIdx => $row)
                        <tr>
                            @if($rIdx === 0)
                                <td rowspan="{{ $span }}" class="text-center" style="vertical-align: top;">{{ $gIdx + 1 }}</td>
                                <td rowspan="{{ $span }}" style="vertical-align: top; font-weight: bold;">{{ $group->nama_lingkungan }}</td>
                            @endif
                            <td class="text-center">{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
                            <td>{{ $row->jenis_sampah }}</td>
                            <td class="text-right">{{ number_format($row->berat, 2, ',', '.') }}</td>
                            @if(!$isVolumeOnly)
                                <td class="text-right">{{ number_format($row->harga_nett ?? 0, 0, ',', '.') }}</td>
                                <td class="text-right">{{ number_format($row->dana_bersih, 0, ',', '.') }}</td>
                                @if($rIdx === 0)
                                    <td rowspan="{{ $span }}" style="vertical-align: top;">{!! nl2br(e($group->rekening_text ?? '-')) !!}</td>
                                @endif
                            @endif
                        </tr>
                    @endforeach
                    @if($hasSubtotal)
                        <tr class="bg-subtotal">
                            <td colspan="2">Subtotal ({{ $detailCount }} setoran)</td>
                            <td class="text-right">{{ number_format($group->total_berat, 2, ',', '.') }}</td>
                            @if(!$isVolumeOnly)
                                <td></td>
                                <td class="text-right">{{ number_format($group->dana_bersih, 0, ',', '.') }}</td>
                            @endif
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="{{ $colCount }}" class="text-center">Tidak ada data untuk periode ini</td>
                    </tr>
                @endforelse
            @endif
        </tbody>
        @if(count($items) > 0)
        <tfoot>
            @if($tipe === 'triwulan')
                <tr class="bg-total">
                    <td colspan="2" class="text-center">TOTAL</td>
                    @if($isVolumeOnly)
                        <td class="text-right">{{ number_format($items->sum('vol_1'), 2, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($items->sum('vol_2'), 2, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($items->sum('vol_3'), 2, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($totalBerat, 2, ',', '.') }}</td>
                    @else
                        <td class="text-right">{{ number_format($items->sum('bulan_1'), 0, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($items->sum('bulan_2'), 0, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($items->sum('bulan_3'), 0, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($totalDanaBersih, 0, ',', '.') }}</td>
                        <td></td>
                    @endif
                </tr>
            @else
                <tr class="bg-total">
                    <td colspan="4" class="text-center">TOTAL</td>
                    <td class="text-right">{{ number_format($totalBerat, 2, ',', '.') }}</td>
                    @if(!$isVolumeOnly)
                        <td></td>
                        <td class="text-right">{{ number_format($totalDanaBersih, 0, ',', '.') }}</td>
                        <td></td>
                    @endif
                </tr>
            @endif
        </tfoot>
        @endif
    </table>
</body>
</html>
