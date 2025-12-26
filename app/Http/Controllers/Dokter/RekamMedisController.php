<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\JanjiTemu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RekamMedisController extends Controller
{
    public function index()
    {
        $dokterId = Auth::user()->dokter->id;

        $janjiTemus = JanjiTemu::with('pasien.user')
            ->where('dokter_id', $dokterId)
            ->where('status', 'disetujui')
            ->get();

        return view('dokter.rekam-medis.index', compact('janjiTemus'));
    }

    public function create($id)
    {
        $janji = JanjiTemu::with('pasien.user')->findOrFail($id);

        if ($janji->dokter_id != Auth::user()->dokter->id) {
            abort(403);
        }

        return view('dokter.rekam-medis.create', compact('janji'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'diagnosa' => 'required|string',
            'tindakan' => 'required|string',
            'catatan'  => 'nullable|string',
        ]);

        $janji = JanjiTemu::findOrFail($id);

        if ($janji->dokter_id != Auth::user()->dokter->id) {
            abort(403);
        }

        // SIMPAN REKAM MEDIS
        $janji->rekamMedis()->create([
            'dokter_id'       => Auth::user()->dokter->id,
            'pasien_id'       => $janji->pasien_id,
            'diagnosa'        => $request->diagnosa,
            'tindakan'        => $request->tindakan,
            'catatan'         => $request->catatan,
            'tanggal_periksa' => now(),
        ]);

        // UPDATE STATUS JANJI
        $janji->update([
            'status' => 'selesai'
        ]);

        return redirect()
            ->route('dokter.dashboard')
            ->with('success', 'Rekam medis berhasil disimpan');
    }
}
