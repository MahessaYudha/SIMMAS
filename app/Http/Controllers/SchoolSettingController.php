<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolSetting;

class SchoolSettingController extends Controller
{
    // Ambil record pertama (atau 204 jika kosong)
    public function index()
    {
        $setting = SchoolSetting::first();
        if (!$setting) {
            return response()->json(null, 204);
        }
        return response()->json($setting, 200);
    }

    // Lihat detail by id
    public function show($id)
    {
        return response()->json(SchoolSetting::findOrFail($id));
    }

    // Simpan baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'logo'         => 'nullable|string',
            'nama_sekolah' => 'required|string|max:255',
            'alamat'       => 'required|string',
            'telepon'      => 'required|string',
            'email'        => 'required|email',
        ]);

        $setting = SchoolSetting::create($data);

        return response()->json($setting, 201);
    }

    // Update
    public function update(Request $request, $id)
    {
        $setting = SchoolSetting::findOrFail($id);

        $data = $request->validate([
            'logo'         => 'nullable|string',
            'nama_sekolah' => 'sometimes|string|max:255',
            'alamat'       => 'sometimes|string',
            'telepon'      => 'sometimes|string',
            'email'        => 'sometimes|email',
        ]);

        $setting->update($data);

        return response()->json($setting, 200);
    }

    // Hapus (soft/normal tergantung migration)
    public function destroy($id)
    {
        $setting = SchoolSetting::findOrFail($id);
        $setting->delete();

        return response()->json(['message' => 'School setting deleted'], 200);
    }
}
