@extends('Backend.AdminPusat._layout')
@section('judul','Ringkasan utama')
@section('konten')
<style>
    .dashboard-intro{position:relative;overflow:hidden;border-radius:18px;padding:27px 30px;background:linear-gradient(112deg,#242629 0%,#34373a 62%,#484c50 100%);color:#fff;box-shadow:0 12px 30px rgba(0,0,0,.10)}
    .dashboard-intro:after{content:"";position:absolute;width:250px;height:250px;border:1px solid rgba(255,255,255,.11);border-radius:50%;right:8%;top:-145px;box-shadow:0 0 0 28px rgba(255,255,255,.025),0 0 0 58px rgba(255,255,255,.02)}
    .intro-eyebrow{font-size:10px;letter-spacing:1.7px;text-transform:uppercase;color:#d8c18f;font-weight:800}.intro-title{font:800 24px 'Manrope',sans-serif;margin:9px 0 6px}.intro-copy{font-size:12px;color:#d0e0d6;max-width:570px;margin:0;line-height:1.7}.intro-date{display:inline-flex;align-items:center;gap:8px;margin-top:18px;padding:8px 12px;border-radius:8px;background:rgba(255,255,255,.1);font-size:10px;color:#e6eee8}
    .section-heading{font:800 13px 'Manrope',sans-serif;color:#252629;margin:25px 0 13px}.section-sub{font-size:10px;color:#899790;font-weight:500;margin-left:8px}
    .metric-card{height:100%;position:relative;overflow:hidden;background:#fff;border:1px solid #e7eee9;border-radius:14px;padding:17px 17px 15px;box-shadow:0 4px 14px rgba(29,55,43,.035);transition:transform .2s,box-shadow .2s}.metric-card:hover{transform:translateY(-3px);box-shadow:0 12px 24px rgba(29,55,43,.08)}
    .metric-top{display:flex;align-items:center;justify-content:space-between}.metric-icon{width:38px;height:38px;border-radius:11px;display:grid;place-items:center;font-size:15px}.metric-label{font-size:10px;font-weight:700;color:#819088;margin-top:15px}.metric-value{font:800 25px 'Manrope',sans-serif;color:#1e332b;margin-top:3px}.metric-foot{font-size:9px;color:#a0aaa5;margin-top:4px}
    .metric-green .metric-icon{background:#ededed;color:#33363a}.metric-gold .metric-icon{background:#f0f0f0;color:#55595d}.metric-blue .metric-icon{background:#e9eaeb;color:#4e5358}.metric-purple .metric-icon{background:#f0f0f0;color:#666a70}.metric-orange .metric-icon{background:#f0f0f0;color:#62666b}
    .panel-card{background:#fff;border:1px solid #e6ede8;border-radius:14px;box-shadow:0 4px 14px rgba(29,55,43,.035);height:100%;overflow:hidden}.panel-head{padding:17px 19px;border-bottom:1px solid #edf1ee;display:flex;align-items:center;justify-content:space-between}.panel-title{font:800 12px 'Manrope',sans-serif;color:#293d34}.panel-caption{font-size:9px;color:#9aa69f;margin-top:3px}.panel-icon{width:32px;height:32px;border-radius:9px;background:#eeeeee;color:#4b4f54;display:grid;place-items:center}
    .branch-table{margin:0}.branch-table th{font-size:9px;text-transform:uppercase;letter-spacing:.7px;color:#9aa69f;font-weight:800;background:#fbfcfb;border-bottom:1px solid #edf1ee;padding:12px 17px;white-space:nowrap}.branch-table td{font-size:11px;color:#53635b;padding:14px 17px;vertical-align:middle;border-color:#f0f3f1}.branch-name{font-weight:800;color:#292c30}.branch-code{font-size:9px;color:#98a49d;margin-top:3px}.status-pill{display:inline-flex;align-items:center;gap:6px;border-radius:30px;padding:5px 9px;background:#eeeeee;color:#4a4f54;font-size:9px;font-weight:800}.status-pill:before{content:"";width:5px;height:5px;border-radius:50%;background:#777d83}
    .quick-link{display:flex;align-items:center;gap:11px;padding:12px;border:1px solid #edf1ee;border-radius:10px;color:#34373a;text-decoration:none!important;transition:.2s}.quick-link:hover{border-color:#cbdccf;background:#f8fbf8;color:#202124;transform:translateY(-1px)}.quick-icon{width:32px;height:32px;border-radius:9px;background:#eeeeee;display:grid;place-items:center;color:#42464b;font-size:12px}.quick-link strong{display:block;font-size:10px}.quick-link small{display:block;font-size:9px;color:#99a59e;margin-top:2px}.quick-arrow{margin-left:auto;color:#aab5ae;font-size:10px}
    .activity-empty{padding:27px 18px;text-align:center;color:#9aa69f;font-size:10px}.activity-empty i{display:block;font-size:23px;color:#c5d2c9;margin-bottom:9px}.activity-item{display:flex;gap:11px;padding:14px 18px;border-bottom:1px solid #f0f3f1}.activity-dot{width:29px;height:29px;flex:0 0 29px;border-radius:9px;background:#eeeeee;color:#4b5055;display:grid;place-items:center;font-size:11px}.activity-title{font-size:10px;font-weight:800;color:#3a4e43}.activity-meta{font-size:9px;color:#9aa69f;margin-top:4px}
    @media(max-width:767px){.dashboard-intro{padding:22px}.intro-title{font-size:20px}.metric-card{padding:14px}.metric-value{font-size:22px}.branch-table th,.branch-table td{padding:11px 12px}}

    /* Readability pass: stronger typography contrast and comfortable sizing */
    .section-heading{color:#111!important;font-size:14px;font-weight:800}
    .section-sub{color:#555!important;font-size:11px;font-weight:600}
    .metric-label{color:#292929!important;font-size:11px;font-weight:800;line-height:1.45}
    .metric-value{color:#111!important;font-size:27px;font-weight:800}
    .metric-foot{color:#555!important;font-size:10px;font-weight:500;line-height:1.5}
    .panel-title{color:#111!important;font-size:13px;font-weight:800}
    .panel-caption{color:#555!important;font-size:10px;font-weight:500}
    .branch-table th{color:#444!important;font-size:10px;font-weight:800}
    .branch-table td{color:#292929!important;font-size:12px;font-weight:500}
    .branch-name{color:#111!important;font-size:12px;font-weight:800}
    .branch-code{color:#555!important;font-size:10px;font-weight:500}
    .status-pill{color:#222!important;font-size:10px;font-weight:800}
    .quick-link{color:#111!important}
    .quick-link strong{color:#111!important;font-size:11px;font-weight:800}
    .quick-link small{color:#555!important;font-size:10px;font-weight:500}
    .quick-arrow{color:#555!important}
    .activity-empty{color:#555!important;font-size:11px;font-weight:500}
    .activity-empty i{color:#777!important}
    .activity-title{color:#171717!important;font-size:11px;font-weight:800}
    .activity-meta{color:#555!important;font-size:10px;font-weight:500}
    .dashboard-intro .intro-copy{color:#f5f5f5!important}
    @media(max-width:767px){
        .section-heading{font-size:13px}
        .metric-label{font-size:10px}
        .metric-foot{font-size:9px}
        .branch-table td{font-size:11px}
    }

    .section-heading-stack{display:flex!important;flex-direction:column!important;align-items:flex-start!important;justify-content:flex-start!important;gap:9px!important;margin:32px 0 22px!important;line-height:1.5!important;min-height:58px!important;width:100%!important;clear:both!important}.section-heading-stack .section-heading-title{display:block!important;width:100%!important;font-size:16px!important;line-height:1.4!important;margin:0!important}.section-heading-stack .section-sub{display:block!important;width:100%!important;font-size:12px!important;line-height:1.5!important;margin:0!important;white-space:normal!important}.section-heading-stack .section-heading-title{font-size:16px!important;line-height:1.35!important}.section-heading-stack .section-sub{font-size:12px!important;line-height:1.45!important}
    .section-heading-stack .section-heading-title{display:block;color:#111;font:800 15px 'Manrope',sans-serif}
    .section-heading-stack .section-sub{display:block;margin:0!important;color:#555!important;font-size:11px;font-weight:600}
    body[data-theme="dark"] .section-heading-stack .section-heading-title{color:#f5f5f5!important}
    body[data-theme="dark"] .section-heading-stack .section-sub{color:#bdbdbd!important}

    .metrics-grid{display:grid!important;grid-template-columns:repeat(5,minmax(0,1fr))!important;gap:16px!important;width:100%!important;align-items:stretch!important}
    .metrics-grid>.col,.metrics-grid>[class*="col-"]{width:auto!important;max-width:none!important;flex:none!important;padding:0!important}
    .metrics-grid .metric-card{height:100%!important;min-height:190px!important}
    @media(max-width:1199.98px){.metrics-grid{grid-template-columns:repeat(3,minmax(0,1fr))!important}}
    @media(max-width:767.98px){.metrics-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:12px!important}}
    @media(max-width:420px){.metrics-grid{grid-template-columns:1fr!important}}

</style>
<div class="dashboard-intro">
    <div class="intro-eyebrow"><i class="fas fa-landmark me-1"></i> Government control center</div>
    <div class="intro-title">Selamat datang, {{ auth()->user()->name ?? 'Administrator' }}.</div>
    <p class="intro-copy">Pantau operasional, perkembangan, dan pelaporan seluruh Sekolah Minggu Buddha melalui satu pusat kendali terintegrasi.</p>
    <div class="intro-date"><i class="far fa-calendar-alt"></i>{{ now()->translatedFormat('l, d F Y') }} <span style="opacity:.5">·</span> Portal pusat aktif</div>
</div>

<div class="section-heading-stack"><div class="section-heading-title">Ikhtisar sistem</div><div class="section-sub">Data agregat seluruh cabang</div></div>
<div class="metrics-grid">
    @foreach([
        ['Cabang aktif',$jumlah_cabang_aktif,'fa-building','green','Cabang berstatus aktif'],
        ['Cabang nonaktif',$jumlah_cabang_nonaktif,'fa-building','gold','Perlu pemantauan'],
        ['Seluruh akun',$jumlah_pengguna,'fa-users','blue','Akun terdaftar'],
        ['Total siswa',$jumlah_siswa,'fa-user-graduate','purple','Siswa seluruh cabang'],
        ['Total guru',$jumlah_guru,'fa-chalkboard-teacher','green','Tenaga pengajar'],
        ['Total kelas',$jumlah_kelas,'fa-door-open','gold','Kelas terdaftar'],
        ['Total absensi',$jumlah_absensi,'fa-calendar-check','blue','Catatan kehadiran'],
        ['Pengajuan menunggu',$pengajuan_menunggu,'fa-inbox','orange','Menunggu pemeriksaan'],
        ['Periode dibuka',$periode_berjalan,'fa-calendar-alt','purple','Periode pelaporan aktif']
    ] as [$label,$nilai,$ikon,$warna,$catatan])
    <div class="col-6 col-md-4 col-xl">
        <div class="metric-card metric-{{ $warna }}">
            <div class="metric-top"><div class="metric-icon"><i class="fas {{ $ikon }}"></i></div><i class="fas fa-ellipsis-h" style="font-size:11px;color:#c2ccc5"></i></div>
            <div class="metric-label">{{ $label }}</div>
            <div class="metric-value">{{ number_format($nilai) }}</div>
            <div class="metric-foot">{{ $catatan }}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="section-heading">Pemantauan & pengelolaan <span class="section-sub">Aktivitas dan akses cepat</span></div>
<div class="row g-3">
    <div class="col-xl-7">
        <div class="panel-card">
            <div class="panel-head"><div><div class="panel-title">Daftar cabang terbaru</div><div class="panel-caption">Ringkasan cabang yang terdaftar pada sistem</div></div><span class="panel-icon"><i class="fas fa-city"></i></span></div>
            <div class="table-responsive">
                <table class="table branch-table">
                    <thead><tr><th>Cabang</th><th>Kota</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($cabang_terbaru as $c)
                        <tr>
                            <td><div class="branch-name">{{ $c->nama_cabang }}</div><div class="branch-code">{{ $c->kode_cabang }}</div></td>
                            <td>{{ $c->kota ?: 'Belum diisi' }}</td>
                            <td><span class="status-pill" style="{{ strtolower($c->status) !== 'aktif' ? 'background:#f7eeee;color:#a45d5d' : '' }}">{{ ucfirst($c->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center py-4 text-muted">Belum ada cabang terdaftar.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-3 py-3" style="border-top:1px solid #edf1ee"><a href="{{ route('pusat.cabang.index') }}" style="font-size:10px;font-weight:800;color:#303438;text-decoration:none">Lihat seluruh cabang <i class="fas fa-arrow-right ms-1"></i></a></div>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="panel-card">
            <div class="panel-head"><div><div class="panel-title">Aktivitas terbaru</div><div class="panel-caption">Jejak aktivitas pada sistem pusat</div></div><span class="panel-icon"><i class="fas fa-history"></i></span></div>
            @forelse($aktivitas_terbaru as $a)
                <div class="activity-item"><span class="activity-dot"><i class="fas fa-bolt"></i></span><div><div class="activity-title">{{ str_replace(['.','_'],' ',ucfirst($a->aksi)) }}</div><div class="activity-meta">{{ $a->pengguna?->name ?? 'Sistem' }} · {{ $a->cabang?->nama_cabang ?? 'Pusat' }} · {{ $a->terjadi_pada?->format('d/m/Y H:i') }}</div></div></div>
            @empty
                <div class="activity-empty"><i class="far fa-clipboard"></i>Belum ada aktivitas tercatat.<br>Aktivitas sistem akan tampil di sini.</div>
            @endforelse
        </div>
    </div>
</div>

<div class="section-heading">Akses cepat <span class="section-sub">Tindakan administrasi pusat</span></div>
<div class="row g-2">
    <div class="col-6 col-lg-3"><a class="quick-link" href="{{ route('pusat.cabang.create') }}"><span class="quick-icon"><i class="fas fa-plus"></i></span><span><strong>Tambah cabang</strong><small>Daftarkan SMB baru</small></span><i class="fas fa-chevron-right quick-arrow"></i></a></div>
    <div class="col-6 col-lg-3"><a class="quick-link" href="{{ route('pusat.pengguna.create') }}"><span class="quick-icon"><i class="fas fa-user-plus"></i></span><span><strong>Tambah pengguna</strong><small>Buat akun pengelola</small></span><i class="fas fa-chevron-right quick-arrow"></i></a></div>
    <div class="col-6 col-lg-3"><a class="quick-link" href="{{ route('pusat.pengajuan.index') }}"><span class="quick-icon"><i class="fas fa-clipboard-check"></i></span><span><strong>Periksa pengajuan</strong><small>Tinjau laporan cabang</small></span><i class="fas fa-chevron-right quick-arrow"></i></a></div>
    <div class="col-6 col-lg-3"><a class="quick-link" href="{{ route('pusat.laporan.index') }}"><span class="quick-icon"><i class="fas fa-chart-bar"></i></span><span><strong>Laporan pemerintah</strong><small>Buka rekapitulasi</small></span><i class="fas fa-chevron-right quick-arrow"></i></a></div>
</div>
@endsection
