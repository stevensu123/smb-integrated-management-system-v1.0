<?php

namespace App\Http\Controllers\Backend\AdminPusat;

use App\Http\Controllers\Controller;
use App\Models\Pusat\Cabang;
use App\Models\Pusat\CatatanAudit;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanPusatController extends Controller
{
    public function index(Request $request): View
    {
        $cabang = Cabang::query()->withCount(['keanggotaanPengguna', 'periodeLaporan', 'pengajuan'])
            ->with(['periodeLaporan' => fn ($q) => $q->latest('tanggal_mulai')->limit(1)])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->orderBy('nama_cabang')->paginate(20)->withQueryString();
        return view('Backend.AdminPusat.laporan.index', compact('cabang'));
    }

    public function audit(Request $request): View
    {
        $aktivitas = CatatanAudit::with(['pengguna', 'cabang'])
            ->when($request->filled('cabang_id'), fn ($q) => $q->where('cabang_id', $request->integer('cabang_id')))
            ->when($request->filled('modul'), fn ($q) => $q->where('modul', $request->string('modul')))
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('terjadi_pada', '>=', $request->date('dari')))
            ->when($request->filled('sampai'), fn ($q) => $q->whereDate('terjadi_pada', '<=', $request->date('sampai')))
            ->latest('terjadi_pada')->paginate(30)->withQueryString();
        return view('Backend.AdminPusat.audit.index', ['aktivitas' => $aktivitas, 'daftar_cabang' => Cabang::orderBy('nama_cabang')->get()]);
    }
}
