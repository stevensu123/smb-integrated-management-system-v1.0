<?php

namespace App\Http\Controllers\Frontend\Konten;

use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use App\Models\Banner;
use App\Models\Pusat\Cabang;
use Illuminate\Contracts\View\View;

class WebsiteController extends Controller
{
    public function index(): View
    {
        $kodeLegacy = (string) env('SMB_LEGACY_BRANCH_CODE', 'SMB-VPM');
        $cabang = Cabang::where('kode_cabang', $kodeLegacy)
            ->where('status', 'aktif')
            ->firstOrFail();

        return $this->renderForCabang($cabang);
    }

    public function showCabang(Cabang $cabang): View
    {
        abort_unless($cabang->status === 'aktif', 404);

        return $this->renderForCabang($cabang);
    }

    private function renderForCabang(Cabang $cabang): View
    {
        // Website publik wajib memiliki konteks cabang; jangan pernah
        // menampilkan konten gabungan dari seluruh tenant.
        app()->instance('smb.cabang_id', (int) $cabang->id);
        app()->instance('smb.akses_lintas_cabang', false);

        $banners = Banner::query()->where('is_active', true)->orderBy('order')->get();
        $about = AboutUs::query()->first();

        return view('Frontend.home', compact('banners', 'about', 'cabang'));
    }
}
