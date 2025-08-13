<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kehadiran;
use App\Models\Siswa;
use Carbon\Carbon;
use DB;

class GrafikController extends Controller
{
    public function index()
    {
        // Ambil daftar kelas unik dari tabel siswa
        $kelasList = Siswa::select('kelas')->distinct()->pluck('kelas');

        // Ambil data kehadiran per hari per kelas
        $dataGrafik = [];
        foreach ($kelasList as $kelas) {
            $kehadiran = Kehadiran::select(
                    DB::raw('DATE(tanggal) as tanggal'),
                    DB::raw('count(*) as total')
                )
                ->whereHas('siswa', function($q) use ($kelas) {
                    $q->where('kelas', $kelas);
                })
                ->groupBy('tanggal')
                ->orderBy('tanggal', 'ASC')
                ->get();

            $labels = $kehadiran->pluck('tanggal')->map(function($tgl) {
                return Carbon::parse($tgl)->format('d-m-Y');
            });

            $values = $kehadiran->pluck('total');

            $dataGrafik[] = [
                'kelas' => $kelas,
                'labels' => $labels,
                'values' => $values
            ];
        }

        return view('grafik.index', compact('dataGrafik'));
    }
}
