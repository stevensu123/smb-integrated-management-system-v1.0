<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Models\Sesi;
use Illuminate\Http\Request;
use App\DataTables\SesiDataTable;
use App\Http\Controllers\Controller;

class SesiController extends Controller
{
    public function index(SesiDataTable $dataTable)
    {
        // dd(openssl_get_cert_locations());
        return $dataTable->render('Backend.Admin.sesi.index');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        ]);

        $sesi =  sesi::create($validatedData);

        return response()->json([
            'status' => 'success',
            'message' => "Sesi {$sesi->nama} berhasil ditambah.",
            'flasher' => [
                'type' => 'success',
                'position' => 'bottom-right',
                'message' => "Sesi <strong>{$sesi->nama}</strong> berhasil ditambah.",
            ],
            'nama' => $sesi->nama, // jika mau
        ]);
    }

    public function update(Request $request, string $id)
    {
        $request->merge([
            'jam_mulai' => \Carbon\Carbon::parse($request->jam_mulai)->format('H:i'),
            'jam_selesai' => \Carbon\Carbon::parse($request->jam_selesai)->format('H:i'),
        ]);

        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        ]);

        $sesi = Sesi::findOrFail($id);
        $sesi->update($validatedData);
        $sesiNamaFormatted = str_replace('_', ' ', $sesi->nama);

        return response()->json([
            'status' => 'success',
            'message' => "Sesi {$sesiNamaFormatted} berhasil diupdate.",
            'flasher' => [
                'type' => 'success',
                'position' => 'bottom-right',
                'message' => "Sesi <strong>{$sesiNamaFormatted}</strong> berhasil diupdate.",
            ],
            'nama' => $sesiNamaFormatted,
        ]);
    }

    public function destroy(string $id)
    {
        $sesi = Sesi::findOrFail($id);

        if ($sesi) {

            $sesi->delete();
        }
        // Menghapus role yang terkait dengan user


        // Menghapus user
   $sesiNamaFormatted = str_replace('_', ' ', $sesi->nama);
         return response()->json([
            'status' => 'success',
            'message' => "Sesi {$sesiNamaFormatted} berhasil diupdate.",
            'flasher' => [
                'type' => 'success',
                'position' => 'bottom-right',
                'message' => "Sesi <strong>{$sesiNamaFormatted}</strong> berhasil diupdate.",
            ],
            'nama' => $sesiNamaFormatted,
        ]);
    }
}
