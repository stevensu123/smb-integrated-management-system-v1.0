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
        if ($request->ajax() && $request->boolean('users')) {
            $cabangId = $request->integer('cabang_id');
            abort_unless($cabangId > 0 && Cabang::whereKey($cabangId)->exists(), 404);

            $query = KeanggotaanPengguna::query()
                ->with('pengguna')
                ->where('cabang_id', $cabangId)
                ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')->toString()));

            return DataTables::eloquent($query)
                ->filter(function ($query) use ($request) {
                    $term = trim((string) $request->input('search.value', ''));
                    if ($term !== '') {
                        $query->whereHas('pengguna', fn ($user) => $user
                            ->where('name', 'like', "%{$term}%")
                            ->orWhere('username', 'like', "%{$term}%")
                            ->orWhere('email', 'like', "%{$term}%"));
                    }
                })
                ->addColumn('pengguna_html', function (KeanggotaanPengguna $anggota) {
                    $nama = $anggota->pengguna?->name ?? 'Pengguna tidak tersedia';
                    $username = $anggota->pengguna?->username ?? '-';
                    $email = $anggota->pengguna?->email ?? 'Email tidak tersedia';
                    $initial = mb_strtoupper(mb_substr($nama, 0, 1));
                    return '<div class="uc-person"><span class="uc-avatar">'.e($initial).'</span><span><strong>'.e($nama).'</strong><small>@'.e($username).' · '.e($email).'</small></span></div>';
                })
                ->addColumn('peran_html', fn (KeanggotaanPengguna $anggota) => '<span class="uc-pill">'.e($anggota->peran_cabang).'</span>')
                ->addColumn('status_html', function (KeanggotaanPengguna $anggota) {
                    $state = strtolower((string) $anggota->status);
                    $class = $state === 'aktif' ? 'active' : ($state === 'nonaktif' ? 'inactive' : 'other');
                    return '<span class="uc-status '.$class.'">'.e($anggota->status).'</span>';
                })
                ->addColumn('tanggal_html', fn (KeanggotaanPengguna $anggota) => e($anggota->ditetapkan_pada?->format('d/m/Y') ?? '—'))
                ->addColumn('aksi_html', function (KeanggotaanPengguna $anggota) {
                    $state = strtolower((string) $anggota->status);
                    $next = $state === 'aktif' ? 'nonaktif' : 'aktif';
                    $label = $state === 'aktif' ? 'Nonaktifkan' : 'Aktifkan';
                    $statusUrl = route('pusat.pengguna.status', $anggota);
                    $showUrl = route('pusat.pengguna.show', $anggota);
                    $editUrl = route('pusat.pengguna.edit', $anggota);
                    $deleteUrl = route('pusat.pengguna.destroy', $anggota);
                    $token = csrf_token();
                    $nama = $anggota->pengguna?->name ?? 'Pengguna tidak tersedia';
                    return '<div class="d-flex flex-wrap gap-1">'
                        .'<button type="button" class="uc-action uc-open-user-detail" data-detail-url="'.e($showUrl).'" data-user-name="'.e($nama).'" title="Detail"><i class="fas fa-eye"></i></button>'
                        .'<a class="uc-action" href="'.e($editUrl).'" title="Edit"><i class="fas fa-pen"></i></a>'
                        .'<form method="POST" action="'.e($statusUrl).'">'
                        .'<input type="hidden" name="_token" value="'.e($token).'"><input type="hidden" name="_method" value="PATCH"><input type="hidden" name="status" value="'.e($next).'">'
                        .'<button class="uc-action" type="submit" title="'.e($label).'"><i class="fas fa-exchange-alt me-1"></i>'.e($label).'</button></form>'
                        .'<form method="POST" action="'.e($deleteUrl).'" class="uc-delete-user-form" data-user-name="'.e($nama).'" data-user-role="'.e($anggota->peran_cabang).'">'
                        .'<input type="hidden" name="_token" value="'.e($token).'"><input type="hidden" name="_method" value="DELETE">'
                        .'<button class="uc-action text-danger" type="submit" title="Hapus"><i class="fas fa-trash"></i></button></form>'
                        .'</div>';
                })
                ->rawColumns(['pengguna_html', 'peran_html', 'status_html', 'aksi_html'])
                ->toJson();
        }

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
            $pengguna = KeanggotaanPengguna::where('cabang_id', $cabangDipilih->id)->count();
        }

        return view('Backend.AdminPusat.pengguna.index', [
            'cabang_dipilih' => $cabangDipilih,
            'pengguna_cabang' => $pengguna,
        ]);
    }

    public function show(KeanggotaanPengguna $keanggotaan): View
    {
        $keanggotaan->load(['pengguna.profilAdministrator', 'cabang']);
        $view = request()->ajax() ? 'Backend.AdminPusat.pengguna.show-modal' : 'Backend.AdminPusat.pengguna.show';
        return view($view, ['anggota' => $keanggotaan]);
    }

    public function edit(KeanggotaanPengguna $keanggotaan): View
    {
        $keanggotaan->load(['pengguna.profilAdministrator', 'cabang']);
        $daftarPeran = Role::query()
            ->where('guard_name', 'web')
            ->where(function ($query) use ($keanggotaan) {
                $query->whereIn('name', ['AdminPusat', 'AdminCabang'])
                    ->orWhere('name', $keanggotaan->peran_cabang);
            })
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('Backend.AdminPusat.pengguna.edit', [
            'anggota' => $keanggotaan,
            'daftar_cabang' => Cabang::where(function ($query) use ($keanggotaan) { $query->where('status', 'aktif')->orWhere('id', $keanggotaan->cabang_id); })->orderBy('nama_cabang')->get(),
            'daftar_peran' => $daftarPeran,
        ]);
    }

    public function update(Request $request, KeanggotaanPengguna $keanggotaan): RedirectResponse
    {
        $keanggotaan->load('pengguna');
        $user = $keanggotaan->pengguna;
        abort_unless($user, 404);

        $allowedRoles = Role::query()->where('guard_name', 'web')
            ->where(function ($query) use ($keanggotaan) {
                $query->whereIn('name', ['AdminPusat', 'AdminCabang'])
                    ->orWhere('name', $keanggotaan->peran_cabang);
            })->pluck('name')->all();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:80', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['nullable', 'email', 'max:180', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:14', 'confirmed'],
            'peran_cabang' => ['required', Rule::in($allowedRoles)],
            'cabang_id' => [Rule::requiredIf(fn () => $request->input('peran_cabang') !== 'AdminPusat'), 'nullable', 'exists:cabang_smb,id'],
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:2000'],
            'jabatan' => ['nullable', 'string', 'max:120'],
            'jenis_kelamin' => ['nullable', Rule::in(['Laki-laki', 'Perempuan'])],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'tanggal_mulai_bertugas' => ['nullable', 'date'],
        ]);

        DB::transaction(function () use ($data, $user, $keanggotaan) {
            $userData = ['name' => $data['name'], 'username' => $data['username'], 'email' => $data['email'] ?? null];
            if (!empty($data['password'])) $userData['password'] = Hash::make($data['password']);
            $user->update($userData);

            $user->syncRoles([$data['peran_cabang']]);
            $user->profilAdministrator()->updateOrCreate(['user_id' => $user->id], [
                'nama_lengkap' => $data['nama_lengkap'],
                'no_hp' => $data['no_hp'] ?? null,
                'alamat' => $data['alamat'] ?? null,
                'jabatan' => $data['jabatan'] ?? null,
                'jenis_kelamin' => $data['jenis_kelamin'] ?? null,
                'tempat_lahir' => $data['tempat_lahir'] ?? null,
                'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
                'tanggal_mulai_bertugas' => $data['tanggal_mulai_bertugas'] ?? null,
            ]);

            if ($data['peran_cabang'] === 'AdminPusat') {
                $keanggotaan->delete();
            } else {
                $keanggotaan->update(['cabang_id' => $data['cabang_id'], 'peran_cabang' => $data['peran_cabang']]);
            }
        });

        return redirect()->route('pusat.pengguna.index', ['cabang_id' => $keanggotaan->cabang_id])
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(KeanggotaanPengguna $keanggotaan): RedirectResponse
    {
        abort_if($keanggotaan->user_id === auth()->id(), 422, 'Akun sendiri tidak dapat dihapus.');
        $cabangId = $keanggotaan->cabang_id;
        $user = $keanggotaan->pengguna;
        abort_unless($user, 404);

        DB::transaction(function () use ($keanggotaan, $user) {
            $keanggotaan->delete();
            $user->delete();
        });

        return redirect()->route('pusat.pengguna.index', ['cabang_id' => $cabangId])
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }

    public function create(): View
    {
        $daftarPeran = Role::query()
            ->where('guard_name', 'web')
            ->whereIn('name', ['AdminPusat', 'AdminCabang'])
            ->orderByRaw("CASE WHEN name = 'AdminPusat' THEN 0 ELSE 1 END")
            ->get(['id', 'name']);

        return view('Backend.AdminPusat.pengguna.form', [
            'daftar_cabang' => Cabang::where('status', 'aktif')->orderBy('nama_cabang')->get(),
            'daftar_peran' => $daftarPeran,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $allowedRoles = Role::query()
            ->where('guard_name', 'web')
            ->whereIn('name', ['AdminPusat', 'AdminCabang'])
            ->pluck('name')
            ->all();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:80', 'unique:users,username'],
            'email' => ['nullable', 'email', 'max:180', 'unique:users,email'],
            'password' => ['required', 'string', 'min:14', 'confirmed'],
            'peran_cabang' => ['required', Rule::in($allowedRoles)],
            'cabang_id' => [
                Rule::requiredIf(fn () => $request->input('peran_cabang') === 'AdminCabang'),
                'nullable',
                'exists:cabang_smb,id',
            ],
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:2000'],
            'jabatan' => ['nullable', 'string', 'max:120'],
            'jenis_kelamin' => ['nullable', Rule::in(['Laki-laki', 'Perempuan'])],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'tanggal_mulai_bertugas' => ['nullable', 'date'],
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'username' => $data['username'],
                'email' => $data['email'] ?? null,
                'password' => Hash::make($data['password']),
            ]);

            $user->assignRole($data['peran_cabang']);

            $user->profilAdministrator()->create([
                'nama_lengkap' => $data['nama_lengkap'],
                'no_hp' => $data['no_hp'] ?? null,
                'alamat' => $data['alamat'] ?? null,
                'jabatan' => $data['jabatan'] ?? null,
                'jenis_kelamin' => $data['jenis_kelamin'] ?? null,
                'tempat_lahir' => $data['tempat_lahir'] ?? null,
                'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
                'tanggal_mulai_bertugas' => $data['tanggal_mulai_bertugas'] ?? null,
            ]);

            if ($data['peran_cabang'] === 'AdminCabang') {
                KeanggotaanPengguna::create([
                    'user_id' => $user->id,
                    'cabang_id' => $data['cabang_id'],
                    'peran_cabang' => 'AdminCabang',
                    'status' => 'aktif',
                    'ditetapkan_oleh' => auth()->id(),
                    'ditetapkan_pada' => now(),
                ]);
            }

            CatatanAudit::create([
                'user_id' => auth()->id(),
                'cabang_id' => $data['cabang_id'] ?? null,
                'aksi' => 'akun_administrator.dibuat',
                'modul' => 'pengguna',
                'data_sesudah' => [
                    'user_id' => $user->id,
                    'peran' => $data['peran_cabang'],
                    'nama_lengkap' => $data['nama_lengkap'],
                ],
                'alamat_ip' => request()->ip(),
                'agen_pengguna' => request()->userAgent(),
                'terjadi_pada' => now(),
            ]);

            return $user;
        });

        return $data['peran_cabang'] === 'AdminCabang'
            ? redirect()->route('pusat.pengguna.index', ['cabang_id' => $data['cabang_id']])->with('success', 'Akun Admin Cabang berhasil dibuat.')
            : redirect()->route('pusat.pengguna.index')->with('success', 'Akun Admin Pusat berhasil dibuat.');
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
