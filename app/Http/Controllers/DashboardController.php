<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Dudi;
use App\Models\Logbook;
use App\Models\User;
use App\Models\Magang;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function stats()
    {
        return response()->json([
            // Total semua siswa
            'total_siswa' => Siswa::count(),

            // Total semua DUDI partner
            'total_dudi' => Dudi::count(),

            // Jumlah siswa yang sedang aktif magang
            'siswa_magang' => Magang::where('status', 'aktif')->count(),

            // Jumlah logbook yang diinput hari ini
            'logbook_hari_ini' => Logbook::whereDate('tanggal', Carbon::today())->count(),
        ]);
    }
}
