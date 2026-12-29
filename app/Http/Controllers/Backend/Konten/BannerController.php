<?php

namespace App\Http\Controllers\Backend\Konten;

use App\Models\Banner;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\DataTables\Konten\BannerDataTable;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Drivers\Gd\Driver;

class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(BannerDataTable $dataTable)
    {
        $bannerCount = Banner::count();

        return $dataTable->render(
            'Backend.konten.banner.index',
            compact('bannerCount')
        );
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        if (Banner::count() >= 3) {
            abort(403, 'Maksimal 3 banner');
        }
        return view('Backend.konten.banner.add');
    }

    public function checkOrderZero()
    {
        $maxOrder = Banner::max('order');

        $suggestedOrder = is_null($maxOrder) ? 0 : $maxOrder + 1;

        return response()->json([
            'suggestedOrder' => $suggestedOrder
        ]);
    }
    /**
     * Store a newly created resource in storage.
     */



    public function uploadTemp(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:5120'
        ]);

        // PASTIKAN FOLDER ADA
        Storage::makeDirectory('tmp/banners');

        $path = $request->file('image')->store('tmp/banners');

        return response()->json([
            'temp_path' => $path
        ]);
    }

    public function store(Request $request)
    {
        $payload = $request->json()->all();

        $validated = Validator::make($payload, [
            'title'       => 'required|string|max:255',
            'button_text' => 'nullable|string|max:255',
            'button_url'  => 'nullable|string|max:255',
            'images'      => 'required|array|min:1',
            'images.*'    => 'required|string',
            'order'       => 'required|integer',
            'is_active'   => 'required|in:0,1',
        ])->validate();

        $manager = new ImageManager(new Driver());
        $savedFiles = [];

        foreach ($validated['images'] as $tempPath) {

            // ⛔ pastikan path dari uploadTemp
            if (!Str::startsWith($tempPath, 'tmp/banners/')) {
                continue;
            }

            // ✅ CEK FILE VIA STORAGE
            if (!Storage::exists($tempPath)) {
                Log::warning('Temp image NOT FOUND', [
                    'path' => $tempPath
                ]);
                continue;
            }

            $filename = Str::uuid() . '.webp';
            $finalRelative = 'banners/' . $filename;
            $finalFullPath = public_path('storage/' . $finalRelative);

            if (!is_dir(dirname($finalFullPath))) {
                mkdir(dirname($finalFullPath), 0755, true);
            }

            // 🔄 CONVERT & MOVE
            $manager
                ->read(Storage::path($tempPath))
                ->pad(1600, 500, position: 'top-left')
                ->toWebp(80)
                ->save($finalFullPath);

            // 🧹 HAPUS TEMP VIA STORAGE
            Storage::delete($tempPath);

            $savedFiles[] = $finalRelative;
        }

        if (count($savedFiles) === 0) {
            return response()->json([
                'error' => 'Tidak ada file valid untuk disimpan'
            ], 422);
        }

        DB::transaction(function () use ($validated, $savedFiles) {
            foreach ($savedFiles as $file) {
                Banner::create([
                    'title'       => $validated['title'],
                    'button_text' => $validated['button_text'] ?? null,
                    'button_url'  => $validated['button_url'] ?? null,
                    'image'       => $file,
                    'order'       => $validated['order'],
                    'is_active'   => $validated['is_active'],
                    'created_by'  => Auth::id(),
                ]);
            }
        });

        return response()->json(['success' => true]);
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
    public function edit(Banner $banner)
    {
        return view('Backend.konten.banner.edit', compact('banner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Banner $banner)
    {
        $payload = $request->json()->all();

        $validated = Validator::make($payload, [
            'title'       => 'required|string|max:255',
            'button_text' => 'nullable|string|max:255',
            'button_url'  => 'nullable|string|max:255',
            'order'       => 'required|integer',
            'is_active'   => 'required|in:0,1',
            'images'      => 'nullable|array',
            'images.*'    => 'string' // path dari frontend
        ])->validate();

        DB::beginTransaction();

        try {
            // Update teks & status
            $banner->update([
                'title'       => $validated['title'],
                'button_text' => $validated['button_text'] ?? null,
                'button_url'  => $validated['button_url'] ?? null,
                'order'       => $validated['order'],
                'is_active'   => $validated['is_active'],
            ]);

            if (!empty($validated['images'])) {
                $manager  = new ImageManager(new Driver());
                $finalDir = public_path('storage/banners');
                if (!is_dir($finalDir)) mkdir($finalDir, 0755, true);

                $oldImage = $banner->image; // contoh: banners/d3f879b6-83c7-4af9-bbdb-41bb190033fd.webp
                $filename = basename($oldImage); // tetap gunakan nama lama

                foreach ($validated['images'] as $tmpPath) {
                    // Path file baru di tmp storage
                    $tmpFullPath = storage_path('app/private/tmp/banners/' . basename($tmpPath));

                    if (!file_exists($tmpFullPath)) continue;

                    // Menimpa file lama di public/banners
                    $manager->read($tmpFullPath)
                        ->scale(width: 1600)
                        ->toWebp(80)
                        ->save($finalDir . '/' . $filename);

                    // Hapus temp file
                    unlink($tmpFullPath);

                    break; // hanya 1 gambar
                }
            }

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Banner berhasil diperbarui']);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['error' => 'Update gagal', 'message' => $e->getMessage()], 500);
        }
    }







    /**
     * Remove the specified resource from storage.
     */

    public function destroy(Banner $banner)
    {
        if ($banner->image && Storage::exists($banner->image)) {
            Storage::delete($banner->image);
        }

        $banner->delete();

        return response()->json([
            'status' => 'success',
            'flasher' => [
                'type' => 'success',
                'message' => 'Banner berhasil dihapus!'
            ]
        ]);
    }
}
