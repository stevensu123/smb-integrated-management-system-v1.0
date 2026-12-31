<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Models\Pusat\Cabang;
class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

     use AuthenticatesUsers;

    public function username()
    {
        return 'username';
    }

    // Redirect ditentukan oleh method authenticated()
    protected $redirectTo = '/login';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    protected function authenticated(Request $request, $user)
    {
        Log::info('LOGIN CHECK START', [
            'user_id' => $user->id,
            'roles' => $user->getRoleNames(),
        ]);

        /*
        |--------------------------------------------------------------------------
        | SUPERADMIN / ADMIN PUSAT
        |--------------------------------------------------------------------------
        */

        if ($user->hasRole('SuperAdmin')) {

            return redirect()->route('pusat.dashboard')
                ->with('status', 'Login berhasil.');

        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI SISWA
        |--------------------------------------------------------------------------
        */

        if ($user->hasRole('Siswa')) {

            if (
                !$user->siswa ||
                $user->siswa->verifikasi_status !== 'approved'
            ) {
                return $this->rejectLogin(
                    'Akun Siswa Anda belum disetujui oleh Admin.'
                );
            }

        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI GURU
        |--------------------------------------------------------------------------
        */

        elseif ($user->hasRole('Guru')) {

            if (
                !$user->guru ||
                $user->guru->verifikasi_status !== 'approved'
            ) {
                return $this->rejectLogin(
                    'Akun Guru Anda belum disetujui oleh Admin.'
                );
            }

        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI ADMIN CABANG
        |--------------------------------------------------------------------------
        */

        elseif ($user->hasRole('Admin')) {

            if (!$user->admin) {
                return $this->rejectLogin(
                    'Data Admin tidak ditemukan.'
                );
            }

            if (
                strtolower($user->admin->level) !== 'admin' ||
                $user->admin->verifikasi_status !== 'approved'
            ) {
                return $this->rejectLogin(
                    'Akun Admin belum disetujui atau level tidak valid.'
                );
            }

        }

        else {

            return $this->rejectLogin(
                'Role pengguna tidak dikenal.'
            );

        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL KEANGGOTAAN CABANG AKTIF
        |--------------------------------------------------------------------------
        */

        $keanggotaan = $user->keanggotaanCabang()
            ->where('status', 'aktif')
            ->with('cabang')
            ->first();

        if (!$keanggotaan || !$keanggotaan->cabang) {

            return $this->rejectLogin(
                'Akun Anda belum memiliki keanggotaan cabang aktif.'
            );

        }

        $slug = $keanggotaan->cabang->slug;

        if (!$slug) {

            return $this->rejectLogin(
                'Slug cabang pengguna belum tersedia.'
            );

        }

        /*
        |--------------------------------------------------------------------------
        | REDIRECT BERDASARKAN ROLE
        |--------------------------------------------------------------------------
        */

        // Admin Cabang
        if ($user->hasRole('Admin')) {

            return redirect()->route('dashboard.index', [
                'slug' => $slug,
            ])->with('status', 'Login berhasil.');

        }

        // Guru
        if ($user->hasRole('Guru')) {

            return redirect()->route('jadwalguru.index', [
                'slug' => $slug,
            ])->with('status', 'Login berhasil.');

        }

        // Siswa
        if ($user->hasRole('Siswa')) {

            // Pastikan route siswa.dashboard sudah dibuat
            return redirect()->route('siswa.dashboard', [
                'slug' => $slug,
            ])->with('status', 'Login berhasil.');

        }

        return $this->rejectLogin(
            'Role pengguna tidak dikenal.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PENOLAKAN LOGIN
    |--------------------------------------------------------------------------
    */

    private function rejectLogin(string $message)
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', $message);
    }
    
}
