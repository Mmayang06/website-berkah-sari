<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pengaturan')) {
            Schema::create('pengaturan', function (Blueprint $table) {
                $table->string('key', 100)->primary();
                $table->string('value', 255);
                $table->timestamps();
            });
        }

        DB::table('pengaturan')->updateOrInsert(
            ['key' => 'persen_operasional'],
            ['value' => '10', 'created_at' => now(), 'updated_at' => now()]
        );

        if (Schema::hasTable('detail_setoran') && !Schema::hasColumn('detail_setoran', 'persen_operasional')) {
            Schema::table('detail_setoran', function (Blueprint $table) {
                $table->decimal('persen_operasional', 5, 2)->default(10)->after('harga_total');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('detail_setoran') && Schema::hasColumn('detail_setoran', 'persen_operasional')) {
            Schema::table('detail_setoran', function (Blueprint $table) {
                $table->dropColumn('persen_operasional');
            });
        }

        Schema::dropIfExists('pengaturan');
    }
};
