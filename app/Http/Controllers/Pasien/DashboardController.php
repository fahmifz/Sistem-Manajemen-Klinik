<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\JanjiTemu;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Statistik
        $totalJanji = JanjiTemu::where('user_id', $userId)->count();

        $menunggu = JanjiTemu::where('user_id', $userId)
            ->where('status', 'menunggu')
            ->count();

        $disetujui = JanjiTemu::where('user_id', $userId)
            ->where('status', 'disetujui')
            ->count();

        $selesai = JanjiTemu::where('user_id', $userId)
            ->where('status', 'selesai')
            ->count();

        // Janji terdekat
        $janjiTerdekat = JanjiTemu::with('dokter.user')
            ->where('user_id', $userId)
            ->whereDate('tanggal', '>=', now())
            ->orderBy('tanggal')
            ->orderBy('jam')
            ->first();

        // Riwayat terakhir
        $janjiTerakhir = JanjiTemu::with('dokter.user')
            ->where('user_id', $userId)
            ->orderBy('tanggal', 'desc')
            ->limit(5)
            ->get();

        return view('pasien.dashboard', compact(
            'totalJanji',
            'menunggu',
            'disetujui',
            'selesai',
            'janjiTerdekat',
            'janjiTerakhir'
        ));
    }
}
