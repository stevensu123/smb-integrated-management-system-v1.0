<?php

namespace App\\Http\\Controllers\\Backend\\AdminPusat;

use App\\Http\\Controllers\\Controller;
use App\\Models\\Pusat\\Cabang;
use App\\Models\\Pusat\\CatatanAudit;
use Illuminate\\Http\\RedirectResponse;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Str;
use Illuminate\\Validation\\Rule;
use Illuminate\\View\\View;
use Illuminate\\Support\\Facades\\DB;

class CabangController extends Controller
{
    public function index(Request $request): View
    {
        $cabang = Cabang::query()->withCount('keanggotaanPengguna')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('cari'), function ($q) use ($request) {
                $kata = '%' . $request->string('cari') . '%';
                $q->where(fn ($sub) => $sub->where('nama_cabang', 'like', $kata)->orWhere('kode_cabang', 'like', $kata)->orWhere('kota', 'like', $kata));
            })->latest()->paginate(15)->withQueryString();

        return view('Backend.AdminPusat.cabang.index', compact('cabang'));
    }

    public function create(): View
    {
        return view('Backend.AdminPusat.cabang.form', ['cabang' => new Cabang()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $data['slug'] = Str::slug(($data['slug'] ?? null) ?: $data['nama_cabang']);

        $cabang = DB::transaction(fn () => Cabang::create($data));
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
        $data = $this->validasi($request, $cabang);
        $data['slug'] = Str::slug(($data['slug'] ?? null) ?: $data['nama_cabang']);

        DB::transaction(fn () => $cabang->update($data));
        $this->catat('cabang.diperbarui', $cabang, $sebelum, $cabang->fresh()->toArray());

        return redirect()->route('pusat.cabang.index')->with('success', 'Data SMB cabang berhasil diperbarui.');
    }

    public function ubahStatus(Request $request, Cabang $cabang): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(['aktif', 'nonaktif', 'ditangguhkan'])]]);
        $sebelum = $cabang->only(['status']);
        $cabang->update($data);
        $this->catat('cabang.status_diubah', $cabang, $sebelum, $cabang->only(['status']));

        return back()->with('success', 'Status cabang berhasil diperbarui.');
    }

    private function validasi(Request $request, ?Cabang $cabang = null): array
    {
        return $request->validate([
            'kode_cabang' => ['required', 'string', 'max:30', Rule::unique('cabang_smb', 'kode_cabang')->ignore($cabang?->id)],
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

    private function catat(string $aksi, Cabang $cabang, ?array $sebelum, ?array $sesudah): void
    {
        CatatanAudit::create([
            'user_id' => auth()->id(),
            'cabang_id' => $cabang->id,
            'aksi' => $aksi,
            'modul' => 'cabang',
            'data_sebelum' => $sebelum,
            'data_sesudah' => $sesudah,
            'alamat_ip' => request()->ip(),
            'agen_pengguna' => request()->userAgent(),
            'terjadi_pada' => now(),
        ]);
    }
}
