<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KetuaDashboardController extends Controller
{
    public function index()
    {
        $bulanIni = date('n');
        $tahunIni = date('Y');

        $koleksi = DB::selectOne("
            SELECT
                IFNULL(SUM(CASE WHEN k.kelompok = 'Minyak Jelantah' THEN ds.total ELSE 0 END), 0) AS total_minyak,
                IFNULL(SUM(CASE WHEN k.kelompok = 'Sampah'          THEN ds.total ELSE 0 END), 0) AS total_sampah
            FROM detail_setoran ds
            JOIN setoran_sampah s ON ds.id_setoran = s.id_setoran
            JOIN kategori_sampah k ON ds.id_kategori = k.id_kategori
            WHERE MONTH(s.tanggal) = ? AND YEAR(s.tanggal) = ?
        ", [$bulanIni, $tahunIni]);

        // Setoran bulan ini per lingkungan
        $setoran_terbaru = DB::select("
            SELECT
                s.tanggal,
                COALESCE(l.nama_lingkungan, d.nama_donatur, '-') AS nama_lingkungan,
                SUM(ds.total) AS total_berat,
                COALESCE(MAX(k.satuan), 'kg') AS satuan,
                SUM(ds.harga_total) AS total_nilai,
                SUM(CASE WHEN ds.id_penyetoran IS NULL THEN 1 ELSE 0 END) AS belum_disetor_count,
                SUM(CASE WHEN ds.id_penyetoran IS NOT NULL THEN 1 ELSE 0 END) AS sudah_disetor_count
            FROM setoran_sampah s
            JOIN detail_setoran ds ON s.id_setoran = ds.id_setoran
            JOIN kategori_sampah k ON ds.id_kategori = k.id_kategori
            LEFT JOIN donatur d  ON s.id_donatur  = d.id_donatur
            JOIN lingkungan l ON d.id_lingkungan = l.id_lingkungan
            WHERE MONTH(s.tanggal) = ? AND YEAR(s.tanggal) = ?
            GROUP BY s.tanggal, COALESCE(l.nama_lingkungan, d.nama_donatur, '-')
            ORDER BY s.tanggal DESC, MAX(s.id_setoran) DESC
        ", [$bulanIni, $tahunIni]);

        $total_penjualan = (float) DB::table('detail_setoran as ds')
            ->join('setoran_sampah as s', 'ds.id_setoran', '=', 's.id_setoran')
            ->whereMonth('s.tanggal', $bulanIni)
            ->whereYear('s.tanggal', $tahunIni)
            ->sum('ds.harga_total');

        $potonganOps = round((float) DB::selectOne('SELECT fn_potongan_operasional(?) as potongan', [$total_penjualan])->potongan);

        $pengeluaranOps = (float) DB::table('biaya_operasional')
            ->whereMonth('tanggal_keluar', $bulanIni)
            ->whereYear('tanggal_keluar', $tahunIni)
            ->sum('biaya_keluar');

        $ops = $potonganOps - $pengeluaranOps;
        $bersih = $total_penjualan - $potonganOps;

        // total tabungan lingkungan
        $tabungan_lingkungan = 0;
        if (Schema::hasTable('tabungan_lingkungan')) {
            $tabungan_lingkungan = (float) DB::table('tabungan_lingkungan')
                ->where('status', 'Ditabung')
                ->sum('nominal');
        }

        return view('ketua.dashboard', compact(
            'koleksi',
            'setoran_terbaru',
            'bersih',
            'ops',
            'tabungan_lingkungan'
        ));
    }
}
