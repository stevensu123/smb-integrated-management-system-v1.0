<?php

namespace App\Http\Controllers\Backend\Konten;

use App\Events\TopbarFooterChanged;
use App\Events\WebsiteSettingChanged;
use App\Http\Controllers\Controller;
use App\Models\website_setting;
use App\Models\footer_custom_texts;
use App\Models\footer_text_segments;
use App\Models\footer_texts;
use App\Models\footer_links;
use App\Models\topbarfooter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Imagick\Driver;
use Intervention\Image\ImageManager;

class TopBarFooterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $topbarfooter = topbarfooter();

        $footer = footer_texts::with([

            'links' => function ($q) {
                $q->where('is_active', 1)->orderBy('sort_order');
            },

            'segments' => function ($q) {
                $q->where('is_active', 1)->orderBy('sort_order');
            },

            'customTexts' => function ($q) {
                $q->where('is_active', 1)->orderBy('sort_order');
            }

        ])
            ->where('topbarfooter_id', $topbarfooter->id)
            ->first();


        return view('Backend.Konten.topbarfooter.index', [

            'topbarfooter' => $topbarfooter,

            'footerLinks' => $footer?->links ?? [],

            'footerSegments' => $footer?->segments ?? [],

            'footerCustomTexts' => $footer?->customTexts ?? [], // 🔥 TAMBAH INI

            'imageMeta' => imageMeta($topbarfooter->image)

        ]);
    }

    // public function toggle(Request $request)
    // {
    //     // ambil setting (auto create jika belum ada)
    //     $topbarfooter = website_setting();

    //     // ================= Validation =================
    //     $validator = Validator::make($request->all(), [
    //         'facebook_active'  => 'nullable|boolean',
    //         'twitter_active'   => 'nullable|boolean',
    //         'linkedin_active'  => 'nullable|boolean',
    //         'instagram_active' => 'nullable|boolean',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'success' => false,
    //             'error' => $validator->errors()->first()
    //         ], 422);
    //     }

    //     try {

    //         // ================= TRANSACTION =================
    //         DB::transaction(function () use ($request, &$topbarfooter) {
    //             $topbarfooter->update([
    //                 'facebook_active'  => $request->input('facebook_active', $topbarfooter->facebook_active),
    //                 'twitter_active'   => $request->input('twitter_active', $topbarfooter->twitter_active),
    //                 'linkedin_active'  => $request->input('linkedin_active', $topbarfooter->linkedin_active),
    //                 'instagram_active' => $request->input('instagram_active', $topbarfooter->instagram_active),
    //             ]);
    //         });

    //         Log::info('Toggle Payload:', $request->all());

    //         // realtime event (kalau aktif)
    //         broadcast(new WebsiteSettingChanged($topbarfooter))->toOthers();

    //         return response()->json([
    //             'success' => true,
    //             'data' => $topbarfooter
    //         ]);
    //     } catch (\Throwable $e) {

    //         Log::error('Toggle Update Failed: ' . $e->getMessage(), $request->all());

    //         return response()->json([
    //             'success' => false,
    //             'error' => 'Gagal memperbarui toggle: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }



    public function toggle(Request $request)
    {
        // ambil single setting row
        $topbarfooter = topbarfooter();

        // hanya field toggle yang diizinkan
        $allowed = [
            'facebook_active',
            'twitter_active',
            'linkedin_active',
            'instagram_active'
        ];

        // ambil hanya field yang dikirim
        $data = $request->only($allowed);

        // ================= VALIDASI =================
        $validator = Validator::make($data, [
            'facebook_active'  => 'nullable|in:0,1',
            'twitter_active'   => 'nullable|in:0,1',
            'linkedin_active'  => 'nullable|in:0,1',
            'instagram_active' => 'nullable|in:0,1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => $validator->errors()->first()
            ], 422);
        }

        // jika tidak ada field dikirim
        if (empty($data)) {
            return response()->json([
                'success' => false,
                'error' => 'Tidak ada data toggle dikirim'
            ], 422);
        }

        try {

            DB::transaction(function () use (&$topbarfooter, $data) {

                // paksa integer 0/1 (super aman)
                foreach ($data as $key => $val) {
                    $data[$key] = $val == 1 ? 1 : 0;
                }

                $topbarfooter->update($data);
            });

            // refresh data terbaru dari DB
            $topbarfooter = $topbarfooter->fresh();

            // broadcast realtime
            broadcast(new TopbarFooterChanged($topbarfooter))->toOthers();

            return response()->json([
                'success' => true,
                'data' => $topbarfooter
            ]);
        } catch (\Throwable $e) {

            Log::error('Toggle update error', [
                'msg' => $e->getMessage(),
                'payload' => $data ?? []
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Gagal update toggle'
            ], 500);
        }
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
        $path = $file->storeAs('temp/topbarfooterLogoFooter', $name, 'public');

        Log::info('📤 Temp image uploaded', ['path' => $path]);

        // Ambil metadata image
        $imageMeta = imageMeta($path);

        return response()->json([
            'temp_path'  => $path,
            'image_meta' => $imageMeta,
        ]);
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
    // public function store(Request $request)
    // {
    //     try {
    //         DB::beginTransaction();

    //         // ================= AMBIL DATA JSON =================
    //         $payload = $request->json()->all();

    //         // kalau mau validasi
    //         $validated = validator($payload, [
    //             'email' => 'nullable|string|max:150',
    //             'phone' => 'nullable|string|max:30',
    //             'copyright' => 'nullable|string|max:255',

    //             'facebook_url' => 'nullable|string|max:255',
    //             'twitter_url' => 'nullable|string|max:255',
    //             'linkedin_url' => 'nullable|string|max:255',
    //             'instagram_url' => 'nullable|string|max:255',
    //         ])->validate();

    //         // ================= SINGLE ROW =================
    //         $contact = website_settings::first();

    //         if (!$contact) {
    //             // 🔵 INSERT jika belum ada
    //             $contact = website_settings::create($validated);
    //             broadcast(new WebsiteSettingChanged($contact));
    //         } else {
    //             // 🟣 UPDATE jika sudah ada
    //             $contact->update($validated);
    //             broadcast(new WebsiteSettingChanged($contact));
    //         }

    //         DB::commit();

    //         return response()->json([
    //             'success' => true,
    //             'flasher' => [
    //                 'type' => 'success',
    //                 'message' => 'Contact berhasil disimpan'
    //             ]
    //         ]);
    //     } catch (\Throwable $e) {
    //         DB::rollBack();

    //         return response()->json([
    //             'success' => false,
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }

    public function store(Request $request)
    {
        try {

            $payload = $request->all(); // 🔥 ganti ini
            $section = $payload['section'] ?? null;

            $setting = topbarfooter();

            if (!$section) {
                return response()->json([
                    "error" => "Section kosong"
                ], 422);
            }

            match ($section) {
                'topbar' => $this->updateTopbar($setting, $payload),
                'footer' => $this->updateFooter($setting, $payload),
                default => throw new \Exception("Section tidak valid: " . $section)
            };

            $setting->save();

            return response()->json([
                "success" => true,
                "data" => $setting
            ]);
        } catch (\Throwable $e) {

            Log::error("SETTING ERROR", [
                "msg" => $e->getMessage(),
                "line" => $e->getLine(),
                "payload" => $request->all()
            ]);

            return response()->json([
                "error" => "Server error",
                "debug" => $e->getMessage()
            ], 500);
        }
    }






    private function updateFooter(topbarfooter $setting, array $payload)
    {
        DB::transaction(function () use ($setting, $payload) {
            // ================= IMAGE FOOTER (opsional) =================


            /* ===============================
         | HANDLE IMAGE
         =============================== */
            $footer_gambar = $setting; // pakai instance yang sama
            $imageMeta = null;

            if (!empty($payload['image'])) {
                $tempPath = $payload['image'];
                $basename = basename($tempPath);
                $permanentPath = 'topbarfooterLogoFooter/' . $basename;

                if (Storage::disk('public')->exists($tempPath)) {
                    if ($footer_gambar->image && Storage::disk('public')->exists($footer_gambar->image)) {
                        Storage::disk('public')->delete($footer_gambar->image);
                    }

                    Storage::disk('public')->move($tempPath, $permanentPath);
                    $footer_gambar->image = $permanentPath;
                    $imageMeta = imageMeta($permanentPath);
                } elseif (Storage::disk('public')->exists($permanentPath)) {
                    $footer_gambar->image = $permanentPath;
                    $imageMeta = imageMeta($permanentPath);
                }
            }



            $copyright = $payload['copyright'] ?? [];
            $segments = $copyright['segments'] ?? [];
            $customTexts = $payload['custom_texts'] ?? [];
            $links = $payload['links'] ?? [];
            $baseText = $copyright['base_text'] ?? 'Copyright © ' . now()->year;

            // ================= FOOTER TEXT =================
            $footer = footer_texts::updateOrCreate(
                ['topbarfooter_id' => $setting->id, 'sort_order' => 1],
                [
                    'text' => $baseText,
                    'font_family' => $payload['font_family'] ?? 'Poppins',
                    'font_size' => $payload['font_size'] ?? 16,
                    'text_color' => $payload['text_color'] ?? '#000000',
                    'use_gradient' => $payload['use_gradient'] ?? false,
                    'bg_color' => $payload['bg_color'] ?? null,
                    'gradient_css' => $payload['gradient_css'] ?? null,
                    'is_active' => true
                ]
            );

            // ================= SEGMENTS =================
            foreach ($segments as $seg) {
                footer_text_segments::updateOrCreate(
                    [
                        'footer_text_id' => $footer->id,
                        'sort_order' => (int) ($seg['sort_order'] ?? 1),
                    ],
                    [
                        'key' => $seg['key'] ?? null,
                        'text' => $seg['text'] ?? '',
                        'color' => $seg['color'] ?? null,
                        'font_size' => (int) ($seg['font_size'] ?? 16),
                        'is_bold' => (bool) ($seg['bold'] ?? false),
                        'use_gradient' => (bool) ($seg['use_gradient'] ?? false),
                        'gradient_start' => $seg['gradient_start'] ?? null,
                        'gradient_end' => $seg['gradient_end'] ?? null,
                        'gradient_direction' => $seg['gradient_direction'] ?? null,
                        'is_active' => true
                    ]
                );
            }


            // ================= CUSTOM TEXTS =================
            foreach ($customTexts as $text) {
                footer_custom_texts::updateOrCreate(
                    ['footer_text_id' => $footer->id, 'sort_order' => $text['sort_order'] ?? 1],
                    [
                        'content' => $text['content'] ?? '',
                        'color' => $text['color'] ?? null,
                        'font_size' => $text['font_size'] ?? 14,
                        'is_bold' => $text['bold'] ?? false,
                        'font_family' => $text['font_family'] ?? 'Poppins',
                        'is_active' => true
                    ]
                );
            }

            // ================= LINKS =================
            foreach ($links as $link) {
                footer_links::updateOrCreate(
                    ['footer_text_id' => $footer->id, 'url' => $link['url'] ?? '#'],
                    [
                        'label' => $link['label'] ?? 'Link',
                        'bg_color' => $link['bg_color'] ?? null,
                        'gradient_css' => $link['gradient_css'] ?? null,
                        'sort_order' => $link['sort_order'] ?? 1,
                        'is_active' => true
                    ]
                );
            }

            // Simpan perubahan website setting (misal logo)
            $setting->save();
            $imageMeta = imageMeta($setting->image);

return response()->json([
    'success' => true,
    'message' => 'Footer berhasil disimpan 🔥',
    'data' => [
        ...$setting->toArray(),
        'image_meta' => $imageMeta
    ]
]);
        });
    }


    private function updateTopbar($setting, $payload)
    {
        $setting->email   = $payload['email'] ?? $setting->email;
        $setting->phone   = $payload['whatsapp'] ?? $setting->phone;
        $setting->alamat  = $payload['alamat'] ?? $setting->alamat;

        $setting->facebook_url  = $payload['facebook_url'] ?? $setting->facebook_url;
        $setting->twitter_url   = $payload['twitter_url'] ?? $setting->twitter_url;
        $setting->linkedin_url  = $payload['linkedin_url'] ?? $setting->linkedin_url;
        $setting->instagram_url = $payload['instagram_url'] ?? $setting->instagram_url;

        $setting->facebook_active  = $payload['facebook_active'] ?? $setting->facebook_active;
        $setting->twitter_active   = $payload['twitter_active'] ?? $setting->twitter_active;
        $setting->linkedin_active  = $payload['linkedin_active'] ?? $setting->linkedin_active;
        $setting->instagram_active = $payload['instagram_active'] ?? $setting->instagram_active;
    }



    public function updateLinkOrder(Request $request)
    {
        foreach ($request->links as $link) {

            footer_links::where('footer_text_id', $request->footer_text_id)
                ->where('url', $link['url'])
                ->update([
                    'sort_order' => $link['sort_order']
                ]);
        }

        return response()->json(['status' => 'sorted']);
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
