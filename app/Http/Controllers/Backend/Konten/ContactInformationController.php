<?php

namespace App\Http\Controllers\Backend\Konten;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Events\ContactInformationChanged;
use App\Models\Contact_information;
use Illuminate\Support\Facades\Validator;

class ContactInformationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contact = contact_setting(); // helper tadi
        return view('Backend.Konten.contact_info.index', compact('contact'));
    }

    public function toggle(Request $request)
    {
        // ambil setting (auto create jika belum ada)
        $contact_info = contact_setting();

        // ================= Validation =================
        $validator = Validator::make($request->all(), [
            'facebook_active'  => 'nullable|boolean',
            'twitter_active'   => 'nullable|boolean',
            'linkedin_active'  => 'nullable|boolean',
            'instagram_active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => $validator->errors()->first()
            ], 422);
        }

        try {

            // ================= TRANSACTION =================
            DB::transaction(function () use ($request, &$contact_info) {
                $contact_info->update([
                    'facebook_active'  => $request->input('facebook_active', $contact_info->facebook_active),
                    'twitter_active'   => $request->input('twitter_active', $contact_info->twitter_active),
                    'linkedin_active'  => $request->input('linkedin_active', $contact_info->linkedin_active),
                    'instagram_active' => $request->input('instagram_active', $contact_info->instagram_active),
                ]);
            });

            Log::info('Toggle Payload:', $request->all());

            // realtime event (kalau aktif)
            broadcast(new ContactInformationChanged($contact_info))->toOthers();

            return response()->json([
                'success' => true,
                'data' => $contact_info
            ]);
        } catch (\Throwable $e) {

            Log::error('Toggle Update Failed: ' . $e->getMessage(), $request->all());

            return response()->json([
                'success' => false,
                'error' => 'Gagal memperbarui toggle: ' . $e->getMessage()
            ], 500);
        }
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
        try {
            DB::beginTransaction();

            // ================= AMBIL DATA JSON =================
            $payload = $request->json()->all();

            // kalau mau validasi
            $validated = validator($payload, [
                'email' => 'nullable|string|max:150',
                'whatsapp' => 'nullable|string|max:30',
                'alamat' => 'nullable|string|max:255',
                'facebook' => 'nullable|string|max:255',
                'twitter' => 'nullable|string|max:255',
                'linkedin' => 'nullable|string|max:255',
                'instagram' => 'nullable|string|max:255',
            ])->validate();

            // ================= SINGLE ROW =================
            $contact = Contact_information::first();

            if (!$contact) {
                // 🔵 INSERT jika belum ada
                $contact = Contact_information::create($validated);
                broadcast(new ContactInformationChanged($contact));

            } else {
                // 🟣 UPDATE jika sudah ada
                $contact->update($validated);
               broadcast(new ContactInformationChanged($contact));

            }

            DB::commit();

            return response()->json([
                'success' => true,
                'flasher' => [
                    'type' => 'success',
                    'message' => 'Contact berhasil disimpan'
                ]
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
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
