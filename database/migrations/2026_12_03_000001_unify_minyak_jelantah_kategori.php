<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('kategori_sampah')) {
            return;
        }

        DB::transaction(function () {
            $mijelRows = DB::table('kategori_sampah')
                ->where('kelompok', 'Minyak Jelantah')
                ->orderBy('id_kategori', 'asc')
                ->get();

            if ($mijelRows->isEmpty()) {
                DB::table('kategori_sampah')->insert([
                    'kelompok' => 'Minyak Jelantah',
                    'jenis' => 'Minyak Jelantah',
                    'satuan' => 'Liter',
                    'keterangan' => 'Minyak jelantah bekas pakai rumah tangga.',
                ]);
                return;
            }

            $keepId = $mijelRows->first()->id_kategori;
            $extraIds = $mijelRows->skip(1)->pluck('id_kategori')->all();

            DB::table('kategori_sampah')
                ->where('id_kategori', $keepId)
                ->update([
                    'jenis' => 'Minyak Jelantah',
                    'satuan' => 'Liter',
                    'keterangan' => 'Minyak jelantah bekas pakai rumah tangga.',
                ]);

            if (!empty($extraIds)) {
                DB::table('detail_setoran')
                    ->whereIn('id_kategori', $extraIds)
                    ->update(['id_kategori' => $keepId]);

                DB::table('harga_pengepul')
                    ->whereIn('id_kategori', $extraIds)
                    ->delete();

                DB::table('kategori_sampah')
                    ->whereIn('id_kategori', $extraIds)
                    ->delete();
            }
        });
    }

    public function down(): void
    {
        // Tidak memulihkan sub-jenis lama karena Minyak Jelantah kini tunggal
    }
};
