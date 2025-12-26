<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\JanjiTemu;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        
        $user = Auth::user();

        // pastikan user punya record dokter
        $dokter = $user->dokter;
        if (!$dokter) {
            abort(403, 'Dokter tidak ditemukan');
        }

        $dokterId = $dokter->id;

        // Statistik
        $total     = JanjiTemu::where('dokter_id', $dokterId)->count();
        $menunggu  = JanjiTemu::where('dokter_id', $dokterId)->where('status','menunggu')->count();
        $disetujui = JanjiTemu::where('dokter_id', $dokterId)->where('status','disetujui')->count();
        $selesai   = JanjiTemu::where('dokter_id', $dokterId)->where('status','selesai')->count();

        // Janji hari ini
        $janjiToday = JanjiTemu::with('pasien.user')
            ->where('dokter_id', $dokterId)
            ->whereDate('tanggal', Carbon::today())
            ->orderBy('jam', 'asc')
            ->get();

            
        return view('dokter.dashboard', compact('total','menunggu','disetujui','selesai','janjiToday'));
    }
}
