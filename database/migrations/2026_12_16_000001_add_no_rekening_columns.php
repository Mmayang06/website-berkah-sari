<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('lingkungan') && !Schema::hasColumn('lingkungan', 'no_rekening')) {
            Schema::table('lingkungan', function (Blueprint $table) {
                $table->string('no_rekening', 100)->nullable()->after('tipe');
            });
        }

        if (Schema::hasTable('tabungan_lingkungan') && !Schema::hasColumn('tabungan_lingkungan', 'no_rekening')) {
            Schema::table('tabungan_lingkungan', function (Blueprint $table) {
                $table->string('no_rekening', 100)->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tabungan_lingkungan') && Schema::hasColumn('tabungan_lingkungan', 'no_rekening')) {
            Schema::table('tabungan_lingkungan', function (Blueprint $table) {
                $table->dropColumn('no_rekening');
            });
        }

        if (Schema::hasTable('lingkungan') && Schema::hasColumn('lingkungan', 'no_rekening')) {
            Schema::table('lingkungan', function (Blueprint $table) {
                $table->dropColumn('no_rekening');
            });
        }
    }
};
