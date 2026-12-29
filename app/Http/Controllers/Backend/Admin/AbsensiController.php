<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Models\Siswa;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

class AbsensiController extends Controller
{
    public function absenManual(Request $request)
    {
        $siswa = Siswa::where('nis', $request->nis)->first();
        if (!$siswa) {
            return response()->json(['message' => 'Siswa tidak ditemukan'], 404);
        }

        Absensi::create([
            'siswa_id' => $siswa->id,
            'tanggal' => now()->toDateString(),
            'status' => $request->status
        ]);

        return response()->json(['message' => 'Absensi berhasil'], 200);
    }


    public function index()
    {
        return view('absen.index'); // Arahkan ke file Blade untuk kamera QR
    }

    public function absenQr(Request $request)
    {
        // Log untuk debugging
    Log::info('Data QR diterima: ' . $request->qr_data);

    // Pastikan data bersih
    $qrData = trim($request->qr_data);

    // Query siswa berdasarkan NIS
    $siswa = Siswa::where('nis', $qrData)->first();
    Log::info('Query hasil: ' . json_encode($siswa));

    // Jika siswa tidak ditemukan
    if (!$siswa) {
        Log::error('Siswa tidak ditemukan untuk NIS: ' . $qrData);
        return response()->json(['message' => 'Siswa tidak ditemukan'], 404);
    }

    // Buat data absensi
    Absensi::create([
        'siswa_id' => $siswa->id,
        'tanggal' => now()->toDateString(),
        'status' => 'Hadir',
    ]);

    // Log sukses
    Log::info('Absensi berhasil untuk siswa: ' . $siswa->name);

    // Respons JSON
    return response()->json([
        'message' => 'Absensi berhasil',
        'name' => $siswa->name,
        'nis' => $siswa->nis,
    ], 200);
    }
    
}
