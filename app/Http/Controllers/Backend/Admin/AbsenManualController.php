<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Models\Siswa;
use App\Models\JadwalGuru;
use Illuminate\Http\Request;
use App\Models\AbsensiManual;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class AbsenManualController extends Controller
{
    /**
     * Display a listing of the resource.
     */


    public function absenView($jadwalId)
    {
       $jadwal = JadwalGuru::with(['sesi', 'siswa'])->findOrFail($jadwalId);
    $siswa = $jadwal->siswa;

    // Absensi yang sudah pernah disimpan
    $absen = AbsensiManual::where('jadwal_id', $jadwalId)->get()
        ->keyBy('siswa_id'); // agar mudah cek berdasarkan siswa_id

    return view('Backend.Admin.jadwal_guru.absen_manual', compact('jadwal', 'siswa', 'absen'));
    
    }

    public function absenStore(Request $request, $jadwalId)
    {
        foreach ($request->status as $siswaId => $status) {
        AbsensiManual::create([
            'jadwal_id' => $jadwalId,
            'siswa_id' => $siswaId,
            'status'   => $status,
            'tanggal'  => now()->toDateString(),
        ]);
    }

    return redirect()->back()->with('success', 'Absensi berhasil disimpan');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
