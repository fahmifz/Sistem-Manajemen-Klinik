<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\JanjiTemu;
use Illuminate\Support\Facades\Auth;

class JanjiTemuController extends Controller
{
    // READ
    public function index()
    {
        $dokterId = Auth::user()->dokter->id;

        $janjiTemus = JanjiTemu::with('pasien.user')
            ->where('dokter_id', $dokterId)
            ->orderBy('tanggal')
            ->orderBy('jam')
            ->get();

        return view('dokter.janji-temu.index', compact('janjiTemus'));
    }

    // UPDATE → setujui
    public function setujui($id)
    {
        $janji = JanjiTemu::findOrFail($id);

        if ($janji->dokter_id != Auth::user()->dokter->id) {
            abort(403);
        }

        $janji->status = 'disetujui';
        $janji->save();

        return back()->with('success', 'Janji temu disetujui');
    }

    // UPDATE → selesai
    public function selesai($id)
    {
        $janji = JanjiTemu::findOrFail($id);

        if ($janji->dokter_id != Auth::user()->dokter->id) {
            abort(403);
        }

        $janji->status = 'selesai';
        $janji->save();

        return back()->with('success', 'Janji temu selesai');
    }

        public function batal($id)
    {
        $janji = JanjiTemu::findOrFail($id);

        if ($janji->dokter_id != Auth::user()->dokter->id) {
            abort(403, "Tidak diizinkan membatalkan janji ini.");
        }

        $janji->status = 'batal';
        $janji->save();

        return back()->with('success', 'Janji temu dibatalkan.');
    }

}
