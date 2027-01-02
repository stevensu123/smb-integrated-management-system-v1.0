<?php

namespace App\Http\Controllers\Backend\AdminPusat;

use App\Http\Controllers\Controller;
use App\Models\Pusat\Cabang;
use App\Models\Pusat\Pengajuan;
use App\Models\Pusat\PeriodeLaporan;
use App\Models\Pusat\CatatanAudit;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Absensi;
use Illuminate\View\View;

class DashboardPusatController extends Controller
{
    public function index(): View
    {
        return view('Backend.AdminPusat.dashboard', [
            'jumlah_cabang_aktif' => Cabang::where('status', 'aktif')->count(),
            'jumlah_cabang_nonaktif' => Cabang::where('status', '!=', 'aktif')->count(),
            'jumlah_pengguna' => User::count(),
            'jumlah_siswa' => Siswa::withoutGlobalScope('cabang')->count(),
            'jumlah_guru' => Guru::withoutGlobalScope('cabang')->count(),
            'jumlah_kelas' => Kelas::withoutGlobalScope('cabang')->count(),
            'jumlah_absensi' => Absensi::withoutGlobalScope('cabang')->count(),
            'pengajuan_menunggu' => Pengajuan::where('status', 'menunggu')->count(),
            'periode_berjalan' => PeriodeLaporan::where('status', 'dibuka')->count(),
            'aktivitas_terbaru' => CatatanAudit::with(['pengguna', 'cabang'])->latest('terjadi_pada')->limit(12)->get(),
            'cabang_terbaru' => Cabang::latest()->limit(8)->get(),
        ]);
    }
}
