<?php

namespace App\Http\Controllers\Backend\Konten;

use App\Models\AboutUs;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Events\AboutUsUpdated;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Drivers\Gd\Driver;


class About_usController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function edit()
    {
       $about = AboutUs::first() ?? new AboutUs();

        return view('Backend.konten.about-us.edit', [
            'about'     => $about,
            'imageMeta' => imageMeta($about->image)
        ]);
    }

    public function uploadTemp(Request $request)
    {
        if (!$request->hasFile('image')) {
            return response()->json(['error' => 'No file uploaded'], 400);
        }

        $file = $request->file('image');

        if (!$file->isValid() || !Str::startsWith($file->getMimeType(), 'image/')) {
            return response()->json(['error' => 'Invalid image file'], 400);
        }

        $name = Str::random(40) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('temp/about', $name, 'public');

        Log::info('📤 Temp image uploaded', ['path' => $path]);

        // Ambil metadata image
        $imageMeta = imageMeta($path);

        return response()->json([
            'temp_path'  => $path,
            'image_meta' => $imageMeta,
        ]);
    }



    public function toggle(Request $request)
    {
        $about = AboutUs::firstOrCreate(['id' => 1]);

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

        // ================= DB Transaction =================
        DB::beginTransaction();

        try {
            $about->update([
                'facebook_active'  => $request->input('facebook_active', $about->facebook_active),
                'twitter_active'   => $request->input('twitter_active', $about->twitter_active),
                'linkedin_active'  => $request->input('linkedin_active', $about->linkedin_active),
                'instagram_active' => $request->input('instagram_active', $about->instagram_active),
            ]);

            DB::commit();

            Log::info('Toggle Payload:', $request->all());
            broadcast(new AboutUsUpdated($about))->toOthers();
            return response()->json([
                'success' => true,
                'data' => $about
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Toggle Update Failed: ' . $e->getMessage(), $request->all());

            return response()->json([
                'success' => false,
                'error' => 'Gagal memperbarui toggle: ' . $e->getMessage()
            ], 500);
        }
    }




public function update(Request $request)
    {
        $payload = $request->json()->all();

        Log::info('📥 AboutUs Update RAW JSON', ['payload' => $payload]);

        $validator = Validator::make($payload, [
            'philosophy_title' => 'nullable|string|max:255',
            'content_1'        => 'nullable|string',
            'content_2'        => 'nullable|string',
            'facebook'         => 'nullable|string',
            'twitter'          => 'nullable|string',
            'linkedin'         => 'nullable|string',
            'instagram'        => 'nullable|string',
            'image'            => 'nullable|string',
        ]);

        if ($validator->fails()) {
            Log::warning('❌ AboutUs validation failed', ['errors' => $validator->errors()]);
            return response()->json([
                'error'  => 'Validasi gagal',
                'detail' => $validator->errors()
            ], 422);
        }

        $about = AboutUs::firstOrFail();
        $imageMeta = null;

        /* ===============================
         | HANDLE IMAGE
         =============================== */
        if (!empty($payload['image'])) {
            $tempPath = $payload['image'];

            Log::info('🖼️ Image payload received', ['image' => $tempPath]);

            // Guard path temp
            if (!Str::startsWith($tempPath, 'temp/about/') || !Storage::disk('public')->exists($tempPath)) {
                Log::error('🚨 Temp image not found or invalid path', ['path' => $tempPath]);
                return response()->json(['error' => 'File temp tidak ditemukan atau path tidak valid'], 400);
            }

            // Hapus image lama
            if ($about->image && Storage::disk('public')->exists($about->image)) {
                Storage::disk('public')->delete($about->image);
                Log::info('🧹 Old image deleted', ['old_image' => $about->image]);
            }

            // Pindahkan temp → permanent
            $newPath = 'about/' . basename($tempPath);
            Storage::disk('public')->move($tempPath, $newPath);

            $about->image = $newPath;
            $imageMeta = imageMeta($newPath);

            Log::info('✅ Image moved & assigned', ['new_path' => $newPath, 'meta' => $imageMeta]);
        }

        /* ===============================
         | UPDATE DATA
         =============================== */
        $about->fill([
            'philosophy_title' => $payload['philosophy_title'] ?? null,
            'content_1'        => $payload['content_1'] ?? null,
            'content_2'        => $payload['content_2'] ?? null,
            'facebook'         => $payload['facebook'] ?? null,
            'twitter'          => $payload['twitter'] ?? null,
            'linkedin'         => $payload['linkedin'] ?? null,
            'instagram'        => $payload['instagram'] ?? null,
        ]);

          broadcast(new AboutUsUpdated($about))->toOthers();

        try {
            $about->save();
        } catch (\Throwable $e) {
            Log::error('🚨 Failed to save AboutUs', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Gagal menyimpan AboutUs'], 500);
        }

        return response()->json([
            'data' => [
                'id'               => $about->id,
                'philosophy_title' => $about->philosophy_title,
                'content_1'        => $about->content_1,
                'content_2'        => $about->content_2,
                'facebook'         => $about->facebook,
                'twitter'          => $about->twitter,
                'linkedin'         => $about->linkedin,
                'instagram'        => $about->instagram,
                'image'            => $about->image,
                'image_meta'       => $imageMeta,
                'updated_at'       => optional($about->updated_at)->toISOString(),
            ],
            'flasher' => [
                'type'    => 'success',
                'message' => 'About Us berhasil diperbarui'
            ]
        ]);
    }

    /* ===============================
     | UPLOAD TEMP IMAGE
     =============================== */
}


/**
 * Update the specified resource in storage.
 */
    // public function update(Request $request)
    // {
    //     $payload = $request->json()->all();

    //     $validated = Validator::make($payload, [
    //         'title'        => 'required|string|max:255',
    //         'subtitle'     => 'nullable|string|max:255',
    //         'content_1'    => 'nullable|string',
    //         'content_2'    => 'nullable|string',

    //         'images'       => 'nullable|array|min:1',
    //         'images.*'     => 'required|string',

    //         'facebook'     => 'nullable|string|max:255',
    //         'twitter'      => 'nullable|string|max:255',
    //         'linkedin'     => 'nullable|string|max:255',
    //         'instagram'    => 'nullable|string|max:255',

    //         'updated_at'   => 'required|string',
    //     ])->validate();

    //     $manager = new ImageManager(new Driver());
    //     $finalImage = null;

    //     DB::beginTransaction();

    //     try {

    //         /** 🔒 Ambil / buat single record */
    //         $about = AboutUs::firstOrCreate(
    //             ['id' => 1],
    //             ['title' => $validated['title']]
    //         );

    //         /** 🔐 OPTIMISTIC LOCK */
    //         if ($validated['updated_at'] !== optional($about->updated_at)->toISOString()) {
    //             throw new \Exception('Data sudah diubah oleh admin lain');
    //         }

    //         /** 🖼️ PROSES IMAGE (AMBIL 1 SAJA) */
    //         if (!empty($validated['images'])) {

    //             foreach ($validated['images'] as $tempPath) {

    //                 // pastikan dari tmp/about-us
    //                 if (!Str::startsWith($tempPath, 'tmp/about-us/')) {
    //                     continue;
    //                 }

    //                 if (!Storage::exists($tempPath)) {
    //                     continue;
    //                 }

    //                 $filename = Str::uuid() . '.webp';
    //                 $finalRelative = 'about-us/' . $filename;
    //                 $finalFullPath = public_path('storage/' . $finalRelative);

    //                 if (!is_dir(dirname($finalFullPath))) {
    //                     mkdir(dirname($finalFullPath), 0755, true);
    //                 }

    //                 $manager
    //                     ->read(Storage::path($tempPath))
    //                     ->pad(1200, 800, position: 'center')
    //                     ->toWebp(80)
    //                     ->save($finalFullPath);

    //                 // hapus temp
    //                 Storage::delete($tempPath);

    //                 $finalImage = $finalRelative;
    //                 break; // ⬅️ SINGLE IMAGE
    //             }

    //             if (!$finalImage) {
    //                 throw new \Exception('Image gagal diproses');
    //             }
    //         }

    //         /** 💾 UPDATE DATA */
    //         $about->update([
    //             'title'        => $validated['title'],
    //             'subtitle'     => $validated['subtitle'] ?? null,
    //             'content_1'    => $validated['content_1'] ?? null,
    //             'content_2'    => $validated['content_2'] ?? null,

    //             'image'        => $finalImage ?? $about->image,

    //             'facebook'     => $validated['facebook'] ?? null,
    //             'twitter'      => $validated['twitter'] ?? null,
    //             'linkedin'     => $validated['linkedin'] ?? null,
    //             'instagram'    => $validated['instagram'] ?? null,
    //         ]);

    //         DB::commit();

    //         // 🔔 BROADCAST REALTIME (OPSIONAL)
    //         broadcast(new AboutUsUpdated($about))->toOthers();

    //         return response()->json(['success' => true]);
    //     } catch (\Throwable $e) {

    //         DB::rollBack();

    //         // 🧹 DOUBLE SAFETY: hapus temp
    //         if (!empty($validated['images'])) {
    //             foreach ($validated['images'] as $tempPath) {
    //                 if (
    //                     Str::startsWith($tempPath, 'tmp/about-us/')
    //                     && Storage::exists($tempPath)
    //                 ) {
    //                     Storage::delete($tempPath);
    //                 }
    //             }
    //         }

    //         return response()->json([
    //             'error' => $e->getMessage()
    //         ], 422);
    //     }
    // }
