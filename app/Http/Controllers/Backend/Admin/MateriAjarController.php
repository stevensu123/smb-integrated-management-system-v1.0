<?php

namespace App\Http\Controllers\Backend\Admin;

use App\DataTables\JadwalSayaDataTable;
use App\Models\Materis;
use App\Models\JadwalGuru;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\DataTables\MateriAjarDataTable;

class MateriAjarController extends Controller
{
      public function index(JadwalSayaDataTable $dataTable)
    {
        // dd(openssl_get_cert_locations());
        return $dataTable->render('Backend.Admin.materi_ajar.index');
    }

        public function create()
    {
        $jadwalList = JadwalGuru::with('guru', 'mapel', 'kelas')->get();
        $materis = Materis::all();
        return view('Admin.jurnal.create', compact('jadwalList', 'materis'));
    }

}
