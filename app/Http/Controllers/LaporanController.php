<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Filter data
        $query = Kehadiran::with('siswa');

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $kehadiran = $query->get();

        // Daftar status untuk dropdown
        $statusList = ['Hadir', 'Sakit', 'Izin', 'Alpa'];

        return view('laporan.index', [
            'kehadiran' => $kehadiran,
            'statusList' => $statusList
        ]);
    }

    public function cetakPdf(Request $request)
    {
        $query = Kehadiran::with('siswa');

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $kehadiran = $query->get();

        $pdf = \PDF::loadView('laporan.pdf', [
            'kehadiran' => $kehadiran
        ]);

        return $pdf->download('laporan-kehadiran.pdf');
    }
}
