<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Models\User;
use App\Models\Pusat\KeanggotaanPengguna;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Absensi;
use tbQuar\Facades\Quar;
use App\Events\DataUpdated;
use App\Models\DetailSiswa;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use App\Events\StudentChanged;
use App\DataTables\SiswaDataTable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\DataTables\ApprovalSiswaDataTable;


class SiswaController extends Controller
{
    public function index(SiswaDataTable $dataTable)
    {
        // dd(openssl_get_cert_locations());
        return $dataTable->render('Backend.Admin.siswa.index');
    }


    public function create()
    {
        $kelasAktif = Kelas::where('active', 1)->get();

        $kelasAktifTersedia = $kelasAktif->count() > 0;
        $semuaKelasKosongAtauNonAktif = Kelas::count() == 0 || Kelas::where('active', 1)->count() == 0;


        $nextNis = DB::transaction(function () {
            // Tahun dan bulan saat ini
            $currentYearMonth = date('Ym'); // Format: 202506

            // Ambil NIS yang ada untuk bulan ini
            $existingNis = Siswa::query()
                ->where('nis', 'LIKE', "{$currentYearMonth}%") // Lebih fleksibel
                ->orderBy('nis', 'desc')
                ->pluck('nis')
                ->first();

            // Jika ada NIS untuk bulan ini, ambil nomor urut terakhir
            if ($existingNis) {
                Log::info("Existing NIS: {$existingNis}");
                $lastNumber = intval(substr($existingNis, -4));
                Log::info("Last Number: {$lastNumber}");
                $nextNumber = $lastNumber + 1;
            } else {
                $nextNumber = 1;
            }


            // Format NIS: TahunBulan + Nomor Urut 4 Digit
            $nextNis = $currentYearMonth . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            return $nextNis;
        });

        return view('Backend.Admin.siswa.add', compact('nextNis', 'kelasAktif', 'kelasAktifTersedia', 'semuaKelasKosongAtauNonAktif'));
    }


    public function show($id)
    {
        $student = Siswa::with('class', 'details')->findOrFail($id);

        // Path direktori QR Code
        $qrCodeDir = storage_path('app/public/qr-code-images');

        // Nama file QR Code berdasarkan nama siswa dan NIS
        $sanitizedNama = preg_replace('/[^A-Za-z0-9_\-]/', '_', $student->nama);
        $qrFileName = "{$sanitizedNama}_{$student->nis}.png";
        $qrFilePath = "{$qrCodeDir}/{$qrFileName}";

        // Periksa apakah file QR Code ada
        if (file_exists($qrFilePath)) {
            // URL QR Code untuk frontend
            $qrCodeUrl = url("storage/qr-code-images/{$qrFileName}");
        } else {
            $qrCodeUrl = null; // Jika file tidak ada, kembalikan null
        }

        return response()->json([
            'student' => $student,
            'qrCodeUrl' => $qrCodeUrl,
            'qrCodeName' => $qrFileName,
        ]);
    }

    public function store(Request $request)
    {
        // Validasi data input
        $validator = Validator::make(
            $request->all(),
            [
                'username' => 'required|string|max:255|unique:users,username',
                'email' => 'required|email|max:255|unique:users,email',
                'password' => 'required|string|min:6|confirmed',

                'nis' => 'required|string|unique:siswas,nis|max:20',
                'nama_panggilan' => 'nullable|string|max:255',
                'kelas_id' => 'required|exists:kelas,id',
                'nama' => 'required|string|max:255',
                'tempat_lahir' => 'required|string|max:255',
                'tanggal_lahir' => 'required|date',
                'umur' => 'required|integer|min:0',
                'sekolah' => 'required|string|max:255',
                'alamat' => 'required|string|max:1000',
                'nohp' => 'required|string|max:15',
                'hobi' => 'nullable|array',
                'hobi.*' => 'string|max:255',
                'nama_ayah' => 'nullable|string|max:255',
                'umur_ayah' => 'nullable|integer|min:0',
                'no_hp_ayah' => 'nullable|string|max:15',
                'nama_ibu' => 'nullable|string|max:255',
                'umur_ibu' => 'nullable|integer|min:0',
                'no_hp_ibu' => 'nullable|string|max:15',
            ]
        );

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        $validated = $validator->validated();
        try {
            DB::transaction(function () use ($validated) {
                Log::info('Memulai penyimpanan data siswa.');
                $user = User::create([
                    'name' => $validated['nama'], // Ambil dari input nama siswa
                    'username' => $validated['username'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                ]);
                $user->assignRole('siswa');
                KeanggotaanPengguna::create([
                    'user_id' => $user->id,
                    'cabang_id' => (int) app('smb.cabang_id'),
                    'peran_cabang' => 'Siswa',
                    'status' => 'aktif',
                    'ditetapkan_oleh' => auth()->id(),
                    'ditetapkan_pada' => now(),
                ]);
                // Simpan data siswa
                $student = Siswa::create([
                    'user_id' => $user->id,
                    'nis' => $validated['nis'],
                    'nama' => $validated['nama'],
                    'nama_panggilan' => $validated['nama_panggilan'] ?? null,
                    'tempat_lahir' => $validated['tempat_lahir'],
                    'tanggal_lahir' => $validated['tanggal_lahir'],
                    'umur' => $validated['umur'],
                    'sekolah' => $validated['sekolah'],
                    'alamat' => $validated['alamat'],
                    'nohp' => $validated['nohp'],
                    'kelas_id' => $validated['kelas_id'],
                    'hobi' => $validated['hobi'] ? json_encode($validated['hobi']) : null,
                    'verifikasi_status' => 'pending',
                    'aktivasi_status' => 'in_active',
                ]);
                Log::info('Data siswa berhasil disimpan.', ['student_id' => $student->id]);
                // Simpan data detail siswa
                $student->details()->create([
                    'nama_ayah' => $validated['nama_ayah'] ?? null,
                    'umur_ayah' => $validated['umur_ayah'] ?? null,
                    'nohp_ayah' => $validated['no_hp_ayah'] ?? null,
                    'nama_ibu' => $validated['nama_ibu'] ?? null,
                    'umur_ibu' => $validated['umur_ibu'] ?? null,
                    'nohp_ibu' => $validated['no_hp_ibu'] ?? null,
                ]);
                Log::info('Data detail siswa berhasil disimpan.');
                // Nama file QR Code berdasarkan nama siswa dan NIS
                $sanitizedNama = preg_replace('/[^A-Za-z0-9_\-]/', '_', $student->nama);
                $qrCodeFileName = "{$sanitizedNama}_{$student->nis}";
                $qrCodeDirectory = storage_path('app/public/qr-code-images/');
                $qrCodePath = $qrCodeDirectory . $qrCodeFileName . '.png';
                // Buat direktori QR Code jika belum ada
                if (!File::exists($qrCodeDirectory)) {
                    File::makeDirectory($qrCodeDirectory, 0755, true);
                }
                Log::info('Generate atau Update QR Code.', ['file_path' => $qrCodePath]);
                // Data QR Code
                $qrCodeData = "NIS: {$student->nis}, Nama: {$student->nama}";
                // Generate atau Perbarui QR Code menggunakan `Quar`
                Quar::format('png')
                    ->color(155, 155, 200) // Warna QR Code
                    ->size(200)           // Ukuran QR Code
                    ->eye('rounded')      // Gaya mata QR Code
                    ->generate($qrCodeData, $qrCodePath);
                Log::info('QR Code berhasil dibuat atau diperbarui.');
                // Update jalur file QR Code di database
                $student->update(['qr_code' => url('storage/qr-code-images/' . $qrCodeFileName . '.png')]);
                Log::info('Jalur QR Code berhasil diperbarui di database.', ['qr_code_path' => $student->qr_code]);
                // event(new StudentUpdated($student));
                DB::commit();
                event(new StudentChanged('insert', $student->toArray()));
            });
            return redirect()->route('students.index')->with('success', "Data user '{$validated['nama']}' berhasil diperbarui.");
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal menyimpan data siswa atau QR Code: ' . $e->getMessage());
            Log::error('Error saat menyimpan siswa: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menyimpan data siswa. Silakan coba lagi.')
                ->withInput();
        }
    }

    public function edit($id)
    {
        $siswa = Siswa::with('details')->findOrFail($id);
        $siswa->hobi = json_decode($siswa->hobi, true);
        $kelas = Kelas::all();
        return view('Backend.Admin.siswa.edit', compact('siswa', 'kelas'));
    }

    public function updateStatus(Request $request)
    {
        $siswa = Siswa::findOrFail($request->id);
        $siswa->aktivasi_status = $request->status;
        $siswa->save();
        // Ambil data yang dibutuhkan saja
        $studentData = [
            'id' => $siswa->id,
            'nama' => $siswa->nama,
            // Tambah properti lain jika perlu
        ];
        // Broadcast event ke Echo dan kirim notifikasi lewat listener
        $action = 'status_' . $request->status; // hasil: status_active, status_in_active, status_cuti
        $studentData = $siswa->toArray();
        event(new StudentChanged($action, $studentData));
        return response()->json([
            'status' => 'success',
            'toastr' => [
                'type' => 'success',
                'message' => 'Status siswa berhasil diperbarui',
                'positionClass' => 'toast-top-right',
                'closeButton' => true,
                'progressBar' => true,
            ]
        ]);
    }

    public function update(Request $request, $id)
    {
        $student = Siswa::with('details')->findOrFail($id);
        // Validasi data yang dikirim
        $validatedData = $request->validate([
            // USER
            'username' => 'nullable|string|max:255|unique:users,username,' . $student->user_id,
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255|unique:users,email,' . $student->user_id,
            'password' => 'nullable|string|min:6|confirmed',
            // SISWA
            'nis' => 'nullable|string|max:20',
            'nama' => 'nullable|string|max:255',
            'nama_panggilan' => 'nullable|string|max:255',
            'kelas_id' => 'nullable|exists:kelas,id',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'sekolah' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'nohp' => 'nullable|digits_between:10,15',
            'hobi' => 'nullable|array|max:3',
            'hobi.*' => 'nullable|string|max:255',
            'verifikasi_status' => 'nullable|string|max:255',
            'aktivasi_status' => 'nullable|string|max:255',
            // ORANG TUA
            'nama_ayah' => 'nullable|string|max:255',
            'umur_ayah' => 'nullable|integer|min:18',
            'no_hp_ayah' => 'nullable|digits_between:10,15',
            'nama_ibu' => 'nullable|string|max:255',
            'umur_ibu' => 'nullable|integer|min:18',
            'no_hp_ibu' => 'nullable|digits_between:10,15',
        ]);

        $userFields = Arr::only($validatedData, ['username', 'email']);
        if (!empty($validatedData['password'])) {
            $userFields['password'] = bcrypt($validatedData['password']);
        }
        if (!empty($userFields)) {
            $student->user->update($userFields);
        }
        // Perbarui NIS (misalnya, berdasarkan format tertentu seperti tahun+bulan+ID)
        $currentYearMonth = date('Ym');
        $newNis = $currentYearMonth . str_pad($student->id, 4, '0', STR_PAD_LEFT);
        unset($validatedData['nis']);
        // Update data siswa
        $student->update([
            'nama' => $validatedData['nama'],
            'nama_panggilan' => $validatedData['nama_panggilan'],
            'kelas_id' => $validatedData['kelas_id'],
            'tempat_lahir' => $validatedData['tempat_lahir'],
            'tanggal_lahir' => $validatedData['tanggal_lahir'],
            'sekolah' => $validatedData['sekolah'],
            'alamat' => $validatedData['alamat'],
            'nohp' => $validatedData['nohp'],
            'hobi' => json_encode($validatedData['hobi']),
            'aktivasi_status' => $validatedData['aktivasi_status'],
            'verifikasi_status' => $validatedData['verifikasi_status'],
        ]);
        // Update detail siswa
        $student->details->update([
            'nama_ayah' => $validatedData['nama_ayah'],
            'umur_ayah' => $validatedData['umur_ayah'],
            'nohp_ayah' => $validatedData['no_hp_ayah'],
            'nama_ibu' => $validatedData['nama_ibu'],
            'umur_ibu' => $validatedData['umur_ibu'],
            'nohp_ibu' => $validatedData['no_hp_ibu'],
        ]);
        event(new StudentChanged('update', $student));
        // Redirect atau response
        return redirect()->route('students.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function destroy($id)
    {
        try {
            $student = Siswa::findOrFail($id);
            // Hapus gambar QR Code
            if ($student->qr_code && Storage::exists('qr-code-images/' . $student->qr_code)) {
                Storage::delete('qr-code-images/' . $student->qr_code);
            }
            // Hapus detail user yang berelasi
            if ($student->userDetail) {
                $student->userDetail->delete();
            }
            // Hapus data student
            $student->delete();
            event(new StudentChanged('delete', $student));
            Log::info("Event StudentDeleted dipancarkan untuk ID: {$student}");
            return response()->json([
                'status' => 'success',
                'toastr' => [
                    'positionClass' => 'toast-bottom-right',
                    'closeButton' => true,
                    'progressBar' => true,
                    'type' => 'success',
                    'message' => "Student '{$student->nama}' deleted successfully!",
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Gagal menghapus data siswa: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal menghapus data siswa.'], 500);
        }
    }
}
