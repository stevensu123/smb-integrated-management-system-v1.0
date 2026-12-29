<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Models\Mapel;
use App\Events\MapelChanged;
use Illuminate\Http\Request;
use App\DataTables\MapelDataTable;
use App\Http\Controllers\Controller;

class MapelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(MapelDataTable $dataTable)
    {
        // dd(openssl_get_cert_locations());
        return $dataTable->render('Backend.Admin.mapel.index');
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
            'nama_mapel' => 'required|string|max:255',
            'status' => 'required',
        ]);

        $mapel =  Mapel::create($validatedData);
            $mapelData = $mapel->toArray();
        event(new MapelChanged('insert', $mapelData));
       return response()->json([
            'status' => 'success',
            'message' => 'Mata Pelajaran' . $mapel->nama_mapel . ' berhasil disimpan!',
            'nama_mapel' => $mapel->nama_mapel, // kalau perlu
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
            'nama_mapel' => 'required|string|max:255',
             'status' => 'required',
        ]);

        $mapel = Mapel::findOrFail($id);
        $mapel->update($validated);
            $mapelData = $mapel->toArray();
        event(new MapelChanged('update', $mapelData));
          return response()->json([
            'status' => 'success',
            'message' => 'Mapel ' . $mapel->nama_mapel . ' berhasil diupdate!',
            'nama_mapel' => $mapel->nama_mapel, // kalau perlu
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
          $mapel = Mapel::findOrFail($id);

        if ($mapel) {

            $mapel->delete();
        }
        // Menghapus role yang terkait dengan user


        // Menghapus user
 $mapelData = $mapel->toArray();
        event(new MapelChanged('delete', $mapelData));
          return response()->json([
            'status' => 'success',
            'message' => 'Mata Pelajaran ' . $mapel->nama_mapel . ' berhasil dihapus!',
            'nama_mapel' => $mapel->nama_mapel, // kalau perlu
        ]);
    }
}
