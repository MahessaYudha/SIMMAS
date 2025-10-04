<?php

namespace App\Http\Controllers;

use App\Models\Logbook;
use Illuminate\Http\Request;

class LogbookController extends BaseController
{
    public function index()
    {
        return $this->successResponse(
            Logbook::with(['siswa.user', 'magang'])->get(),
            'Daftar logbook'
        );
    }

    public function store(Request $request)
    {
        $user = auth('api')->user();
        if (!$user || $user->role !== 'siswa') {
            return $this->errorResponse('Hanya siswa yang bisa membuat logbook', 403);
        }

        $request->validate([
            'magang_id'   => 'required|exists:magangs,id',
            'tanggal'     => 'required|date',
            'deskripsi'   => 'required|string',
            'kegiatan'    => 'nullable|string',
            'kendala'     => 'nullable|string',
            'dokumentasi' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $data = $request->only([
            'magang_id',
            'tanggal',
            'deskripsi',
            'kegiatan',
            'kendala'
        ]);

        $data['siswa_id'] = $user->siswa->id;
        $data['status']   = 'menunggu';

        if ($request->hasFile('dokumentasi')) {
            $path = $request->file('dokumentasi')->store('logbooks', 'public');
            $data['dokumentasi'] = $path;
        }

        $logbook = Logbook::create($data);

        return $this->successResponse($logbook->load(['siswa.user','magang']), 'Logbook berhasil dibuat', 201);
    }

    public function show($id)
    {
        $logbook = Logbook::with(['siswa.user', 'magang'])->findOrFail($id);
        return $this->successResponse($logbook, 'Detail logbook');
    }

    public function update(Request $request, $id)
    {
        $logbook = Logbook::findOrFail($id);

        $request->validate([
            'tanggal'     => 'sometimes|date',
            'deskripsi'   => 'sometimes|string',
            'kegiatan'    => 'nullable|string',
            'kendala'     => 'nullable|string',
            'dokumentasi' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $data = $request->only(['tanggal','deskripsi','kegiatan','kendala']);

        if ($request->hasFile('dokumentasi')) {
            $path = $request->file('dokumentasi')->store('logbooks', 'public');
            $data['dokumentasi'] = $path;
        }

        $logbook->update($data);

        return $this->successResponse($logbook->load(['siswa.user','magang']), 'Logbook berhasil diperbarui');
    }

    public function destroy($id)
    {
        $logbook = Logbook::findOrFail($id);
        $logbook->delete(); // soft delete

        return $this->successResponse(null, 'Logbook berhasil dihapus');
    }

    public function restore($id)
    {
        $logbook = Logbook::withTrashed()->findOrFail($id);
        $logbook->restore();

        return $this->successResponse($logbook->load(['siswa.user','magang']), 'Logbook berhasil direstore');
    }

    // Guru verifikasi logbook
    public function verify(Request $request, $id)
    {
        $request->validate([
            'status'       => 'required|in:disetujui,ditolak',
            'catatan_guru' => 'nullable|string',
        ]);

        $logbook = Logbook::findOrFail($id);
        $logbook->update([
            'status'       => $request->status,
            'catatan_guru' => $request->catatan_guru
        ]);

        return $this->successResponse($logbook->load(['siswa.user','magang']), 'Logbook berhasil diverifikasi oleh guru');
    }

    // DUDI verifikasi logbook
    public function verifyByDudi(Request $request, $id)
    {
        $request->validate([
            'status'       => 'required|in:disetujui,ditolak',
            'catatan_dudi' => 'nullable|string',
        ]);

        $logbook = Logbook::findOrFail($id);
        $logbook->update([
            'status'       => $request->status,
            'catatan_dudi' => $request->catatan_dudi
        ]);

        return $this->successResponse($logbook->load(['siswa.user','magang']), 'Logbook berhasil diverifikasi oleh DUDI');
    }
}
