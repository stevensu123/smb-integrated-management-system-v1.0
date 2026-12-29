<?php

namespace App\Http\Controllers\Backend\Konten;

use App\Models\Classes;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\DataTables\Konten\ClassesDataTable;
use Intervention\Image\Drivers\Imagick\Driver;

class ClassesController extends Controller
{
    public function index(ClassesDataTable $dataTable)
    {
         $classesCount = classes::count();

        return $dataTable->render(
            'Backend.konten.classes.index',
            compact('classesCount')
        );
       
    }

    public function create()
    {
         if (Classes::count() >= 3) {
            abort(403, 'Maksimal 3 Our Classes');
        }
        return view('Backend.Konten.classes.add');
    }

    public function uploadTemp(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:5120'
        ]);

        // PASTIKAN FOLDER ADA
        Storage::makeDirectory('tmp/classes');

        $path = $request->file('image')->store('tmp/classes');

        return response()->json([
            'temp_path' => $path
        ]);
    }

    public function store(Request $request)
    {
        $payload = $request->json()->all();
        $request->merge([
            'button_link' => $request->link ?: '#',
        ]);
        $validated = Validator::make($payload, [
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',

            'button_text'  => 'nullable|string|max:255',
            'button_link'  => 'nullable|string|max:255',

            'theme_color'  => 'nullable|string|max:50',

            'images'       => 'required|array|min:1',
            'images.*'     => 'required|string',

            'order_no'     => 'required|integer',
            'is_active'    => 'required|in:0,1',
        ])->validate();

        $manager = new ImageManager(new Driver());
        $finalImage = null;

        DB::beginTransaction();

        try {
            foreach ($validated['images'] as $tempPath) {

                // 🔒 pastikan file dari tmp/classes
                if (!Str::startsWith($tempPath, 'tmp/classes/')) {
                    continue;
                }

                if (!Storage::exists($tempPath)) {
                    continue;
                }

                $filename = Str::uuid() . '.webp';
                $finalRelative = 'classes/' . $filename;
                $finalFullPath = public_path('storage/' . $finalRelative);

                if (!is_dir(dirname($finalFullPath))) {
                    mkdir(dirname($finalFullPath), 0755, true);
                }

                // 🔄 convert image
                $manager
                    ->read(Storage::path($tempPath))
                    ->pad(1600, 500, position: 'center')
                    ->toWebp(80)
                    ->save($finalFullPath);

                // 🧹 HAPUS FILE TEMP (INI PENTING)
                Storage::delete($tempPath);

                $finalImage = $finalRelative;
                break; // ⬅️ hanya 1 image (sesuai DB)
            }

            if (!$finalImage) {
                throw new \Exception('Image gagal diproses');
            }

            // 💾 SIMPAN KE DB
            Classes::create([
                'title'        => $validated['title'],
                'description'  => $validated['description'] ?? null,

                'image'        => $finalImage,

                'button_text'  => $validated['button_text'] ?? 'Lihat Detail',
                'button_link'  => $validated['button_link'] ?? null,

                'theme_color'  => $validated['theme_color'] ?? null,
                'order_no'     => $validated['order_no'],
                'is_active'    => $validated['is_active'],
            ]);

            DB::commit();

            return response()->json(['success' => true]);
        } catch (\Throwable $e) {

            DB::rollBack();

            // 🧹 DOUBLE SAFETY: hapus temp jika masih ada
            if (!empty($validated['images'])) {
                foreach ($validated['images'] as $tempPath) {
                    if (Str::startsWith($tempPath, 'tmp/classes/') && Storage::exists($tempPath)) {
                        Storage::delete($tempPath);
                    }
                }
            }

            return response()->json([
                'error' => $e->getMessage()
            ], 422);
        }
    }

    public function edit(Classes $class)
    {
        return view('Backend.konten.classes.edit', compact('class'));
    }


    public function update(Request $request, Classes $class)
    {
        DB::beginTransaction();

        try {
            // ================================
            // VALIDATION
            // ================================
            $payload = $request->json()->all();

            $validated = Validator::make($payload, [
                'title'        => 'required|string|max:255',
                'description'  => 'nullable|string',
                'button_text'  => 'nullable|string|max:255',
                'button_link'  => 'nullable|string|max:255',
                'theme_color'  => 'nullable|string|max:50',
                'order_no'     => 'required|integer',
                'is_active'    => 'required|boolean',
                'images'       => 'nullable|array',
                'images.*'     => 'string',
            ])->validate();

            // ================================
            // DEFAULT IMAGE (GAMBAR LAMA)
            // ================================
            $finalImagePath = $class->image;

            // ================================
            // JIKA ADA GAMBAR BARU
            // ================================
            if (!empty($validated['images'])) {

                $tempImage = $validated['images'][0]; // satu gambar saja

                if (!Storage::exists($tempImage)) {
                    throw new \Exception('Temp image not found');
                }

                // 🔥 HAPUS GAMBAR LAMA
                if ($class->image && Storage::disk('public')->exists($class->image)) {
                    Storage::disk('public')->delete($class->image);
                }

                // ================================
                // PROCESS IMAGE
                // ================================
                $manager = new ImageManager(new Driver());

                $filename = Str::uuid() . '.webp';
                $relativePath = 'classes/' . $filename;
                $absolutePath = public_path('storage/' . $relativePath);

                if (!is_dir(dirname($absolutePath))) {
                    mkdir(dirname($absolutePath), 0755, true);
                }

                $manager
                    ->read(Storage::path($tempImage))
                    ->resize(1600, 500)
                    ->toWebp(80)
                    ->save($absolutePath);

                // ================================
                // HAPUS FILE TEMP
                // ================================
                Storage::delete($tempImage);

                $finalImagePath = $relativePath;
            }

            // ================================
            // UPDATE DATABASE
            // ================================
            $class->update([
                'title'        => $validated['title'],
                'description'  => $validated['description'],
                'button_text'  => $validated['button_text'],
                'button_link'  => $validated['button_link'],
                'theme_color'  => $validated['theme_color'],
                'order_no'     => $validated['order_no'],
                'is_active'    => $validated['is_active'],
                'image'        => $finalImagePath,
            ]);

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Class berhasil diperbarui'
            ]);
        } catch (\Throwable $e) {

            DB::rollBack();

            // OPTIONAL: LOG ERROR
            report($e);

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal update class',
                'error'   => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    public function checkOrderZero()
    {
        $maxOrder = Classes::max('order_no');

        $suggestedOrder = is_null($maxOrder) ? 0 : $maxOrder + 1;

        return response()->json([
            'suggestedOrder' => $suggestedOrder
        ]);
    }



    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $class = Classes::findOrFail($id);

            // Hapus gambar jika ada
            if ($class->image && Storage::disk('public')->exists($class->image)) {
                Storage::disk('public')->delete($class->image);
            }

            // Hapus data class
            $class->delete();

            DB::commit();

            return response()->json([
                'status' => 'success',
                'flasher' => [
                    'type' => 'success',
                    'message' => 'Kelas berhasil dihapus'
                ]
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghapus kelas',
                // aktifkan kalau mau debug
                // 'error' => $e->getMessage()
            ], 500);
        }
    }
}
