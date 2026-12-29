<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Models\Mapel;
use App\Models\Materis;
use App\Models\Setting;
use Illuminate\Support\Str;
use CloudConvert\Models\Job;
use Illuminate\Http\Request;
use CloudConvert\Models\Task;
use CloudConvert\CloudConvert;
use App\DataTables\MateriDataTable;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;

class MateriController extends Controller
{
    public function index(MateriDataTable $dataTable)
    {
        return $dataTable->render('Backend.Admin.materi.index');
    }

    public function create()
    {

        $convertCountToday = cache()->get('convert_count_today', 0);
        cache()->put('convert_count_today', $convertCountToday + 1, now()->endOfDay());
        $convertLimit = 10;
        $convertLimitReached = $convertCountToday >= $convertLimit;
        // Ambil setting dari DB
        $converterActive = Setting::get('converter_pdf_status', false);
        // Ambil mapel dengan status aktif saja
        $mapels = Mapel::where('status', 'active')->get();
        return view('Backend.Admin.materi.add', compact('convertLimitReached', 'converterActive', 'mapels'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'judul'      => 'required|string|max:255',
            'deskripsi'  => 'nullable|string',
            'file_path'  => 'required|file|mimes:pdf',
            'mapel_id'   => 'required|exists:mapels,id', // validasi mapel
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $file = $request->file('file_path');
        $filename = time() . '_' . $file->getClientOriginalName();

        // Pastikan folder materi/pdf di public disk ada
        if (!Storage::disk('public')->exists('materi/pdf')) {
            Storage::disk('public')->makeDirectory('materi/pdf');
        }

        // Simpan file di public disk
        $path = $file->storeAs('materi/pdf', $filename, 'public');

        Log::info('File path: ' . $path);
        Log::info('Judul: ' . $request->judul);
        Log::info('Deskripsi: ' . $request->deskripsi);
        Log::info('Mapel ID: ' . $request->mapel_id);

        $imageName = null;
        $thumbnailPath = null;

        if ($request->hasFile('thumbnail')) {
            $image = $request->file('thumbnail');
            $imageName = time() . '-' . $image->getClientOriginalName();

            $publicPath  = 'materi/thumbnails/';
            $privatePath = 'materi/thumbnails/';

            $manager = new ImageManager(new Driver());
            $img = $manager->read($image->getRealPath());
            $img->resize(300, 400);

            // === simpan public ===
            Storage::disk('public')->makeDirectory($publicPath);
            $img->save(Storage::disk('public')->path($publicPath . $imageName), quality: 80);

            // === simpan private (pakai disk local) ===
            Storage::disk('local')->makeDirectory($privatePath);
            $img->save(Storage::disk('local')->path($privatePath . $imageName), quality: 80);

            // Path publik untuk DB
            $thumbnailPath = 'storage/' . $publicPath . $imageName;
        } else {
            // Default cover
            $defaultPath = public_path('Admin_Dashboard/img/cover-default.jpg');
            $imageName   = 'default-cover.jpg';

            $publicPath  = 'materi/thumbnails/';
            $privatePath = 'materi/thumbnails/';

            Storage::disk('public')->makeDirectory($publicPath);
            Storage::disk('local')->makeDirectory($privatePath);

            Storage::disk('public')->put($publicPath . $imageName, file_get_contents($defaultPath));
            Storage::disk('local')->put($privatePath . $imageName, file_get_contents($defaultPath));

            $thumbnailPath = 'storage/' . $publicPath . $imageName;
        }
        $materi = Materis::create([
            'judul'      => $request->judul,
            'deskripsi'  => $request->deskripsi,
            'file_path'  => $path,
            'mapel_id'   => $request->mapel_id,
            'thumbnail' => $thumbnailPath, // simpan relasi mapel
        ]);

        Log::info('Materi created: ', $materi->toArray());

        return redirect()->route('materi.index')->with('success', 'Materi berhasil disimpan!');
    }



    public function edit(Materis $materi)
    {
        // Kirim data materi ke view
        $convertCountToday = cache()->get('convert_count_today', 0);
        cache()->put('convert_count_today', $convertCountToday + 1, now()->endOfDay());
        $convertLimit = 10;
        $convertLimitReached = $convertCountToday >= $convertLimit;
        $mapels = Mapel::where('status', 'active')->get();
        return view('Backend.Admin.materi.edit', compact('materi', 'convertLimitReached', 'mapels'));
    }

    public function update(Request $request, Materis $materi)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file_path' => 'nullable|file|mimes:pdf|max:10240',  // file opsional saat update
        ]);

        $data = [
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
        ];

        // Jika ada file baru diupload, simpan dan update path file
        if ($request->hasFile('file_path')) {
            $file = $request->file('file_path');
            $filename = time() . '_' . $file->getClientOriginalName();

            if (!Storage::disk('public')->exists('materi/pdf')) {
                Storage::disk('public')->makeDirectory('materi/pdf');
            }

            $path = $file->storeAs('materi/pdf', $filename, 'public');

            // Hapus file lama jika ada
            if ($materi->file_path && Storage::disk('public')->exists($materi->file_path)) {
                Storage::disk('public')->delete($materi->file_path);
            }

            $data['file_path'] = $path;
        }

        $materi->update($data);

        return redirect()->route('materi.index')->with('success', 'Materi berhasil diperbarui!');
    }

    public function destroy(Materis $materi)
    {
        if ($materi->file_path && Storage::disk('public')->exists($materi->file_path)) {
            Storage::disk('public')->delete($materi->file_path);
        }

        $judul = $materi->judul;
        $fileName = basename($materi->file_path);

        $materi->delete();

        return response()->json([
            'status' => 'success',
            'message' => "Materi '{$judul}' berhasil dihapus.",
            'flasher' => [
                'type' => 'success',
                'position' => 'bottom-right',
                'message' => "Materi <strong>{$judul}</strong> dengan file <strong>{$fileName}</strong> berhasil dihapus.",
            ],
            'judul' => $judul,
            'file' => $fileName,
        ]);
    }

    // public function uploadPpt(Request $request)
    // {
    //     $request->validate([
    //         'ppt_file' => 'required|file|mimes:ppt,pptx|max:10240', // max 10MB
    //     ], [
    //         'ppt_file.required' => 'File PPT wajib diupload',
    //         'ppt_file.mimes' => 'File harus berekstensi ppt atau pptx',
    //     ]);

    //     if (!$request->hasFile('ppt_file')) {
    //         return response()->json(['message' => 'File ppt_file tidak ditemukan'], 422);
    //     }

    //     $file = $request->file('ppt_file');

    //     Log::info('File size: ' . $file->getSize());
    //     Log::info('File original name: ' . $file->getClientOriginalName());

    //     // Pastikan folder tmp ada
    //     if (!Storage::exists('tmp')) {
    //         Storage::makeDirectory('tmp');
    //     }

    //     // Simpan sementara file ppt di folder tmp
    //     $tempPptPath = $file->store('tmp');

    //     // Dapatkan path absolut file di storage
    //     $fullPath = Storage::path($tempPptPath);

    //     Log::info('Full file path: ' . $fullPath);

    //     if (!file_exists($fullPath)) {
    //         Log::error('File tidak ditemukan di path: ' . $fullPath);
    //         return response()->json(['message' => 'File sementara tidak ditemukan di server'], 500);
    //     }

    //     // Inisialisasi CloudConvert dengan API KEY
    //     $cloudconvert = new CloudConvert(['api_key' => env('CLOUDCONVERT_API_KEY')]);

    //     // Buat job convert ppt ke pdf
    //     $job = (new Job())
    //         ->addTask(new Task('import/upload', 'import-ppt'))
    //         ->addTask((new Task('convert', 'convert-pdf'))
    //                 ->set('input', 'import-ppt')
    //                 ->set('output_format', 'pdf')
    //         )
    //         ->addTask((new Task('export/url', 'export-pdf'))
    //                 ->set('input', 'convert-pdf')
    //                 ->set('inline', false)
    //                 ->set('archive_multiple_files', false)
    //         );

    //     // Create job di CloudConvert
    //     $job = $cloudconvert->jobs()->create($job);

    //     // Ambil task import-ppt
    //     $uploadTasks = $job->getTasks()->whereName('import-ppt');
    //     if (empty($uploadTasks)) {
    //         return response()->json(['message' => 'Task import-ppt tidak ditemukan'], 500);
    //     }
    //     $uploadTask = $uploadTasks[0];

    //     // Buka stream file untuk upload dan upload dengan try-finally
    //     $inputStream = fopen($fullPath, 'r');
    //     if (!$inputStream) {
    //         return response()->json(['message' => 'Gagal membuka file untuk upload'], 500);
    //     }

    //     try {
    //         $cloudconvert->tasks()->upload($uploadTask, $inputStream);
    //     } finally {
    //         if (is_resource($inputStream)) {
    //             fclose($inputStream);
    //         }
    //     }

    //     // Tunggu job selesai, pass objek Job (bukan ID)
    //     $job = $cloudconvert->jobs()->wait($job);

    //     // Refresh job untuk update status dan hasil task
    //     $job = $cloudconvert->jobs()->get($job->getId());

    //     // Logging detail semua task untuk debugging
    //     foreach ($job->getTasks() as $task) {
    //         Log::info("Task {$task->getName()} status: {$task->getStatus()}");
    //         $result = $task->getResult();
    //         Log::info("Task result: " . json_encode($result));
    //         if ($task->getStatus() === 'error') {
    //             Log::error("Task error message: " . $task->getMessage());
    //         }
    //     }

    //     // Ambil task export-pdf
    //     $exportTasks = $job->getTasks()->whereName('export-pdf');
    //     if (empty($exportTasks)) {
    //         return response()->json(['message' => 'Task export-pdf tidak ditemukan'], 500);
    //     }
    //     $exportTask = $exportTasks[0];

    //     // Cek result tidak null dan files ada
    //     $result = $exportTask->getResult();
    //     if (is_null($result) || empty($result->files)) {
    //         return response()->json(['message' => 'Hasil konversi belum tersedia atau gagal'], 500);
    //     }

    //     $fileInfo = $result->files[0];
    //     $downloadUrl = $fileInfo->url;

    //     // Download file pdf hasil convert dan simpan sementara
    //     $pdfContent = file_get_contents($downloadUrl);
    //     $tempPdfFilename = 'convert_' . time() . '.pdf';
    //     Storage::put('tmp/' . $tempPdfFilename, $pdfContent);

    //        $convertCountToday = cache()->get('convert_count_today', 0);
    //     $convertCountToday++;
    //     cache()->put('convert_count_today', $convertCountToday, now()->endOfDay());

    //     // jika sudah mencapai limit 10, set flag limit reached
    //     if ($convertCountToday >= 10) {
    //         cache()->put('convert_limit_reached', true, now()->endOfDay());
    //     }
    //     // Hapus file ppt sementara
    //     Storage::delete($tempPptPath);

    //     return response()->json([
    //         'message' => 'File berhasil diupload dan dikonversi ke PDF',
    //         'pdf_temp_file' => $tempPdfFilename,
    //     ]);
    // }

    public function uploadPpt(Request $request)
    {
        $request->validate([
            'ppt_file' => 'required|file|mimes:ppt,pptx|max:10240',
        ], [
            'ppt_file.required' => 'File PPT wajib diupload',
            'ppt_file.mimes' => 'File harus berekstensi ppt atau pptx',
        ]);

        if (!$request->hasFile('ppt_file')) {
            return response()->json(['message' => 'File ppt_file tidak ditemukan'], 422);
        }

        $file = $request->file('ppt_file');

        // Pastikan folder tmp ada
        if (!Storage::exists('tmp')) {
            Storage::makeDirectory('tmp');
        }

        $tempPptPath = $file->store('tmp');
        $fullPath = Storage::path($tempPptPath);

        try {
            $cloudconvert = new CloudConvert(['api_key' => env('CLOUDCONVERT_API_KEY')]);

            $job = (new Job())
                ->addTask(new Task('import/upload', 'import-ppt'))
                ->addTask((new Task('convert', 'convert-pdf'))
                        ->set('input', 'import-ppt')
                        ->set('output_format', 'pdf')
                )
                ->addTask((new Task('export/url', 'export-pdf'))
                        ->set('input', 'convert-pdf')
                        ->set('inline', false)
                        ->set('archive_multiple_files', false)
                );

            $job = $cloudconvert->jobs()->create($job);
            $uploadTasks = $job->getTasks()->whereName('import-ppt');
            if (empty($uploadTasks)) {
                return response()->json(['message' => 'Task import-ppt tidak ditemukan'], 500);
            }
            $uploadTask = $uploadTasks[0];

            $inputStream = fopen($fullPath, 'r');
            if (!$inputStream) {
                return response()->json(['message' => 'Gagal membuka file untuk upload'], 500);
            }

            try {
                $cloudconvert->tasks()->upload($uploadTask, $inputStream);
            } finally {
                if (is_resource($inputStream)) {
                    fclose($inputStream);
                }
            }

            $job = $cloudconvert->jobs()->wait($job);
            $job = $cloudconvert->jobs()->get($job->getId());

            $exportTasks = $job->getTasks()->whereName('export-pdf');
            if (empty($exportTasks)) {
                return response()->json(['message' => 'Task export-pdf tidak ditemukan'], 500);
            }
            $exportTask = $exportTasks[0];

            $result = $exportTask->getResult();
            if (is_null($result) || empty($result->files)) {
                return response()->json(['message' => 'Hasil konversi belum tersedia atau gagal'], 500);
            }

            $fileInfo = $result->files[0];
            $downloadUrl = $fileInfo->url;

            $pdfContent = file_get_contents($downloadUrl);
            $tempPdfFilename = 'convert_' . time() . '.pdf';
            Storage::put('tmp/' . $tempPdfFilename, $pdfContent);

            // Update hitungan convert di cache (ini hanya jika tidak error)
            $convertCountToday = cache()->get('convert_count_today', 0);
            $convertCountToday++;
            cache()->put('convert_count_today', $convertCountToday, now()->endOfDay());

            if ($convertCountToday >= 10) {
                cache()->put('convert_limit_reached', true, now()->endOfDay());
            }

            Storage::delete($tempPptPath);

            return response()->json([
                'message' => 'File berhasil diupload dan dikonversi ke PDF',
                'pdf_temp_file' => $tempPdfFilename,
            ]);
        } catch (\Exception $e) {
            // Tangkap error limit dari CloudConvert (biasanya HTTP 429 atau message limit)
            $code = $e->getCode();

            // Jika limit tercapai (biasanya 429)
            if ($code == 429 || str_contains(strtolower($e->getMessage()), 'limit')) {
                // Set flag limit reached supaya UI tahu
                cache()->put('convert_limit_reached', true, now()->endOfDay());

                // Hapus file ppt sementara
                Storage::delete($tempPptPath);

                return response()->json([
                    'message' => 'Limit konversi CloudConvert sudah tercapai hari ini.',
                    'error' => 'convert_limit_reached'
                ], 429);
            }

            Storage::delete($tempPptPath);

            // Error lain
            return response()->json([
                'message' => 'Gagal konversi: ' . $e->getMessage()
            ], 500);
        }
    }


    public function previewPdf($filename)
    {
        $path = storage_path('app/tmp/' . $filename);
        if (!file_exists($path)) {
            abort(404);
        }
        return response()->file($path, [
            'Content-Type' => 'application/pdf',
        ]);
    }
    public function submitData(Request $request)
    {
        $request->validate([
            'pdf_temp_file' => 'required|string',
            'input_text' => 'required|string',
        ]);

        $tempFile = $request->pdf_temp_file;
        $tempPath = storage_path('app/tmp/' . $tempFile);

        if (!file_exists($tempPath)) {
            return response()->json(['message' => 'Temporary file not found'], 404);
        }

        $permanentPath = 'public/pdfs/' . $tempFile;
        Storage::move('tmp/' . $tempFile, $permanentPath);

        // Simpan ke DB contoh:
        // YourModel::create([
        //     'text' => $request->input_text,
        //     'pdf_path' => 'pdfs/' . $tempFile,
        // ]);

        return response()->json([
            'message' => 'Data inserted and file saved permanently'
        ]);
    }
}
