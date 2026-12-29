<?php

namespace App\Http\Controllers\Backend\AdminPusat;

use App\Http\Controllers\Controller;
use App\Models\Pusat\Cabang;
use App\Models\Pusat\PeriodeLaporan;
use App\Models\Pusat\CatatanAudit;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;

class PeriodeLaporanController extends Controller
{
    public function index(Request $request): View
    {
        $periode = PeriodeLaporan::with('cabang')->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))->latest('tanggal_mulai')->paginate(15)->withQueryString();
        return view('Backend.AdminPusat.periode.index', ['periode_laporan' => $periode]);
    }
    public function create(): View { return view('Backend.AdminPusat.periode.form', ['periode' => new PeriodeLaporan(), 'daftar_cabang' => Cabang::where('status', 'aktif')->orderBy('nama_cabang')->get()]); }
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $periode = PeriodeLaporan::create($data);
        CatatanAudit::create(['user_id' => auth()->id(), 'cabang_id' => $periode->cabang_id, 'aksi' => 'periode.dibuat', 'modul' => 'pelaporan', 'data_sesudah' => $periode->toArray(), 'alamat_ip' => $request->ip(), 'agen_pengguna' => $request->userAgent(), 'terjadi_pada' => now()]);
        return redirect()->route('pusat.periode.index')->with('success', 'Periode laporan berhasil dibuat.');
    }
    public function edit(PeriodeLaporan $periode): View { return view('Backend.AdminPusat.periode.form', ['periode' => $periode, 'daftar_cabang' => Cabang::where('status', 'aktif')->orderBy('nama_cabang')->get()]); }
    public function update(Request $request, PeriodeLaporan $periode): RedirectResponse
    {
        $sebelum = $periode->toArray();
        $periode->update($this->validasi($request, $periode));
        CatatanAudit::create(['user_id' => auth()->id(), 'cabang_id' => $periode->cabang_id, 'aksi' => 'periode.diperbarui', 'modul' => 'pelaporan', 'data_sebelum' => $sebelum, 'data_sesudah' => $periode->fresh()->toArray(), 'alamat_ip' => $request->ip(), 'agen_pengguna' => $request->userAgent(), 'terjadi_pada' => now()]);
        return redirect()->route('pusat.periode.index')->with('success', 'Periode laporan berhasil diperbarui.');
    }
    private function validasi(Request $request, ?PeriodeLaporan $periode = null): array
    {
        return $request->validate(['cabang_id' => ['required', 'exists:cabang_smb,id'], 'nama_periode' => ['required', 'string', 'max:100', Rule::unique('periode_laporan_cabang', 'nama_periode')->where(fn ($q) => $q->where('cabang_id', $request->input('cabang_id')))->ignore($periode?->id)], 'tanggal_mulai' => ['required', 'date'], 'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'], 'batas_pengiriman' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'], 'status' => ['required', Rule::in(['dibuka', 'ditutup', 'arsip'])]]);
    }
}
