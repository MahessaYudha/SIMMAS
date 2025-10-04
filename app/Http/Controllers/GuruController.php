<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuruController extends Controller
{
    public function index()
    {
        return response()->json(Guru::with('user')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'     => 'required|string',
            'alamat'   => 'nullable|string',
            'telepon'  => 'nullable|string',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
            'nip'      => 'required|unique:gurus',
            'mapel'    => 'nullable|string',
        ]);

        // Buat user akun login
        $user = User::create([
            'name'     => $data['nama'], // name di tabel users
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'guru',
        ]);

        // Buat data guru
        $guru = Guru::create([
            'user_id' => $user->id,
            'nama'    => $data['nama'],
            'alamat'  => $data['alamat'] ?? null,
            'telepon' => $data['telepon'] ?? null,
            'nip'     => $data['nip'],
            'mapel'   => $data['mapel'] ?? null,
        ]);

        return response()->json($guru->load('user'), 201);
    }

    public function show($id)
    {
        return response()->json(Guru::with('user')->findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);

        $data = $request->validate([
            'nama'     => 'sometimes|required|string',
            'alamat'   => 'nullable|string',
            'telepon'  => 'nullable|string',
            'email'    => 'sometimes|required|email|unique:users,email,' . $guru->user_id,
            'nip'      => 'sometimes|required|unique:gurus,nip,' . $guru->id,
            'mapel'    => 'nullable|string',
        ]);

        // Update tabel guru
        $guru->update($request->only(['nama','alamat','telepon','nip','mapel']));

        // Update tabel user
        if (isset($data['nama']) || isset($data['email'])) {
            $guru->user->update([
                'name'  => $data['nama'] ?? $guru->nama,
                'email' => $data['email'] ?? $guru->user->email,
            ]);
        }

        return response()->json($guru->load('user'));
    }

    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);
        $guru->user->delete();
        $guru->delete();

        return response()->json(['message' => 'Guru deleted']);
    }
}
