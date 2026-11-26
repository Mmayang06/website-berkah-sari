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

        $bulan = (int) $request->get('bulan', date('n'));
        $tahun = (int) $request->get('tahun', date('Y'));
        $namaBulan = Carbon::create()->month($bulan)->locale('id')->isoFormat('MMMM');

        $daftar_lingkungan = DB::table('lingkungan')
            ->orderBy('nama_lingkungan', 'asc')
            ->get();

        $penjualan = DB::table('setoran_sampah as s')
            ->join('donatur as d', 's.id_donatur', '=', 'd.id_donatur')
            ->join('detail_setoran as ds', 's.id_setoran', '=', 'ds.id_setoran')
            ->join('kategori_sampah as k', 'ds.id_kategori', '=', 'k.id_kategori')
            ->where('k.kelompok', 'Sampah')
            ->whereYear('s.tanggal', $tahun)
            ->whereMonth('s.tanggal', $bulan)
            ->select(
                'd.id_lingkungan',
                DB::raw('SUM(ds.harga_total) as total_nominal'),
                DB::raw('SUM(ds.total) as total_berat'),
                DB::raw('COUNT(DISTINCT d.id_donatur) as total_donatur')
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
            $nominal = $this->hitungHakBersih($kotor);
            $berat = $pj ? (float) $pj->total_berat : 0;
            $donatur = $pj ? (int) $pj->total_donatur : 0;

            $rowDitransfer = $tbRows->firstWhere('status', 'Ditransfer');
            $rowAktif = $tbRows->first(fn ($r) => $r->status !== 'Ditransfer');

            $sudahDitransfer = $rowDitransfer ? (float) $rowDitransfer->nominal : 0;
            $sisaBelumTransfer = max(0, $nominal - $sudahDitransfer);

            // Sync existing Ditabung row amount with current unpaid remainder
            if ($rowAktif && $rowAktif->status === 'Ditabung') {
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

            // Determine UI state:
            // - nominal <= 0: '-' (no dropdown)
            // - nominal > 0 && sisaBelumTransfer <= 0: locked as 'Ditransfer'
            // - nominal > 0 && sisaBelumTransfer > 0: open dropdown ('Ditabung' if chosen, else '' for '-- Pilih Status --')
            if ($nominal <= 0) {
                $status = null;
                $isLocked = false;
            } elseif ($sisaBelumTransfer <= 0) {
                $status = 'Ditransfer';
                $isLocked = true;
            } else {
                $status = ($rowAktif && $rowAktif->status === 'Ditabung') ? 'Ditabung' : '';
                $isLocked = false;
            }

            $saldoTabungan = (float) DB::table('tabungan_lingkungan')
                ->where('id_lingkungan', $id)
                ->where('status', 'Ditabung')
                ->sum('nominal');

            $items[] = (object) [
                'id_lingkungan' => $id,
                'nama_lingkungan' => $lingk->nama_lingkungan,
                'donatur' => $donatur,
                'berat' => $berat,
                'nominal_kotor' => $kotor,
                'nominal' => $nominal,
                'sudah_ditransfer' => $sudahDitransfer,
                'sisa_belum_transfer' => $sisaBelumTransfer,
                'status' => $status,
                'is_locked' => $isLocked,
                'saldo_tabungan' => $saldoTabungan,
            ];
        }

        usort($items, function ($a, $b) {
            $aActive = ($a->berat > 0 || $a->nominal > 0 || $a->saldo_tabungan > 0) ? 1 : 0;
            $bActive = ($b->berat > 0 || $b->nominal > 0 || $b->saldo_tabungan > 0) ? 1 : 0;
            if ($aActive !== $bActive) {
                return $bActive <=> $aActive;
            }
            return strcasecmp($a->nama_lingkungan, $b->nama_lingkungan);
        });

        $totalTabunganSemua = (float) DB::table('tabungan_lingkungan')
            ->where('status', 'Ditabung')
            ->sum('nominal');

        $totalHasilBulanIni = collect($items)->sum('nominal');

        $totalTransferBulanIni = (float) DB::table('tabungan_lingkungan')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->where('status', 'Ditransfer')
            ->sum('nominal');

        return view('ketua.tabungan-lingkungan', compact(
            'items',
            'bulan',
            'tahun',
            'namaBulan',
            'totalTabunganSemua',
            'totalHasilBulanIni',
            'totalTransferBulanIni'
        ));
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'id_lingkungan' => 'required|integer',
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer',
            'status' => 'required|in:Ditabung,Ditransfer',
        ]);

        $idLingkungan = (int) $request->id_lingkungan;
        $bulan = (int) $request->bulan;
        $tahun = (int) $request->tahun;

        $totalKotor = (float) DB::table('setoran_sampah as s')
            ->join('donatur as d', 's.id_donatur', '=', 'd.id_donatur')
            ->join('detail_setoran as ds', 's.id_setoran', '=', 'ds.id_setoran')
            ->join('kategori_sampah as k', 'ds.id_kategori', '=', 'k.id_kategori')
            ->where('k.kelompok', 'Sampah')
            ->where('d.id_lingkungan', $idLingkungan)
            ->whereYear('s.tanggal', $tahun)
            ->whereMonth('s.tanggal', $bulan)
            ->sum('ds.harga_total');

        $totalNominal = $this->hitungHakBersih($totalKotor);

        $errorMsg = null;

        DB::transaction(function () use ($idLingkungan, $bulan, $tahun, $totalNominal, $request, &$errorMsg) {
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

            if ($request->status === 'Ditabung') {
                if ($rowAktif) {
                    DB::table('tabungan_lingkungan')
                        ->where('id_tabungan', $rowAktif->id_tabungan)
                        ->update([
                            'nominal' => $sisa,
                            'status' => 'Ditabung',
                            'updated_at' => now(),
                        ]);
                } else {
                    DB::table('tabungan_lingkungan')->insert([
                        'id_lingkungan' => $idLingkungan,
                        'bulan' => $bulan,
                        'tahun' => $tahun,
                        'nominal' => $sisa,
                        'status' => 'Ditabung',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            } else {
                // Ditransfer: merge unpaid remainder into Ditransfer and remove active Ditabung row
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
                            'updated_at' => now(),
                        ]);
                } else {
                    DB::table('tabungan_lingkungan')->insert([
                        'id_lingkungan' => $idLingkungan,
                        'bulan' => $bulan,
                        'tahun' => $tahun,
                        'nominal' => $sisa,
                        'status' => 'Ditransfer',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });

        if ($errorMsg !== null) {
            return redirect()->back()->with('error', $errorMsg);
        }

        return redirect()->back()->with('success', 'Status penyaluran lingkungan berhasil diperbarui!');
    }

    /**
     * Hitung hak bersih lingkungan (90%) setelah dikurangi potongan operasional 10%.
     */
    private function hitungHakBersih(float $totalKotor): float
    {
        if ($totalKotor <= 0) {
            return 0.0;
        }

        $potongan = round((float) DB::selectOne('SELECT fn_potongan_operasional(?) as potongan', [$totalKotor])->potongan);

        return max(0.0, $totalKotor - $potongan);
    }
}

