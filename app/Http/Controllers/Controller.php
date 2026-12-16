<?php

namespace App\Http\Controllers;

use App\Services\SimpleXlsxWriter as Xlsx;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

abstract class Controller
{
    /**
     * Ensure schema extensions (nasabah type and operational percentage settings) exist.
     */
    protected function ensureAppSchema(): void
    {
        static $ensured = false;
        if ($ensured) {
            return;
        }
        $ensured = true;

        if (Schema::hasTable('lingkungan')) {
            if (!Schema::hasColumn('lingkungan', 'tipe')) {
                Schema::table('lingkungan', function (Blueprint $table) {
                    $table->string('tipe', 20)->default('lingkungan')->after('nama_lingkungan');
                });
            }
            if (!Schema::hasColumn('lingkungan', 'no_rekening')) {
                Schema::table('lingkungan', function (Blueprint $table) {
                    $table->string('no_rekening', 100)->nullable()->after('tipe');
                });
            }
            if (!Schema::hasColumn('lingkungan', 'bank_rekening')) {
                Schema::table('lingkungan', function (Blueprint $table) {
                    $table->string('bank_rekening', 60)->nullable()->after('no_rekening');
                });
            }
            if (!Schema::hasColumn('lingkungan', 'atas_nama_rekening')) {
                Schema::table('lingkungan', function (Blueprint $table) {
                    $table->string('atas_nama_rekening', 100)->nullable()->after('bank_rekening');
                });
            }
        }

        if (Schema::hasTable('tabungan_lingkungan')) {
            if (!Schema::hasColumn('tabungan_lingkungan', 'no_rekening')) {
                Schema::table('tabungan_lingkungan', function (Blueprint $table) {
                    $table->string('no_rekening', 100)->nullable()->after('status');
                });
            }
            if (!Schema::hasColumn('tabungan_lingkungan', 'bank_rekening')) {
                Schema::table('tabungan_lingkungan', function (Blueprint $table) {
                    $table->string('bank_rekening', 60)->nullable()->after('no_rekening');
                });
            }
            if (!Schema::hasColumn('tabungan_lingkungan', 'atas_nama_rekening')) {
                Schema::table('tabungan_lingkungan', function (Blueprint $table) {
                    $table->string('atas_nama_rekening', 100)->nullable()->after('bank_rekening');
                });
            }
        }

        if (!Schema::hasTable('pengaturan')) {
            Schema::create('pengaturan', function (Blueprint $table) {
                $table->string('key', 100)->primary();
                $table->string('value', 255);
                $table->timestamps();
            });
        }

        if (!DB::table('pengaturan')->where('key', 'persen_operasional')->exists()) {
            DB::table('pengaturan')->insert([
                'key' => 'persen_operasional',
                'value' => '10',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        if (Schema::hasTable('detail_setoran') && !Schema::hasColumn('detail_setoran', 'persen_operasional')) {
            Schema::table('detail_setoran', function (Blueprint $table) {
                $table->decimal('persen_operasional', 5, 2)->default(10)->after('harga_total');
            });
        }
    }

    protected function getActivePersenOperasional(): float
    {
        $this->ensureAppSchema();
        $val = DB::table('pengaturan')->where('key', 'persen_operasional')->value('value');

        return $val !== null ? max(0.0, min(100.0, (float) $val)) : 10.0;
    }

    protected function formatPersen(float $value): string
    {
        $rounded = round($value, 2);
        if (abs($rounded - round($rounded)) < 0.005) {
            return (string) (int) round($rounded);
        }

        return rtrim(rtrim(number_format($rounded, 2, ',', '.'), '0'), ',');
    }

    protected function sqlPotonganSumExpr(string $hargaCol = 'ds.harga_total', string $persenCol = 'ds.persen_operasional'): string
    {
        return "ROUND(SUM(({$hargaCol}) * COALESCE({$persenCol}, 10) / 100), 0)";
    }

    protected function formatRekeningLines(?string $noRek, ?string $bank = null, ?string $atasNama = null): array
    {
        return array_values(array_filter([
            trim((string) $noRek),
            trim((string) $bank),
            trim((string) $atasNama),
        ], fn ($line) => $line !== ''));
    }

    protected function formatRekeningInline(?string $noRek, ?string $bank = null, ?string $atasNama = null): string
    {
        $noRek = trim((string) $noRek);
        $bank = trim((string) $bank);
        $atasNama = trim((string) $atasNama);

        if ($bank !== '' || $atasNama !== '') {
            $parts = array_filter([
                $bank,
                $noRek,
                $atasNama !== '' ? "a.n. {$atasNama}" : '',
            ], fn ($p) => $p !== '');
            return implode(' ', $parts);
        }

        return $noRek;
    }

    /**
     * Format dynamic operational/net percentage labels for a period.
     */
    protected function describePeriodPersen(iterable $values, float $fallback): array
    {
        $distinct = collect($values)
            ->filter(fn ($v) => $v !== null)
            ->map(fn ($v) => round((float) $v, 2))
            ->unique()
            ->sort()
            ->values();

        if ($distinct->isEmpty()) {
            return [
                'ops' => $this->formatPersen($fallback) . '%',
                'bersih' => $this->formatPersen(100 - $fallback) . '%',
            ];
        }

        if ($distinct->count() === 1) {
            $ops = (float) $distinct->first();
            return [
                'ops' => $this->formatPersen($ops) . '%',
                'bersih' => $this->formatPersen(100 - $ops) . '%',
            ];
        }

        return [
            'ops' => $this->formatPersen((float) $distinct->first()) . '–' . $this->formatPersen((float) $distinct->last()) . '%',
            'bersih' => $this->formatPersen(100 - (float) $distinct->last()) . '–' . $this->formatPersen(100 - (float) $distinct->first()) . '%',
        ];
    }

    /**
     * Collect monthly summary metrics shared by ketua and pengurus dashboards.
     */
    protected function buildDashboardStats(int $bulanIni, int $tahunIni): array
    {
        $this->ensureAppSchema();
        $activePersen = $this->getActivePersenOperasional();

        $koleksi = DB::selectOne("
            SELECT
                IFNULL(SUM(CASE WHEN k.kelompok = 'Minyak Jelantah' THEN ds.total ELSE 0 END), 0) AS total_minyak,
                IFNULL(SUM(CASE WHEN k.kelompok = 'Sampah'          THEN ds.total ELSE 0 END), 0) AS total_sampah
            FROM detail_setoran ds
            JOIN setoran_sampah s ON ds.id_setoran = s.id_setoran
            JOIN kategori_sampah k ON ds.id_kategori = k.id_kategori
            WHERE MONTH(s.tanggal) = ? AND YEAR(s.tanggal) = ?
        ", [$bulanIni, $tahunIni]);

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
            LEFT JOIN lingkungan l ON d.id_lingkungan = l.id_lingkungan
            WHERE MONTH(s.tanggal) = ? AND YEAR(s.tanggal) = ?
            GROUP BY s.tanggal, COALESCE(l.nama_lingkungan, d.nama_donatur, '-')
            ORDER BY s.tanggal DESC, MAX(s.id_setoran) DESC
        ", [$bulanIni, $tahunIni]);

        $aggPenjualan = DB::table('detail_setoran as ds')
            ->join('setoran_sampah as s', 'ds.id_setoran', '=', 's.id_setoran')
            ->whereMonth('s.tanggal', $bulanIni)
            ->whereYear('s.tanggal', $tahunIni)
            ->selectRaw('
                COALESCE(SUM(ds.harga_total), 0) as total_penjualan,
                COALESCE(' . $this->sqlPotonganSumExpr('ds.harga_total', 'ds.persen_operasional') . ', 0) as total_potongan,
                MIN(CASE WHEN ds.harga_total > 0 THEN COALESCE(ds.persen_operasional, 10) END) as min_persen,
                MAX(CASE WHEN ds.harga_total > 0 THEN COALESCE(ds.persen_operasional, 10) END) as max_persen
            ')
            ->first();

        $total_penjualan = $aggPenjualan ? (float) $aggPenjualan->total_penjualan : 0.0;
        $potonganOps = $aggPenjualan ? (float) $aggPenjualan->total_potongan : 0.0;

        $pengeluaranOps = (float) DB::table('biaya_operasional')
            ->whereMonth('tanggal_keluar', $bulanIni)
            ->whereYear('tanggal_keluar', $tahunIni)
            ->sum('biaya_keluar');

        $ops = $potonganOps - $pengeluaranOps;
        $bersih = $total_penjualan - $potonganOps;

        $persenValues = ($aggPenjualan && $aggPenjualan->min_persen !== null)
            ? [$aggPenjualan->min_persen, $aggPenjualan->max_persen]
            : [];
        $persenPeriode = $this->describePeriodPersen($persenValues, $activePersen);

        return compact('koleksi', 'setoran_terbaru', 'bersih', 'ops', 'persenPeriode');
    }
    /**
     * Collapse consecutive whitespace and trim outer spaces.
     */
    protected function normalizeSpaces(?string $value): string
    {
        return preg_replace('/\s+/', ' ', trim((string) $value)) ?? '';
    }

    /**
     * Find an existing row whose column matches the value ignoring letter case and spaces.
     */
    protected function findDuplicateName(
        string $table,
        string $column,
        string $value,
        ?string $ignoreColumn = null,
        mixed $ignoreValue = null,
        array $extraWhere = []
    ): ?string {
        $compact = mb_strtolower(preg_replace('/\s+/', '', $value) ?? '', 'UTF-8');

        $query = DB::table($table)
            ->whereRaw("LOWER(REPLACE({$column}, ' ', '')) = ?", [$compact]);

        if ($ignoreColumn !== null && $ignoreValue !== null) {
            $query->where($ignoreColumn, '!=', $ignoreValue);
        }

        foreach ($extraWhere as $col => $val) {
            $query->where($col, $val);
        }

        $match = $query->value($column);

        return $match !== null ? (string) $match : null;
    }

    /**
     * Build a consistent duplicate error message.
     */
    protected function duplicateNameMessage(string $label, string $input, string $existing): string
    {
        if (mb_strtolower($input, 'UTF-8') === mb_strtolower($existing, 'UTF-8')) {
            return "{$label} \"{$existing}\" sudah terdaftar.";
        }

        return "{$label} \"{$input}\" sudah terdaftar (sama dengan \"{$existing}\").";
    }

    protected function downloadXlsx(string $baseName, string $labelPeriode, array $rows, array $colWidths, string $sheetName)
    {
        $cleanLabel = preg_replace('/_+/', '_', str_replace([' ', '/', '(', ')', '-', ','], '_', $labelPeriode));
        $filename = $baseName . '_' . trim((string) $cleanLabel, '_') . '.xlsx';
        $binary = Xlsx::build($rows, $colWidths, $sheetName);

        return response()->streamDownload(function () use ($binary) {
            echo $binary;
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
