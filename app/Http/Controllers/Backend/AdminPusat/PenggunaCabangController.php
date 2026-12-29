<?php

namespace App\Http\Controllers\Backend\AdminPusat;

use App\Http\Controllers\Controller;
use App\Models\Pusat\Cabang;
use App\Models\Pusat\KeanggotaanPengguna;
use App\Models\Pusat\CatatanAudit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PenggunaCabangController extends Controller
{
    public function index(Request $request): View
    {
        $pengguna = KeanggotaanPengguna::with(['pengguna', 'cabang'])
            ->when($request->filled('cabang_id'), fn ($q) => $q->where('cabang_id', $request->integer('cabang_id')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()->paginate(20)->withQueryString();
        return view('Backend.AdminPusat.pengguna.index', ['pengguna_cabang' => $pengguna, 'daftar_cabang' => Cabang::where('status', 'aktif')->orderBy('nama_cabang')->get()]);
    }

    public function create(): View { return view('Backend.AdminPusat.pengguna.form', ['daftar_cabang' => Cabang::where('status', 'aktif')->orderBy('nama_cabang')->get()]); }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'], 'username' => ['required', 'string', 'max:80', 'unique:users,username'],
            'email' => ['nullable', 'email', 'max:180', 'unique:users,email'], 'password' => ['required', 'string', 'min:14', 'confirmed'],
            'cabang_id' => ['required', 'exists:cabang_smb,id'], 'peran_cabang' => ['required', Rule::in(['AdminCabang', 'Guru', 'Petugas'])],
        ]);
        DB::transaction(function () use ($data) {
            $user = User::create(['name' => $data['name'], 'username' => $data['username'], 'email' => $data['email'] ?? null, 'password' => Hash::make($data['password'])]);
            $user->assignRole($data['peran_cabang']);
            KeanggotaanPengguna::create(['user_id' => $user->id, 'cabang_id' => $data['cabang_id'], 'peran_cabang' => $data['peran_cabang'], 'status' => 'aktif', 'ditetapkan_oleh' => auth()->id(), 'ditetapkan_pada' => now()]);
            CatatanAudit::create(['user_id' => auth()->id(), 'cabang_id' => $data['cabang_id'], 'aksi' => 'akun_cabang.dibuat', 'modul' => 'pengguna', 'data_sesudah' => ['user_id' => $user->id, 'peran' => $data['peran_cabang']], 'alamat_ip' => request()->ip(), 'agen_pengguna' => request()->userAgent(), 'terjadi_pada' => now()]);
        });
        return redirect()->route('pusat.pengguna.index')->with('success', 'Akun cabang berhasil dibuat.');
    }

    public function ubahStatus(Request $request, KeanggotaanPengguna $keanggotaan): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(['aktif', 'nonaktif', 'ditangguhkan'])]]);
        abort_if($keanggotaan->user_id === auth()->id(), 422, 'Akun sendiri tidak dapat dinonaktifkan melalui menu ini.');
        $sebelum = $keanggotaan->only(['status']);
        $keanggotaan->update($data);
        CatatanAudit::create(['user_id' => auth()->id(), 'cabang_id' => $keanggotaan->cabang_id, 'aksi' => 'akun_cabang.status_diubah', 'modul' => 'pengguna', 'data_sebelum' => $sebelum, 'data_sesudah' => $keanggotaan->only(['status']), 'alamat_ip' => $request->ip(), 'agen_pengguna' => $request->userAgent(), 'terjadi_pada' => now()]);
        return back()->with('success', 'Status akun cabang berhasil diperbarui.');
    }
}
