<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DokterController extends Controller
{
    public function index()
    {
        $dokters = Dokter::with('user')->get();
        return view('admin.dokter.index', compact('dokters'));
    }

    public function create()
    {
        return view('admin.dokter.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'            => 'required',
            'email'           => 'required|email|unique:users,email',
            'password'        => 'required|min:6',
            'spesialis'       => 'required',
            'no_str'          => 'required',
            'jadwal_praktek'  => 'required',
        ]);

        // user dokter
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'dokter',
        ]);

        // data dokter
        Dokter::create([
            'user_id'         => $user->id,
            'spesialis'       => $request->spesialis,
            'no_str'          => $request->no_str,
            'jadwal_praktek'  => $request->jadwal_praktek,
        ]);

        return redirect()->route('admin.dokter.index')
            ->with('alert-type', 'success')
            ->with('message', 'Data dokter berhasil ditambahkan');
    

    }

    public function edit(Dokter $dokter)
    {
        return view('admin.dokter.edit', compact('dokter'));
    }

    public function update(Request $request, Dokter $dokter)
    {
        $request->validate([
            'name'            => 'required',
            'email'           => 'required|email|unique:users,email,' . $dokter->user_id,
            'spesialis'       => 'required',
            'no_str'          => 'required',
            'jadwal_praktek'  => 'required',
        ]);

        // update user
        $dokter->user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        // update dokter
        $dokter->update([
            'spesialis'       => $request->spesialis,
            'no_str'          => $request->no_str,
            'jadwal_praktek'  => $request->jadwal_praktek,
        ]);

        return redirect()->route('admin.dokter.index')
            ->with('alert-type', 'success')
            ->with('message', 'Data dokter berhasil diperbarui');            
    }

    public function destroy(Dokter $dokter)
    {
        // hapus user otomatis hapus dokter (cascade)
        $dokter->user()->delete();

        return redirect()->route('admin.dokter.index')
            ->with('success', 'Dokter berhasil dihapus');
    }
}
