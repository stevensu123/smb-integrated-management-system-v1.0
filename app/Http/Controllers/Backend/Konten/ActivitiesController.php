<?php

namespace App\Http\Controllers\Backend\Konten;

use App\Models\Activities;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use App\Services\icon\FreepikService;
use App\DataTables\Konten\ActivitiesDataTable;

class ActivitiesController extends Controller
{
    protected $freepik;

    public function __construct(FreepikService $freepik)
    {
        $this->freepik = $freepik;
    }

    public function index(ActivitiesDataTable $dataTable)
    {
         $ActivitiesCount = Activities::count();
      
          return $dataTable->render(
            'Backend.konten.activities.index',
            compact('ActivitiesCount')
        );
    }

    public function create()
    {
        if (Activities::count() >= 3) {
            abort(403, 'Maksimal 3 Activities');
        }
        return view('backend.konten.activities.add');
    }
    public function getIcons(Request $request)
    {
        $query = $request->get('q', '');
        $icons = $this->freepik->getIcons($query);

        return response()->json($icons);
    }


    public function checkOrderZero()
    {
        $maxOrder = Activities::max('order_no');

        $suggestedOrder = is_null($maxOrder) ? 0 : $maxOrder + 1;

        return response()->json([
            'suggestedOrder' => $suggestedOrder
        ]);
    }

    public function store(Request $request)
    {
        $request->merge([
            'link' => $request->link ?: '#',
        ]);
        // Validasi data
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'icon_name'   => 'nullable|string|max:255',
            'icon_class'  => 'nullable|string|max:255',
            'icon_color'  => 'nullable|string|max:50',
            'link' => 'nullable|string|max:255',
            'order_no'    => 'required|integer|min:0',
            'is_active'   => 'sometimes|boolean',
        ]);

        // Buat data baru
        $activity = Activities::create([
            'title'       => $validated['title'],
            'description' => $validated['description'],
            'icon_name'   => $validated['icon_name'] ?? null,
            'icon_class'  => $validated['icon_class'] ?? null,
            'icon_color'  => $validated['icon_color'] ?? null,
            'link'        => $validated['link'] ?? null,
            'order_no'    => $validated['order_no'],
            'is_active' => $validated['is_active'],
        ]);

        // Redirect kembali dengan pesan sukses
        return redirect()->route('activities.index')->with('success', 'Activity berhasil dibuat!');
    }

    // public function getIcons(Request $request)
    // {
    //     $query = $request->get('q', '');
    //     $apiKey = env('FREEPIK_API_KEY');
    //     try {
    //         $response = Http::withHeaders([
    //             'x-freepik-api-key' => $apiKey
    //         ])->get('https://api.freepik.com/v1/icons', [
    //             'term' => $query,   // pakai term langsung
    //             'order' => 'relevance',
    //             'limit' => 50
    //         ]);
    //         if (!$response->successful()) {
    //             return response()->json([], 500);
    //         }
    //         $icons = $response->json()['data'] ?? [];
    //         // ambil hanya data yang perlu untuk frontend
    //         $icons = collect($icons)->map(function($icon) {
    //             return [
    //                 'id' => $icon['id'] ?? null,
    //                 'name' => $icon['name'] ?? null,
    //                 'preview_url' => $icon['thumbnails'][0]['url'] ?? null,
    //             ];
    //         })->toArray();
    //         return response()->json($icons);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'error' => 'Failed to fetch icons',
    //             'message' => $e->getMessage()
    //         ], 500);
    //     }
    // }

    public function edit(Activities $activity)
    {
        return view('Backend.konten.activities.edit', compact('activity'));
    }


    public function update(Request $request, Activities $activity)
    {
        DB::beginTransaction();

        try {
            $validated = $request->validate([
                'title'       => 'required|string|max:255',
                'description' => 'required|string',
                'link'        => 'nullable|string|max:255',
                'icon_color'  => 'nullable|string|max:50',
                'is_active'   => 'required|boolean',

                // icon optional
                'icon_class'  => 'nullable|string',
                'icon_name'   => 'nullable|string',
            ]);

            // update data utama
            $activity->title       = $validated['title'];
            $activity->description = $validated['description'];
            $activity->link        = $validated['link'] ?? $activity->link;
            $activity->icon_color  = $validated['icon_color'];
            $activity->is_active   = $validated['is_active'];

            /**
             * ICON LOGIC
             * - hanya update kalau user pilih icon baru
             */
            if ($request->filled('icon_class') && $request->filled('icon_name')) {
                $activity->icon_class = $validated['icon_class'];
                $activity->icon_name  = $validated['icon_name'];
            }

            $activity->save();

            DB::commit();

            return redirect()
                ->route('activities.index')
                ->with('success', 'Activity berhasil diperbarui');
        } catch (\Throwable $e) {

            DB::rollBack();

            // optional: log error
            Log::error('Update Activity gagal', [
                'activity_id' => $activity->id,
                'error'       => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui data. Silakan coba lagi.');
        }
    }

    public function destroy(Activities $activity)
    {
        $activity->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Activity berhasil dihapus'
        ]);
    }
}
