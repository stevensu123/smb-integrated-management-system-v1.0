<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use App\DataTables\KelasDataTable;

use Flasher\Laravel\Facade\Flasher;
use App\Http\Controllers\Controller;



class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(KelasDataTable $dataTable)
    {
        // dd(openssl_get_cert_locations());
        return $dataTable->render('Backend.Admin.kelas.index');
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
        $validatedData = $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'active' => 'required|in:0,1',
        ]);

        $kelas =  Kelas::create($validatedData);


        return response()->json([
            'status' => 'success',
            'message' => "Guru {$kelas->nama_kelas} berhasil ditambah.",
            'flasher' => [
                'type' => 'success',
                'position' => 'bottom-right',
                'message' => "Kelas <strong>{$kelas->nama_kelas}</strong> berhasil ditambah.",
            ],
            'nama' => $kelas->nama_kelas, // jika mau
        ]);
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
        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'active' => 'required|in:0,1',
        ]);

        $kelas = Kelas::findOrFail($id);
        $kelas->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => "Guru {$kelas->nama_kelas} berhasil diupdate.",
            'flasher' => [
                'type' => 'success',
                'position' => 'bottom-right',
                'message' => "Kelas <strong>{$kelas->nama_kelas}</strong> berhasil diupdate.",
            ],
            'nama' => $kelas->nama_kelas, // jika mau
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kelas = Kelas::findOrFail($id);

        if ($kelas) {

            $kelas->delete();
        }
        // Menghapus role yang terkait dengan user


        // Menghapus user

        return response()->json([
            'status' => 'success',
            'message' => "Guru {$kelas->nama_kelas} berhasil dihapus.",
            'flasher' => [
                'type' => 'success',
                'position' => 'bottom-right',
                'message' => "Kelas <strong>{$kelas->nama_kelas}</strong> berhasil dihapus.",
            ],
            'nama' => $kelas->nama_kelas, // jika mau
        ]);
    }
}
