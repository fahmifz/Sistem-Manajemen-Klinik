<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\JanjiTemu;
use App\Models\Dokter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class JanjiTemuController extends Controller
{
    public function index()
    {
        $pasienId = Auth::user()->pasien->id;

        $janjiTemus = JanjiTemu::with('dokter.user')
            ->where('pasien_id', $pasienId)
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('pasien.janji_temu.index', compact('janjiTemus'));
    }

    public function create()
    {
        $dokters = Dokter::with('user')->get();
        return view('pasien.janji_temu.create', compact('dokters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'dokter_id' => 'required|exists:dokters,id',
            'tanggal'   => 'required|date',
            'jam'       => 'required',
            'keluhan'   => 'required|string',
        ]);

        // dd (Auth::user()->pasien->id);
        JanjiTemu::create([
        'user_id'   => Auth::id(),
        'pasien_id' => Auth::user()->pasien->id,
        'dokter_id' => $request->dokter_id,
        'tanggal'   => $request->tanggal,
        'jam'       => $request->jam,
        'keluhan'   => $request->keluhan,
        'status'    => 'menunggu',
    ]);


        return redirect()->route('pasien.janji-temu.index')
            ->with('success', 'Janji temu berhasil dibuat');
    }

    public function show($id)
    {
        $janji = JanjiTemu::with('dokter.user')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('pasien.janji_temu.show', compact('janji'));
    }


    public function destroy($id)
    {
        $pasien = Auth::user()->pasien;

        if (!$pasien) {
            return redirect()->route('pasien.dashboard')
                             ->with('error', 'Profil pasien belum dibuat. Hubungi admin.');
        }

        $janji = JanjiTemu::findOrFail($id);

        if ($janji->pasien_id != $pasien->id) {
            abort(403, 'Akses ditolak');
        }

        $janji->delete();

        return redirect()->route('pasien.janji-temu.index')
                         ->with('success', 'Janji temu berhasil dibatalkan.');
    }
}
