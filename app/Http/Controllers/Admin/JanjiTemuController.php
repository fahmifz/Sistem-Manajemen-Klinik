<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JanjiTemu;
use Illuminate\Http\Request;

class JanjiTemuController extends Controller
{
    public function index(Request $request)
    {
        $janjiTemus = JanjiTemu::with([
                'pasien.user',
                'dokter.user'
            ])
            ->when($request->search, function ($q) use ($request) {
                $q->where('tanggal', 'like', "%{$request->search}%")
                ->orWhere('keluhan', 'like', "%{$request->search}%")
                ->orWhereHas('pasien.user', function ($u) use ($request) {
                    $u->where('name', 'like', "%{$request->search}%");
                })
                ->orWhereHas('dokter.user', function ($u) use ($request) {
                    $u->where('name', 'like', "%{$request->search}%");
                });
            })
            ->orderBy('tanggal', 'desc')
            ->paginate(10);

        return view('admin.janji_temu.index', compact('janjiTemus'));
    }
        public function setujui($id)
    {
        JanjiTemu::findOrFail($id)
            ->update(['status' => 'disetujui']);

        return back()->with('success', 'Janji berhasil disetujui.');
    }

        public function selesai($id)
    {
        JanjiTemu::findOrFail($id)
            ->update(['status' => 'selesai']);

        return back()->with('success', 'Janji ditandai selesai.');
    }

     public function batal($id)
    {
        $janji = JanjiTemu::findOrFail($id);
        $janji->status = 'batal';
        $janji->save();

        return redirect()->back()->with('success', 'Janji temu berhasil dibatalkan');
    }

        public function destroy($id)
    {
        $janji = JanjiTemu::findOrFail($id);

        if ($janji->rekamMedis()->count() > 0) {
            return redirect()->route('admin.janji-temu.index')
                            ->with('error', 'Janji temu ini tidak dapat dihapus karena sudah memiliki rekam medis.');
        }

        $janji->delete();

        return redirect()->route('admin.janji-temu.index')
                        ->with('success', 'Janji temu berhasil dihapus.');
    }
}
