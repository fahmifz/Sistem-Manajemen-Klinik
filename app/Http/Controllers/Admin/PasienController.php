<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasienController extends Controller
{
    public function index()
    {
        $pasiens = Pasien::with('user')->get();
        return view('admin.pasien.index', compact('pasiens'));
    }

    public function create()
    {
        return view('admin.pasien.create');
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name'           => 'required',
            'email'          => 'required|email|unique:users',
            'password'       => 'required|min:6',
            'nik'            => 'required',
            'alamat'         => 'required',
            'tanggal_lahir'  => 'required|date',
            'jenis_kelamin'  => 'required',
            'no_hp'          => 'required',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'pasien',
        ]);

        Pasien::create([
            'user_id'        => $user->id,
            'nik'            => $request->nik,
            'alamat'         => $request->alamat,
            'tanggal_lahir'  => $request->tanggal_lahir,
            'jenis_kelamin'  => $request->jenis_kelamin,
            'no_hp'          => $request->no_hp,
        ]);

        return redirect()->route('admin.pasien.index')
            ->with('success', 'Pasien berhasil ditambahkan');
    }

    public function edit(Pasien $pasien)
    {
        $pasien->load('user');
        return view('admin.pasien.edit', compact('pasien'));
    }

    public function update(Request $request, Pasien $pasien)
    {
        $request->validate([
            'nik' => 'required',
            'alamat' => 'required',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'no_hp' => 'required',
        ]);

        $pasien->update([
            'nik'           => $request->nik,
            'alamat'        => $request->alamat,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_hp'         => $request->no_hp,
        ]);

        return redirect()->route('admin.pasien.index')
            ->with('alert-type', 'success')
            ->with('message', 'Data pasien berhasil diperbarui');

    }



        public function destroy(Pasien $pasien)
    {
        $user = $pasien->user;

        if ($user->janjiTemu()->exists()) {
            return redirect()->route('admin.pasien.index')
                ->with('alert-type', 'error')
                ->with('message', 'Pasien ini masih memiliki janji temu. Hapus janji temu dulu.');
        }

        $user->delete();
        return redirect()->route('admin.pasien.index')
            ->with('alert-type', 'success')
            ->with('message', 'Pasien berhasil dihapus');
    }

}
