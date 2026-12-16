<?php

namespace App\Http\Controllers;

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

            $sudahDitransfer = $rowDitransfer ? (float) $rowDitransfer->nominal : 0;
            $sisaBelumTransfer = max(0, $nominal - $sudahDitransfer);

            // Sync existing Ditabung/Didonasikan row amount with current unpaid remainder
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

            if ($nominal <= 0) {
                $status = null;
                $isLocked = false;
            } elseif ($sisaBelumTransfer <= 0) {
                $status = 'Ditransfer';
                $isLocked = true;
            } else {
                $status = ($rowAktif && in_array($rowAktif->status, ['Ditabung', 'Didonasikan'], true)) ? $rowAktif->status : '';
                $isLocked = false;
            }

            $saldoTabungan = (float) DB::table('tabungan_lingkungan')
                ->where('id_lingkungan', $id)
                ->where('status', 'Ditabung')
                ->sum('nominal');

            $items[] = (object) [
                'id_lingkungan' => $id,
                'nama_lingkungan' => $lingk->nama_lingkungan,
                'tipe' => ($lingk->tipe ?? 'lingkungan') === 'individu' ? 'individu' : 'lingkungan',
                'no_rekening' => $lingk->no_rekening ?? '',
                'no_rekening_transfer' => $rowDitransfer->no_rekening ?? ($lingk->no_rekening ?? ''),
                'donatur' => $donatur,
                'berat' => $berat,
                'liter' => $liter,
                'nominal_kotor' => $kotor,
                'nominal' => $nominal,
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

        if ($request->has('no_rekening')) {
            $request->merge(['no_rekening' => $this->normalizeSpaces($request->input('no_rekening'))]);
        }

        $request->validate([
            'id_lingkungan' => 'required|integer|exists:lingkungan,id_lingkungan',
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer',
            'status' => 'required|in:Ditabung,Ditransfer,Didonasikan',
            'no_rekening' => 'required_if:status,Ditransfer|nullable|string|max:100',
        ], [
            'no_rekening.required_if' => 'Nomor rekening nasabah wajib diisi saat status Ditransfer.',
            'no_rekening.max' => 'Nomor rekening maksimal 100 karakter.',
        ]);

        $idLingkungan = (int) $request->id_lingkungan;
        $bulan = (int) $request->bulan;
        $tahun = (int) $request->tahun;
        $noRekening = $request->status === 'Ditransfer' ? (string) $request->no_rekening : null;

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

        DB::transaction(function () use ($idLingkungan, $bulan, $tahun, $totalNominal, $request, $noRekening, &$errorMsg) {
            $rowDitransfer = DB::table('tabungan_lingkungan')
                ->where('id_lingkungan', $idLingkungan)
                ->where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->where('status', 'Ditransfer')
                ->first();

            $sudahDitransfer = $rowDitransfer ? (float) $rowDitransfer->nominal : 0;
            $sisa = max(0, $totalNominal - $sudahDitransfer);

            if ($sisa <= 0) {
                $errorMsg = 'Seluruh hasil pada periode ini sudah ditransfer.';
                return;
            }

            $rowAktif = DB::table('tabungan_lingkungan')
                ->where('id_lingkungan', $idLingkungan)
                ->where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->where('status', '!=', 'Ditransfer')
                ->first();

            if ($request->status !== 'Ditransfer') {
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
            } else {
                // Ditransfer: merge unpaid remainder into Ditransfer and remove active Ditabung/Didonasikan row
                if ($rowAktif) {
                    DB::table('tabungan_lingkungan')
                        ->where('id_tabungan', $rowAktif->id_tabungan)
                        ->delete();
                }

                if ($rowDitransfer) {
                    DB::table('tabungan_lingkungan')
                        ->where('id_tabungan', $rowDitransfer->id_tabungan)
                        ->update([
                            'nominal' => $sudahDitransfer + $sisa,
                            'no_rekening' => $noRekening,
                            'updated_at' => now(),
                        ]);
                } else {
                    DB::table('tabungan_lingkungan')->insert([
                        'id_lingkungan' => $idLingkungan,
                        'bulan' => $bulan,
                        'tahun' => $tahun,
                        'nominal' => $sisa,
                        'status' => 'Ditransfer',
                        'no_rekening' => $noRekening,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('lingkungan')
                    ->where('id_lingkungan', $idLingkungan)
                    ->update(['no_rekening' => $noRekening]);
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
}

