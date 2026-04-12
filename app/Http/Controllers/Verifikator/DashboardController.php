<?php

namespace App\Http\Controllers\Verifikator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $disetujui = DB::table('laporan_aktual')
                ->whereNull('deleted_at')
                ->where('status_aktual', 'Disetujui')
                ->count()
            + DB::table('laporan_potensial')
                ->whereNull('deleted_at')
                ->where('status_potensial', 'Disetujui')
                ->count();

        $diproses = DB::table('laporan_aktual')
                ->whereNull('deleted_at')
                ->where('status_aktual', 'Diproses')
                ->count()
            + DB::table('laporan_potensial')
                ->whereNull('deleted_at')
                ->where('status_potensial', 'Diproses')
                ->count();

        $ditolak = DB::table('laporan_aktual')
                ->whereNull('deleted_at')
                ->where('status_aktual', 'Ditolak')
                ->count()
            + DB::table('laporan_potensial')
                ->whereNull('deleted_at')
                ->where('status_potensial', 'Ditolak')
                ->count();

        return view('verifikator.dashboard', compact('disetujui', 'diproses', 'ditolak'));
    }

    public function getChartData(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));

        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Oct', 'Nov', 'Des'];

        $dataAktual    = [];
        $dataPotensial = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $dataAktual[] = DB::table('laporan_aktual')
                ->whereNull('deleted_at')
                ->whereYear('tanggal_aktual', $tahun)
                ->whereMonth('tanggal_aktual', $bulan)
                ->count();

            $dataPotensial[] = DB::table('laporan_potensial')
                ->whereNull('deleted_at')
                ->whereYear('tanggal_potensial', $tahun)
                ->whereMonth('tanggal_potensial', $bulan)
                ->count();
        }

        return response()->json([
            'labels'    => $months,
            'aktual'    => $dataAktual,
            'potensial' => $dataPotensial,
        ]);
    }

    /**
     * Ambil jumlah laporan berstatus Diproses untuk badge sidebar.
     * Dipanggil via route AJAX dari layout.
     */
    public static function getBadgeCounts()
    {
        $aktual = DB::table('laporan_aktual')
            ->whereNull('deleted_at')
            ->where('status_aktual', 'Diproses')
            ->count();

        $potensial = DB::table('laporan_potensial')
            ->whereNull('deleted_at')
            ->where('status_potensial', 'Diproses')
            ->count();

        return [
            'aktual'    => $aktual,
            'potensial' => $potensial,
            'total'     => $aktual + $potensial,
        ];
    }
}