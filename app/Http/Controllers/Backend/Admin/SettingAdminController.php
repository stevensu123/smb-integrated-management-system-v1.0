<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Models\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SettingAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('Backend.Admin.setting.index');
    }

    public function toggleWa(Request $request)
    {
        $status = $request->input('status') === 'true'; // JS kirim string 'true' / 'false'
        Setting::set('whatsapp_on_siswa_insert', $status);

        return response()->json(['success' => true, 'status' => $status]);
    }

    public function toggleConverter(Request $request)
    {
        $status = filter_var($request->input('status'), FILTER_VALIDATE_BOOLEAN);
        Setting::set('converter_pdf_status', $status);

        return response()->json(['success' => true, 'status' => $status]);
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
