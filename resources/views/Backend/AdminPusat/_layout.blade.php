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
    <link rel="stylesheet" href="{{ asset('Admin_Dashboard/plugins/fontawesome-free/css/all.min.css') }}">
    <style>
        :root{--navy:#142b27;--navy-2:#1c3b34;--green:#28634f;--gold:#d6ad62;--ink:#1d2c29;--muted:#71817b;--canvas:#f4f7f5;--line:#e5ece8}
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
<script src="{{ asset('Admin_Dashboard/dist/js/adminlte.js') }}"></script>
@stack('scripts')
</body>
</html>
