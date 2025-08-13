namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kehadiran;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Jumlah seluruh siswa
        $jumlahSiswa = Siswa::count();

        // Kehadiran hari ini
        $jumlahKehadiran = Kehadiran::whereDate('tanggal', Carbon::today())
                                    ->where('keterangan', 'Hadir')
                                    ->count();

        // Total kehadiran bulan ini
        $totalKehadiranBulanIni = Kehadiran::whereMonth('tanggal', Carbon::now()->month)
                                           ->whereYear('tanggal', Carbon::now()->year)
                                           ->where('keterangan', 'Hadir')
                                           ->count();

        // Data grafik mingguan
        $labels = [];
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::today()->subDays($i);
            $labels[] = $tanggal->format('l'); // Senin, Selasa, dst
            $data[] = Kehadiran::whereDate('tanggal', $tanggal)
                               ->where('keterangan', 'Hadir')
                               ->count();
        }

        return view('dashboard', compact(
            'jumlahSiswa',
            'jumlahKehadiran',
            'totalKehadiranBulanIni',
            'labels',
            'data'
        ));
    }
}
