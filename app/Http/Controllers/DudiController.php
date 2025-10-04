<?php

namespace App\Http\Controllers;

use App\Models\Dudi;
use App\Models\Siswa;
use App\Models\Magang;
use Illuminate\Http\Request;

class DudiController extends Controller
{
    /**
     * List semua DUDI dengan kuota dan jumlah siswa yang sudah apply
     */
    public function index()
    {
        $dudis = Dudi::withCount([
            'magangs as jumlah_siswa_magang' => function ($query) {
                $query->where('status', 'aktif'); // hanya siswa yang aktif magang
            }
        ])->get()->map(function ($dudi) {
            $dudi->sisa_kuota = max(0, $dudi->kuota - $dudi->jumlah_siswa_magang);
            return $dudi;
        });

        return response()->json($dudis);
    }

    /**
     * Tambah DUDI baru
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_perusahaan'  => 'required|string|max:255',
            'alamat'           => 'required|string',
            'telepon'          => 'required|string',
            'email'            => 'required|email',
            'penanggung_jawab' => 'required|string|max:255',
            'status'           => 'required|in:aktif,tidak_aktif',
            'kuota'            => 'required|integer|min:0',
        ]);

        $dudi = Dudi::create($data);

        return response()->json($dudi, 201);
    }

    /**
     * Detail DUDI
     */
    public function show($id)
    {
        $dudi = Dudi::withCount([
            'magangs as jumlah_siswa_magang' => function ($query) {
                $query->where('status', 'aktif');
            }
        ])->findOrFail($id);

        $dudi->sisa_kuota = max(0, $dudi->kuota - $dudi->jumlah_siswa_magang);

        return response()->json($dudi);
    }

    /**
     * Update DUDI
     */
    public function update(Request $request, $id)
    {
        $dudi = Dudi::findOrFail($id);

        $data = $request->validate([
            'nama_perusahaan'  => 'sometimes|required|string|max:255',
            'alamat'           => 'sometimes|required|string',
            'telepon'          => 'sometimes|required|string',
            'email'            => 'sometimes|required|email',
            'penanggung_jawab' => 'sometimes|required|string|max:255',
            'status'           => 'sometimes|required|in:aktif,tidak_aktif',
            'kuota'            => 'sometimes|required|integer|min:0',
        ]);

        $dudi->update($data);

        return response()->json($dudi);
    }

    /**
     * Hapus DUDI
     */
    public function destroy($id)
    {
        $dudi = Dudi::findOrFail($id);
        $dudi->delete();

        return response()->json(['message' => 'DUDI deleted']);
    }

    /**
     * Statistik DUDI
     */
    public function stats()
    {
        return response()->json([
            'total_dudi'        => Dudi::count(),
            'dudi_aktif'        => Dudi::where('status', 'aktif')->count(),
            'dudi_tidak_aktif'  => Dudi::where('status', 'tidak_aktif')->count(),
            'total_siswa'       => Siswa::count(),
            'siswa_magang'      => Magang::where('status', 'aktif')->count(),
        ]);
    }
}
