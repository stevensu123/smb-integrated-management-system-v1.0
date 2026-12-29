<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Models\Siswa;
use Illuminate\Http\Request;
use App\Events\StudentChanged;
use Illuminate\Support\Facades\DB;
use Flasher\Prime\FlasherInterface;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\DataTables\ApprovalSiswaDataTable;

class SiswaApprovalController extends Controller
{
    public function approval(ApprovalSiswaDataTable $dataTable)
    {

        return $dataTable->render('Backend.Admin.siswa.approval');
    }

    public function approve($id, FlasherInterface $flasher)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->verifikasi_status = 'approved';
        $siswa->aktivasi_status = 'active';
        $siswa->save();

        $studentData = $siswa->toArray();
        event(new StudentChanged('approved', $studentData));
        return response()->json([
            'flasher' => [
                'type' => 'success',
                'position' => 'bottom-right',
                'message' => "Siswa <strong>{$siswa->nama}</strong> berhasil di-approve",
            ]
        ]);
    }

    public function reject($id)
    {
        try {
            DB::beginTransaction();

            $siswa = Siswa::with('user')->findOrFail($id);

            // Simpan log penolakan ke pivot siswa_user_rejections
            $siswa->rejectedByUsers()->syncWithoutDetaching([
                auth()->id() => [
                    'rejected_at' => now(),
                    'nama' => $siswa->nama,
                    'nis' => $siswa->nis,
                    'username' => $siswa->user->username,
                    'sekolah' => $siswa->sekolah ?? '-',
                    'verifikasi_status' => $siswa->verifikasi_status,
                    'alasan' => 'Ditolak oleh admin',
                ]
            ]);

            // Ambil data yang baru dimasukkan ke pivot
            $logData = DB::table('siswa_user_rejections')
                ->where('siswa_id', $siswa->id)
                ->where('user_id', auth()->id())
                ->first();
            // Update status jika diperlukan (optional)
            $siswa->verifikasi_status = 'rejected';
            $siswa->save();

            // Hapus QR Code jika ada
            if ($siswa->qr_code && Storage::exists('qr-code-images/' . $siswa->qr_code)) {
                Storage::delete('qr-code-images/' . $siswa->qr_code);
            }

            // Hapus user terkait
            if ($siswa->user) {
                $siswa->user->delete();
            }

            // Ambil data log sebelum hapus siswa
            $siswaData = $siswa->toArray();

            // Hapus siswa
            $siswa->delete();

            // Trigger event jika kamu pakai
            event(new StudentChanged('rejected', $siswaData));

            DB::commit();

            return response()->json([
                'flasher' => [
                    'type' => 'warning',
                    'position' => 'bottom-right',
                    'message' => "Siswa <strong>{$siswa->nama}</strong> telah ditolak dan dihapus permanen.",
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal reject & hapus siswa: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal reject & hapus siswa.'], 500);
        }
    }

    public function deleteAllRejectedLogs()
    {
        // Hapus dari pivot table
        DB::table('siswa_user_rejections')->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Semua log guru ditolak dan data pivot berhasil dihapus.',
        ]);
    }

    //index ajax log siswa
    public function ajaxRejected()
    {
        $rejected = DB::table('siswa_user_rejections')
        ->leftJoin('users as rejector_user', 'siswa_user_rejections.user_id', '=', 'rejector_user.id')
        ->leftJoin('model_has_roles', function ($join) {
            $join->on('model_has_roles.model_id', '=', 'rejector_user.id')
                ->where('model_has_roles.model_type', '=', 'App\\Models\\User');
        })
        ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')
        ->select(
            'siswa_user_rejections.id',
            'siswa_user_rejections.nama',
            'siswa_user_rejections.nis',
            'siswa_user_rejections.sekolah',
            'siswa_user_rejections.alasan',
            'siswa_user_rejections.username as username_siswa',
            'siswa_user_rejections.verifikasi_status',
            'rejector_user.name as ditolak_oleh',
            'roles.name as role_penolak',
            'siswa_user_rejections.rejected_at'
        )
        ->orderByDesc('siswa_user_rejections.rejected_at')
        ->get();
        return response()->json($rejected);
    }
}
