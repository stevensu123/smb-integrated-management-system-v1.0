
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('judul', 'Admin Pusat') - SMB Integrated</title>

    <link rel="stylesheet"
          href="{{ asset('Admin_Dashboard/dist/css/adminlte.css') }}">

    <link rel="stylesheet"
          href="{{ asset('Admin_Dashboard/plugins/fontawesome-free/css/all.min.css') }}">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    {{-- NAVBAR --}}
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar"
                       href="#" role="button">
                        <i class="fas fa-bars"></i>
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="nav-link">
                        {{ auth()->user()->name }}
                    </span>
                </li>
            </ul>
        </div>
    </nav>

    {{-- SIDEBAR --}}
    <aside class="app-sidebar bg-dark shadow"
           data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="{{ route('pusat.dashboard') }}"
               class="brand-link">
                <span class="brand-text fw-light">
                    SMB ADMIN PUSAT
                </span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    role="menu">

                    <li class="nav-item">
                        <a href="{{ route('pusat.dashboard') }}"
                           class="nav-link">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">MANAJEMEN CABANG</li>

                    <li class="nav-item">
                        <a href="{{ route('pusat.cabang.index') }}"
                           class="nav-link">
                            <i class="nav-icon fas fa-building"></i>
                            <p>Data Cabang</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('pusat.cabang.create') }}"
                           class="nav-link">
                            <i class="nav-icon fas fa-plus-circle"></i>
                            <p>Tambah Cabang</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('pusat.pengguna.index') }}"
                           class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Pengguna Cabang</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('pusat.pengguna.create') }}"
                           class="nav-link">
                            <i class="nav-icon fas fa-user-plus"></i>
                            <p>Tambah Pengguna</p>
                        </a>
                    </li>

                    <li class="nav-header">PENGAWASAN</li>

                    <li class="nav-item">
                        <a href="{{ route('pusat.pengajuan.index') }}"
                           class="nav-link">
                            <i class="nav-icon fas fa-clipboard-check"></i>
                            <p>Pengajuan Cabang</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('pusat.periode.index') }}"
                           class="nav-link">
                            <i class="nav-icon fas fa-calendar"></i>
                            <p>Periode Laporan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('pusat.laporan.index') }}"
                           class="nav-link">
                            <i class="nav-icon fas fa-chart-bar"></i>
                            <p>Laporan Pemerintah</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('pusat.audit.index') }}"
                           class="nav-link">
                            <i class="nav-icon fas fa-history"></i>
                            <p>Audit Sistem</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3 class="mb-0">@yield('judul')</h3>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                @yield('konten')

            </div>
        </div>

    </main>

    {{-- FOOTER --}}
    <footer class="app-footer">
        <strong>SMB Integrated Management System</strong>
        <div class="float-end d-none d-sm-inline">
            Admin Pusat
        </div>
    </footer>

</div>

<script src="{{ asset('Admin_Dashboard/dist/js/adminlte.js') }}"></script>

</body>
</html>
