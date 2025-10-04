<?php

namespace App\Http\Controllers;

use App\Models\Magang;
use Illuminate\Http\Request;

class MagangController extends BaseController
{
    // List semua magang
    public function index()
    {
        $magangs = Magang::with(['siswa.user','guru.user','dudi'])->get();
        return $this->successResponse($magangs, 'Daftar magang');
    }

    // Detail magang
    public function show($id)
    {
        $magang = Magang::with(['siswa.user','guru.user','dudi'])->findOrFail($id);
        return $this->successResponse($magang, 'Detail magang');
    }

    // Siswa apply magang (kuota belum berkurang)
    public function apply($dudi_id)
    {
        $user = auth('api')->user();

        if (!$user || $user->role !== 'siswa') {
            return $this->errorResponse('Hanya siswa yang bisa apply magang', 403);
        }

        $siswa = $user->siswa;
        if (!$siswa) {
            return $this->errorResponse('Data siswa tidak ditemukan', 404);
        }

        $dudi = \App\Models\Dudi::findOrFail($dudi_id);

        // Pastikan masih ada kuota tersisa
        if ($dudi->kuota <= 0) {
            return $this->errorResponse('Kuota magang sudah penuh', 400);
        }

        // Buat record magang (status pending, kuota belum dikurangi)
        $magang = Magang::create([
            'siswa_id' => $siswa->id,
            'dudi_id'  => $dudi->id,
            'status'   => 'pending',
        ]);

        return $this->successResponse($magang->load('dudi'), 'Berhasil apply magang (menunggu verifikasi guru)', 201);
    }

    // Guru verifikasi magang (baru kurangi kuota)
    public function verify(Request $request, $id)
    {
        $request->validate([
            'status'          => 'required|in:aktif,ditolak',
            'tanggal_mulai'   => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $user = auth('api')->user();
        if (!$user || $user->role !== 'guru') {
            return $this->errorResponse('Hanya guru yang bisa verifikasi magang', 403);
        }

        $guru = $user->guru;
        if (!$guru) {
            return $this->errorResponse('Data guru tidak ditemukan', 404);
        }

        $magang = Magang::with('dudi')->findOrFail($id);

        // Update status magang
        $magang->update([
            'status'          => $request->status,
            'guru_id'         => $guru->id,
            'tanggal_mulai'   => $request->tanggal_mulai ?? now(),
            'tanggal_selesai' => $request->tanggal_selesai ?? now()->addMonths(3),
        ]);

        // Jika diverifikasi aktif → kurangi kuota
        if ($request->status === 'aktif' && $magang->dudi->kuota > 0) {
            $magang->dudi->decrement('kuota');
        }

        return $this->successResponse($magang->load('dudi'), 'Magang berhasil diverifikasi');
    }

    // Guru beri nilai akhir
    public function grade(Request $request, $id)
    {
        $request->validate([
            'nilai_akhir' => 'required|numeric|min:0|max:100'
        ]);

        $user = auth('api')->user();
        if (!$user || $user->role !== 'guru') {
            return $this->errorResponse('Hanya guru yang bisa memberi nilai', 403);
        }

        $guru = $user->guru;
        if (!$guru) {
            return $this->errorResponse('Data guru tidak ditemukan', 404);
        }

        $magang = Magang::findOrFail($id);
        $magang->update([
            'nilai_akhir' => $request->nilai_akhir,
            'guru_id'     => $guru->id,
        ]);

        return $this->successResponse($magang, 'Nilai akhir berhasil diberikan');
    }

    // Admin assign siswa ke magang (langsung aktif → kurangi kuota)
    public function assign(Request $request)
    {
        $data = $request->validate([
            'siswa_id'        => 'required|exists:siswas,id',
            'guru_id'         => 'required|exists:gurus,id',
            'dudi_id'         => 'required|exists:dudis,id',
            'tanggal_mulai'   => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $dudi = \App\Models\Dudi::findOrFail($data['dudi_id']);

        if ($dudi->kuota <= 0) {
            return $this->errorResponse('Kuota magang sudah penuh', 400);
        }

        $magang = Magang::create(array_merge($data, [
            'status' => 'aktif'
        ]));

        // Kurangi kuota langsung karena status aktif
        $dudi->decrement('kuota');

        return $this->successResponse($magang->load('dudi'), 'Magang berhasil di-assign oleh admin', 201);
    }

    // Data magang milik siswa yang login
    public function myMagang()
    {
        $user = auth('api')->user();

        if (!$user || $user->role !== 'siswa') {
            return $this->errorResponse('Hanya siswa yang bisa melihat data ini', 403);
        }

        $siswa = $user->siswa;
        if (!$siswa) {
            return $this->errorResponse('Data siswa tidak ditemukan', 404);
        }

        $magang = Magang::with(['dudi','guru.user'])
            ->where('siswa_id', $siswa->id)
            ->get();

        return $this->successResponse($magang, 'Data magang siswa');
    }
}
