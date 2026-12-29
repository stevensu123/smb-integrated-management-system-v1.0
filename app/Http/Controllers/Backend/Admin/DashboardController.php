<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Siswa;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil kelas beserta jumlah siswa per kelas
        $totalSiswa = Siswa::count();
    $totalGuru = Guru::count();
    $totalKelas = Kelas::count();
    $totalMapel = Mapel::count();

    // Kirim ke view
    return view('Backend.dashboard.index', compact('totalSiswa', 'totalGuru', 'totalKelas', 'totalMapel'));

        // Kirim data kategori ke view
     
    }
}
