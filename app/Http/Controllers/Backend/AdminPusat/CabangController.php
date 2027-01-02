<?php

namespace App\Http\Controllers\Backend\AdminPusat;

use App\Http\Controllers\Controller;
use App\Models\Pusat\Cabang;
use App\Models\Pusat\CatatanAudit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class CabangController extends Controller
{
    public function index(): View
    {
        return view('Backend.AdminPusat.cabang.index', [
            'jumlahAktif' => Cabang::where('status', 'aktif')->count(),
            'jumlahNonaktif' => Cabang::where('status', '!=', 'aktif')->count(),
            'jumlahAkun' => DB::table('keanggotaan_pengguna_cabang')->count(),
            'jumlahCabang' => Cabang::count(),
        ]);
    }

    public function data(Request $request)
    {
        $query = Cabang::query()->withCount('keanggotaanPengguna')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')->toString()))
            ->when($request->filled('registered_days'), fn ($q) => $q->where('created_at', '>=', now()->subDays((int) $request->input('registered_days'))));

        return DataTables::eloquent($query)
            ->filter(function ($query) use ($request) {
                if ($term = trim((string) $request->input('search.value'))) {
                    $query->where(function ($sub) use ($term) {
                        $like = '%' . $term . '%';
                        $sub->where('kode_cabang', 'like', $like)
                            ->orWhere('nama_cabang', 'like', $like)
                            ->orWhere('slug', 'like', $like)
                            ->orWhere('kota', 'like', $like);
                    });
                }
            })
            ->addColumn('select', fn (Cabang $cabang) => '<input type="checkbox" class="branch-check" value="'.(int) $cabang->id.'" aria-label="Pilih cabang '.e($cabang->nama_cabang).'">')
            ->addColumn('nama_plain', fn (Cabang $cabang) => $cabang->nama_cabang)
            ->addColumn('nama_tampilan', function (Cabang $cabang) {
                return '<div class="branch-cell"><span class="branch-avatar"><i class="fas fa-school"></i></span><span><strong>'.e($cabang->nama_cabang).'</strong><small>'.e($cabang->kode_cabang).'</small></span></div>';
            })
            ->addColumn('tanggal_daftar', fn (Cabang $cabang) => $cabang->created_at?->format('d M Y') ?? '—')
            ->editColumn('slug', fn (Cabang $cabang) => '<span class="slug-pill">'.e($cabang->slug).'</span>')
            ->editColumn('kota', fn (Cabang $cabang) => e($cabang->kota ?: '—'))
            ->editColumn('keanggotaan_pengguna_count', fn (Cabang $cabang) => '<span class="account-count"><i class="fas fa-users"></i> '.(int) $cabang->keanggotaan_pengguna_count.'</span>')
            ->addColumn('status_label', function (Cabang $cabang) {
                $class = $cabang->status === 'aktif' ? 'active' : 'inactive';
                return '<span class="status-pill '.$class.'"><span></span>'.e(ucfirst($cabang->status)).'</span>';
            })
            ->addColumn('aksi', function (Cabang $cabang) {
                $edit = route('pusat.cabang.edit', $cabang);
                $show = route('pusat.cabang.show', $cabang);
                $delete = route('pusat.cabang.destroy', $cabang);
                $statusUrl = route('pusat.cabang.status', $cabang);
                $next = $cabang->status === 'aktif' ? 'nonaktif' : 'aktif';
                $label = $cabang->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan';
                return '<div class="table-actions">'
                    .'<button type="button" class="table-action branch-detail-trigger" data-detail-url="'.e($show).'" title="Detail cabang" aria-label="Detail cabang"><i class="fas fa-eye"></i></button>'
                    .'<a class="table-action edit" href="'.e($edit).'" title="Ubah cabang" aria-label="Ubah cabang"><i class="fas fa-pen"></i></a>'
                    .'<form method="POST" action="'.e($statusUrl).'">'.csrf_field().'<input type="hidden" name="_method" value="PATCH"><input type="hidden" name="status" value="'.e($next).'"><button class="table-action toggle" type="submit" title="'.e($label).'" aria-label="'.e($label).'"><i class="fas fa-power-off"></i></button></form>'
                    .'<form method="POST" action="'.e($delete).'" class="branch-delete-form" data-branch-name="'.e($cabang->nama_cabang).'" data-branch-code="'.e($cabang->kode_cabang).'">'.csrf_field().'<input type="hidden" name="_method" value="DELETE"><button class="table-action delete" type="submit" title="Hapus cabang" aria-label="Hapus cabang"><i class="fas fa-trash"></i></button></form>'
                    .'</div>';
            })
            ->rawColumns(['select', 'nama_tampilan', 'slug', 'keanggotaan_pengguna_count', 'status_label', 'aksi'])
            ->toJson();
    }

    public function show(Cabang $cabang): View
    {
        return view(request()->ajax() ? 'Backend.AdminPusat.cabang.show-modal' : 'Backend.AdminPusat.cabang.show', [
            'cabang' => $cabang->loadCount(['keanggotaanPengguna', 'periodeLaporan', 'pengajuan']),
        ]);
    }

    public function create(): View
    {
        return view('Backend.AdminPusat.cabang.form', [
            'cabang' => new Cabang(),
            'nextKodeCabang' => $this->kodeCabangBerikutnya(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request, null, true);
        unset($data['kode_cabang']);
        $data['slug'] = Str::slug(($data['slug'] ?? null) ?: $data['nama_cabang']);

        $cabang = DB::transaction(function () use ($data) {
            // Lock baris cabang terakhir agar dua admin tidak mengambil nomor yang sama.
            Cabang::query()->orderByDesc('id')->lockForUpdate()->first();
            $data['kode_cabang'] = $this->kodeCabangBerikutnya();
            return Cabang::create($data);
        });
        $this->catat('cabang.dibuat', $cabang, null, $cabang->toArray());

        return redirect()->route('pusat.cabang.index')->with('success', 'Data SMB cabang berhasil ditambahkan.');
    }

    public function edit(Cabang $cabang): View
    {
        return view('Backend.AdminPusat.cabang.form', compact('cabang'));
    }

    public function update(Request $request, Cabang $cabang): RedirectResponse
    {
        $sebelum = $cabang->toArray();
        $data = $this->validasi($request, $cabang, true);
        unset($data['kode_cabang']);
        $data['slug'] = Str::slug(($data['slug'] ?? null) ?: $data['nama_cabang']);

        DB::transaction(fn () => $cabang->update($data));
        $this->catat('cabang.diperbarui', $cabang, $sebelum, $cabang->fresh()->toArray());

        return redirect()->route('pusat.cabang.index')->with('success', 'Data SMB cabang berhasil diperbarui.');
    }

    public function destroy(Cabang $cabang): RedirectResponse
    {
        $cabang->loadCount(['keanggotaanPengguna', 'periodeLaporan', 'pengajuan']);
        if ($cabang->keanggotaan_pengguna_count > 0 || $cabang->periode_laporan_count > 0 || $cabang->pengajuan_count > 0) {
            return redirect()->route('pusat.cabang.index')->with('error', 'Cabang tidak dapat dihapus karena masih memiliki akun pengguna, periode laporan, atau pengajuan. Nonaktifkan cabang jika sudah tidak beroperasi.');
        }

        $sebelum = $cabang->toArray();
        $this->catat('cabang.dihapus', $cabang, $sebelum, null);
        $cabang->delete();

        return redirect()->route('pusat.cabang.index')->with('success', 'Data cabang berhasil dihapus.');
    }

    public function ubahStatus(Request $request, Cabang $cabang): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(['aktif', 'nonaktif', 'ditangguhkan'])]]);
        $sebelum = $cabang->only(['status']);
        $cabang->update($data);
        $this->catat('cabang.status_diubah', $cabang, $sebelum, $cabang->only(['status']));

        return back()->with('success', 'Status cabang berhasil diperbarui.');
    }

    private function validasi(Request $request, ?Cabang $cabang = null, bool $kodeDibuatOtomatis = false): array
    {
        return $request->validate([
            'kode_cabang' => $kodeDibuatOtomatis
                ? ['nullable', 'string', 'max:30']
                : ['required', 'string', 'max:30', Rule::unique('cabang_smb', 'kode_cabang')->ignore($cabang?->id)],
            'nama_cabang' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:180', Rule::unique('cabang_smb', 'slug')->ignore($cabang?->id)],
            'alamat' => ['nullable', 'string', 'max:2000'],
            'kota' => ['nullable', 'string', 'max:100'],
            'provinsi' => ['nullable', 'string', 'max:100'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:180'],
            'nama_penanggung_jawab' => ['nullable', 'string', 'max:180'],
            'tanggal_bergabung' => ['nullable', 'date'],
            'catatan' => ['nullable', 'string', 'max:3000'],
        ]);
    }

    private function kodeCabangBerikutnya(): string
    {
        $nomorBerikutnya = ((int) Cabang::query()->max('id')) + 1;

        return 'SMB-' . str_pad((string) $nomorBerikutnya, 3, '0', STR_PAD_LEFT);
    }

    private function catat(string $aksi, Cabang $cabang, ?array $sebelum, ?array $sesudah): void
    {
        CatatanAudit::create([
            'user_id' => auth()->id(), 'cabang_id' => $cabang->id, 'aksi' => $aksi,
            'modul' => 'cabang', 'data_sebelum' => $sebelum, 'data_sesudah' => $sesudah,
            'alamat_ip' => request()->ip(), 'agen_pengguna' => request()->userAgent(), 'terjadi_pada' => now(),
        ]);
    }
}
