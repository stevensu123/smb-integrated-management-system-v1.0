<?php

namespace App\Http\Controllers\Backend\AdminPusat;

use App\Http\Controllers\Controller;
use App\Models\Pusat\Pengajuan;
use App\Models\Pusat\CatatanAudit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PengajuanController extends Controller
{
    public function index(Request $request): View
    {
        $pengajuan = Pengajuan::with(['cabang', 'pengaju', 'pemroses'])->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))->when($request->filled('jenis'), fn ($q) => $q->where('jenis_pengajuan', $request->string('jenis')))->latest()->paginate(20)->withQueryString();
        return view('Backend.AdminPusat.pengajuan.index', compact('pengajuan'));
    }
    public function show(Pengajuan $pengajuan): View { return view('Backend.AdminPusat.pengajuan.show', ['pengajuan' => $pengajuan->load(['cabang', 'pengaju', 'pemroses'])]); }
    public function proses(Request $request, Pengajuan $pengajuan): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(['disetujui', 'ditolak', 'perlu_perbaikan'])], 'catatan_pusat' => ['nullable', 'string', 'max:3000']]);
        abort_if($pengajuan->status !== 'menunggu', 422, 'Pengajuan ini sudah diproses.');
        DB::transaction(function () use ($pengajuan, $data, $request) {
            $sebelum = $pengajuan->only(['status', 'catatan_pusat']);
            $pengajuan->update([...$data, 'diproses_oleh' => auth()->id(), 'diproses_pada' => now()]);
            CatatanAudit::create(['user_id' => auth()->id(), 'cabang_id' => $pengajuan->cabang_id, 'aksi' => 'pengajuan.diproses', 'modul' => 'pengajuan', 'data_sebelum' => $sebelum, 'data_sesudah' => $pengajuan->only(['status', 'catatan_pusat']), 'alamat_ip' => $request->ip(), 'agen_pengguna' => $request->userAgent(), 'terjadi_pada' => now()]);
        });
        return back()->with('success', 'Pengajuan berhasil diproses.');
    }
}
