<?php

namespace App\Http\Controllers;

use App\Services\SimpleXlsxWriter as Xlsx;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class LaporanController extends Controller
{
    private function getRole()
    {
        return request()->is('ketua*') ? 'ketua' : 'pengurus';
    }

    private function clampMonth($val, int $fallback): int
    {
        $m = (int) $val;
        return ($m >= 1 && $m <= 12) ? $m : $fallback;
    }

    private function clampYear($val, int $fallback): int
    {
        $y = (int) $val;
        return ($y >= 2000 && $y <= 2100) ? $y : $fallback;
    }

    private function applyPeriodFilter($query, string $dateColumn, array $params): void
    {
        if ($params['tipe'] !== 'triwulan') {
            $query->whereYear($dateColumn, $params['tahun'])
                ->whereMonth($dateColumn, $params['bulan']);
            return;
        }

        $slots = $params['periodSlots'];
        $query->where(function ($q) use ($dateColumn, $slots) {
            foreach ($slots as $slot) {
                $q->orWhere(function ($sub) use ($dateColumn, $slot) {
                    $sub->whereYear($dateColumn, $slot['tahun'])
                        ->whereMonth($dateColumn, $slot['bulan']);
                });
            }
        });
    }

    private function getFilterParams(Request $request)
    {
        $tipe = $request->get('tipe', 'bulan');
        $tahun = $this->clampYear($request->get('tahun', date('Y')), (int) date('Y'));
        $bulan = $this->clampMonth($request->get('bulan', date('n')), (int) date('n'));
        $triwulan = max(1, min(4, (int) $request->get('triwulan', ceil($bulan / 3))));
        $lingkungan = trim((string) $request->get('lingkungan', ''));

        $defM1 = ($triwulan - 1) * 3 + 1;
        $defM2 = $defM1 + 1;
        $defM3 = $defM1 + 2;

        $m1 = $this->clampMonth($request->get('m1', $defM1), $defM1);
        $m2 = $this->clampMonth($request->get('m2', $defM2), $defM2);
        $m3 = $this->clampMonth($request->get('m3', $defM3), $defM3);

        $y1 = $this->clampYear($request->get('y1', $tahun), $tahun);
        $y2 = $this->clampYear($request->get('y2', $tahun), $tahun);
        $y3 = $this->clampYear($request->get('y3', $tahun), $tahun);

        $periodSlots = [
            ['bulan' => $m1, 'tahun' => $y1],
            ['bulan' => $m2, 'tahun' => $y2],
            ['bulan' => $m3, 'tahun' => $y3],
        ];

        if ($tipe === 'triwulan') {
            $months = [$m1, $m2, $m3];
            $crossYear = count(array_unique([$y1, $y2, $y3])) > 1;
            $namaBulan = array_map(function ($slot) use ($crossYear) {
                $dt = Carbon::create($slot['tahun'], $slot['bulan'], 1)->locale('id');
                return $crossYear ? $dt->isoFormat('MMMM YYYY') : $dt->isoFormat('MMMM');
            }, $periodSlots);

            if ($crossYear) {
                $shortLabels = array_map(
                    fn ($slot) => Carbon::create($slot['tahun'], $slot['bulan'], 1)->locale('id')->isoFormat('MMM YYYY'),
                    $periodSlots
                );
                $labelPeriode = implode(', ', $shortLabels);
            } else {
                $labelPeriode = implode(', ', $namaBulan) . " {$y1}";
            }
        } else {
            $tipe = 'bulan';
            $months = [$bulan];
            $namaBulan = [Carbon::create()->month($bulan)->locale('id')->isoFormat('MMMM')];
            $labelPeriode = "Bulan {$namaBulan[0]} {$tahun}";
        }

        return compact(
            'tipe', 'tahun', 'bulan', 'triwulan', 'lingkungan',
            'months', 'namaBulan', 'labelPeriode',
            'm1', 'm2', 'm3', 'y1', 'y2', 'y3', 'periodSlots'
        );
    }

    private function fetchTabunganByLingkungan($items, array $slots)
    {
        if (!Schema::hasTable('tabungan_lingkungan')) {
            return collect();
        }

        $lingkIds = $items->pluck('id_lingkungan')
            ->filter(fn ($id) => (int) $id > 0)
            ->unique()
            ->values();

        if ($lingkIds->isEmpty()) {
            return collect();
        }

        return DB::table('tabungan_lingkungan')
            ->whereIn('id_lingkungan', $lingkIds)
            ->where(function ($q) use ($slots) {
                foreach ($slots as $slot) {
                    $q->orWhere(function ($sub) use ($slot) {
                        $sub->where('tahun', $slot['tahun'])->where('bulan', $slot['bulan']);
                    });
                }
            })
            ->orderByDesc('updated_at')
            ->get()
            ->groupBy('id_lingkungan');
    }

    private function attachRekeningInfo(object $item, $tbRows): void
    {
        $tfRow = $tbRows->firstWhere('status', 'Ditransfer');
        $statuses = $tbRows->pluck('status')->filter()->unique()->values();

        if ($tfRow) {
            $rekLines = $this->formatRekeningLines(
                $tfRow->no_rekening ?? $item->no_rekening ?? null,
                $tfRow->bank_rekening ?? $item->bank_rekening ?? null,
                $tfRow->atas_nama_rekening ?? $item->atas_nama_rekening ?? null
            );
            $item->rekening_lines = !empty($rekLines) ? $rekLines : ['Ditransfer'];
            $item->rekening_is_account = !empty($rekLines);
        } elseif ($statuses->isNotEmpty()) {
            $item->rekening_lines = [$statuses->implode(' / ')];
            $item->rekening_is_account = false;
        } else {
            $rekLines = $this->formatRekeningLines(
                $item->no_rekening ?? null,
                $item->bank_rekening ?? null,
                $item->atas_nama_rekening ?? null
            );
            if (!empty($rekLines)) {
                $item->rekening_lines = $rekLines;
                $item->rekening_is_account = true;
            } elseif (($item->tipe_nasabah ?? 'lingkungan') === 'individu') {
                $item->rekening_lines = ['Individual'];
                $item->rekening_is_account = false;
            } else {
                $item->rekening_lines = ['-'];
                $item->rekening_is_account = false;
            }
        }

        $item->rekening_text = implode("\n", $item->rekening_lines);
    }

    private function getLaporanSetoranData($kelompok, $params)
    {
        $this->ensureAppSchema();
        $activePersen = $this->getActivePersenOperasional();
        $tipe = $params['tipe'];
        $lingkungan = $params['lingkungan'];

        if ($tipe === 'triwulan') {
            [$s1, $s2, $s3] = $params['periodSlots'];

            $baseQuery = function () use ($kelompok, $params, $lingkungan) {
                $q = DB::table('setoran_sampah as s')
                    ->join('donatur as d', 's.id_donatur', '=', 'd.id_donatur')
                    ->leftJoin('lingkungan as l', 'd.id_lingkungan', '=', 'l.id_lingkungan')
                    ->join('detail_setoran as ds', 's.id_setoran', '=', 'ds.id_setoran')
                    ->join('kategori_sampah as k', 'ds.id_kategori', '=', 'k.id_kategori')
                    ->where('k.kelompok', $kelompok);

                $this->applyPeriodFilter($q, 's.tanggal', $params);

                if (!empty($lingkungan)) {
                    $q->where('l.nama_lingkungan', $lingkungan);
                }

                return $q;
            };

            $slotCols = [];
            foreach ([$s1, $s2, $s3] as $idx => $slot) {
                $n = $idx + 1;
                $cond = "YEAR(s.tanggal) = {$slot['tahun']} AND MONTH(s.tanggal) = {$slot['bulan']}";
                $slotCols[] = DB::raw("SUM(CASE WHEN {$cond} THEN ds.harga_total ELSE 0 END) as kotor_{$n}");
                $slotCols[] = DB::raw("ROUND(SUM(CASE WHEN {$cond} THEN ds.harga_total * COALESCE(ds.persen_operasional, 10) / 100 ELSE 0 END), 0) as pot_{$n}");
                $slotCols[] = DB::raw("SUM(CASE WHEN {$cond} THEN ds.total ELSE 0 END) as vol_{$n}");
            }

            $nasabahExpr = 'COALESCE(l.nama_lingkungan, d.nama_donatur, "-")';

            $items = $baseQuery()->select(array_merge([
                DB::raw('COALESCE(l.id_lingkungan, 0) as id_lingkungan'),
                DB::raw("{$nasabahExpr} as nama_lingkungan"),
                DB::raw('COALESCE(l.tipe, "lingkungan") as tipe_nasabah'),
                'l.no_rekening',
                'l.bank_rekening',
                'l.atas_nama_rekening',
            ], $slotCols, [
                DB::raw('SUM(ds.harga_total) as total_nilai'),
                DB::raw('SUM(ds.total) as total_berat'),
                DB::raw($this->sqlPotonganSumExpr('ds.harga_total', 'ds.persen_operasional') . ' as potongan_ops'),
                DB::raw('MIN(CASE WHEN ds.harga_total > 0 THEN COALESCE(ds.persen_operasional, 10) END) as min_persen'),
                DB::raw('MAX(CASE WHEN ds.harga_total > 0 THEN COALESCE(ds.persen_operasional, 10) END) as max_persen'),
            ]))
            ->groupBy(
                DB::raw('COALESCE(l.id_lingkungan, 0)'),
                DB::raw($nasabahExpr),
                DB::raw('COALESCE(l.tipe, "lingkungan")'),
                'l.no_rekening',
                'l.bank_rekening',
                'l.atas_nama_rekening'
            )
            ->orderBy('nama_lingkungan', 'asc')
            ->get();

            $tabunganByLingk = $this->fetchTabunganByLingkungan($items, $params['periodSlots']);

            $persenValues = collect();
            foreach ($items as $item) {
                $item->bulan_1 = max(0, (float) $item->kotor_1 - (float) $item->pot_1);
                $item->bulan_2 = max(0, (float) $item->kotor_2 - (float) $item->pot_2);
                $item->bulan_3 = max(0, (float) $item->kotor_3 - (float) $item->pot_3);
                $item->vol_1 = (float) $item->vol_1;
                $item->vol_2 = (float) $item->vol_2;
                $item->vol_3 = (float) $item->vol_3;
                $item->dana_bersih = $item->bulan_1 + $item->bulan_2 + $item->bulan_3;

                $this->attachRekeningInfo($item, $tabunganByLingk->get((int) $item->id_lingkungan, collect()));

                if ($item->min_persen !== null) {
                    $persenValues->push($item->min_persen);
                    $persenValues->push($item->max_persen);
                }
            }

            $totalBerat = $items->sum('total_berat');
            $totalVol1 = (float) $items->sum('vol_1');
            $totalVol2 = (float) $items->sum('vol_2');
            $totalVol3 = (float) $items->sum('vol_3');
            $totalNilai = $items->sum('total_nilai');
            $potonganOperasional = (float) $items->sum('potongan_ops');
            $totalDanaBersih = (float) $items->sum('dana_bersih');
            $totalDonatur = $items->pluck('nama_lingkungan')->unique()->count();
            $persenPeriode = $this->describePeriodPersen($persenValues, $activePersen);

            return compact('items', 'totalBerat', 'totalVol1', 'totalVol2', 'totalVol3', 'totalNilai', 'potonganOperasional', 'totalDanaBersih', 'totalDonatur', 'persenPeriode', 'activePersen');
        } else {
            $query = DB::table('setoran_sampah as s')
                ->join('donatur as d', 's.id_donatur', '=', 'd.id_donatur')
                ->leftJoin('lingkungan as l', 'd.id_lingkungan', '=', 'l.id_lingkungan')
                ->join('detail_setoran as ds', 's.id_setoran', '=', 'ds.id_setoran')
                ->join('kategori_sampah as k', 'ds.id_kategori', '=', 'k.id_kategori')
                ->leftJoin('penyetoran_induk as pi', 'ds.id_penyetoran', '=', 'pi.id_penyetoran')
                ->leftJoin('pengepul as p', 'pi.id_pengepul', '=', 'p.id_pengepul')
                ->where('k.kelompok', $kelompok);

            $this->applyPeriodFilter($query, 's.tanggal', $params);

            if (!empty($lingkungan)) {
                $query->where('l.nama_lingkungan', $lingkungan);
            }

            $items = $query->select(
                's.id_setoran',
                's.tanggal',
                'd.nama_donatur',
                DB::raw('COALESCE(l.id_lingkungan, 0) as id_lingkungan'),
                DB::raw('COALESCE(l.nama_lingkungan, d.nama_donatur, "-") as nama_lingkungan'),
                DB::raw('COALESCE(l.tipe, "lingkungan") as tipe_nasabah'),
                'l.no_rekening',
                'l.bank_rekening',
                'l.atas_nama_rekening',
                'k.jenis as jenis_sampah',
                'k.satuan',
                'ds.total as berat',
                'ds.harga_total as total_nilai',
                DB::raw('ROUND(ds.harga_total * COALESCE(ds.persen_operasional, 10) / 100, 0) as potongan_ops'),
                DB::raw('COALESCE(ds.persen_operasional, 10) as persen_operasional'),
                'ds.id_penyetoran',
                'p.nama_pengepul as nama_mitra'
            )
            ->orderBy('nama_lingkungan', 'asc')
            ->orderBy('s.tanggal', 'desc')
            ->orderBy('s.id_setoran', 'desc')
            ->get();

            $tabunganByLingk = $this->fetchTabunganByLingkungan($items, [
                ['tahun' => $params['tahun'], 'bulan' => $params['bulan']],
            ]);

            $persenValues = collect();
            foreach ($items as $item) {
                $hasVal = $item->id_penyetoran && $item->total_nilai > 0;
                $item->dana_bersih = $hasVal
                    ? max(0, (float) $item->total_nilai - (float) $item->potongan_ops)
                    : 0;
                $item->harga_nett = ($hasVal && (float) $item->berat > 0)
                    ? round($item->dana_bersih / (float) $item->berat, 0)
                    : 0;
                $this->attachRekeningInfo($item, $tabunganByLingk->get((int) $item->id_lingkungan, collect()));
                if ($hasVal) {
                    $persenValues->push($item->persen_operasional);
                }
            }

            $groupedItems = $this->groupSetoranByNasabah($items);

            $totalBerat = $items->sum('berat');
            $totalNilai = $items->sum('total_nilai');
            $potonganOperasional = (float) $items->sum('potongan_ops');
            $totalDanaBersih = (float) $items->sum('dana_bersih');
            $totalDonatur = $groupedItems->count();
            $persenPeriode = $this->describePeriodPersen($persenValues, $activePersen);

            return compact('items', 'groupedItems', 'totalBerat', 'totalNilai', 'potonganOperasional', 'totalDanaBersih', 'totalDonatur', 'persenPeriode', 'activePersen');
        }
    }

    private function groupSetoranByNasabah($items)
    {
        return collect($items)
            ->groupBy(fn ($item) => ((int) ($item->id_lingkungan ?? 0)) . '|' . ($item->nama_lingkungan ?? '-'))
            ->map(function ($rows) {
                $first = $rows->first();
                return (object) [
                    'id_lingkungan' => (int) ($first->id_lingkungan ?? 0),
                    'nama_lingkungan' => $first->nama_lingkungan ?? '-',
                    'tipe_nasabah' => $first->tipe_nasabah ?? 'lingkungan',
                    'rekening_lines' => $first->rekening_lines ?? ['-'],
                    'rekening_is_account' => $first->rekening_is_account ?? false,
                    'rekening_text' => $first->rekening_text ?? '-',
                    'rows' => $rows->values(),
                    'total_berat' => (float) $rows->sum('berat'),
                    'dana_bersih' => (float) $rows->sum('dana_bersih'),
                ];
            })
            ->values();
    }

    private function getLaporanOperasionalData($params)
    {
        $this->ensureAppSchema();
        $activePersen = $this->getActivePersenOperasional();
        $tipe = $params['tipe'];

        $penjualanQuery = DB::table('detail_setoran as ds')
            ->join('setoran_sampah as s', 'ds.id_setoran', '=', 's.id_setoran');
        $this->applyPeriodFilter($penjualanQuery, 's.tanggal', $params);

        $opsQuery = DB::table('biaya_operasional');
        $this->applyPeriodFilter($opsQuery, 'tanggal_keluar', $params);

        if ($tipe === 'triwulan') {
            [$s1, $s2, $s3] = $params['periodSlots'];

            $items = $opsQuery
                ->select(
                    'keterangan',
                    DB::raw("SUM(CASE WHEN YEAR(tanggal_keluar) = {$s1['tahun']} AND MONTH(tanggal_keluar) = {$s1['bulan']} THEN biaya_keluar ELSE 0 END) as bulan_1"),
                    DB::raw("SUM(CASE WHEN YEAR(tanggal_keluar) = {$s2['tahun']} AND MONTH(tanggal_keluar) = {$s2['bulan']} THEN biaya_keluar ELSE 0 END) as bulan_2"),
                    DB::raw("SUM(CASE WHEN YEAR(tanggal_keluar) = {$s3['tahun']} AND MONTH(tanggal_keluar) = {$s3['bulan']} THEN biaya_keluar ELSE 0 END) as bulan_3"),
                    DB::raw('SUM(biaya_keluar) as total_biaya'),
                    DB::raw('COUNT(*) as total_transaksi')
                )
                ->groupBy('keterangan')
                ->orderBy('keterangan', 'asc')
                ->get();

            $totalBiaya = $items->sum('total_biaya');
            $totalTransaksi = $items->sum('total_transaksi');
        } else {
            $items = $opsQuery
                ->select('id_biaya', 'tanggal_keluar', 'biaya_keluar', 'keterangan')
                ->orderBy('tanggal_keluar', 'desc')
                ->orderBy('id_biaya', 'desc')
                ->get();

            $totalBiaya = $items->sum('biaya_keluar');
            $totalTransaksi = $items->count();
        }

        $aggPenjualan = $penjualanQuery->selectRaw('
            COALESCE(' . $this->sqlPotonganSumExpr('ds.harga_total', 'ds.persen_operasional') . ', 0) as total_potongan,
            MIN(CASE WHEN ds.harga_total > 0 THEN COALESCE(ds.persen_operasional, 10) END) as min_persen,
            MAX(CASE WHEN ds.harga_total > 0 THEN COALESCE(ds.persen_operasional, 10) END) as max_persen
        ')->first();

        $danaOperasional = $aggPenjualan ? (float) $aggPenjualan->total_potongan : 0.0;
        $sisaOperasional = $danaOperasional - $totalBiaya;

        $persenValues = ($aggPenjualan && $aggPenjualan->min_persen !== null)
            ? [$aggPenjualan->min_persen, $aggPenjualan->max_persen]
            : [];
        $persenPeriode = $this->describePeriodPersen($persenValues, $activePersen);
        $activePersenFormatted = $this->formatPersen($activePersen);

        return compact(
            'items',
            'totalBiaya',
            'totalTransaksi',
            'danaOperasional',
            'sisaOperasional',
            'persenPeriode',
            'activePersen',
            'activePersenFormatted'
        );
    }

    public function bankSampah(Request $request)
    {
        $params = $this->getFilterParams($request);
        $data = $this->getLaporanSetoranData('Sampah', $params);
        $role = $this->getRole();
        $daftarLingkungan = DB::table('lingkungan')
            ->whereNotNull('nama_lingkungan')
            ->where('nama_lingkungan', '<>', '')
            ->orderBy('nama_lingkungan')
            ->pluck('nama_lingkungan');

        $activeTab = ($role === 'ketua' && $request->get('tab') === 'penyaluran') ? 'penyaluran' : 'laporan';
        $penyaluranData = $role === 'ketua'
            ? app(TabunganLingkunganController::class)->buildIndexData($request)
            : [];

        return view("{$role}.laporan-bank-sampah", array_merge(
            $params,
            $data,
            compact('daftarLingkungan', 'activeTab', 'penyaluranData')
        ));
    }

    public function minyakJelantah(Request $request)
    {
        $params = $this->getFilterParams($request);
        $data = $this->getLaporanSetoranData('Minyak Jelantah', $params);
        $role = $this->getRole();
        $daftarLingkungan = DB::table('lingkungan')
            ->whereNotNull('nama_lingkungan')
            ->where('nama_lingkungan', '<>', '')
            ->orderBy('nama_lingkungan')
            ->pluck('nama_lingkungan');

        return view("{$role}.laporan-minyak-jelantah", array_merge($params, $data, compact('daftarLingkungan')));
    }

    public function operasional(Request $request)
    {
        $params = $this->getFilterParams($request);
        $data = $this->getLaporanOperasionalData($params);
        $role = $this->getRole();

        return view("{$role}.laporan-operasional", array_merge($params, $data));
    }

    public function storeOperasional(Request $request)
    {
        $request->validate([
            'tanggal_keluar' => 'required|date',
            'biaya_keluar' => 'required|numeric|min:0',
            'keterangan' => 'required|string',
        ]);

        $id = DB::table('biaya_operasional')->insertGetId([
            'id_user' => auth()->id() ?? 1,
            'tanggal_keluar' => $request->tanggal_keluar,
            'biaya_keluar' => $request->biaya_keluar,
            'keterangan' => $request->keterangan,
        ]);

        return back()
            ->with('success', 'Pengeluaran berhasil ditambahkan')
            ->with('focus_id', $id);
    }

    public function updatePersenOperasional(Request $request)
    {
        $this->ensureAppSchema();

        $validated = $request->validate([
            'persen_operasional' => 'required|numeric|min:0|max:100',
        ], [
            'persen_operasional.required' => 'Persentase operasional wajib diisi.',
            'persen_operasional.numeric' => 'Persentase operasional harus berupa angka.',
            'persen_operasional.min' => 'Persentase operasional minimal 0%.',
            'persen_operasional.max' => 'Persentase operasional maksimal 100%.',
        ]);

        $persen = round((float) $validated['persen_operasional'], 2);
        $rawValue = rtrim(rtrim(number_format($persen, 2, '.', ''), '0'), '.');

        if (DB::table('pengaturan')->where('key', 'persen_operasional')->exists()) {
            DB::table('pengaturan')
                ->where('key', 'persen_operasional')
                ->update([
                    'value' => $rawValue,
                    'updated_at' => now(),
                ]);
        } else {
            DB::table('pengaturan')->insert([
                'key' => 'persen_operasional',
                'value' => $rawValue,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back()->with(
            'success',
            'Persentase biaya operasional aktif diperbarui menjadi ' . $this->formatPersen($persen) . '% untuk penyetoran berikutnya.'
        );
    }

    private function buildSetoranExportRows(string $title, string $unitHeader, array $params, array $data, bool $volumeOnly = false): array
    {
        $isTriwulan = $params['tipe'] === 'triwulan';
        $colCount = $isTriwulan ? ($volumeOnly ? 6 : 7) : ($volumeOnly ? 5 : 8);
        $rows = [
            [['v' => $title, 's' => Xlsx::STYLE_TITLE, 'colspan' => $colCount]],
            [['v' => 'Periode: ' . $params['labelPeriode'], 's' => Xlsx::STYLE_SUBTITLE, 'colspan' => $colCount]],
            [],
        ];

        if ($isTriwulan) {
            if ($volumeOnly) {
                $rows[] = [
                    ['v' => 'No', 's' => Xlsx::STYLE_HEADER],
                    ['v' => 'Nama Nasabah', 's' => Xlsx::STYLE_HEADER],
                    ['v' => $params['namaBulan'][0] . ' (L)', 's' => Xlsx::STYLE_HEADER],
                    ['v' => $params['namaBulan'][1] . ' (L)', 's' => Xlsx::STYLE_HEADER],
                    ['v' => $params['namaBulan'][2] . ' (L)', 's' => Xlsx::STYLE_HEADER],
                    ['v' => 'Total Volume (L)', 's' => Xlsx::STYLE_HEADER],
                ];
                $widths = [6, 26, 16, 16, 16, 18];

                foreach ($data['items'] as $i => $row) {
                    $rows[] = [
                        ['v' => $i + 1, 's' => Xlsx::STYLE_TEXT_CENTER],
                        ['v' => $row->nama_lingkungan, 's' => Xlsx::STYLE_TEXT_LEFT],
                        ['v' => (float) ($row->vol_1 ?? 0), 's' => Xlsx::STYLE_DEC_RIGHT],
                        ['v' => (float) ($row->vol_2 ?? 0), 's' => Xlsx::STYLE_DEC_RIGHT],
                        ['v' => (float) ($row->vol_3 ?? 0), 's' => Xlsx::STYLE_DEC_RIGHT],
                        ['v' => (float) ($row->total_berat ?? 0), 's' => Xlsx::STYLE_TOTAL_DEC_RIGHT],
                    ];
                }

                if (count($data['items']) === 0) {
                    $rows[] = [['v' => 'Tidak ada data untuk periode ini', 's' => Xlsx::STYLE_TEXT_CENTER, 'colspan' => $colCount]];
                } else {
                    $rows[] = [
                        ['v' => 'TOTAL', 's' => Xlsx::STYLE_TOTAL_CENTER, 'colspan' => 2],
                        ['v' => (float) $data['items']->sum('vol_1'), 's' => Xlsx::STYLE_TOTAL_DEC_RIGHT],
                        ['v' => (float) $data['items']->sum('vol_2'), 's' => Xlsx::STYLE_TOTAL_DEC_RIGHT],
                        ['v' => (float) $data['items']->sum('vol_3'), 's' => Xlsx::STYLE_TOTAL_DEC_RIGHT],
                        ['v' => (float) $data['totalBerat'], 's' => Xlsx::STYLE_TOTAL_DEC_RIGHT],
                    ];
                }

                return [$rows, $widths];
            }

            $rows[] = [
                ['v' => 'No', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Nama Nasabah', 's' => Xlsx::STYLE_HEADER],
                ['v' => $params['namaBulan'][0] . ' (Rp)', 's' => Xlsx::STYLE_HEADER],
                ['v' => $params['namaBulan'][1] . ' (Rp)', 's' => Xlsx::STYLE_HEADER],
                ['v' => $params['namaBulan'][2] . ' (Rp)', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Jumlah (Rp)', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Rekening / Keterangan', 's' => Xlsx::STYLE_HEADER],
            ];
            $widths = [6, 26, 16, 16, 16, 18, 28];

            foreach ($data['items'] as $i => $row) {
                $rows[] = [
                    ['v' => $i + 1, 's' => Xlsx::STYLE_TEXT_CENTER],
                    ['v' => $row->nama_lingkungan, 's' => Xlsx::STYLE_TEXT_LEFT],
                    ['v' => (float) $row->bulan_1, 's' => Xlsx::STYLE_INT_RIGHT],
                    ['v' => (float) $row->bulan_2, 's' => Xlsx::STYLE_INT_RIGHT],
                    ['v' => (float) $row->bulan_3, 's' => Xlsx::STYLE_INT_RIGHT],
                    ['v' => (float) $row->dana_bersih, 's' => Xlsx::STYLE_INT_BOLD_RIGHT],
                    ['v' => $row->rekening_text ?? '-', 's' => Xlsx::STYLE_TEXT_WRAP_LEFT],
                ];
            }

            if (count($data['items']) === 0) {
                $rows[] = [['v' => 'Tidak ada data untuk periode ini', 's' => Xlsx::STYLE_TEXT_CENTER, 'colspan' => $colCount]];
            } else {
                $rows[] = [
                    ['v' => 'TOTAL', 's' => Xlsx::STYLE_TOTAL_CENTER, 'colspan' => 2],
                    ['v' => (float) $data['items']->sum('bulan_1'), 's' => Xlsx::STYLE_TOTAL_INT_RIGHT],
                    ['v' => (float) $data['items']->sum('bulan_2'), 's' => Xlsx::STYLE_TOTAL_INT_RIGHT],
                    ['v' => (float) $data['items']->sum('bulan_3'), 's' => Xlsx::STYLE_TOTAL_INT_RIGHT],
                    ['v' => (float) $data['totalDanaBersih'], 's' => Xlsx::STYLE_TOTAL_INT_RIGHT],
                    ['v' => '', 's' => Xlsx::STYLE_TOTAL_CENTER],
                ];
            }

            return [$rows, $widths];
        }

        if ($volumeOnly) {
            $rows[] = [
                ['v' => 'No', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Nama Nasabah', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Tanggal', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Jenis', 's' => Xlsx::STYLE_HEADER],
                ['v' => $unitHeader, 's' => Xlsx::STYLE_HEADER],
            ];
            $widths = [6, 24, 14, 18, 16];
        } else {
            $rows[] = [
                ['v' => 'No', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Nama Nasabah', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Tanggal', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Jenis', 's' => Xlsx::STYLE_HEADER],
                ['v' => $unitHeader, 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Harga (Rp)', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Total (Rp)', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Rekening / Keterangan', 's' => Xlsx::STYLE_HEADER],
            ];
            $widths = [6, 24, 14, 18, 16, 16, 18, 28];
        }

        $grouped = $data['groupedItems'] ?? $this->groupSetoranByNasabah($data['items']);

        foreach ($grouped as $gIdx => $group) {
            $detailCount = count($group->rows);
            $hasSubtotal = $detailCount > 1;
            $span = $detailCount + ($hasSubtotal ? 1 : 0);

            foreach ($group->rows as $rIdx => $row) {
                $excelRow = [];
                if ($rIdx === 0) {
                    $excelRow[] = ['v' => $gIdx + 1, 's' => Xlsx::STYLE_TEXT_CENTER, 'rowspan' => $span];
                    $excelRow[] = ['v' => $group->nama_lingkungan, 's' => Xlsx::STYLE_TEXT_BOLD_LEFT, 'rowspan' => $span];
                }
                $excelRow[] = ['v' => Carbon::parse($row->tanggal)->format('d/m/Y'), 's' => Xlsx::STYLE_TEXT_CENTER];
                $excelRow[] = ['v' => $row->jenis_sampah, 's' => Xlsx::STYLE_TEXT_LEFT];
                $excelRow[] = ['v' => (float) $row->berat, 's' => Xlsx::STYLE_DEC_RIGHT];
                if (!$volumeOnly) {
                    $excelRow[] = ['v' => (float) ($row->harga_nett ?? 0), 's' => Xlsx::STYLE_INT_RIGHT];
                    $excelRow[] = ['v' => (float) $row->dana_bersih, 's' => Xlsx::STYLE_INT_BOLD_RIGHT];
                    if ($rIdx === 0) {
                        $excelRow[] = ['v' => $group->rekening_text ?? '-', 's' => Xlsx::STYLE_TEXT_WRAP_LEFT, 'rowspan' => $span];
                    }
                }
                $rows[] = $excelRow;
            }

            if ($hasSubtotal) {
                $subRow = [
                    ['v' => 'Subtotal (' . $detailCount . ' setoran)', 's' => Xlsx::STYLE_INFO_LABEL, 'colspan' => 2],
                    ['v' => (float) $group->total_berat, 's' => Xlsx::STYLE_TOTAL_DEC_RIGHT],
                ];
                if (!$volumeOnly) {
                    $subRow[] = ['v' => '', 's' => Xlsx::STYLE_INFO_LABEL];
                    $subRow[] = ['v' => (float) $group->dana_bersih, 's' => Xlsx::STYLE_TOTAL_INT_RIGHT];
                }
                $rows[] = $subRow;
            }
        }

        if (count($grouped) === 0) {
            $rows[] = [['v' => 'Tidak ada data untuk periode ini', 's' => Xlsx::STYLE_TEXT_CENTER, 'colspan' => $colCount]];
        } elseif ($volumeOnly) {
            $rows[] = [
                ['v' => 'TOTAL', 's' => Xlsx::STYLE_TOTAL_CENTER, 'colspan' => 4],
                ['v' => (float) $data['totalBerat'], 's' => Xlsx::STYLE_TOTAL_DEC_RIGHT],
            ];
        } else {
            $rows[] = [
                ['v' => 'TOTAL', 's' => Xlsx::STYLE_TOTAL_CENTER, 'colspan' => 4],
                ['v' => (float) $data['totalBerat'], 's' => Xlsx::STYLE_TOTAL_DEC_RIGHT],
                ['v' => '', 's' => Xlsx::STYLE_TOTAL_CENTER],
                ['v' => (float) $data['totalDanaBersih'], 's' => Xlsx::STYLE_TOTAL_INT_RIGHT],
                ['v' => '', 's' => Xlsx::STYLE_TOTAL_CENTER],
            ];
        }

        return [$rows, $widths];
    }

    public function exportBankSampah(Request $request)
    {
        $params = $this->getFilterParams($request);
        $data = $this->getLaporanSetoranData('Sampah', $params);
        [$rows, $widths] = $this->buildSetoranExportRows('REKAP DANA NASABAH SILIH ASIH', 'Berat (kg)', $params, $data);

        return $this->downloadXlsx('Laporan_Dana_Nasabah', $params['labelPeriode'], $rows, $widths, 'Dana Nasabah');
    }

    public function exportMinyakJelantah(Request $request)
    {
        $params = $this->getFilterParams($request);
        $data = $this->getLaporanSetoranData('Minyak Jelantah', $params);
        [$rows, $widths] = $this->buildSetoranExportRows('REKAP MINYAK JELANTAH SILIH ASIH', 'Volume (Liter)', $params, $data, true);

        return $this->downloadXlsx('Laporan_Minyak_Jelantah', $params['labelPeriode'], $rows, $widths, 'Minyak Jelantah');
    }

    public function exportOperasional(Request $request)
    {
        $params = $this->getFilterParams($request);
        $data = $this->getLaporanOperasionalData($params);
        $isTriwulan = $params['tipe'] === 'triwulan';
        $colCount = $isTriwulan ? 6 : 4;

        $rows = [
            [['v' => 'REKAP BIAYA OPERASIONAL SILIH ASIH', 's' => Xlsx::STYLE_TITLE, 'colspan' => $colCount]],
            [['v' => 'Periode: ' . $params['labelPeriode'], 's' => Xlsx::STYLE_SUBTITLE, 'colspan' => $colCount]],
            [],
            [
                ['v' => 'Dana Biaya Operasional (' . $data['persenPeriode']['ops'] . ')', 's' => Xlsx::STYLE_INFO_LABEL, 'colspan' => $colCount - 1],
                ['v' => (float) $data['danaOperasional'], 's' => Xlsx::STYLE_INFO_INT],
            ],
            [
                ['v' => 'Total Pengeluaran', 's' => Xlsx::STYLE_INFO_LABEL, 'colspan' => $colCount - 1],
                ['v' => (float) $data['totalBiaya'], 's' => Xlsx::STYLE_INFO_INT],
            ],
            [
                ['v' => 'Sisa Dana Operasional', 's' => Xlsx::STYLE_INFO_LABEL, 'colspan' => $colCount - 1],
                ['v' => (float) $data['sisaOperasional'], 's' => Xlsx::STYLE_INFO_INT],
            ],
            [],
        ];

        if ($isTriwulan) {
            $rows[] = [
                ['v' => 'No', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Keterangan Pengeluaran', 's' => Xlsx::STYLE_HEADER],
                ['v' => $params['namaBulan'][0] . ' (Rp)', 's' => Xlsx::STYLE_HEADER],
                ['v' => $params['namaBulan'][1] . ' (Rp)', 's' => Xlsx::STYLE_HEADER],
                ['v' => $params['namaBulan'][2] . ' (Rp)', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Jumlah Total (Rp)', 's' => Xlsx::STYLE_HEADER],
            ];
            $widths = [6, 36, 18, 18, 18, 20];

            foreach ($data['items'] as $i => $row) {
                $rows[] = [
                    ['v' => $i + 1, 's' => Xlsx::STYLE_TEXT_CENTER],
                    ['v' => $row->keterangan, 's' => Xlsx::STYLE_TEXT_LEFT],
                    ['v' => (float) $row->bulan_1, 's' => Xlsx::STYLE_INT_RIGHT],
                    ['v' => (float) $row->bulan_2, 's' => Xlsx::STYLE_INT_RIGHT],
                    ['v' => (float) $row->bulan_3, 's' => Xlsx::STYLE_INT_RIGHT],
                    ['v' => (float) $row->total_biaya, 's' => Xlsx::STYLE_INT_BOLD_RIGHT],
                ];
            }

            if (count($data['items']) === 0) {
                $rows[] = [['v' => 'Tidak ada data untuk periode ini', 's' => Xlsx::STYLE_TEXT_CENTER, 'colspan' => 6]];
            } else {
                $rows[] = [
                    ['v' => 'TOTAL', 's' => Xlsx::STYLE_TOTAL_CENTER, 'colspan' => 2],
                    ['v' => (float) $data['items']->sum('bulan_1'), 's' => Xlsx::STYLE_TOTAL_INT_RIGHT],
                    ['v' => (float) $data['items']->sum('bulan_2'), 's' => Xlsx::STYLE_TOTAL_INT_RIGHT],
                    ['v' => (float) $data['items']->sum('bulan_3'), 's' => Xlsx::STYLE_TOTAL_INT_RIGHT],
                    ['v' => (float) $data['totalBiaya'], 's' => Xlsx::STYLE_TOTAL_INT_RIGHT],
                ];
            }
        } else {
            $rows[] = [
                ['v' => 'No', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Tanggal Pengeluaran', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Keterangan', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Biaya Keluar (Rp)', 's' => Xlsx::STYLE_HEADER],
            ];
            $widths = [6, 20, 42, 20];

            foreach ($data['items'] as $i => $row) {
                $rows[] = [
                    ['v' => $i + 1, 's' => Xlsx::STYLE_TEXT_CENTER],
                    ['v' => Carbon::parse($row->tanggal_keluar)->format('d/m/Y'), 's' => Xlsx::STYLE_TEXT_CENTER],
                    ['v' => $row->keterangan, 's' => Xlsx::STYLE_TEXT_LEFT],
                    ['v' => (float) $row->biaya_keluar, 's' => Xlsx::STYLE_INT_RIGHT],
                ];
            }

            if (count($data['items']) === 0) {
                $rows[] = [['v' => 'Tidak ada data untuk periode ini', 's' => Xlsx::STYLE_TEXT_CENTER, 'colspan' => 4]];
            } else {
                $rows[] = [
                    ['v' => 'TOTAL', 's' => Xlsx::STYLE_TOTAL_CENTER, 'colspan' => 3],
                    ['v' => (float) $data['totalBiaya'], 's' => Xlsx::STYLE_TOTAL_INT_RIGHT],
                ];
            }
        }

        return $this->downloadXlsx('Laporan_Operasional', $params['labelPeriode'], $rows, $widths, 'Biaya Operasional');
    }

    private function getRekonsiliasiData($bulan, $tahun)
    {
        $this->ensureAppSchema();
        $activePersen = $this->getActivePersenOperasional();

        if (!Schema::hasTable('tabungan_lingkungan')) {
            Schema::create('tabungan_lingkungan', function ($table) {
                $table->id('id_tabungan');
                $table->unsignedBigInteger('id_lingkungan');
                $table->integer('bulan');
                $table->integer('tahun');
                $table->decimal('nominal', 15, 2)->default(0);
                $table->string('status', 20)->default('Ditabung');
                $table->timestamps();
            });
        }

        $namaBulan = Carbon::create()->month($bulan)->locale('id')->isoFormat('MMMM');
        $labelPeriode = "Bulan {$namaBulan} {$tahun}";

        $tglAwalBulan = Carbon::create($tahun, $bulan, 1)->startOfMonth()->toDateString();
        $tglAkhirBulan = Carbon::create($tahun, $bulan, 1)->endOfMonth()->toDateString();

        // saldo kas sebelum bulan yang dipilih
        $pemasukanLalu = (float) DB::table('setoran_sampah as s')
            ->join('detail_setoran as ds', 's.id_setoran', '=', 'ds.id_setoran')
            ->where('s.tanggal', '<', $tglAwalBulan)
            ->sum('ds.harga_total');

        $opsLalu = (float) DB::table('biaya_operasional')
            ->where('tanggal_keluar', '<', $tglAwalBulan)
            ->sum('biaya_keluar');

        $transferLalu = (float) DB::table('tabungan_lingkungan')
            ->where('status', 'Ditransfer')
            ->where(function($q) use ($tahun, $bulan) {
                $q->where('tahun', '<', $tahun)
                  ->orWhere(function($q2) use ($tahun, $bulan) {
                      $q2->where('tahun', $tahun)
                         ->where('bulan', '<', $bulan);
                  });
            })
            ->sum('nominal');

        $saldoAwal = $pemasukanLalu - ($opsLalu + $transferLalu);

        // transaksi di bulan yang dipilih
        $setoranBulanIni = DB::table('setoran_sampah as s')
            ->join('donatur as d', 's.id_donatur', '=', 'd.id_donatur')
            ->leftJoin('lingkungan as l', 'd.id_lingkungan', '=', 'l.id_lingkungan')
            ->join('detail_setoran as ds', 's.id_setoran', '=', 'ds.id_setoran')
            ->whereYear('s.tanggal', $tahun)
            ->whereMonth('s.tanggal', $bulan)
            ->select(
                's.tanggal',
                'd.nama_donatur',
                'l.nama_lingkungan',
                DB::raw('SUM(ds.harga_total) as total_nominal')
            )
            ->groupBy('s.id_setoran', 's.tanggal', 'd.nama_donatur', 'l.nama_lingkungan')
            ->get();

        $opsBulanIni = DB::table('biaya_operasional')
            ->whereYear('tanggal_keluar', $tahun)
            ->whereMonth('tanggal_keluar', $bulan)
            ->select('tanggal_keluar as tanggal', 'biaya_keluar', 'keterangan')
            ->get();

        $transferBulanIni = DB::table('tabungan_lingkungan as t')
            ->join('lingkungan as l', 't.id_lingkungan', '=', 'l.id_lingkungan')
            ->where('t.bulan', $bulan)
            ->where('t.tahun', $tahun)
            ->where('t.status', 'Ditransfer')
            ->where('t.nominal', '>', 0)
            ->select('t.nominal', 't.updated_at', 't.no_rekening', 't.bank_rekening', 't.atas_nama_rekening', 'l.nama_lingkungan')
            ->get();

        $mutasi = [];

        $persenValues = DB::table('detail_setoran as ds')
            ->join('setoran_sampah as s', 'ds.id_setoran', '=', 's.id_setoran')
            ->whereYear('s.tanggal', $tahun)
            ->whereMonth('s.tanggal', $bulan)
            ->where('ds.harga_total', '>', 0)
            ->pluck('ds.persen_operasional');
        $persenPeriode = $this->describePeriodPersen($persenValues, $activePersen);

        foreach ($setoranBulanIni as $item) {
            $lingk = $item->nama_lingkungan ? " - {$item->nama_lingkungan}" : "";
            $mutasi[] = [
                'tanggal' => $item->tanggal,
                'keterangan' => "Pemasukan Bank Sampah ({$item->nama_donatur}{$lingk})",
                'kategori' => 'Pemasukan',
                'masuk' => (float) $item->total_nominal,
                'keluar' => 0,
            ];
        }

        foreach ($opsBulanIni as $item) {
            $mutasi[] = [
                'tanggal' => $item->tanggal,
                'keterangan' => "Biaya Operasional: {$item->keterangan}",
                'kategori' => 'Operasional',
                'masuk' => 0,
                'keluar' => (float) $item->biaya_keluar,
            ];
        }

        foreach ($transferBulanIni as $item) {
            $tglTf = $item->updated_at ? date('Y-m-d', strtotime($item->updated_at)) : $tglAkhirBulan;
            $rekFormatted = $this->formatRekeningInline(
                $item->no_rekening ?? null,
                $item->bank_rekening ?? null,
                $item->atas_nama_rekening ?? null
            );
            $rekInfo = $rekFormatted !== '' ? " (Rek: {$rekFormatted})" : '';
            $mutasi[] = [
                'tanggal' => $tglTf,
                'keterangan' => "Transfer Dana Nasabah ke {$item->nama_lingkungan}{$rekInfo}",
                'kategori' => 'Transfer Nasabah',
                'masuk' => 0,
                'keluar' => (float) $item->nominal,
            ];
        }

        usort($mutasi, function ($a, $b) {
            return strcmp($a['tanggal'], $b['tanggal']);
        });

        $currentSaldo = $saldoAwal;
        $totalMasuk = 0;
        $totalKeluar = 0;

        foreach ($mutasi as &$row) {
            $currentSaldo = $currentSaldo + $row['masuk'] - $row['keluar'];
            $row['saldo'] = $currentSaldo;
            $totalMasuk += $row['masuk'];
            $totalKeluar += $row['keluar'];
        }
        unset($row);

        $saldoAkhir = $saldoAwal + $totalMasuk - $totalKeluar;

        $hakTabunganLingkungan = (float) DB::table('tabungan_lingkungan')
            ->where('status', 'Ditabung')
            ->where(function($q) use ($tahun, $bulan) {
                $q->where('tahun', '<', $tahun)
                  ->orWhere(function($q2) use ($tahun, $bulan) {
                      $q2->where('tahun', $tahun)
                         ->where('bulan', '<=', $bulan);
                  });
            })
            ->sum('nominal');

        $kasBersihParoki = $saldoAkhir - $hakTabunganLingkungan;

        return compact(
            'bulan',
            'tahun',
            'namaBulan',
            'labelPeriode',
            'saldoAwal',
            'totalMasuk',
            'totalKeluar',
            'saldoAkhir',
            'hakTabunganLingkungan',
            'kasBersihParoki',
            'mutasi'
        );
    }

    public function rekonsiliasi(Request $request)
    {
        $bulan = (int) $request->get('bulan', date('n'));
        $tahun = (int) $request->get('tahun', date('Y'));
        $data = $this->getRekonsiliasiData($bulan, $tahun);

        return view('ketua.laporan-rekonsiliasi', $data);
    }

    public function exportRekonsiliasi(Request $request)
    {
        $bulan = (int) $request->get('bulan', date('n'));
        $tahun = (int) $request->get('tahun', date('Y'));
        $data = $this->getRekonsiliasiData($bulan, $tahun);

        $rows = [
            [['v' => 'LAPORAN ARUS KAS (CASH FLOW) BANK SAMPAH SILIH ASIH', 's' => Xlsx::STYLE_TITLE, 'colspan' => 7]],
            [['v' => 'Periode: ' . $data['labelPeriode'], 's' => Xlsx::STYLE_SUBTITLE, 'colspan' => 7]],
            [],
            [['v' => 'Ringkasan Posisi Kas', 's' => Xlsx::STYLE_INFO_LABEL, 'colspan' => 7]],
            [
                ['v' => 'Total Saldo Kas Bank Sampah (Di Bank)', 's' => Xlsx::STYLE_TEXT_LEFT, 'colspan' => 4],
                ['v' => (float) $data['saldoAkhir'], 's' => Xlsx::STYLE_INT_BOLD_RIGHT, 'colspan' => 3],
            ],
            [
                ['v' => 'Hak Tabungan Nasabah (Titipan Tabungan)', 's' => Xlsx::STYLE_TEXT_LEFT, 'colspan' => 4],
                ['v' => (float) $data['hakTabunganLingkungan'], 's' => Xlsx::STYLE_INT_BOLD_RIGHT, 'colspan' => 3],
            ],
            [
                ['v' => 'Kas Bersih Bank Sampah (Dana Bebas Paroki)', 's' => Xlsx::STYLE_TEXT_LEFT, 'colspan' => 4],
                ['v' => (float) $data['kasBersihParoki'], 's' => Xlsx::STYLE_INT_BOLD_RIGHT, 'colspan' => 3],
            ],
            [],
            [
                ['v' => 'No', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Tanggal', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Keterangan Transaksi', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Kategori', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Masuk (Rp)', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Keluar (Rp)', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Saldo Kas (Rp)', 's' => Xlsx::STYLE_HEADER],
            ],
            [
                ['v' => '-', 's' => Xlsx::STYLE_TEXT_CENTER],
                ['v' => '-', 's' => Xlsx::STYLE_TEXT_CENTER],
                ['v' => 'Saldo Awal Periode', 's' => Xlsx::STYLE_TEXT_BOLD_LEFT],
                ['v' => 'Saldo Awal', 's' => Xlsx::STYLE_TEXT_CENTER],
                ['v' => '-', 's' => Xlsx::STYLE_TEXT_CENTER],
                ['v' => '-', 's' => Xlsx::STYLE_TEXT_CENTER],
                ['v' => (float) $data['saldoAwal'], 's' => Xlsx::STYLE_INT_BOLD_RIGHT],
            ],
        ];

        if (count($data['mutasi']) === 0) {
            $rows[] = [['v' => 'Belum ada transaksi di bulan ini.', 's' => Xlsx::STYLE_TEXT_CENTER, 'colspan' => 7]];
        } else {
            foreach ($data['mutasi'] as $i => $row) {
                $rows[] = [
                    ['v' => $i + 1, 's' => Xlsx::STYLE_TEXT_CENTER],
                    ['v' => $row['tanggal'], 's' => Xlsx::STYLE_TEXT_CENTER],
                    ['v' => $row['keterangan'], 's' => Xlsx::STYLE_TEXT_LEFT],
                    ['v' => $row['kategori'], 's' => Xlsx::STYLE_TEXT_CENTER],
                    $row['masuk'] > 0 ? ['v' => (float) $row['masuk'], 's' => Xlsx::STYLE_INT_RIGHT] : ['v' => '-', 's' => Xlsx::STYLE_TEXT_CENTER],
                    $row['keluar'] > 0 ? ['v' => (float) $row['keluar'], 's' => Xlsx::STYLE_INT_RIGHT] : ['v' => '-', 's' => Xlsx::STYLE_TEXT_CENTER],
                    ['v' => (float) $row['saldo'], 's' => Xlsx::STYLE_INT_BOLD_RIGHT],
                ];
            }
        }

        $rows[] = [
            ['v' => 'TOTAL MUTASI BULAN INI:', 's' => Xlsx::STYLE_TOTAL_RIGHT, 'colspan' => 4],
            ['v' => (float) $data['totalMasuk'], 's' => Xlsx::STYLE_TOTAL_INT_RIGHT],
            ['v' => (float) $data['totalKeluar'], 's' => Xlsx::STYLE_TOTAL_INT_RIGHT],
            ['v' => (float) $data['saldoAkhir'], 's' => Xlsx::STYLE_TOTAL_INT_RIGHT],
        ];

        $widths = [6, 14, 42, 20, 18, 18, 18];

        return $this->downloadXlsx('Laporan_Arus_Kas', $data['labelPeriode'], $rows, $widths, 'Arus Kas');
    }
}
