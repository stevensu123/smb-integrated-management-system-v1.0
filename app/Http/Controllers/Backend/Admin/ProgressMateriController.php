<?php

namespace App\Http\Controllers\Backend\Admin;

use Illuminate\Http\Request;
use App\Models\ProgressMateri;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ProgressMateriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function load($jadwalId)
    {
        $progress = ProgressMateri::where('jadwal_guru_id', $jadwalId)
            ->orderBy('created_at', 'ASC')
            ->get();

        return response()->json($progress);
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
    public function store(Request $request, $jadwalId)
    {
        // Validasi input
        $request->validate([
            'bab_terakhir' => 'required|string',
            'note' => 'nullable|string',
        ]);

        ProgressMateri::create([
            'jadwal_guru_id' => $jadwalId,
            'guru_id' => Auth::id(), // pastikan relasi user -> guru benar
            'tanggal' => now()->toDateString(),
            'bab_terakhir' => $request->bab_terakhir,
            'note' => $request->note,
        ]);

        return redirect()->back()->with('success', 'Progress mengajar berhasil disimpan!');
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
