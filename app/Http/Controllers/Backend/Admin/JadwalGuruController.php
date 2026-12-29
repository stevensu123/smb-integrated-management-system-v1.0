<?php

namespace App\Http\Controllers\Backend\Admin;

use Carbon\Carbon;
use App\Models\Guru;
use App\Models\Sesi;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Siswa;
use App\Models\Materis;
use App\Models\JadwalGuru;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\DataTables\JadwalGuruDataTable;

class JadwalGuruController extends Controller
{
    public function index()
    {
        $tahun = date('Y');

        // Daftar bulan 1–12
        $bulanAll = collect(range(1, 12));

        // Guru login
        if (auth()->user()->hasRole('Guru')) {
            $guru = auth()->user()->guru;
            if (!$guru) abort(403, 'Akses hanya untuk guru');

            $bulanAdaJadwal = JadwalGuru::where('guru_id', $guru->id)
                ->whereYear('tanggal', $tahun)
                ->selectRaw('MONTH(tanggal) as bulan')
                ->groupBy('bulan')
                ->pluck('bulan');

            return view('Backend.Admin.jadwal_guru.index', compact('bulanAll', 'bulanAdaJadwal'));
        }

        // Admin / superadmin
        if (auth()->user()->hasRole(['Admin', 'SuperAdmin'])) {
            $bulanAdaJadwal = JadwalGuru::whereYear('tanggal', $tahun)
                ->selectRaw('MONTH(tanggal) as bulan')
                ->groupBy('bulan')
                ->pluck('bulan');

            return view('Backend.Admin.jadwal_guru.index', compact('bulanAll', 'bulanAdaJadwal'));
        }

        abort(403, 'Akses ditolak');
    }


   public function showBulan($bulan)
{
    $bulan = (int) $bulan; // pastikan angka 1-12
    $tahun = date('Y');

    if (auth()->user()->hasRole('Guru')) {
        $guru = auth()->user()->guru;

        $jadwal = JadwalGuru::with(['kelas', 'mapel', 'materi'])
            ->where('guru_id', $guru->id)
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->orderBy('tanggal')
            ->get();

        return view('Backend.Admin.jadwal_guru.bulan', compact('jadwal', 'bulan'));
    }

    if (auth()->user()->hasRole(['Admin', 'SuperAdmin'])) {
        $jadwal = JadwalGuru::with(['kelas', 'mapel', 'guru', 'materi'])
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->orderBy('tanggal')
            ->get();

        return view('Backend.Admin.jadwal_guru.bulan', compact('jadwal', 'bulan'));
    }

    abort(403, 'Akses ditolak');
}


public function mulaiKelas($id)
{
    $jadwal = JadwalGuru::with(['kelas', 'mapel', 'materi'])->findOrFail($id);
    return view('Backend.Admin.jadwal_guru.mulai', compact('jadwal'));
}

    public function detail($id)
    {
        $jadwal = JadwalGuru::with(['kelas', 'mapel', 'materi'])
            ->findOrFail($id);

        return view('guru.Admin.jadwal.detail', compact('jadwal'));
    }
}
