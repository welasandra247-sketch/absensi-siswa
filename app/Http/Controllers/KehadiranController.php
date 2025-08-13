<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\WAGatewaySetting;
use Illuminate\Support\Facades\Http;

function sendWhatsApp($to, $message)
{
    $setting = WAGatewaySetting::first();
    if (!$setting) {
        return false; // Jika belum ada pengaturan
    }

    $response = Http::post($setting->api_url, [
        'api_key' => $setting->api_key,
        'sender'  => $setting->sender_number,
        'number'  => $to,
        'message' => $message
    ]);

    return $response->successful();
}
class KehadiranController extends Controller
{
    public function index()
    {
        $kehadiran = Kehadiran::with('siswa')
            ->latest()
            ->paginate(15);

        return view('kehadiran.index', compact('kehadiran'));
    }

    public function create()
    {
        $siswas = Siswa::orderBy('nama')->get();
        return view('kehadiran.create', compact('siswas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'tanggal' => 'required|date',
            'keterangan' => 'required|in:Hadir,Izin,Sakit,Alpa',
        ]);

        // Cegah duplikat absensi per hari per siswa
        $exists = Kehadiran::where('siswa_id', $data['siswa_id'])
            ->whereDate('tanggal', Carbon::parse($data['tanggal']))
            ->first();

        if ($exists) {
            return back()
                ->withErrors(['siswa_id' => 'Kehadiran hari ini untuk siswa ini sudah tercatat.'])
                ->withInput();
        }

        Kehadiran::create([
            'siswa_id' => $data['siswa_id'],
            'tanggal' => Carbon::parse($data['tanggal']),
            'keterangan' => $data['keterangan'],
        ]);

        return redirect()->route('kehadiran.index')->with('success', 'Kehadiran berhasil disimpan.');
    }

    public function rekap(Request $request)
    {
        $month = $request->get('month', Carbon::now()->format('Y-m'));
        $start = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $rekap = Kehadiran::with('siswa')
            ->whereDate('tanggal', '>=', $start)
            ->whereDate('tanggal', '<=', $end)
            ->orderBy('tanggal')
            ->get()
            ->groupBy(function ($item) {
                return $item->tanggal->toDateString();
            });

        return view('kehadiran.rekap', compact('rekap', 'month'));
    }

    public function grafik()
{
    // Ambil jumlah siswa hadir per kelas
    $data = \DB::table('kehadirans')
        ->join('siswas', 'kehadirans.siswa_id', '=', 'siswas.id')
        ->select('siswas.kelas', \DB::raw('count(*) as total'))
        ->where('kehadirans.status', 'Hadir') // kalau statusnya ada
        ->groupBy('siswas.kelas')
        ->get();

    $labels = $data->pluck('kelas');
    $values = $data->pluck('total');

    return view('grafik.kehadiran', compact('labels', 'values'));
}
    public function laporanPdf(Request $request)
    {
        $month = $request->get('month', Carbon::now()->format('Y-m'));
        $start = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $data = Kehadiran::with('siswa')
            ->whereDate('tanggal', '>=', $start)
            ->whereDate('tanggal', '<=', $end)
            ->orderBy('tanggal')
            ->get();

        // Stub: ganti nanti dengan PDF generator jika perlu
        return view('kehadiran.laporan_pdf_stub', compact('data', 'month'));
    }

}
