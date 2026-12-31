<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Admin Pusat') · SMB Integrated</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Admin_Dashboard/dist/css/adminlte.css') }}">
    <!-- Font Awesome: icon font for Admin Pusat navigation, actions, and dashboard cards -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" referrerpolicy="no-referrer">
    <style>
        :root{--navy:#202124;--navy-2:#303236;--green:#252629;--gold:#8b9290;--ink:#202124;--muted:#73777d;--canvas:#f5f5f5;--surface:#fff;--surface-soft:#f8f8f8;--line:#e7e7e7;--shadow:0 12px 35px rgba(0,0,0,.055)}
        body[data-theme='dark']{--ink:#e5eee8;--muted:#9aada2;--canvas:#111b18;--surface:#192722;--surface-soft:#203129;--line:#2c4036;--shadow:0 12px 35px rgba(0,0,0,.2)}
        body[data-theme='dark'] .app-header,body[data-theme='dark'] .app-footer{background:var(--surface)!important;color:var(--muted)!important;border-color:var(--line)!important}body[data-theme='dark'] .topbar-title,body[data-theme='dark'] .app-footer strong{color:var(--ink)!important}body[data-theme='dark'] .btn-logout,body[data-theme='dark'] .appearance-trigger{background:var(--surface-soft);color:var(--ink);border-color:var(--line)}body[data-theme='dark'] .app-main{background:var(--canvas)!important}body[data-theme='dark'] .app-content .card,body[data-theme='dark'] .app-content .management-card,body[data-theme='dark'] .app-content .card-header,body[data-theme='dark'] .app-content .card-footer{background:var(--surface)!important;color:var(--ink)!important;border-color:var(--line)!important}body[data-theme='dark'] .app-content .table{color:var(--ink)}body[data-theme='dark'] .app-content .table thead th{background:var(--surface-soft)!important;color:#a8b9ae!important;border-color:var(--line)!important}body[data-theme='dark'] .app-content .table td{border-color:var(--line)!important}body[data-theme='dark'] .app-content input,body[data-theme='dark'] .app-content select,body[data-theme='dark'] .app-content textarea{background:var(--surface-soft);color:var(--ink);border-color:var(--line)}body[data-theme='dark'] .app-content .text-muted{color:var(--muted)!important}body[data-theme='dark'] .app-content .management-card{box-shadow:var(--shadow)}
        *{box-sizing:border-box}body{font-family:'DM Sans',sans-serif;background:var(--canvas);color:var(--ink)}.app-wrapper{min-height:100vh}
        .app-sidebar{width:264px!important;background:linear-gradient(165deg,#142b27 0%,#19372f 58%,#10251f 100%)!important;box-shadow:8px 0 30px rgba(18,43,35,.08)!important}
        .sidebar-brand{height:78px!important;border-bottom:1px solid rgba(255,255,255,.09);display:flex;align-items:center;padding:0 22px!important}
        .brand-link{display:flex;align-items:center;gap:12px;text-decoration:none!important;border:0!important;color:#fff!important}
        .brand-mark{height:38px;width:38px;border-radius:12px;background:linear-gradient(145deg,#e4c27d,#b98b43);display:grid;place-items:center;color:#18372e;font-size:17px;box-shadow:0 5px 16px rgba(0,0,0,.18)}
        .brand-copy{display:flex;flex-direction:column;line-height:1.15}.brand-copy strong{font:800 12px 'Manrope',sans-serif;letter-spacing:1.1px}.brand-copy small{font-size:10px;color:#a9beb4;letter-spacing:1.4px;margin-top:5px}
        .sidebar-wrapper{padding:17px 13px 24px}.sidebar-section{font-size:9px;font-weight:800;letter-spacing:1.5px;color:#78958a;padding:19px 12px 8px}
        .sidebar-menu .nav-link{display:flex;align-items:center;gap:12px;margin:3px 0;padding:11px 12px;border-radius:10px;color:#c1d0c9!important;font-size:12px;font-weight:600;transition:.2s}
        .sidebar-menu .nav-link .nav-icon{width:18px;margin:0!important;font-size:14px;color:#8da99d}.sidebar-menu .nav-link:hover{background:rgba(255,255,255,.07);color:#fff!important}
        .sidebar-menu .nav-link.active{background:linear-gradient(100deg,rgba(214,173,98,.22),rgba(214,173,98,.08));color:#f5d99e!important;box-shadow:inset 3px 0 var(--gold)}
        .sidebar-menu .nav-link.active .nav-icon{color:var(--gold)}
        .app-header{height:78px;margin-left:0!important;width:auto!important;padding:0 30px!important;background:rgba(255,255,255,.94)!important;border-bottom:1px solid var(--line);box-shadow:none!important}
        .topbar-kicker{font-size:10px;text-transform:uppercase;letter-spacing:1.4px;color:#8a9992;font-weight:700}.topbar-title{font:800 15px 'Manrope',sans-serif;color:var(--ink)}
        .topbar-user{display:flex;align-items:center;gap:10px;padding-left:20px;border-left:1px solid var(--line)}.user-avatar{width:36px;height:36px;border-radius:50%;display:grid;place-items:center;background:#e7efe9;color:var(--green);font-weight:800}
        .app-main{margin-left:0!important;width:auto!important;min-width:0;min-height:calc(100vh - 126px);background:var(--canvas)}.app-content{padding:24px 30px 36px!important}.app-footer{margin-left:0!important;width:auto!important;background:#fff;border-top:1px solid var(--line);padding:17px 30px;color:#8a9892;font-size:11px}.app-footer strong{color:#52645c}
        .btn-logout{border:1px solid var(--line);border-radius:9px;padding:8px 12px;background:#fff;color:#61716a;font-size:11px;font-weight:700}.btn-logout:hover{background:#f5f8f6;color:#18372e}
        .alert{border:0;border-radius:12px;box-shadow:0 5px 18px rgba(25,50,40,.05)}
        .appearance-trigger{height:38px;width:38px;border:1px solid var(--line);border-radius:11px;background:#fff;color:#526b5d;display:grid;place-items:center;transition:.2s}.appearance-trigger:hover{transform:translateY(-1px);box-shadow:0 5px 14px rgba(20,50,35,.1)}
        .appearance-backdrop{position:fixed;inset:0;background:rgba(8,20,15,.25);z-index:1090;opacity:0;visibility:hidden;transition:.25s}.appearance-backdrop.open{opacity:1;visibility:visible}
        .appearance-panel{position:fixed;right:0;top:0;height:100vh;width:min(370px,92vw);z-index:1100;background:var(--surface);color:var(--ink);box-shadow:-20px 0 60px rgba(0,0,0,.16);padding:26px;transform:translateX(105%);transition:transform .28s ease;overflow-y:auto}.appearance-panel.open{transform:translateX(0)}
        .appearance-head{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:28px}.appearance-head h3{font:800 18px 'Manrope',sans-serif;margin:0 0 5px}.appearance-head p{font-size:11px;color:var(--muted);margin:0}.appearance-close{border:0;background:transparent;color:var(--muted);font-size:18px}
        .setting-label{font-size:12px;font-weight:800;margin:22px 0 10px}.setting-help{font-size:10px;color:var(--muted);margin-top:-5px;margin-bottom:12px}.theme-options{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}.theme-option{border:1px solid var(--line);background:var(--surface-soft);border-radius:11px;padding:12px 6px;color:var(--ink);font-size:10px;font-weight:700}.theme-option i{display:block;font-size:16px;margin-bottom:7px}.theme-option.active{border-color:#6d9b7b;box-shadow:0 0 0 2px rgba(77,133,91,.13);color:var(--green)}body[data-theme='dark'] .theme-option.active{color:#a7d4b3}
        .accent-options{display:flex;gap:10px;flex-wrap:wrap}.accent-swatch{width:29px;height:29px;border-radius:50%;border:3px solid var(--surface);outline:1px solid var(--line);cursor:pointer}.accent-swatch.active{outline:2px solid var(--ink)}.accent-green{background:#28634f}.accent-blue{background:#2865a8}.accent-violet{background:#7256a5}.accent-teal{background:#168477}.accent-amber{background:#b77a28}
        .setting-row{display:flex;align-items:center;justify-content:space-between;gap:15px;padding:13px 0;border-bottom:1px solid var(--line);font-size:11px;font-weight:700}.setting-row small{display:block;color:var(--muted);font-weight:400;margin-top:3px}
        .setting-switch{appearance:none;width:39px;height:22px;border-radius:20px;background:#c5d0c8;position:relative;cursor:pointer;transition:.2s;flex:0 0 auto}.setting-switch:checked{background:var(--green)}.setting-switch:after{content:'';position:absolute;width:16px;height:16px;border-radius:50%;background:#fff;left:3px;top:3px;transition:.2s;box-shadow:0 1px 4px #0002}.setting-switch:checked:after{transform:translateX(17px)}
        /* High-contrast typography for the default light workspace */
        body[data-theme="light"]{color:#111!important}
        body[data-theme="light"] .app-content,
        body[data-theme="light"] .app-content h1,
        body[data-theme="light"] .app-content h2,
        body[data-theme="light"] .app-content h3,
        body[data-theme="light"] .app-content h4,
        body[data-theme="light"] .app-content h5,
        body[data-theme="light"] .app-content p,
        body[data-theme="light"] .app-content label,
        body[data-theme="light"] .app-content td,
        body[data-theme="light"] .app-content th,
        body[data-theme="light"] .app-content span,
        body[data-theme="light"] .app-content small,
        body[data-theme="light"] .app-content a:not(.btn):not(.quick-link),
        body[data-theme="light"] .topbar-kicker,
        body[data-theme="light"] .topbar-title,
        body[data-theme="light"] .topbar-user,
        body[data-theme="light"] .topbar-user div,
        body[data-theme="light"] .app-footer,
        body[data-theme="light"] .app-footer strong{color:#111!important}
        body[data-theme="light"] .app-content .dashboard-intro,
        body[data-theme="light"] .app-content .dashboard-intro *,
        body[data-theme="light"] .app-content .dashboard-intro .intro-eyebrow,
        body[data-theme="light"] .app-content .dashboard-intro .intro-copy,
        body[data-theme="light"] .app-content .dashboard-intro .intro-date{color:#fff!important}
        body[data-theme="light"] .app-content .dashboard-intro .intro-eyebrow{color:#e4d2a7!important}
        body[data-theme="light"] .app-content .dashboard-intro .intro-copy{color:#f0f0f0!important}
        body[data-theme="light"] .app-content .dashboard-intro .intro-date{color:#fff!important}
        body[data-theme="light"] .app-content .metric-foot,
        body[data-theme="light"] .app-content .panel-caption,
        body[data-theme="light"] .app-content .section-sub,
        body[data-theme="light"] .app-content .activity-meta,
        body[data-theme="light"] .app-content .branch-code{color:#454545!important}
        body[data-theme="light"] .sidebar-section{color:#555!important}
        body[data-theme="light"] .sidebar-menu .nav-link{color:#171717!important}
        body[data-theme="light"] .sidebar-menu .nav-link .nav-icon{color:#555!important}
        body[data-theme="light"] .sidebar-menu .nav-link.active,
        body[data-theme="light"] .sidebar-menu .nav-link.active *{color:#fff!important}
        body[data-theme="light"] .brand-link,body[data-theme="light"] .brand-copy strong{color:#111!important}
        body[data-theme="light"] .brand-copy small{color:#555!important}
        /* Default appearance: clean Material-style light workspace */
        body[data-sidebar="light"] .app-sidebar{background:#fff!important;box-shadow:4px 0 24px rgba(20,35,28,.06)!important;border-right:1px solid #edf0ed}
        body[data-sidebar="light"] .sidebar-brand{border-bottom:1px solid #edf0ed}
        body[data-sidebar="light"] .brand-link{color:#27332d!important}
        body[data-sidebar="light"] .brand-copy small{color:#8a968f}
        body[data-sidebar="light"] .brand-mark{background:linear-gradient(145deg,#e8e8e8,#cfd1d2);color:#252629;box-shadow:none}
        body[data-sidebar="light"] .sidebar-section{color:#9aa59e}
        body[data-sidebar="light"] .sidebar-menu .nav-link{color:#5d6962!important}
        body[data-sidebar="light"] .sidebar-menu .nav-link .nav-icon{color:#8c9890}
        body[data-sidebar="light"] .sidebar-menu .nav-link:hover{background:#f1f4f1;color:#26332b!important}
        body[data-sidebar="light"] .sidebar-menu .nav-link.active{background:linear-gradient(105deg,#303236,#202226);color:#fff!important;box-shadow:0 5px 12px rgba(28,32,29,.15)}
        body[data-sidebar="light"] .sidebar-menu .nav-link.active .nav-icon{color:#fff}
        body[data-sidebar="light"] .app-sidebar .mt-4.mx-2{background:#f7f7f7!important;border-color:#e9e9e9!important}
        body[data-sidebar="light"] .app-sidebar .mt-4.mx-2 div{color:#73777d!important}
        body[data-sidebar="dark"] .app-sidebar{background:linear-gradient(165deg,#142b27 0%,#19372f 58%,#10251f 100%)!important}
        body[data-sidebar="dark"] .brand-link{color:#fff!important}
        body[data-sidebar="dark"] .sidebar-menu .nav-link{color:#c1d0c9!important}
        body[data-sidebar="dark"] .sidebar-menu .nav-link.active{background:linear-gradient(100deg,rgba(214,173,98,.22),rgba(214,173,98,.08));color:#f5d99e!important;box-shadow:inset 3px 0 var(--gold)}
        body.no-motion *,body.no-motion *:before,body.no-motion *:after{transition:none!important;animation:none!important}
        @media(max-width:575px){.topbar-kicker{display:none}.topbar-title{font-size:12px}.app-header{padding:0 12px!important}.appearance-trigger{height:34px;width:34px}.topbar-user{padding-left:9px}.app-header .ms-auto{gap:8px!important}}
        @media(max-width:991.98px){.app-header,.app-main,.app-footer{margin-left:0!important;width:auto!important;}.app-header{height:66px;padding:0 17px!important}.app-content{padding:18px 16px 28px!important}.app-sidebar{width:264px!important;transform:translateX(-264px);z-index:1050}.sidebar-open .app-sidebar{transform:translateX(0)}}
    </style>
    @stack('css')
</head>
<body class="layout-fixed sidebar-expand-lg">
<div class="app-wrapper">
    <aside class="app-sidebar" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="{{ route('pusat.dashboard') }}" class="brand-link">
                <span class="brand-mark"><i class="fas fa-landmark"></i></span>
                <span class="brand-copy"><strong>SMB ADMIN PUSAT</strong><small>GOVERNANCE PORTAL</small></span>
            </a>
        </div>
        <div class="sidebar-wrapper">
            <nav>
                <div class="sidebar-section">WORKSPACE</div>
                <ul class="nav sidebar-menu flex-column" role="menu">
                    <li class="nav-item"><a href="{{ route('pusat.dashboard') }}" class="nav-link {{ request()->routeIs('pusat.dashboard') ? 'active' : '' }}"><i class="nav-icon fas fa-th-large"></i><p>Ringkasan utama</p></a></li>
                </ul>
                <div class="sidebar-section">MANAJEMEN CABANG</div>
                <ul class="nav sidebar-menu flex-column" role="menu">
                    <li class="nav-item"><a href="{{ route('pusat.cabang.index') }}" class="nav-link {{ request()->routeIs('pusat.cabang.*') && !request()->routeIs('pusat.cabang.create') ? 'active' : '' }}"><i class="nav-icon fas fa-building"></i><p>Data cabang</p></a></li>
                    <li class="nav-item"><a href="{{ route('pusat.cabang.create') }}" class="nav-link {{ request()->routeIs('pusat.cabang.create') ? 'active' : '' }}"><i class="nav-icon fas fa-plus-circle"></i><p>Tambah cabang</p></a></li>
                    <li class="nav-item"><a href="{{ route('pusat.pengguna.index') }}" class="nav-link {{ request()->routeIs('pusat.pengguna.index') ? 'active' : '' }}"><i class="nav-icon fas fa-users"></i><p>Pengguna cabang</p></a></li>
                    <li class="nav-item"><a href="{{ route('pusat.pengguna.create') }}" class="nav-link {{ request()->routeIs('pusat.pengguna.create') ? 'active' : '' }}"><i class="nav-icon fas fa-user-plus"></i><p>Tambah pengguna</p></a></li>
                </ul>
                <div class="sidebar-section">PELAPORAN & PENGAWASAN</div>
                <ul class="nav sidebar-menu flex-column" role="menu">
                    <li class="nav-item"><a href="{{ route('pusat.pengajuan.index') }}" class="nav-link {{ request()->routeIs('pusat.pengajuan.*') ? 'active' : '' }}"><i class="nav-icon fas fa-clipboard-check"></i><p>Pengajuan cabang</p></a></li>
                    <li class="nav-item"><a href="{{ route('pusat.periode.index') }}" class="nav-link {{ request()->routeIs('pusat.periode.*') ? 'active' : '' }}"><i class="nav-icon fas fa-calendar-alt"></i><p>Periode laporan</p></a></li>
                    <li class="nav-item"><a href="{{ route('pusat.laporan.index') }}" class="nav-link {{ request()->routeIs('pusat.laporan.*') ? 'active' : '' }}"><i class="nav-icon fas fa-chart-line"></i><p>Laporan pemerintah</p></a></li>
                    <li class="nav-item"><a href="{{ route('pusat.audit.index') }}" class="nav-link {{ request()->routeIs('pusat.audit.*') ? 'active' : '' }}"><i class="nav-icon fas fa-shield-alt"></i><p>Audit sistem</p></a></li>
                </ul>
            </nav>
            <div class="mt-4 mx-2 p-3" style="border:1px solid rgba(255,255,255,.1);border-radius:13px;background:rgba(255,255,255,.045)">
                <div style="font-size:9px;letter-spacing:1.2px;color:#8da99d;font-weight:800">SYSTEM STATUS</div>
                <div class="d-flex align-items-center mt-2" style="gap:8px;color:#dce9e2;font-size:11px"><span style="width:7px;height:7px;border-radius:50%;background:#6cc59b;box-shadow:0 0 0 4px rgba(108,197,155,.12)"></span>Portal pusat aktif</div>
            </div>
        </div>
    </aside>
    <nav class="app-header navbar navbar-expand">
        <div class="d-flex align-items-center">
            <button class="btn btn-link text-secondary p-0 me-3" type="button" data-lte-toggle="sidebar" aria-label="Buka menu"><i class="fas fa-bars"></i></button>
            <div><div class="topbar-kicker">SMB Integrated Management</div><div class="topbar-title">@yield('judul', 'Admin Pusat')</div></div>
        </div>
        <div class="ms-auto d-flex align-items-center" style="gap:18px">
            <button type="button" class="appearance-trigger" id="openAppearance" aria-label="Pengaturan tampilan" title="Pengaturan tampilan"><i class="fas fa-sliders-h"></i></button>
            <div class="topbar-user">
                <span class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                <div class="d-none d-sm-block"><div style="font-size:11px;font-weight:800;color:#263a32">{{ auth()->user()->name ?? 'Administrator' }}</div><div style="font-size:10px;color:#8a9992">Administrator Pusat</div></div>
            </div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn-logout" type="submit"><i class="fas fa-sign-out-alt me-1"></i><span class="d-none d-sm-inline">Keluar</span></button></form>
        </div>
    </nav>
    <main class="app-main">
        <div class="app-content">
            <div class="container-fluid">
                @if(session('success'))<div class="alert alert-success alert-dismissible fade show" role="alert"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
                @if($errors->any())<div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i>@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
                @yield('konten')
            </div>
        </div>
    </main>
    <footer class="app-footer"><strong>SMB Integrated Management System</strong><span class="float-end d-none d-sm-inline">Government Control Center · © {{ date('Y') }}</span></footer>
</div>
<div class="appearance-backdrop" id="appearanceBackdrop"></div>
<aside class="appearance-panel" id="appearancePanel" aria-label="Pengaturan tampilan" aria-hidden="true">
    <div class="appearance-head"><div><h3>Pengaturan tampilan</h3><p>Atur suasana kerja portal Admin Pusat.</p></div><button class="appearance-close" id="closeAppearance" aria-label="Tutup"><i class="fas fa-times"></i></button></div>
    <div class="setting-label">Mode tampilan</div><div class="setting-help">Pilih tema yang nyaman untuk aktivitas Anda.</div>
    <div class="theme-options">
        <button class="theme-option" data-theme-choice="light"><i class="fas fa-sun"></i>Terang</button>
        <button class="theme-option" data-theme-choice="dark"><i class="fas fa-moon"></i>Gelap</button>
        <button class="theme-option" data-theme-choice="system"><i class="fas fa-desktop"></i>Sistem</button>
    </div>
    <div class="setting-label">Warna aksen</div><div class="setting-help">Warna aksen digunakan pada elemen interaktif.</div>
    <div class="accent-options">
        <button class="accent-swatch active" style="background:#252629" data-accent="#252629" aria-label="Charcoal"></button>
        <button class="accent-swatch accent-blue" data-accent="#2865a8" aria-label="Blue"></button>
        <button class="accent-swatch accent-violet" data-accent="#7256a5" aria-label="Violet"></button>
        <button class="accent-swatch" style="background:#858b91" data-accent="#858b91" aria-label="Slate gray"></button>
        <button class="accent-swatch" style="background:#b8b8b8" data-accent="#b8b8b8" aria-label="Silver"></button>
    </div>
    <div class="setting-label">Preferensi workspace</div>
    <div class="setting-row"><div>Animasi antarmuka<small>Transisi halus saat membuka panel.</small></div><input class="setting-switch" type="checkbox" id="motionSetting" checked></div>
    <div class="setting-row"><div>Sidebar selalu gelap<small>Menjaga navigasi tetap kontras.</small></div><input class="setting-switch" type="checkbox" id="sidebarSetting"></div>
    <button type="button" id="resetAppearance" class="btn btn-block mt-4" style="border:1px solid var(--line);border-radius:10px;color:var(--ink);font-size:11px;font-weight:700;padding:10px"><i class="fas fa-undo me-2"></i> Kembalikan pengaturan awal</button>
</aside>
<script src="{{ asset('Admin_Dashboard/dist/js/adminlte.js') }}"></script>
<script>
(function(){
    const body=document.body,panel=document.getElementById('appearancePanel'),backdrop=document.getElementById('appearanceBackdrop');
    const themeButtons=[...document.querySelectorAll('[data-theme-choice]')],accentButtons=[...document.querySelectorAll('[data-accent]')];
    const motion=document.getElementById('motionSetting'),sidebar=document.getElementById('sidebarSetting');
    const saved=(key,fallback)=>{try{return localStorage.getItem(key)||fallback}catch(e){return fallback}};
    function applyTheme(mode){
        const actual=mode==='system'?(window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light'):mode;
        body.dataset.theme=actual;localStorage.setItem('smb-pusat-theme-mode',mode);
        themeButtons.forEach(b=>b.classList.toggle('active',b.dataset.themeChoice===mode));
    }
    function applyAccent(color){document.documentElement.style.setProperty('--green',color);document.documentElement.style.setProperty('--accent',color);localStorage.setItem('smb-pusat-accent-v2',color);accentButtons.forEach(b=>b.classList.toggle('active',b.dataset.accent===color))}
    function open(){panel.classList.add('open');backdrop.classList.add('open');panel.setAttribute('aria-hidden','false')}
    function close(){panel.classList.remove('open');backdrop.classList.remove('open');panel.setAttribute('aria-hidden','true')}
    document.getElementById('openAppearance').addEventListener('click',open);document.getElementById('closeAppearance').addEventListener('click',close);backdrop.addEventListener('click',close);
    themeButtons.forEach(b=>b.addEventListener('click',()=>applyTheme(b.dataset.themeChoice)));
    accentButtons.forEach(b=>b.addEventListener('click',()=>applyAccent(b.dataset.accent)));
    motion.checked=saved('smb-pusat-motion','on')==='on';motion.addEventListener('change',()=>{localStorage.setItem('smb-pusat-motion',motion.checked?'on':'off');body.classList.toggle('no-motion',!motion.checked)});
    sidebar.checked=saved('smb-pusat-sidebar-v2','off')==='on';document.body.dataset.sidebar=sidebar.checked?'dark':'light';sidebar.addEventListener('change',()=>{localStorage.setItem('smb-pusat-sidebar-v2',sidebar.checked?'on':'off');document.body.dataset.sidebar=sidebar.checked?'dark':'light'});
    document.getElementById('resetAppearance').addEventListener('click',()=>{applyTheme('light');applyAccent('#252629');motion.checked=true;sidebar.checked=true;localStorage.setItem('smb-pusat-motion','on');localStorage.setItem('smb-pusat-sidebar-v2','off');body.dataset.sidebar='light';body.classList.remove('no-motion')});
    applyTheme(saved('smb-pusat-theme-mode','light'));applyAccent(saved('smb-pusat-accent-v2','#252629'));
    body.classList.toggle('no-motion',!motion.checked);
    body.dataset.sidebar=sidebar.checked?'dark':'light';
    if(window.matchMedia){const mq=window.matchMedia('(prefers-color-scheme: dark)');mq.addEventListener?.('change',()=>{if(saved('smb-pusat-theme-mode','light')==='system')applyTheme('system')})}
    document.addEventListener('keydown',e=>{if(e.key==='Escape')close()});
})();
</script>
@stack('scripts')
</body>
</html>
