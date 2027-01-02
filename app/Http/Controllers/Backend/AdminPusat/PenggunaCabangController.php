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
use Yajra\DataTables\Facades\DataTables;
use Spatie\Permission\Models\Role;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PenggunaCabangController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax() && $request->boolean('grid')) {
            $query = Cabang::query()->withCount(['keanggotaanPengguna as total_pengguna'])
                ->when($request->filled('status_cabang'), fn ($q) => $q->where('status', $request->string('status_cabang')->toString()));

            return DataTables::eloquent($query)
                ->filter(function ($query) use ($request) {
                    $term = trim((string) $request->input('search.value', ''));
                    if ($term !== '') {
                        $query->where(function ($branch) use ($term) {
                            $branch->where('nama_cabang', 'like', "%{$term}%")
                                ->orWhere('kode_cabang', 'like', "%{$term}%");
                        });
                    }
                })
                ->addColumn('card', function (Cabang $cabang) {
                    $url = route('pusat.pengguna.index', ['cabang_id' => $cabang->id]);
                    $status = strtolower((string) $cabang->status);
                    $statusClass = $status === 'aktif' ? 'active' : 'inactive';
                    return '<a class="uc-branch" href="'.e($url).'">'
                        .'<span class="uc-branch-icon"><i class="fas fa-building"></i></span>'
                        .'<span class="uc-branch-info"><span class="uc-branch-name">'.e($cabang->nama_cabang).'</span>'
                        .'<span class="uc-branch-code">'.e($cabang->kode_cabang).'</span>'
                        .'<span class="uc-branch-status '.$statusClass.'">'.e(ucfirst($cabang->status)).'</span></span>'
                        .'<span class="uc-branch-total"><span class="uc-count">'.(int) $cabang->total_pengguna.'</span><span class="uc-count-label">Pengguna</span></span>'
                        .'<i class="fas fa-chevron-right uc-arrow"></i></a>';
                })
                ->rawColumns(['card'])
                ->toJson();
        }

        $cabangDipilih = null;
        $pengguna = null;

        if ($request->filled('cabang_id')) {
            $cabangDipilih = Cabang::findOrFail($request->integer('cabang_id'));
            $pengguna = KeanggotaanPengguna::with(['pengguna', 'cabang'])
                ->where('cabang_id', $cabangDipilih->id)
                ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')->toString()))
                ->when($request->filled('q'), function ($q) use ($request) {
                    $term = trim($request->string('q')->toString());
                    $q->whereHas('pengguna', fn ($user) => $user
                        ->where('name', 'like', "%{$term}%")
                        ->orWhere('username', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%"));
                })
                ->latest()
                ->paginate(10)
                ->withQueryString();
        }

        return view('Backend.AdminPusat.pengguna.index', [
            'cabang_dipilih' => $cabangDipilih,
            'pengguna_cabang' => $pengguna,
        ]);
    }

    public function create(): View
    {
        $daftarPeran = Role::query()
            ->where('guard_name', 'web')
            ->whereIn('name', ['AdminPusat', 'AdminCabang'])
            ->orderByRaw("CASE WHEN name = 'AdminCabang' THEN 1 ELSE 2 END")
            ->get(['id', 'name']);

        return view('Backend.AdminPusat.pengguna.form', [
            'daftar_cabang' => Cabang::where('status', 'aktif')->orderBy('nama_cabang')->get(),
            'daftar_peran' => $daftarPeran,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:80', 'unique:users,username'],
            'email' => ['nullable', 'email', 'max:180', 'unique:users,email'],
            'password' => ['required', 'string', 'min:14', 'confirmed'],
            'cabang_id' => ['required', 'exists:cabang_smb,id'],
            'peran_cabang' => [
                'required',
                Rule::in(
                    Role::query()
                        ->where('guard_name', 'web')
                        ->whereIn('name', ['AdminPusat', 'AdminCabang'])
                        ->pluck('name')
                        ->all()
                ),
            ],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'username' => $data['username'],
                'email' => $data['email'] ?? null,
                'password' => Hash::make($data['password']),
            ]);
            $user->assignRole($data['peran_cabang']);
            KeanggotaanPengguna::create([
                'user_id' => $user->id,
                'cabang_id' => $data['cabang_id'],
                'peran_cabang' => $data['peran_cabang'],
                'status' => 'aktif',
                'ditetapkan_oleh' => auth()->id(),
                'ditetapkan_pada' => now(),
            ]);
            CatatanAudit::create([
                'user_id' => auth()->id(),
                'cabang_id' => $data['cabang_id'],
                'aksi' => 'akun_cabang.dibuat',
                'modul' => 'pengguna',
                'data_sesudah' => ['user_id' => $user->id, 'peran' => $data['peran_cabang']],
                'alamat_ip' => request()->ip(),
                'agen_pengguna' => request()->userAgent(),
                'terjadi_pada' => now(),
            ]);
        });

        return redirect()->route('pusat.pengguna.index', ['cabang_id' => $data['cabang_id']])
            ->with('success', 'Akun cabang berhasil dibuat.');
    }

    public function ubahStatus(Request $request, KeanggotaanPengguna $keanggotaan): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(['aktif', 'nonaktif', 'ditangguhkan'])]]);
        abort_if($keanggotaan->user_id === auth()->id(), 422, 'Akun sendiri tidak dapat dinonaktifkan melalui menu ini.');
        $sebelum = $keanggotaan->only(['status']);
        $keanggotaan->update($data);
        CatatanAudit::create([
            'user_id' => auth()->id(),
            'cabang_id' => $keanggotaan->cabang_id,
            'aksi' => 'akun_cabang.status_diubah',
            'modul' => 'pengguna',
            'data_sebelum' => $sebelum,
            'data_sesudah' => $keanggotaan->only(['status']),
            'alamat_ip' => $request->ip(),
            'agen_pengguna' => $request->userAgent(),
            'terjadi_pada' => now(),
        ]);

        return redirect()->route('pusat.pengguna.index', array_filter([
            'cabang_id' => $keanggotaan->cabang_id,
            'q' => $request->query('q'),
            'status' => $request->query('status'),
        ]))->with('success', 'Status akun cabang berhasil diperbarui.');
    }
}
