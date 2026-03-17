<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\LaporanAktual;
use App\Models\LaporanPotensial;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $aktual = LaporanAktual::select(
                'id',
                'judul_aktual as judul',
                'status_aktual as status',
                'created_at as waktu',
                DB::raw("'Aktual' as tipe")
            )
            ->where('pengguna_id', $userId);

        $laporan = DB::query()
            ->fromSub(
                LaporanPotensial::select(
                        'id',
                        'judul_potensial as judul',
                        'status_potensial as status',
                        'updated_at as waktu',
                        DB::raw("'Potensial' as tipe")
                    )
                    ->where('pengguna_id', $userId)
                    ->unionAll($aktual),
                'laporan'
            )
            ->orderBy('waktu', 'desc')
            ->paginate(9);

        return view('user.laporan.index', compact('laporan'));
    }

    public function show(string $tipe, int $id)
    {
        $userId = Auth::id();

        if ($tipe === 'aktual') {
            // pakai DB::table agar field-nya flat dan cocok dengan _status-timeline
            $laporan = DB::table('laporan_aktual as la')
                ->join('pengguna as p', 'la.pengguna_id', '=', 'p.id')
                ->join('pegawai as peg', 'p.pegawai_nip', '=', 'peg.nip')
                ->leftJoin('laporan_aktual_pelaku as lap', 'la.id', '=', 'lap.laporan_aktual_id')
                ->leftJoin('pegawai as peg_pelaku', 'lap.pegawai_nip', '=', 'peg_pelaku.nip')
                ->leftJoin('verifikasi as v', 'la.verifikasi_id', '=', 'v.id')
                ->select(
                    'la.*',
                    'peg.nama as nama_pelapor',
                    'peg.nip as nip_pelapor',
                    'peg.jabatan as jabatan_pelapor',
                    'peg.divisi as divisi_pelapor',
                    'p.username as username_pelapor',
                    'p.email as email_pelapor',
                    'peg_pelaku.nip as nip_pelaku',
                    'peg_pelaku.jabatan as jabatan_pelaku',
                    'v.level as level_verifikasi',
                    'v.status as status_verifikasi',
                    'v.tanggal as tanggal_verifikasi',
                    'v.komentar as komentar_verifikasi',
                    'v.rekomendasi as rekomendasi_verifikasi',
                    'v.status_inspektorat as status_inspektorat',
                    'v.tanggal_inspektorat as tanggal_inspektorat',
                    'v.komentar_inspektorat as komentar_inspektorat',
                    'v.rekomendasi_inspektorat as rekomendasi_inspektorat'
                )
                ->where('la.id', $id)
                ->where('la.pengguna_id', $userId)
                ->whereNull('la.deleted_at')
                ->first();

            if (!$laporan) {
                abort(404);
            }

            $dokumen = DB::table('dokumen_aktual')
                ->where('laporan_aktual_id', $id)
                ->whereNull('deleted_at')
                ->orderBy('created_at', 'desc')
                ->get();

            $timeline = [];
            if (!empty($laporan->verifikasi_id)) {
                $timeline = DB::table('history')
                    ->where('verifikasi_id', $laporan->verifikasi_id)
                    ->orderBy('created_at')
                    ->get();
            }

            return view('user.laporan.show-aktual', compact('laporan', 'dokumen', 'timeline'));
        }

        if ($tipe === 'potensial') {
            $laporan = DB::table('laporan_potensial as lp')
                ->join('pengguna as p', 'lp.pengguna_id', '=', 'p.id')
                ->join('pegawai as peg', 'p.pegawai_nip', '=', 'peg.nip')
                ->leftJoin('laporan_potensial_pelaku as lpp', 'lp.id', '=', 'lpp.laporan_potensial_id')
                ->leftJoin('pegawai as peg_terduga', 'lpp.pegawai_nip', '=', 'peg_terduga.nip')
                ->leftJoin('verifikasi as v', 'lp.verifikasi_id', '=', 'v.id')
                ->select(
                    'lp.*',
                    'peg.nama as nama_pelapor',
                    'peg.nip as nip_pelapor',
                    'peg.jabatan as jabatan_pelapor',
                    'peg.divisi as divisi_pelapor',
                    'p.username as username_pelapor',
                    'p.email as email_pelapor',
                    'peg_terduga.nama as nama_terduga_lengkap',
                    'peg_terduga.nip as nip_terduga',
                    'peg_terduga.jabatan as jabatan_terduga',
                    'v.level as level_verifikasi',
                    'v.status as status_verifikasi',
                    'v.tanggal as tanggal_verifikasi',
                    'v.komentar as komentar_verifikasi',
                    'v.rekomendasi as rekomendasi_verifikasi',
                    'v.status_inspektorat as status_inspektorat',
                    'v.tanggal_inspektorat as tanggal_inspektorat',
                    'v.komentar_inspektorat as komentar_inspektorat',
                    'v.rekomendasi_inspektorat as rekomendasi_inspektorat'
                )
                ->where('lp.id', $id)
                ->where('lp.pengguna_id', $userId)
                ->whereNull('lp.deleted_at')
                ->first();

            if (!$laporan) {
                abort(404);
            }

            if (!$laporan->nama_terduga_lengkap) {
                $laporan->nama_terduga_lengkap = $laporan->nama_terduga;
            }

            $dokumen = DB::table('dokumen_potensial')
                ->where('laporan_potensial_id', $id)
                ->whereNull('deleted_at')
                ->orderBy('created_at', 'desc')
                ->get();

            $timeline = [];
            if (!empty($laporan->verifikasi_id)) {
                $timeline = DB::table('history')
                    ->where('verifikasi_id', $laporan->verifikasi_id)
                    ->orderBy('created_at')
                    ->get();
            }

            return view('user.laporan.show-potensial', compact('laporan', 'dokumen', 'timeline'));
        }

        abort(404);
    }
}