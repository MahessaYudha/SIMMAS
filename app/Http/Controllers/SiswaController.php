<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    public function index()
    {
        return response()->json(Siswa::with('user')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'     => 'required|string',
            'alamat'   => 'nullable|string',
            'telepon'  => 'nullable|string',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
            'nis'      => 'required|unique:siswas',
            'kelas'    => 'required|string',
            'jurusan'  => 'required|string',
        ]);

        // Buat akun user untuk login siswa
        $user = User::create([
            'name'     => $data['nama'], // user.name ambil dari siswa.nama
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'siswa',
        ]);

        // Buat data siswa
        $siswa = Siswa::create([
            'user_id' => $user->id,
            'nis'     => $data['nis'],
            'nama'    => $data['nama'],
            'alamat'  => $data['alamat'] ?? null,
            'telepon' => $data['telepon'] ?? null,
            'kelas'   => $data['kelas'],
            'jurusan' => $data['jurusan'],
        ]);

        return response()->json($siswa->load('user'), 201);
    }

    public function show($id)
    {
        return response()->json(Siswa::with('user')->findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $data = $request->validate([
            'nama'     => 'sometimes|required|string',
            'alamat'   => 'nullable|string',
            'telepon'  => 'nullable|string',
            'email'    => 'sometimes|required|email|unique:users,email,' . $siswa->user_id,
            'nis'      => 'sometimes|required|unique:siswas,nis,' . $siswa->id,
            'kelas'    => 'sometimes|required|string',
            'jurusan'  => 'sometimes|required|string',
        ]);

        // update tabel siswa
        $siswa->update($request->only(['nama','alamat','telepon','nis','kelas','jurusan']));

        // update tabel user
        if (isset($data['nama']) || isset($data['email'])) {
            $siswa->user->update([
                'name'  => $data['nama'] ?? $siswa->nama,
                'email' => $data['email'] ?? $siswa->user->email,
            ]);
        }

        return response()->json($siswa->load('user'));
    }

    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->user->delete();
        $siswa->delete();

        return response()->json(['message' => 'Siswa deleted']);
    }
}
