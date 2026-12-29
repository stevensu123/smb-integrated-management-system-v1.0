<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Models\Materis;
use App\Models\JadwalGuru;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\DataTables\JadwalSayaDataTable;

class MengajarController extends Controller
{

    public function jadwalSaya(JadwalSayaDataTable $dataTable)
    {
        return $dataTable->render('Backend.Admin.mengajar.jadwal-saya');
    }

    public function show($id)
    {
        $jadwal = JadwalGuru::with(['mapel', 'kelas', 'guru'])->findOrFail($id);

        // Ambil materi berdasarkan mapel_id
        $materi = Materis::where('mapel_id', $jadwal->mapel_id)->first();

        return view('Backend.Admin.mengajar.show', compact('jadwal', 'materi'));
    }
}
