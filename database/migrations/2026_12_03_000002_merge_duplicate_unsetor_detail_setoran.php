<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('detail_setoran') || !Schema::hasTable('setoran_sampah')) {
            return;
        }

        DB::transaction(function () {
            $rows = DB::table('detail_setoran as ds')
                ->join('setoran_sampah as s', 'ds.id_setoran', '=', 's.id_setoran')
                ->join('donatur as d', 's.id_donatur', '=', 'd.id_donatur')
                ->whereNull('ds.id_penyetoran')
                ->select('ds.id_detail', 'ds.id_setoran', 'ds.total', 'ds.id_kategori', 's.tanggal', 'd.id_lingkungan')
                ->orderBy('ds.id_detail', 'asc')
                ->get();

            $groups = $rows->groupBy(function ($r) {
                return date('Y-m-d', strtotime($r->tanggal)) . '|' . $r->id_lingkungan . '|' . $r->id_kategori;
            });

            foreach ($groups as $items) {
                if ($items->count() <= 1) {
                    continue;
                }

                $keep = $items->first();
                $totalSum = $items->sum('total');
                $extraDetailIds = $items->skip(1)->pluck('id_detail')->all();
                $extraSetoranIds = $items->skip(1)->pluck('id_setoran')->unique()->all();

                DB::table('detail_setoran')
                    ->where('id_detail', $keep->id_detail)
                    ->update(['total' => $totalSum]);

                DB::table('detail_setoran')
                    ->whereIn('id_detail', $extraDetailIds)
                    ->delete();

                foreach ($extraSetoranIds as $sid) {
                    if (!DB::table('detail_setoran')->where('id_setoran', $sid)->exists()) {
                        DB::table('setoran_sampah')->where('id_setoran', $sid)->delete();
                    }
                }
            }
        });
    }

    public function down(): void
    {
        // Tidak memisahkan ulang setoran yang sudah digabung
    }
};
