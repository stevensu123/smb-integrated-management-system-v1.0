<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Models\Guru;
use App\Models\Pusat\KeanggotaanPengguna;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Mapel;
use tbQuar\Facades\Quar;
use App\Models\JadwalGuru;
use App\Events\GuruChanged;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\DataTables\GuruDataTable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class GuruController extends Controller
{
    public function index(GuruDataTable $dataTable)
    {
        // dd(openssl_get_cert_locations());
        return $dataTable->render('Backend.Admin.guru.index');
    }

    public function create()
    {
    $kelas = Kelas::where('active', 1)
    ->whereNull('wali_kelas_id')
    ->get();// hanya kelas yang belum ada walinya
       $kelasAll = Kelas::where('active', true)->get();
        $mapels = Mapel::where('status','active')->get();

        $nextNis = DB::transaction(function () {
            $currentYearMonth = date('Ym'); // Contoh: 202507

            // Ambil NIS guru terakhir yang formatnya 202507G####
            $existingNis = Guru::query()
                ->where('nis', 'LIKE', "{$currentYearMonth}G%")
                ->orderBy('nis', 'desc')
                ->value('nis'); // Sama dengan first(), tapi lebih ringan

            if ($existingNis) {
                // Ambil 4 digit terakhir
                $lastNumber = intval(substr($existingNis, -4));
                $nextNumber = $lastNumber + 1;
            } else {
                // Kalau belum ada data guru sama sekali
                $nextNumber = 1;
            }

            // Gabungkan: 202507G0001
            return $currentYearMonth . 'G' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
         
        });
       
        return view('Backend.Admin.guru.add', compact('nextNis', 'kelas', 'kelasAll',  'mapels'));
    }

    public function store(Request $request)
    {
        if ($request->filled('nama')) {
            $request->merge(['name' => $request->nama]);
        }
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'name' => 'required|string|max:255',
            'nama' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'umur' => 'required|integer|min:0',
            'alamat' => 'required|string|max:1000',
            'nohp' => 'required|string|max:20',
            'hobi' => 'nullable|array',
            'hobi.*' => 'string|max:255',
            'nis' => 'required|string|unique:gurus,nis|max:20',
            'pendidikan_terakhir' => 'required|string',
            'mapel_id' => 'required|exists:mapels,id',
            'kelas_id' => 'nullable|exists:kelas,id', // wali kelas
            'kelas_ids' => 'nullable|array|max:2',
            'kelas_ids.*' => 'exists:kelas,id',
        ]);
        if ($validator->fails()) {
    Log::error('Validasi gagal:', $validator->errors()->all());
    return redirect()->back()->withErrors($validator)->withInput();
}
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        $validated = $validator->validated();
        // Generate NIS jika tidak disediakan
        try {
            DB::transaction(function () use ($validated) {
                // Buat user
                $user = User::create([
                    'name' => $validated['name'],
                    'username' => $validated['username'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                ]);
                $user->assignRole('Guru');
                KeanggotaanPengguna::create([
                    'user_id' => $user->id,
                    'cabang_id' => (int) app('smb.cabang_id'),
                    'peran_cabang' => 'Guru',
                    'status' => 'aktif',
                    'ditetapkan_oleh' => auth()->id(),
                    'ditetapkan_pada' => now(),
                ]);
                // Simpan guru
                $guru = Guru::create([
                    'user_id' => $user->id,
                    'nama' => $validated['nama'],
                    'tempat_lahir' => $validated['tempat_lahir'],
                    'tanggal_lahir' => $validated['tanggal_lahir'],
                    'umur' => $validated['umur'],
                    'alamat' => $validated['alamat'],
                    'nohp' => $validated['nohp'],
                    'hobi' => $validated['hobi'] ? json_encode($validated['hobi']) : null,
                    'nis' => $validated['nis'],
                    'verifikasi_status' => 'pending',
                    'aktivasi_status' => 'in_active',
                    'mapel_id' => $validated['mapel_id'],
                    'pendidikan_terakhir' => $validated['pendidikan_terakhir'],
                ]);
                // Ambil daftar kelas mengajar
                $kelasMengajarIds = $validated['kelas_ids'] ?? [];
                // Proses wali kelas
                $kelasWaliId = $validated['kelas_id'] ?? null;
                if ($kelasWaliId) {
                    $kelasWali = Kelas::find($kelasWaliId);
                    if (!$kelasWali) {
                        throw new \Exception("Kelas tidak ditemukan.");
                    }
                    // Simpan wali_kelas_id jika belum ada wali
                    if (!$kelasWali->wali_kelas_id) {
                        $kelasWali->wali_kelas_id = $guru->id;
                        $kelasWali->save();
                    } else {
                        // Bisa diberi warning jika perlu
                        Log::warning("Kelas {$kelasWali->nama_kelas} sudah punya wali.");
                    }
                }
                // Validasi total kelas mengajar tetap maksimal 2
                if (count($kelasMengajarIds) > 2) {
                    throw new \Exception('Guru hanya boleh mengajar maksimal 2 kelas.');
                }
                // Simpan ke pivot guru_kelas
                if (!empty($kelasMengajarIds)) {
                    $guru->kelasMengajar()->sync($kelasMengajarIds);
                }
                // QR Code
                $sanitizedNama = preg_replace('/[^A-Za-z0-9_\-]/', '_', $guru->nama);
                $qrCodeFileName = "{$sanitizedNama}_{$guru->nis}";
                $qrCodeDirectory = storage_path('app/public/qr-code-images/guru/');
                $qrCodePath = $qrCodeDirectory . $qrCodeFileName . '.png';
                if (!File::exists($qrCodeDirectory)) {
                    File::makeDirectory($qrCodeDirectory, 0755, true);
                }
                $qrCodeData = "NIS: {$guru->nis}, Nama: {$guru->nama}";
                Quar::format('png')
                    ->color(155, 155, 200)
                    ->size(200)
                    ->eye('rounded')
                    ->generate($qrCodeData, $qrCodePath);
                $guru->update([
                    'qr_code' => url("storage/qr-code-images/guru/{$qrCodeFileName}.png"),
                ]);
                  DB::commit();
                  $guruData = $guru->toArray();
                 event(new GuruChanged('insert', $guruData));
            });

            return redirect()->route('guru.index')->with('success', 'Data guru berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('Gagal menyimpan data guru: ' . $e->getMessage());
            return redirect()->back()
                ->withErrors(['msg' => 'Gagal menambahkan guru: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function edit(Guru $guru)
    {
        // Relasi untuk mendapatkan kelas yang dia walikan
        $guru->load('waliKelas');

        // Ambil hanya kelas yang belum memiliki wali, atau yang diwalikan oleh guru ini
        $kelas = Kelas::whereNull('wali_kelas_id')
            ->orWhere('wali_kelas_id', $guru->id)
            ->get();

        // Simpan ID kelas yang dia walikan (untuk kebutuhan selected di blade)
        $guru->kelas_id = optional($guru->waliKelas)->id;

        // Format ulang data hobi
        $guru->hobi = json_decode($guru->hobi, true);

        // Semua data kelas dan mapel
       $kelasAll = Kelas::where('active', true)->get();
        $mapels = Mapel::all();

        // Ambil kelas yang diajarkan guru
        $kelasTerpilih = $guru->kelasMengajar->pluck('id')->toArray();

        return view('Backend.Admin.guru.edit', compact('guru', 'kelas', 'kelasAll', 'mapels', 'kelasTerpilih'));
    }


    public function update(Request $request, Guru $guru)
    {
        if ($request->filled('nama')) {
            $request->merge(['name' => $request->nama]);
        }

        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:255|unique:users,username,' . $guru->user_id,
            'email' => 'required|email|max:255|unique:users,email,' . $guru->user_id,
            'name' => 'required|string|max:255',
            'nama' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'umur' => 'required|integer|min:0',
            'alamat' => 'required|string|max:1000',
            'nohp' => 'required|string|max:20',
            'hobi' => 'nullable|array',
            'hobi.*' => 'string|max:255',
            'nis' => 'required|string|max:20|unique:gurus,nis,' . $guru->id,
            'pendidikan_terakhir' => 'required|string',
            'mapel_id' => 'required|exists:mapels,id',
            'kelas_id' => 'nullable|exists:kelas,id', // wali kelas
            'kelas_ids' => 'nullable|array|max:2',
            'kelas_ids.*' => 'exists:kelas,id',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();

        try {
            DB::transaction(function () use ($validated, $guru) {
                // Update user akun
                $guru->user->update([
                    'name' => $validated['name'],
                    'username' => $validated['username'],
                    'email' => $validated['email'],
                ]);

                // Update guru info
                $guru->update([
                    'nama' => $validated['nama'],
                    'tempat_lahir' => $validated['tempat_lahir'],
                    'tanggal_lahir' => $validated['tanggal_lahir'],
                    'umur' => $validated['umur'],
                    'alamat' => $validated['alamat'],
                    'nohp' => $validated['nohp'],
                    'hobi' => $validated['hobi'] ? json_encode($validated['hobi']) : null,
                    'nis' => $validated['nis'],
                    'pendidikan_terakhir' => $validated['pendidikan_terakhir'],
                    'mapel_id' => $validated['mapel_id'],
                ]);

                // Reset wali_kelas lama (jika ada)
                Kelas::where('wali_kelas_id', $guru->id)->update(['wali_kelas_id' => null]);

                // Atur wali_kelas baru jika dipilih
                if (!empty($validated['kelas_id'])) {
                    $kelasWali = Kelas::find($validated['kelas_id']);
                    if (!$kelasWali->wali_kelas_id) {
                        $kelasWali->wali_kelas_id = $guru->id;
                        $kelasWali->save();
                    }
                }

                // Validasi dan simpan kelas mengajar
                $kelasMengajarIds = $validated['kelas_ids'] ?? [];
                if (count($kelasMengajarIds) > 2) {
                    throw new \Exception('Guru hanya boleh mengajar maksimal 2 kelas.');
                }
                $guru->kelasMengajar()->sync($kelasMengajarIds);

                // Hapus QR lama jika ada
                if ($guru->qr_code) {
                    $oldQrPath = storage_path('app/public/qr-code-images/guru/' . basename($guru->qr_code));
                    if (File::exists($oldQrPath)) {
                        File::delete($oldQrPath);
                    }
                }

                // Generate ulang QR baru
                $qrCodeFileName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $guru->nama) . "_{$guru->nis}";
                $qrCodeDirectory = storage_path('app/public/qr-code-images/guru/');
                $qrCodePath = $qrCodeDirectory . $qrCodeFileName . '.png';

                if (!File::exists($qrCodeDirectory)) {
                    File::makeDirectory($qrCodeDirectory, 0755, true);
                }

                $qrCodeData = "NIS: {$guru->nis}, Nama: {$guru->nama}";
                Quar::format('png')
                    ->color(155, 155, 200)
                    ->size(200)
                    ->eye('rounded')
                    ->generate($qrCodeData, $qrCodePath);

                $guru->update([
                    'qr_code' => url("storage/qr-code-images/guru/{$qrCodeFileName}.png"),
                ]);
                event(new GuruChanged('update', $guru->toArray()));
            });
             flash()
            ->use('theme.ios')
            ->option('timeout', 3000)
            ->success('Data guru Dengan Nama berhasil ditambahkan.');
            return redirect()->route('guru.index');
        } catch (\Exception $e) {
            Log::error('Gagal update data guru: ' . $e->getMessage());
            return back()->withErrors(['msg' => 'Gagal update data guru: ' . $e->getMessage()])->withInput();
        }
    }

     public function updateStatus(Request $request)
    {
        $guru = Guru::findOrFail($request->id);
        $guru->aktivasi_status = $request->status;
        $guru->save();
        // Ambil data yang dibutuhkan saja
        $guruData = [
            'id' => $guru->id,
            'nama' => $guru->nama,
            // Tambah properti lain jika perlu
        ];
        // Broadcast event ke Echo dan kirim notifikasi lewat listener
        $action = 'status_' . $request->status; // hasil: status_active, status_in_active, status_cuti
        $guruData = $guru->toArray();
        event(new GuruChanged($action, $guruData));
          return response()->json([
                'flasher' => [
                    'type' => 'success',
                    'position' => 'bottom-right',
                    'timeout', 30000,
                    'message' => "Guru <strong>{$guru->nama}</strong> berhasil dihapus.",
                ]
            ]);
    }

    public function show($id)
    {
        $guru = Guru::with(['mapel', 'waliKelas', 'kelasMengajar'])->findOrFail($id);

        // Path direktori QR Code
        $qrCodeDir = storage_path('app/public/qr-code-images/guru');

        // Nama file QR Code berdasarkan nama guru dan NIS
        $sanitizedNama = preg_replace('/[^A-Za-z0-9_\-]/', '_', $guru->nama);
        $qrFileName = "{$sanitizedNama}_{$guru->nis}.png";
        $qrFilePath = "{$qrCodeDir}/{$qrFileName}";

        // Periksa apakah file QR Code ada
        $qrCodeUrl = file_exists($qrFilePath)
            ? url("storage/qr-code-images/guru/{$qrFileName}")
            : null;

        return response()->json([
            'guru' => $guru,
            'qrCodeUrl' => $qrCodeUrl,
            'qrCodeName' => $qrFileName,
        ]); 
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $guru = Guru::findOrFail($id);

            // 1. Hapus QR Code jika ada
            if ($guru->qr_code && Storage::exists('qr-code-images/guru/' . $guru->qr_code)) {
                Storage::delete('qr-code-images/guru/' . $guru->qr_code);
            }

            // 2. Set null wali_kelas_id di tabel kelas
            Kelas::where('wali_kelas_id', $guru->id)->update(['wali_kelas_id' => null]);

            // 3. Detach kelas dari pivot guru_kelas
            $guru->kelasMengajar()->detach();

            // 4. Hapus relasi di jadwal_gurus
            JadwalGuru::where('guru_id', $guru->id)->delete();

            // 5. Hapus user yang terhubung
            if ($guru->user) {
                $guru->user->delete();
            }

            // 6. Hapus data guru
            $guru->delete();

            // 7. Trigger event
            event(new GuruChanged('delete', $guru));
            Log::info("Event GuruDeleted dipancarkan untuk ID: {$guru->id}");

            DB::commit();

            return response()->json([
                'flasher' => [
                    'type' => 'success',
                    'position' => 'bottom-right',
                    'message' => "Guru <strong>{$guru->nama}</strong> berhasil dihapus.",
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal menghapus data guru: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal menghapus data guru.'], 500);
        }
    }
}
