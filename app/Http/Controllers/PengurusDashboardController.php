<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class PengurusDashboardController extends Controller
{
    public function index()
    {
        $stats = $this->buildDashboardStats((int) date('n'), (int) date('Y'));

        return view('pengurus.dashboard', $stats);
    }
}
