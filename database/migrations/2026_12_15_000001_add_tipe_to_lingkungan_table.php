<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('lingkungan') && !Schema::hasColumn('lingkungan', 'tipe')) {
            Schema::table('lingkungan', function (Blueprint $table) {
                $table->string('tipe', 20)->default('lingkungan')->after('nama_lingkungan');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('lingkungan') && Schema::hasColumn('lingkungan', 'tipe')) {
            Schema::table('lingkungan', function (Blueprint $table) {
                $table->dropColumn('tipe');
            });
        }
    }
};
