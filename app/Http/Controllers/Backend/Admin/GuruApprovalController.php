<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\JadwalGuru;
use App\Events\GuruChanged;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\DataTables\ApprovalGuruDataTable;

class GuruApprovalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function approval(ApprovalGuruDataTable $dataTable)
    {

        return $dataTable->render('Backend.Admin.guru.approval');
    }

    public function approve($id)
    {
        $guru = Guru::findOrFail($id);
        $guru->verifikasi_status = 'approved';
        $guru->aktivasi_status = 'active';
        $guru->save();

        $guruData = $guru->toArray();
        event(new GuruChanged('approved', $guruData));
        return response()->json([
            'flasher' => [
                'type' => 'success',
                'position' => 'bottom-right',
                'message' => "Guru <strong>{$guru->nama}</strong> berhasil di-approve",
            ]
        ]);
    }

  
    public function reject($id)
    {
        try {
            DB::beginTransaction();

            $guru = Guru::with(['user', 'kelasMengajar', 'waliKelas'])
                ->findOrFail($id);

            // Simpan log penolakan ke pivot menggunakan relasi Eloquent
            $guru->rejectedByUsers()->syncWithoutDetaching([
                auth()->id() => [
                    'rejected_at' => now(),
                    'nama' => $guru->nama,
                    'username' => $guru->user->username,
                    'nis' => $guru->nis,
                    'pendidikan_terakhir' => $guru->pendidikan_terakhir,
                    'verifikasi_status' => $guru->verifikasi_status,
                ]
            ]);

            $logData = DB::table('guru_user_rejections')
                ->where('guru_id', $guru->id)
                ->where('user_id', auth()->id())
                ->first();

            Log::info('Data ditambahkan ke pivot guru_user_rejections:', (array) $logData);
            // Ubah status (tidak wajib kalau langsung dihapus, tapi boleh)
            $guru->verifikasi_status = 'rejected';
            $guru->save();
            // Hapus QR code jika ada
            if ($guru->qr_code && Storage::exists('qr-code-images/guru/' . $guru->qr_code)) {
                Storage::delete('qr-code-images/guru/' . $guru->qr_code);
            }

            // Set null wali_kelas_id
            Kelas::where('wali_kelas_id', $guru->id)->update(['wali_kelas_id' => null]);

            // Detach kelas dari pivot guru_kelas
            $guru->kelasMengajar()->detach();

            // Hapus jadwal
            JadwalGuru::where('guru_id', $guru->id)->delete();

            // Hapus user terkait jika ada
            if ($guru->user) {
                $guru->user->delete();
            }

            // Hapus guru
            $guru->delete();
            // Simpan data log ke event sebelum delete
            $guruData = $guru->toArray();
            // Trigger event setelah semua selesai
            event(new GuruChanged('rejected', $guruData));

            DB::commit();

            return response()->json([
                'flasher' => [
                    'type' => 'warning',
                    'position' => 'bottom-right',
                    'message' => "Guru <strong>{$guru->nama}</strong> telah ditolak dan dihapus permanen.",
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal reject & hapus guru: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal reject & hapus guru.'], 500);
        }
    }

    public function deleteAllRejectedLogs()
    {
        // Hapus dari pivot table
        DB::table('guru_user_rejections')->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Semua log guru ditolak dan data pivot berhasil dihapus.',
        ]);
    }

    //index ajax log
    public function ajaxRejected()
    {
        $rejected = DB::table('guru_user_rejections')
            ->leftJoin('gurus', 'guru_user_rejections.guru_id', '=', 'gurus.id')
            ->leftJoin('users as guru_user', 'gurus.user_id', '=', 'guru_user.id')
            ->leftJoin('users as rejector_user', 'guru_user_rejections.user_id', '=', 'rejector_user.id')
            ->leftJoin('model_has_roles', function ($join) {
                $join->on('model_has_roles.model_id', '=', 'rejector_user.id')
                    ->where('model_has_roles.model_type', '=', 'App\\Models\\User');
            })
            ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->select(
                'guru_user_rejections.*',
                'gurus.nama as nama_guru',
                'gurus.nis as nis_guru',
                'gurus.pendidikan_terakhir as pendidikan_guru',
                'guru_user.username as username_guru',
                'rejector_user.name as ditolak_oleh',
                'roles.name as role_penolak'
            )
            ->orderByDesc('guru_user_rejections.rejected_at')
            ->get();

        // Sementara kirim JSON response langsung untuk cek data
        return response()->json($rejected);
    }

  
}
