<?php

namespace App\Http\Controllers\Backend\Konten;

use App\DataTables\Konten\GalleriesDataTable;
use App\Models\Galleries;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Drivers\Imagick\Driver;

class GalleriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(GalleriesDataTable $dataTable)
    {
        $galleriesCount = Galleries::count();

        return $dataTable->render(
            'Backend.konten.galleries.index',
            compact('galleriesCount')
        );
    }



    public function checkOrderZero()
    {
        $maxOrder = Galleries::max('order_no');

        $suggestedOrder = is_null($maxOrder) ? 0 : $maxOrder + 1;

        return response()->json([
            'suggestedOrder' => $suggestedOrder
        ]);
    }

    //     public function uploadTemp(Request $request)
    // {
    //     $request->validate([
    //         'image' => 'required|image|max:5120'
    //     ]);

    //     // PASTIKAN FOLDER ADA
    //     Storage::makeDirectory('tmp/galleris');

    //     $path = $request->file('image')->store('tmp/galleris');

    //     return response()->json([
    //         'temp_path' => $path
    //     ]);
    // }

    public function uploadTemp(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:5120'
        ]);

        // PASTIKAN FOLDER ADA
        Storage::makeDirectory('tmp/galleries');

        $path = $request->file('image')->store('tmp/galleries');

        // buat URL publik supaya bisa langsung ditampilkan
        $url = Storage::url($path); // /storage/tmp/galleries/xxxxx.jpg

        return response()->json([
            'temp_path' => $path,
            'url' => $url // <-- ini penting
        ]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (Galleries::count() >= 8) {
            abort(403, 'Maksimal 3 Our Classes');
        }
        return view('Backend.Konten.galleries.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // ⛔ Paksa JSON (ANTI HTML)
        if (!$request->expectsJson()) {
            return response()->json([
                'error' => 'JSON request required'
            ], 400);
        }

        $validated = Validator::make(
            $request->json()->all(),
            [
                'image'         => 'required|string',
                'link' => 'nullable|string',
                'color_type'    => 'required|in:single,gradient',
                'single_color'  => 'nullable|string',
                'gradient_from' => 'nullable|string',
                'gradient_to'   => 'nullable|string',
                'order_no'      => 'required|integer',
                'is_active'     => 'required|in:0,1',
                'animation_delay' => 'nullable|string', // ✅
            ]
        )->validate();
        Log::info('RAW REQUEST ALL', $request->all());
        Log::info('RAW JSON', $request->json()->all());
        DB::beginTransaction();

        try {
            $tempPath = $validated['image'];

            if (!Str::startsWith($tempPath, 'tmp/galleries/')) {
                throw new \Exception('Invalid image source');
            }

            if (!Storage::exists($tempPath)) {
                throw new \Exception('Temp image not found');
            }

            $filename = Str::uuid() . '.webp';
            $finalRelative = 'galleries/' . $filename;
            $finalFullPath = public_path('storage/' . $finalRelative);

            if (!is_dir(dirname($finalFullPath))) {
                mkdir(dirname($finalFullPath), 0755, true);
            }

            $manager = new ImageManager(new Driver());
            $manager
                ->read(Storage::path($tempPath))
                ->pad(1600, 500)
                ->toWebp(80)
                ->save($finalFullPath);

            Storage::delete($tempPath);

            Galleries::create([
                'image'         => $finalRelative,
                'link'          => $validated['link'],
                'color_type'    => $validated['color_type'],
                'single_color'  => $validated['single_color'],
                'gradient_from' => $validated['gradient_from'],
                'gradient_to'   => $validated['gradient_to'],
                'order_no'      => $validated['order_no'],
                'is_active'     => $validated['is_active'],
                'animation_delay' => $validated['animation_delay'],
            ]);

            DB::commit();

            return response()->json([
                'success' => true
            ], 201);
        } catch (\Throwable $e) {
            DB::rollBack();

            if (
                !empty($validated['image']) &&
                Str::startsWith($validated['image'], 'tmp/galleries/') &&
                Storage::exists($validated['image'])
            ) {
                Storage::delete($validated['image']);
            }

            return response()->json([
                'error' => $e->getMessage()
            ], 422);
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
    public function edit(Galleries $gallery)
    {
        $galleryImages = [];

        // Jika gallery->image ada, ambil meta
        if (!empty($gallery->image)) {
            $meta = imageMeta($gallery->image); // pakai helper
            if ($meta) {
                $galleryImages[] = $meta;
            }
        }

        // Kirim kedua variabel ke view
        return view('Backend.Konten.galleries.edit', compact('gallery', 'galleryImages'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Galleries $gallery)
    {
        // ==========================
        // PAKSA JSON REQUEST
        // ==========================
        if (! $request->expectsJson()) {
            return response()->json([
                'error' => 'JSON request required'
            ], 400);
        }

        // ==========================
        // VALIDASI PAYLOAD
        // ==========================
        $validated = Validator::make(
            $request->json()->all(),
            [
                'image'           => 'nullable|string',
                'link'            => 'nullable|string',
                'color_type'      => 'required|in:single,gradient',
                'single_color'    => 'nullable|string',
                'gradient_from'   => 'nullable|string',
                'gradient_to'     => 'nullable|string',
                'order_no'        => 'required|integer',
                'is_active'       => 'required|in:0,1',
                'animation_delay' => 'nullable|string',
            ]
        )->validate();

        DB::beginTransaction();

        try {
            // ==========================
            // DEFAULT: PAKAI GAMBAR LAMA
            // ==========================
            $finalImagePath = $gallery->image;

            // ==========================
            // JIKA ADA GAMBAR BARU
            // ==========================
            if (!empty($validated['image'])) {
                $tempPath = $validated['image'];

                // 🔒 pastikan dari folder temp
                if (!Str::startsWith($tempPath, 'tmp/galleries/')) {
                    throw new \Exception('Invalid image source');
                }

                if (!Storage::exists($tempPath)) {
                    throw new \Exception('Temp image not found');
                }

                // ==========================
                // HAPUS GAMBAR LAMA
                // ==========================
                if ($gallery->image && Storage::exists($gallery->image)) {
                    Storage::delete($gallery->image);
                }

                // ==========================
                // PROSES GAMBAR BARU
                // ==========================
                $filename = Str::uuid() . '.webp';
                $finalImagePath = 'galleries/' . $filename;
                $finalFullPath = public_path('storage/' . $finalImagePath);

                if (!is_dir(dirname($finalFullPath))) {
                    mkdir(dirname($finalFullPath), 0755, true);
                }

                $manager = new ImageManager(new Driver());
                $manager
                    ->read(Storage::path($tempPath))
                    ->pad(1600, 500)
                    ->toWebp(80)
                    ->save($finalFullPath);

                // hapus temp
                Storage::delete($tempPath);
            }

            // ==========================
            // UPDATE DATA
            // ==========================
            $gallery->update([
                'image'           => $finalImagePath,
                'link'            => $validated['link'] ?? $gallery->link,
                'color_type'      => $validated['color_type'],
                'single_color'    => $validated['color_type'] === 'single'
                    ? $validated['single_color']
                    : null,
                'gradient_from'   => $validated['color_type'] === 'gradient'
                    ? $validated['gradient_from']
                    : null,
                'gradient_to'     => $validated['color_type'] === 'gradient'
                    ? $validated['gradient_to']
                    : null,
                'order_no'        => $validated['order_no'],
                'is_active'       => $validated['is_active'],
                'animation_delay' => $validated['animation_delay'] ?? $gallery->animation_delay,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Gallery berhasil diperbarui'
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            // ==========================
            // CLEANUP TEMP JIKA GAGAL
            // ==========================
            if (
                !empty($validated['image'])
                && Str::startsWith($validated['image'], 'tmp/galleries/')
                && Storage::exists($validated['image'])
            ) {
                Storage::delete($validated['image']);
            }

            return response()->json([
                'error' => $e->getMessage()
            ], 422);
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $gallery = Galleries::findOrFail($id);

            // Hapus file image jika ada
            if ($gallery->image && Storage::disk('public')->exists($gallery->image)) {
                Storage::disk('public')->delete($gallery->image);
            }

            // Hapus data gallery
            $gallery->delete();

            return response()->json([
                'success' => true,
                'message' => 'Gallery berhasil dihapus'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus gallery',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
