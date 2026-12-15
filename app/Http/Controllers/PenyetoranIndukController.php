<?php

namespace App\Http\Controllers;

use App\Services\SimpleXlsxWriter as Xlsx;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PenyetoranIndukController extends Controller
{
    private function getRole()
    {
        return request()->is('ketua*') ? 'ketua' : 'pengurus';
    }

    private function getRekapBelumSetor()
    {
        return DB::table('detail_setoran as ds')
            ->join('kategori_sampah as k', 'ds.id_kategori', '=', 'k.id_kategori')
            ->whereNull('ds.id_penyetoran')
            ->select(
                'k.id_kategori',
                'k.jenis as jenis_sampah',
                'k.kelompok',
                'k.satuan',
                DB::raw('SUM(ds.total) as berat'),
                DB::raw('COUNT(ds.id_detail) as jumlah_item')
            )
            ->groupBy('k.id_kategori', 'k.jenis', 'k.kelompok', 'k.satuan')
            ->orderBy('k.jenis', 'asc')
            ->get();
    }

    public function index(Request $request)
    {
        $this->ensureAppSchema();
        $role = $this->getRole();

        $daftarPengepul = DB::table('pengepul')->orderBy('nama_pengepul')->get();

        $daftarPenyetoran = DB::table('penyetoran_induk as pi')
            ->join('pengepul as p', 'pi.id_pengepul', '=', 'p.id_pengepul')
            ->select('pi.*', 'p.nama_pengepul')
            ->orderBy('pi.tanggal_setor', 'desc')
            ->orderBy('pi.id_penyetoran', 'desc')
            ->get();

        $penyetoranIds = $daftarPenyetoran->pluck('id_penyetoran')->all();
        $detailByPenyetoran = collect();

        if (!empty($penyetoranIds)) {
            $detailByPenyetoran = DB::table('detail_setoran as ds')
                ->join('kategori_sampah as k', 'ds.id_kategori', '=', 'k.id_kategori')
                ->whereIn('ds.id_penyetoran', $penyetoranIds)
                ->select(
                    'ds.id_penyetoran',
                    'k.jenis as jenis_sampah',
                    'k.satuan',
                    DB::raw('SUM(ds.total) as berat'),
                    DB::raw('SUM(ds.harga_total) as harga_total')
                )
                ->groupBy('ds.id_penyetoran', 'k.id_kategori', 'k.jenis', 'k.satuan')
                ->orderBy('k.jenis', 'asc')
                ->get()
                ->groupBy('id_penyetoran');
        }

        foreach ($daftarPenyetoran as $row) {
            $items = ($detailByPenyetoran->get($row->id_penyetoran) ?? collect())->map(function ($d) {
                return [
                    'jenis' => $d->jenis_sampah,
                    'berat' => number_format((float) $d->berat, 2, ',', '.') . ' ' . $d->satuan,
                    'nilai' => 'Rp ' . number_format((float) $d->harga_total, 0, ',', '.'),
                ];
            })->values()->all();

            $row->detail_payload = [
                'id_penyetoran' => $row->id_penyetoran,
                'tanggal_setor' => Carbon::parse($row->tanggal_setor)->format('d/m/Y'),
                'pengepul' => $row->nama_pengepul,
                'total_berat' => number_format((float) $row->total_berat, 2, ',', '.') . ' kg',
                'total_nilai' => 'Rp ' . number_format((float) $row->total_pendapatan, 0, ',', '.'),
                'catatan' => $row->catatan ?: '-',
                'items' => $items,
            ];
        }

        $setoranBelumSetor = $this->getRekapBelumSetor();

        $totalPenyetoran = $daftarPenyetoran->count();
        $totalSampahKg = $daftarPenyetoran->where('kelompok', 'Sampah')->sum('total_berat');
        $totalMinyakL = 0;
        $totalPendapatan = $daftarPenyetoran->sum('total_pendapatan');
        $totalBelumSetorKg = $setoranBelumSetor->sum('berat');
        $jumlahBelumSetor = $setoranBelumSetor->count();
        $totalItemBelumSetor = (int) $setoranBelumSetor->sum('jumlah_item');

        return view("{$role}.penyetoran", compact(
            'daftarPengepul',
            'daftarPenyetoran',
            'setoranBelumSetor',
            'totalPenyetoran',
            'totalSampahKg',
            'totalMinyakL',
            'totalPendapatan',
            'totalBelumSetorKg',
            'jumlahBelumSetor',
            'totalItemBelumSetor'
        ));
    }

    public function exportBsi(Request $request)
    {
        $this->ensureAppSchema();
        $idPenyetoran = $request->integer('id_penyetoran');

        if ($idPenyetoran > 0) {
            $header = DB::table('penyetoran_induk as pi')
                ->join('pengepul as p', 'pi.id_pengepul', '=', 'p.id_pengepul')
                ->where('pi.id_penyetoran', $idPenyetoran)
                ->select('pi.*', 'p.nama_pengepul')
                ->first();

            if (!$header) {
                return redirect()->back()->with('error', 'Data penyetoran tidak ditemukan.');
            }

            $items = DB::table('detail_setoran as ds')
                ->join('kategori_sampah as k', 'ds.id_kategori', '=', 'k.id_kategori')
                ->where('ds.id_penyetoran', $idPenyetoran)
                ->select(
                    'k.jenis as jenis_sampah',
                    'k.satuan',
                    DB::raw('SUM(ds.total) as berat'),
                    DB::raw('SUM(ds.harga_total) as nilai')
                )
                ->groupBy('k.id_kategori', 'k.jenis', 'k.satuan')
                ->orderBy('k.jenis', 'asc')
                ->get();

            $title = 'REKAP PENYETORAN KE BANK SAMPAH INDUK';
            $tgl = Carbon::parse($header->tanggal_setor)->format('d/m/Y');
            $subtitle = "Mitra: {$header->nama_pengepul} | Tanggal Setor: {$tgl}";
            $colCount = 5;
            $widths = [6, 28, 12, 20, 22];

            $rows = [
                [['v' => $title, 's' => Xlsx::STYLE_TITLE, 'colspan' => $colCount]],
                [['v' => $subtitle, 's' => Xlsx::STYLE_SUBTITLE, 'colspan' => $colCount]],
                [],
                [
                    ['v' => 'No', 's' => Xlsx::STYLE_HEADER],
                    ['v' => 'Jenis Sampah', 's' => Xlsx::STYLE_HEADER],
                    ['v' => 'Satuan', 's' => Xlsx::STYLE_HEADER],
                    ['v' => 'Volume / Berat', 's' => Xlsx::STYLE_HEADER],
                    ['v' => 'Total Nilai (Rp)', 's' => Xlsx::STYLE_HEADER],
                ],
            ];

            foreach ($items as $i => $item) {
                $rows[] = [
                    ['v' => $i + 1, 's' => Xlsx::STYLE_TEXT_CENTER],
                    ['v' => $item->jenis_sampah, 's' => Xlsx::STYLE_TEXT_LEFT],
                    ['v' => $item->satuan, 's' => Xlsx::STYLE_TEXT_CENTER],
                    ['v' => (float) $item->berat, 's' => Xlsx::STYLE_DEC_RIGHT],
                    ['v' => (float) $item->nilai, 's' => Xlsx::STYLE_INT_BOLD_RIGHT],
                ];
            }

            if ($items->isEmpty()) {
                $rows[] = [['v' => 'Tidak ada rincian jenis sampah.', 's' => Xlsx::STYLE_TEXT_CENTER, 'colspan' => $colCount]];
            } else {
                $rows[] = [
                    ['v' => 'TOTAL', 's' => Xlsx::STYLE_TOTAL_CENTER, 'colspan' => 3],
                    ['v' => (float) $items->sum('berat'), 's' => Xlsx::STYLE_TOTAL_DEC_RIGHT],
                    ['v' => (float) $items->sum('nilai'), 's' => Xlsx::STYLE_TOTAL_INT_RIGHT],
                ];
            }

            $filename = 'Rekap_BSI_' . Carbon::parse($header->tanggal_setor)->format('Y-m-d') . '.xlsx';
            $sheetName = 'Rekap BSI';
        } else {
            $items = $this->getRekapBelumSetor();
            $title = 'DAFTAR SAMPAH SIAP DISETOR KE BANK SAMPAH INDUK';
            $subtitle = 'Rekap Per Jenis Sampah (Per Tanggal: ' . Carbon::now()->format('d/m/Y') . ')';
            $colCount = 5;
            $widths = [6, 28, 12, 22, 24];

            $rows = [
                [['v' => $title, 's' => Xlsx::STYLE_TITLE, 'colspan' => $colCount]],
                [['v' => $subtitle, 's' => Xlsx::STYLE_SUBTITLE, 'colspan' => $colCount]],
                [],
                [
                    ['v' => 'No', 's' => Xlsx::STYLE_HEADER],
                    ['v' => 'Jenis Sampah', 's' => Xlsx::STYLE_HEADER],
                    ['v' => 'Satuan', 's' => Xlsx::STYLE_HEADER],
                    ['v' => 'Berat / Volume (Silih Asih)', 's' => Xlsx::STYLE_HEADER],
                    ['v' => 'Berat Timbang BSI (Manual)', 's' => Xlsx::STYLE_HEADER],
                ],
            ];

            foreach ($items as $i => $item) {
                $rows[] = [
                    ['v' => $i + 1, 's' => Xlsx::STYLE_TEXT_CENTER],
                    ['v' => $item->jenis_sampah, 's' => Xlsx::STYLE_TEXT_LEFT],
                    ['v' => $item->satuan, 's' => Xlsx::STYLE_TEXT_CENTER],
                    ['v' => (float) $item->berat, 's' => Xlsx::STYLE_DEC_RIGHT],
                    ['v' => '', 's' => Xlsx::STYLE_TEXT_CENTER],
                ];
            }

            if ($items->isEmpty()) {
                $rows[] = [['v' => 'Tidak ada sampah yang menunggu disetor ke BSI.', 's' => Xlsx::STYLE_TEXT_CENTER, 'colspan' => $colCount]];
            } else {
                $rows[] = [
                    ['v' => 'TOTAL', 's' => Xlsx::STYLE_TOTAL_CENTER, 'colspan' => 3],
                    ['v' => (float) $items->sum('berat'), 's' => Xlsx::STYLE_TOTAL_DEC_RIGHT],
                    ['v' => '', 's' => Xlsx::STYLE_TOTAL_CENTER],
                ];
            }

            $filename = 'Daftar_Siap_Setor_BSI_' . Carbon::now()->format('Y-m-d') . '.xlsx';
            $sheetName = 'Daftar Siap Setor BSI';
        }

        $binary = Xlsx::build($rows, $widths, $sheetName);

        return response()->streamDownload(function () use ($binary) {
            echo $binary;
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'max-age=0',
        ]);
    }

    public function store(Request $request)
    {
        $this->ensureAppSchema();

        $request->validate([
            'tanggal_setor' => 'required|date',
            'id_pengepul' => 'required|integer|exists:pengepul,id_pengepul',
            'kelompok' => 'required|in:Sampah',
            'id_kategoris' => 'required|array|min:1',
            'id_kategoris.*' => 'integer|exists:kategori_sampah,id_kategori',
            'catatan' => 'nullable|string|max:500',
        ]);

        $idPengepul = (int) $request->id_pengepul;
        $tanggalSetor = $request->tanggal_setor;
        $bulan = (int) date('n', strtotime($tanggalSetor));
        $tahun = (int) date('Y', strtotime($tanggalSetor));

        $pengepul = DB::table('pengepul')->where('id_pengepul', $idPengepul)->first();
        $namaPengepul = $pengepul ? $pengepul->nama_pengepul : 'Bank Sampah Induk';

        $persenOps = $this->getActivePersenOperasional();

        $alreadyProcessed = false;
        $createdId = null;

        DB::transaction(function () use ($request, $idPengepul, $tanggalSetor, $bulan, $tahun, $namaPengepul, $persenOps, &$alreadyProcessed, &$createdId) {
            $items = DB::table('detail_setoran')
                ->whereIn('id_kategori', $request->id_kategoris)
                ->whereNull('id_penyetoran')
                ->lockForUpdate()
                ->get();

            if ($items->isEmpty()) {
                $alreadyProcessed = true;
                return;
            }

            $idPenyetoran = DB::table('penyetoran_induk')->insertGetId([
                'kelompok' => $request->kelompok,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'id_pengepul' => $idPengepul,
                'tanggal_setor' => $tanggalSetor,
                'total_berat' => 0,
                'total_pendapatan' => 0,
                'catatan' => $request->catatan,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $createdId = $idPenyetoran;

            $hargaKatalog = DB::table('harga_pengepul')
                ->where('id_pengepul', $idPengepul)
                ->pluck('harga_jual', 'id_kategori');

            foreach ($items as $item) {
                $hargaPerUnit = (float) ($hargaKatalog[$item->id_kategori] ?? 0);
                $hargaTotal = $item->total * $hargaPerUnit;

                DB::table('detail_setoran')
                    ->where('id_detail', $item->id_detail)
                    ->update([
                        'id_penyetoran' => $idPenyetoran,
                        'harga_total' => $hargaTotal,
                        'persen_operasional' => $persenOps,
                    ]);
            }

            $rekap = DB::table('detail_setoran')
                ->where('id_penyetoran', $idPenyetoran)
                ->selectRaw('SUM(total) as berat, SUM(harga_total) as rupiah')
                ->first();

            $totalPendapatan = (float) ($rekap->rupiah ?? 0);

            DB::table('penyetoran_induk')
                ->where('id_penyetoran', $idPenyetoran)
                ->update([
                    'total_berat' => $rekap->berat ?? 0,
                    'total_pendapatan' => $totalPendapatan,
                ]);
        });

        if ($alreadyProcessed) {
            return redirect()->back()->with('error', 'Setoran yang dipilih sudah disetor ke induk sebelumnya.');
        }

        return redirect()->back()
            ->with('success', "Penyetoran ke {$namaPengepul} berhasil disimpan! Data setoran terpilih telah diperbarui nilainya.")
            ->with('focus_id', $createdId);
    }
}
