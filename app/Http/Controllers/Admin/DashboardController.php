<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\JanjiTemu;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPasien = Pasien::count();
        $totalDokter = Dokter::count();
        $totalJanji  = JanjiTemu::count();

        $menunggu = JanjiTemu::where('status', 'menunggu')->count();

        $janjiHariIni = JanjiTemu::whereDate('tanggal', Carbon::today())->count();

        return view('admin.dashboard', compact(
            'totalPasien',
            'totalDokter',
            'totalJanji',
            'menunggu',
            'janjiHariIni'
        ));
    }
}
