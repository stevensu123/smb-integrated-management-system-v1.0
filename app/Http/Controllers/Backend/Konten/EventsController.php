<?php

namespace App\Http\Controllers\Backend\Konten;

use App\DataTables\Konten\EventsDataTable;
use App\Models\Events;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Drivers\Imagick\Driver;

class EventsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(EventsDataTable $dataTable)
    {
         $eventsCount = Events::count();

        return $dataTable->render(
            'Backend.konten.events.index',
            compact('eventsCount')
        );
       
    }


    /**
     * Show the form for creating a new resource.
     */


    public function create()
    {
        return view('Backend.Konten.events.add');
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
        $path = $file->storeAs('temp/events', $name, 'public');

        Log::info('📤 Temp image uploaded', ['path' => $path]);

        // Ambil metadata image
        $imageMeta = imageMeta($path);

        return response()->json([
            'temp_path'  => $path,
            'image_meta' => $imageMeta,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // karena payload dikirim JSON
        $payload = $request->json()->all();

        $validator = Validator::make($payload, [
            'title'       => 'required|string|max:255',
            'location'    => 'required|string|max:255',
            'description' => 'nullable|string',

            'start_date'  => 'required|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'start_time'  => 'required',
            'end_time'    => 'required',

            'is_active'   => 'required|in:0,1',

            'is_gradient' => 'required|boolean',
            'color_code'  => 'nullable|required_if:is_gradient,0|regex:/^#[0-9A-Fa-f]{6}$/',
            'color_start' => 'nullable|required_if:is_gradient,1|regex:/^#[0-9A-Fa-f]{6}$/',
            'color_end'   => 'nullable|required_if:is_gradient,1|regex:/^#[0-9A-Fa-f]{6}$/',

            'images'      => 'required|array|min:1',
            'images.0'    => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();


        $manager = new ImageManager(new Driver());
        $finalImage = null;

        DB::beginTransaction();

        try {
            /* ===============================
         * PROSES IMAGE (1 FILE SAJA)
         * =============================== */
            $tempPath = $validated['images'][0];

            if (!Str::startsWith($tempPath, 'temp/events/')) {
                throw new \Exception('Path image tidak valid');
            }

            if (!Storage::disk('public')->exists($tempPath)) {
                throw new \Exception('File image tidak ditemukan');
            }

            $filename = Str::uuid() . '.webp';
            $finalRelative = 'events/' . $filename;
            $finalFullPath = public_path('storage/' . $finalRelative);

            if (!is_dir(dirname($finalFullPath))) {
                mkdir(dirname($finalFullPath), 0755, true);
            }

            $manager
                ->read(Storage::disk('public')->path($tempPath))
                ->pad(1600, 500, position: 'center')
                ->toWebp(80)
                ->save($finalFullPath);

            // hapus temp
            Storage::disk('public')->delete($tempPath);

            $finalImage = $finalRelative;

            /* ===============================
         * SIMPAN EVENT
         * =============================== */
            Events::create([
                'title'       => $validated['title'],
                'location'    => $validated['location'],
                'description' => $validated['description'] ?? null,

                'start_date'  => $validated['start_date'],
                'end_date'    => $validated['end_date'] ?? null,
                'start_time'  => $validated['start_time'],
                'end_time'    => $validated['end_time'],

                'is_active'   => $validated['is_active'],

                'is_gradient' => $validated['is_gradient'],
                'color_code'  => $validated['is_gradient'] ? null : $validated['color_code'],
                'color_start' => $validated['is_gradient'] ? $validated['color_start'] : null,
                'color_end'   => $validated['is_gradient'] ? $validated['color_end'] : null,

                'image'       => $finalImage,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Event berhasil disimpan'
            ]);
        } catch (\Throwable $e) {

            DB::rollBack();

            // safety cleanup
            if (!empty($tempPath) && Storage::disk('public')->exists($tempPath)) {
                Storage::disk('public')->delete($tempPath);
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
    public function edit(Events $events)
    {
        return view('Backend.konten.events.edit', compact('events'));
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
