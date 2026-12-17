<?php

namespace App\Http\Controllers;

use App\Services\SimpleXlsxWriter as Xlsx;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class TabunganLingkunganController extends Controller
{
    public function index(Request $request)
    {
        $query = array_filter([
            'tab' => 'penyaluran',
            'p_bulan' => $request->get('p_bulan', $request->get('bulan')),
            'p_tahun' => $request->get('p_tahun', $request->get('tahun')),
            'p_tipe' => $request->get('p_tipe', $request->get('tipe')),
        ], fn ($v) => $v !== null && $v !== '');

        return redirect()->route('ketua.laporan-bank-sampah', $query);
    }

    public function buildIndexData(Request $request): array
    {
        $this->ensureAppSchema();

        if (!Schema::hasTable('tabungan_lingkungan')) {
            Schema::create('tabungan_lingkungan', function ($table) {
                $table->id('id_tabungan');
                $table->unsignedBigInteger('id_lingkungan');
                $table->integer('bulan');
                $table->integer('tahun');
                $table->decimal('nominal', 15, 2)->default(0);
                $table->string('status', 20)->default('Ditabung');
                $table->string('no_rekening', 100)->nullable();
                $table->timestamps();
            });
        }

        $bulan = (int) $request->get('p_bulan', $request->get('bulan', date('n')));
        if ($bulan < 1 || $bulan > 12) {
            $bulan = (int) date('n');
        }
        $tahun = (int) $request->get('p_tahun', $request->get('tahun', date('Y')));
        $tipeFilter = (string) $request->get('p_tipe', $request->get('tipe', ''));
        if (!in_array($tipeFilter, ['', 'lingkungan', 'individu'], true)) {
            $tipeFilter = '';
        }
        $namaBulan = Carbon::create()->month($bulan)->locale('id')->isoFormat('MMMM');
        $activePersen = $this->getActivePersenOperasional();

        $lingkunganQuery = DB::table('lingkungan')->orderBy('nama_lingkungan', 'asc');
        if ($tipeFilter !== '') {
            $lingkunganQuery->where('tipe', $tipeFilter);
        }
        $daftar_lingkungan = $lingkunganQuery->get();

        $penjualan = DB::table('setoran_sampah as s')
            ->join('donatur as d', 's.id_donatur', '=', 'd.id_donatur')
            ->join('detail_setoran as ds', 's.id_setoran', '=', 'ds.id_setoran')
            ->join('kategori_sampah as k', 'ds.id_kategori', '=', 'k.id_kategori')
            ->whereYear('s.tanggal', $tahun)
            ->whereMonth('s.tanggal', $bulan)
            ->select(
                'd.id_lingkungan',
                DB::raw('SUM(ds.harga_total) as total_nominal'),
                DB::raw($this->sqlPotonganSumExpr('ds.harga_total', 'ds.persen_operasional') . ' as total_potongan'),
                DB::raw("SUM(CASE WHEN LOWER(k.satuan) <> 'liter' THEN ds.total ELSE 0 END) as total_berat"),
                DB::raw("SUM(CASE WHEN LOWER(k.satuan) = 'liter' THEN ds.total ELSE 0 END) as total_liter"),
                DB::raw('COUNT(DISTINCT d.id_donatur) as total_donatur'),
                DB::raw('MIN(CASE WHEN ds.harga_total > 0 THEN COALESCE(ds.persen_operasional, 10) END) as min_persen'),
                DB::raw('MAX(CASE WHEN ds.harga_total > 0 THEN COALESCE(ds.persen_operasional, 10) END) as max_persen')
            )
            ->groupBy('d.id_lingkungan')
            ->get()
            ->keyBy('id_lingkungan');

        $tabunganBulanIni = DB::table('tabungan_lingkungan')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->get()
            ->groupBy('id_lingkungan');

        $items = [];
        foreach ($daftar_lingkungan as $lingk) {
            $id = $lingk->id_lingkungan;
            $pj = $penjualan->get($id);
            $tbRows = $tabunganBulanIni->get($id, collect());

            $kotor = $pj ? (float) $pj->total_nominal : 0;
            $potongan = $pj ? (float) $pj->total_potongan : 0;
            $nominal = max(0.0, $kotor - $potongan);
            $berat = $pj ? (float) $pj->total_berat : 0;
            $liter = $pj ? (float) $pj->total_liter : 0;
            $donatur = $pj ? (int) $pj->total_donatur : 0;

            if ($pj && $pj->min_persen !== null) {
                $minP = (float) $pj->min_persen;
                $maxP = (float) $pj->max_persen;
                $persenOpsLabel = abs($minP - $maxP) < 0.005
                    ? $this->formatPersen($minP) . '%'
                    : $this->formatPersen($minP) . '–' . $this->formatPersen($maxP) . '%';
            } else {
                $persenOpsLabel = $this->formatPersen($activePersen) . '%';
            }

            $rowDitransfer = $tbRows->firstWhere('status', 'Ditransfer');
            $rowAktif = $tbRows->first(fn ($r) => $r->status !== 'Ditransfer');

            $sudahDitransfer = $rowDitransfer ? (float) $rowDitransfer->nominal : 0.0;

            if ($nominal <= 0) {
                if ($tbRows->isNotEmpty()) {
                    DB::table('tabungan_lingkungan')
                        ->whereIn('id_tabungan', $tbRows->pluck('id_tabungan'))
                        ->delete();
                }
                $status = null;
                $sudahDitransfer = 0.0;
                $sisaBelumTransfer = 0.0;
                $rowDitransfer = null;
                $rowAktif = null;
            } else {
                if ($rowDitransfer && $sudahDitransfer > $nominal) {
                    $sudahDitransfer = $nominal;
                    DB::table('tabungan_lingkungan')
                        ->where('id_tabungan', $rowDitransfer->id_tabungan)
                        ->update(['nominal' => $sudahDitransfer, 'updated_at' => now()]);
                }

                $sisaBelumTransfer = max(0.0, $nominal - $sudahDitransfer);

                if ($rowAktif && in_array($rowAktif->status, ['Ditabung', 'Didonasikan'], true)) {
                    if ($sisaBelumTransfer > 0 && (float) $rowAktif->nominal !== $sisaBelumTransfer) {
                        DB::table('tabungan_lingkungan')
                            ->where('id_tabungan', $rowAktif->id_tabungan)
                            ->update(['nominal' => $sisaBelumTransfer, 'updated_at' => now()]);
                    } elseif ($sisaBelumTransfer <= 0) {
                        DB::table('tabungan_lingkungan')
                            ->where('id_tabungan', $rowAktif->id_tabungan)
                            ->delete();
                        $rowAktif = null;
                    }
                }

                if ($sisaBelumTransfer <= 0 && $rowDitransfer) {
                    $status = 'Ditransfer';
                } else {
                    $status = ($rowAktif && in_array($rowAktif->status, ['Ditabung', 'Didonasikan'], true))
                        ? $rowAktif->status
                        : '';
                }
            }

            $isLocked = false;

            $saldoTabungan = (float) DB::table('tabungan_lingkungan')
                ->where('id_lingkungan', $id)
                ->where('status', 'Ditabung')
                ->sum('nominal');

            if ($nominal <= 0) {
                $status = $saldoTabungan > 0 ? 'Ditabung' : null;
            }

            $nominalAksi = $nominal > 0
                ? ($sisaBelumTransfer > 0 ? $sisaBelumTransfer : $nominal)
                : $saldoTabungan;

            $tfSource = ($status === 'Ditransfer' && $rowDitransfer) ? $rowDitransfer : $lingk;
            $rekTransferLines = $this->formatRekeningLines(
                $tfSource->no_rekening ?? null,
                $tfSource->bank_rekening ?? null,
                $tfSource->atas_nama_rekening ?? null
            );

            $items[] = (object) [
                'id_lingkungan' => $id,
                'nama_lingkungan' => $lingk->nama_lingkungan,
                'tipe' => ($lingk->tipe ?? 'lingkungan') === 'individu' ? 'individu' : 'lingkungan',
                'no_rekening' => $lingk->no_rekening ?? '',
                'bank_rekening' => $lingk->bank_rekening ?? '',
                'atas_nama_rekening' => $lingk->atas_nama_rekening ?? '',
                'rekening_transfer_lines' => $rekTransferLines,
                'donatur' => $donatur,
                'berat' => $berat,
                'liter' => $liter,
                'nominal_kotor' => $kotor,
                'nominal' => $nominal,
                'nominal_aksi' => $nominalAksi,
                'persen_ops_label' => $persenOpsLabel,
                'sudah_ditransfer' => $sudahDitransfer,
                'sisa_belum_transfer' => $sisaBelumTransfer,
                'status' => $status,
                'is_locked' => $isLocked,
                'saldo_tabungan' => $saldoTabungan,
            ];
        }

        usort($items, function ($a, $b) {
            $aActive = ($a->berat > 0 || $a->liter > 0 || $a->nominal > 0 || $a->saldo_tabungan > 0) ? 1 : 0;
            $bActive = ($b->berat > 0 || $b->liter > 0 || $b->nominal > 0 || $b->saldo_tabungan > 0) ? 1 : 0;
            if ($aActive !== $bActive) {
                return $bActive <=> $aActive;
            }
            return strcasecmp($a->nama_lingkungan, $b->nama_lingkungan);
        });

        $totalTabunganSemua = collect($items)->sum('saldo_tabungan');
        $totalHasilBulanIni = collect($items)->sum('nominal');

        $idLingkunganAktif = $daftar_lingkungan->pluck('id_lingkungan');
        $totalTransferBulanIni = $idLingkunganAktif->isEmpty()
            ? 0.0
            : (float) DB::table('tabungan_lingkungan')
                ->where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->where('status', 'Ditransfer')
                ->whereIn('id_lingkungan', $idLingkunganAktif)
                ->sum('nominal');

        $periodPersenValues = collect();
        foreach ($daftar_lingkungan as $lingk) {
            $pj = $penjualan->get($lingk->id_lingkungan);
            if ($pj && $pj->min_persen !== null) {
                $periodPersenValues->push($pj->min_persen);
                $periodPersenValues->push($pj->max_persen);
            }
        }
        $persenPeriode = $this->describePeriodPersen($periodPersenValues, $activePersen);

        return compact(
            'items',
            'bulan',
            'tahun',
            'tipeFilter',
            'namaBulan',
            'persenPeriode',
            'totalTabunganSemua',
            'totalHasilBulanIni',
            'totalTransferBulanIni'
        );
    }

    public function updateStatus(Request $request)
    {
        $this->ensureAppSchema();

        foreach (['no_rekening', 'bank_rekening', 'atas_nama_rekening'] as $field) {
            if ($request->has($field)) {
                $request->merge([$field => $this->normalizeSpaces($request->input($field))]);
            }
        }

        $request->validate([
            'id_lingkungan' => 'required|integer|exists:lingkungan,id_lingkungan',
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer',
            'status' => 'required|in:Ditabung,Ditransfer,Didonasikan',
            'no_rekening' => 'required_if:status,Ditransfer|nullable|string|max:100',
            'bank_rekening' => 'required_if:status,Ditransfer|nullable|string|max:60',
            'atas_nama_rekening' => 'required_if:status,Ditransfer|nullable|string|max:100',
        ], [
            'no_rekening.required_if' => 'Nomor rekening nasabah wajib diisi saat status Ditransfer.',
            'no_rekening.max' => 'Nomor rekening maksimal 100 karakter.',
            'bank_rekening.required_if' => 'Nama bank wajib diisi saat status Ditransfer.',
            'bank_rekening.max' => 'Nama bank maksimal 60 karakter.',
            'atas_nama_rekening.required_if' => 'Nama pemilik rekening wajib diisi saat status Ditransfer.',
            'atas_nama_rekening.max' => 'Nama pemilik rekening maksimal 100 karakter.',
        ]);

        $idLingkungan = (int) $request->id_lingkungan;
        $bulan = (int) $request->bulan;
        $tahun = (int) $request->tahun;
        $isTransfer = $request->status === 'Ditransfer';
        $noRekening = $isTransfer ? (string) $request->no_rekening : null;
        $bankRekening = $isTransfer ? (string) $request->bank_rekening : null;
        $atasNamaRekening = $isTransfer ? (string) $request->atas_nama_rekening : null;

        $agg = DB::table('setoran_sampah as s')
            ->join('donatur as d', 's.id_donatur', '=', 'd.id_donatur')
            ->join('detail_setoran as ds', 's.id_setoran', '=', 'ds.id_setoran')
            ->join('kategori_sampah as k', 'ds.id_kategori', '=', 'k.id_kategori')
            ->where('d.id_lingkungan', $idLingkungan)
            ->whereYear('s.tanggal', $tahun)
            ->whereMonth('s.tanggal', $bulan)
            ->selectRaw('COALESCE(SUM(ds.harga_total), 0) as total_kotor, COALESCE(' . $this->sqlPotonganSumExpr('ds.harga_total', 'ds.persen_operasional') . ', 0) as total_potongan')
            ->first();

        $totalKotor = $agg ? (float) $agg->total_kotor : 0.0;
        $totalPotongan = $agg ? (float) $agg->total_potongan : 0.0;
        $totalNominal = max(0.0, $totalKotor - $totalPotongan);

        $errorMsg = null;

        DB::transaction(function () use ($idLingkungan, $bulan, $tahun, $totalNominal, $request, $isTransfer, $noRekening, $bankRekening, $atasNamaRekening, &$errorMsg) {
            $rekPayload = [
                'no_rekening' => $noRekening,
                'bank_rekening' => $bankRekening,
                'atas_nama_rekening' => $atasNamaRekening,
            ];

            if ($totalNominal <= 0) {
                $savedIds = DB::table('tabungan_lingkungan')
                    ->where('id_lingkungan', $idLingkungan)
                    ->where('status', 'Ditabung')
                    ->pluck('id_tabungan');

                if ($savedIds->isEmpty()) {
                    $errorMsg = 'Belum ada hasil penyaluran maupun saldo tabungan untuk nasabah ini.';
                    return;
                }

                DB::table('tabungan_lingkungan')
                    ->whereIn('id_tabungan', $savedIds)
                    ->update(array_merge($rekPayload, [
                        'status' => $request->status,
                        'updated_at' => now(),
                    ]));

                if ($isTransfer) {
                    DB::table('lingkungan')
                        ->where('id_lingkungan', $idLingkungan)
                        ->update($rekPayload);
                }
                return;
            }

            $rowDitransfer = DB::table('tabungan_lingkungan')
                ->where('id_lingkungan', $idLingkungan)
                ->where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->where('status', 'Ditransfer')
                ->first();

            $rowAktif = DB::table('tabungan_lingkungan')
                ->where('id_lingkungan', $idLingkungan)
                ->where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->where('status', '!=', 'Ditransfer')
                ->first();

            $sudahDitransfer = $rowDitransfer ? min($totalNominal, (float) $rowDitransfer->nominal) : 0.0;
            $sisa = max(0.0, $totalNominal - $sudahDitransfer);

            if ($sisa > 0) {
                // Only apply the new status to the unpaid remainder ($sisa); keep already-transferred nominal intact
                if ($isTransfer) {
                    if ($rowAktif) {
                        DB::table('tabungan_lingkungan')
                            ->where('id_tabungan', $rowAktif->id_tabungan)
                            ->delete();
                    }

                    if ($rowDitransfer) {
                        DB::table('tabungan_lingkungan')
                            ->where('id_tabungan', $rowDitransfer->id_tabungan)
                            ->update(array_merge($rekPayload, [
                                'nominal' => $sudahDitransfer + $sisa,
                                'updated_at' => now(),
                            ]));
                    } else {
                        DB::table('tabungan_lingkungan')->insert(array_merge($rekPayload, [
                            'id_lingkungan' => $idLingkungan,
                            'bulan' => $bulan,
                            'tahun' => $tahun,
                            'nominal' => $sisa,
                            'status' => 'Ditransfer',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]));
                    }
                } else {
                    if ($rowAktif) {
                        DB::table('tabungan_lingkungan')
                            ->where('id_tabungan', $rowAktif->id_tabungan)
                            ->update([
                                'nominal' => $sisa,
                                'status' => $request->status,
                                'updated_at' => now(),
                            ]);
                    } else {
                        DB::table('tabungan_lingkungan')->insert([
                            'id_lingkungan' => $idLingkungan,
                            'bulan' => $bulan,
                            'tahun' => $tahun,
                            'nominal' => $sisa,
                            'status' => $request->status,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            } else {
                // Entire month's amount is covered; allow freely changing its status because transfer is unlocked
                if ($rowAktif) {
                    DB::table('tabungan_lingkungan')
                        ->where('id_tabungan', $rowAktif->id_tabungan)
                        ->delete();
                }

                if ($rowDitransfer) {
                    DB::table('tabungan_lingkungan')
                        ->where('id_tabungan', $rowDitransfer->id_tabungan)
                        ->update(array_merge($rekPayload, [
                            'nominal' => $totalNominal,
                            'status' => $request->status,
                            'updated_at' => now(),
                        ]));
                } else {
                    DB::table('tabungan_lingkungan')->insert(array_merge($rekPayload, [
                        'id_lingkungan' => $idLingkungan,
                        'bulan' => $bulan,
                        'tahun' => $tahun,
                        'nominal' => $totalNominal,
                        'status' => $request->status,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]));
                }
            }

            if ($isTransfer) {
                DB::table('lingkungan')
                    ->where('id_lingkungan', $idLingkungan)
                    ->update($rekPayload);
            }
        });

        $redirectParams = array_filter([
            'tab' => 'penyaluran',
            'p_bulan' => $bulan,
            'p_tahun' => $tahun,
            'p_tipe' => $request->input('p_tipe', ''),
        ], fn ($v) => $v !== null && $v !== '');

        if ($errorMsg !== null) {
            return redirect()->route('ketua.laporan-bank-sampah', $redirectParams)->with('error', $errorMsg);
        }

        return redirect()->route('ketua.laporan-bank-sampah', $redirectParams)->with('success', 'Status penyaluran nasabah berhasil diperbarui!');
    }

    public function export(Request $request)
    {
        $data = $this->buildIndexData($request);
        [$rows, $widths] = $this->buildExportRows($data);
        $labelPeriode = "{$data['namaBulan']} {$data['tahun']}";

        return $this->downloadXlsx('Penyaluran_Tabungan_Nasabah', $labelPeriode, $rows, $widths, 'Penyaluran Nasabah');
    }

    public function buildExportRows(array $data): array
    {
        $colCount = 8;
        $labelPeriode = "{$data['namaBulan']} {$data['tahun']}";
        if (($data['tipeFilter'] ?? '') === 'lingkungan') {
            $labelPeriode .= ' (Lingkungan)';
        } elseif (($data['tipeFilter'] ?? '') === 'individu') {
            $labelPeriode .= ' (Individual)';
        }

        $rows = [
            [['v' => 'REKAP PENYALURAN & TABUNGAN NASABAH SILIH ASIH', 's' => Xlsx::STYLE_TITLE, 'colspan' => $colCount]],
            [['v' => 'Periode: ' . $labelPeriode, 's' => Xlsx::STYLE_SUBTITLE, 'colspan' => $colCount]],
            [],
            [
                ['v' => 'No', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Nama Nasabah', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Tipe', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Berat (kg)', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Jelantah (L)', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Hasil Bulan Ini (Rp)', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Status Penyaluran', 's' => Xlsx::STYLE_HEADER],
                ['v' => 'Total Tabungan (Rp)', 's' => Xlsx::STYLE_HEADER],
            ],
        ];
        $widths = [6, 24, 13, 14, 14, 18, 28, 18];

        foreach ($data['items'] as $i => $row) {
            $statusCell = '-';
            $statusStyle = Xlsx::STYLE_TEXT_CENTER;
            if ((float) ($row->nominal ?? 0) > 0 || (float) ($row->saldo_tabungan ?? 0) > 0) {
                if (($row->status ?? '') === 'Ditransfer') {
                    $rekLines = $row->rekening_transfer_lines ?? [];
                    $statusCell = !empty($rekLines)
                        ? "Ditransfer\n" . implode("\n", $rekLines)
                        : 'Ditransfer';
                    $statusStyle = Xlsx::STYLE_TEXT_WRAP_LEFT;
                } else {
                    $statusCell = !empty($row->status) ? $row->status : 'Belum Dipilih';
                }
            }

            $rows[] = [
                ['v' => $i + 1, 's' => Xlsx::STYLE_TEXT_CENTER],
                ['v' => $row->nama_lingkungan, 's' => Xlsx::STYLE_TEXT_LEFT],
                ['v' => ($row->tipe ?? 'lingkungan') === 'individu' ? 'Individual' : 'Lingkungan', 's' => Xlsx::STYLE_TEXT_CENTER],
                ['v' => (float) ($row->berat ?? 0), 's' => Xlsx::STYLE_DEC_RIGHT],
                ['v' => (float) ($row->liter ?? 0), 's' => Xlsx::STYLE_DEC_RIGHT],
                ['v' => (float) ($row->nominal ?? 0), 's' => Xlsx::STYLE_INT_BOLD_RIGHT],
                ['v' => $statusCell, 's' => $statusStyle],
                ['v' => (float) ($row->saldo_tabungan ?? 0), 's' => Xlsx::STYLE_INT_RIGHT],
            ];
        }

        if (count($data['items']) === 0) {
            $rows[] = [['v' => 'Tidak ada data untuk periode ini', 's' => Xlsx::STYLE_TEXT_CENTER, 'colspan' => $colCount]];
        } else {
            $rows[] = [
                ['v' => 'TOTAL KESELURUHAN', 's' => Xlsx::STYLE_TOTAL_CENTER, 'colspan' => 3],
                ['v' => (float) collect($data['items'])->sum('berat'), 's' => Xlsx::STYLE_TOTAL_DEC_RIGHT],
                ['v' => (float) collect($data['items'])->sum('liter'), 's' => Xlsx::STYLE_TOTAL_DEC_RIGHT],
                ['v' => (float) ($data['totalHasilBulanIni'] ?? 0), 's' => Xlsx::STYLE_TOTAL_INT_RIGHT],
                ['v' => '', 's' => Xlsx::STYLE_TOTAL_CENTER],
                ['v' => (float) ($data['totalTabunganSemua'] ?? 0), 's' => Xlsx::STYLE_TOTAL_INT_RIGHT],
            ];
        }

        return [$rows, $widths];
    }
}

