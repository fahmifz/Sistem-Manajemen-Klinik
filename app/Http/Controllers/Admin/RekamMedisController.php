<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RekamMedis;
use Illuminate\Support\Facades\Auth;

class RekamMedisController extends Controller
{
    // Tampilkan daftar rekam medis
    public function index()
    {
        $user = Auth::user();

if (!$user->dokter) {
    abort(403, 'Profil dokter belum dibuat oleh admin');
}

$dokterId = $user->dokter->id;
        $rekamMedis = RekamMedis::with(['pasien.user','dokter.user'])->paginate(10);
        return view('admin.rekam-medis.index', compact('rekamMedis'));
    }

    // Tampilkan detail rekam medis
    public function show($id)
    {
        $rekam = RekamMedis::with(['pasien.user','dokter.user'])->findOrFail($id);
        return view('admin.rekam-medis.show', compact('rekam'));
    }

    // Hapus rekam medis
    public function destroy($id)
    {
        $rekam = RekamMedis::findOrFail($id);

        // Hapus rekam medis
        $rekam->delete();

        return redirect()->route('admin.rekam-medis.index')
                         ->with('success', 'Rekam medis berhasil dihapus.');
    }
}
