<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Kehadiran;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Jumlah total siswa
        $jumlahSiswa = Siswa::count();

        // Kehadiran hari ini
        $jumlahKehadiranHariIni = Kehadiran::whereDate('created_at', Carbon::today())->count();

        // Data untuk grafik 7 hari terakhir
        $labels = [];
        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::today()->subDays($i);
            $labels[] = $tanggal->format('d M');
            $jumlah = Kehadiran::whereDate('created_at', $tanggal)->count();
            $data[] = $jumlah;
        }

        return view('dashboard', compact(
            'jumlahSiswa',
            'jumlahKehadiranHariIni',
            'labels',
            'data'
        ));
    }
}
