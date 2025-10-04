<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Dudi;
use App\Models\Magang;
use App\Models\Logbook;
use App\Models\SchoolSetting;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ========================
        // 1. Admin Default
        // ========================
        User::create([
            'name'     => 'Admin SIMMAS',
            'email'    => 'admin@simmas.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // ========================
        // 2. Guru Default
        // ========================
        $guruUser = User::create([
            'name'     => 'Guru Pembimbing',
            'email'    => 'guru@simmas.com',
            'password' => Hash::make('password'),
            'role'     => 'guru',
        ]);

        $guru = Guru::create([
            'user_id' => $guruUser->id,
            'nip'     => '1234567890',
            'nama'    => 'Pak Andi',
            'alamat'  => 'Jl. Pendidikan No. 2',
            'telepon' => '08123456781',
        ]);

        // ========================
        // 3. Siswa Default
        // ========================
        $siswaUser = User::create([
            'name'     => 'Siswa Test',
            'email'    => 'siswa@simmas.com',
            'password' => Hash::make('password'),
            'role'     => 'siswa',
        ]);

        $siswa = Siswa::create([
            'user_id' => $siswaUser->id,
            'nama'    => 'Budi Setiawan',
            'nis'     => '2024001',
            'kelas'   => 'XII RPL',
            'jurusan' => 'Rekayasa Perangkat Lunak',
            'alamat'  => 'Jl. Pendidikan No. 3',
            'telepon' => '08123456782',
        ]);

        // ========================
        // 4. DUDI Dummy
        // ========================
        $dudi1 = Dudi::create([
            'nama_perusahaan'   => 'PT Tech Indonesia',
            'alamat'            => 'Jl. Industri No. 10, Jakarta',
            'telepon'           => '0211234567',
            'email'             => 'hr@techindo.com',
            'penanggung_jawab'  => 'Budi Santoso',
            'status'            => 'aktif',
            'kuota'             => 10, // tambahkan kuota
        ]);

        $dudi2 = Dudi::create([
            'nama_perusahaan'   => 'CV Kreatif Digital',
            'alamat'            => 'Jl. Startup No. 21, Bandung',
            'telepon'           => '0229876543',
            'email'             => 'cs@kreatif.com',
            'penanggung_jawab'  => 'Ani Lestari',
            'status'            => 'aktif',
            'kuota'             => 8,
        ]);

        $dudi3 = Dudi::create([
            'nama_perusahaan'   => 'PT Mandala Kreatif',
            'alamat'            => 'Jl. Wiyung No. 34, Surabaya',
            'telepon'           => '0318765432',
            'email'             => 'info@mandala.com',
            'penanggung_jawab'  => 'Zidan Fikri Aditya',
            'status'            => 'tidak_aktif',
            'kuota'             => 5,
        ]);
        
        // ========================
        // 5. School Setting Default
        // ========================
        SchoolSetting::create([
            'logo'          => null,
            'nama_sekolah'  => 'SMK Negeri 1 SIMMAS',
            'alamat'        => 'Jl. Pendidikan No. 1, Kota Belajar',
            'telepon'       => '08123456789',
            'email'         => 'info@smkn1simmas.sch.id',
        ]);

        // ========================
        // 6. Magang Dummy
        // ========================
        $magang = Magang::create([
            'siswa_id'        => $siswa->id,
            'dudi_id'         => $dudi1->id,
            'guru_id'         => $guru->id,
            'status'          => 'pending',
            'nilai_akhir'     => null,
            'tanggal_mulai'   => now()->subDays(30),
            'tanggal_selesai' => now()->addDays(60),
        ]);

        // ========================
        // 7. Logbook Dummy
        // ========================
        Logbook::create([
            'siswa_id'       => $siswa->id,
            'magang_id'      => $magang->id,
            'tanggal'        => now()->subDays(5),
            'kegiatan'       => 'Mempelajari dasar Laravel',
            'kendala'        => 'Kesulitan memahami relasi',
            'deskripsi'      => 'eeeadd',
            'dokumentasi'    => null,
            'status'         => 'menunggu',
            'catatan_guru'   => null,
            'catatan_dudi'   => null,
        ]);

        Logbook::create([
            'siswa_id'       => $siswa->id,
            'magang_id'      => $magang->id,
            'tanggal'        => now()->subDays(3),
            'kegiatan'       => 'Membuat API Authentication JWT',
            'kendala'        => 'Error di middleware',
            'deskripsi'      => 'eeeadd',
            'dokumentasi'    => null,
            'status'         => 'disetujui',
            'catatan_guru'   => 'Bagus, sudah benar',
            'catatan_dudi'   => null,
        ]);
    }
}
