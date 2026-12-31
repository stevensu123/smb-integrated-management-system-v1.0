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
    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    

       public function showLoginForm()
    {
        return view('auth.login');
    }



    // protected function authenticated(Request $request, $user)
    // {
    //     Log::info("LOGIN CHECK START", ['user_id' => $user->id, 'role' => $user->getRoleNames()]);

    //     // Siswa
    //     if ($user->hasRole('Siswa')) {
    //         if (!$user->siswa) {
    //             Log::error("LOGIN FAILED — Siswa data not found");
    //             Auth::logout();
    //             return redirect()->route('login')->with('status', 'Akun Siswa Anda belum disetujui oleh Admin.');
    //         }

    //         if ($user->siswa->verifikasi_status !== 'approved') {
    //             Log::error("LOGIN FAILED — Siswa not approved");
    //             Auth::logout();
    //             return redirect()->route('login')->with('status', 'Akun Siswa Anda belum disetujui oleh Admin.');
    //         }
    //     }

    //     // Guru
    //     else if ($user->hasRole('Guru')) {
    //         if (!$user->guru) {
    //             Log::error("LOGIN FAILED — Guru data not found");
    //             Auth::logout();
    //             return redirect()->route('login')->with('status', 'Akun Guru Anda belum disetujui oleh Admin.');
    //         }

    //         if ($user->guru->verifikasi_status !== 'approved') {
    //             Log::error("LOGIN FAILED — Guru not approved");
    //             Auth::logout();
    //             return redirect()->route('login')->with('status', 'Akun Guru Anda belum disetujui oleh Admin.');
    //         }
    //     }

    //     // Admin & SuperAdmin
    //     else if ($user->hasRole('Admin') || $user->hasRole('SuperAdmin')) {
    //         if (!$user->admin) {
    //             Log::error("LOGIN FAILED — admin record missing");
    //             Auth::logout();
    //             return redirect()->route('login')->with('status', 'Data Admin/Superadmin tidak ditemukan.');
    //         }

    //         $level = strtolower($user->admin->level);
    //         Log::info("ADMIN LEVEL CHECK", ['level_in_db' => $level]);

    //         if (!in_array($level, ['admin', 'superadmin'])) {
    //             Log::error("LOGIN FAILED — invalid admin level", ['required' => 'admin/superadmin', 'got' => $level]);
    //             Auth::logout();
    //             return redirect()->route('login')->with('status', 'Level Admin/Superadmin tidak valid.');
    //         }

    //         if ($user->admin->verifikasi_status !== 'approved') {
    //             Log::error("LOGIN FAILED — admin not approved");
    //             Auth::logout();
    //             return redirect()->route('login')->with('status', 'Akun Admin/Superadmin belum disetujui.');
    //         }
    //     } else {
    //         Log::error("LOGIN FAILED — UNKNOWN ROLE");
    //         Auth::logout();
    //         return redirect()->route('login')->with('status', 'Role tidak dikenal.');
    //     }

    //     Log::info("LOGIN SUCCESS — passed all validation", ['user_id' => $user->id]);
    //     return redirect()->route('dashboard.index')->with('status', 'Login berhasil');
    // }
 protected function authenticated(Request $request, $user)
    {
        Log::info('LOGIN CHECK START', [
            'user_id' => $user->id,
            'roles' => $user->getRoleNames(),
        ]);

        // Validasi akun Siswa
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

        // Validasi akun Guru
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

        // Admin Pusat / SuperAdmin
        elseif ($user->hasRole('SuperAdmin')) {
            return redirect()->route('pusat.dashboard')
                ->with('status', 'Login berhasil.');
        }

        // Admin Cabang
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
            return $this->rejectLogin('Role pengguna tidak dikenal.');
        }

        /*
         * Ambil cabang aktif pengguna.
         * Sesuaikan nama relasi dan kolom dengan model Anda.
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

        // Arahkan berdasarkan role
        if ($user->hasRole('Admin')) {
            return redirect()->route('dashboard.index')
                ->with('status', 'Login berhasil.');
        }

        if ($user->hasRole('Guru')) {
            return redirect("/{$slug}/Guru/jadwalguru")
                ->with('status', 'Login berhasil.');
        }

        if ($user->hasRole('Siswa')) {
            return redirect("/{$slug}/siswa/dashboard")
                ->with('status', 'Login berhasil.');
        }

        return $this->rejectLogin('Role pengguna tidak dikenal.');
    }

    private function rejectLogin(string $message)
    {
        Auth::logout();

        return redirect()->route('login')->with('status', $message);
    }
    
}
