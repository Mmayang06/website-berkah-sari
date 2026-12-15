<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KetuaDashboardController extends Controller
{
    public function index()
    {
        $stats = $this->buildDashboardStats((int) date('n'), (int) date('Y'));

        $tabungan_lingkungan = 0;
        if (Schema::hasTable('tabungan_lingkungan')) {
            $tabungan_lingkungan = (float) DB::table('tabungan_lingkungan')
                ->where('status', 'Ditabung')
                ->sum('nominal');
        }

        return view('ketua.dashboard', array_merge($stats, [
            'tabungan_lingkungan' => $tabungan_lingkungan,
        ]));
    }
}
