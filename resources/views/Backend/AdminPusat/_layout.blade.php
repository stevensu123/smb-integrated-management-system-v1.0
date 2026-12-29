<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul','SMB Pusat') · SMB Integrated</title>
    <link href="{{ asset('Admin_Dashboard/assets/css/adminlte.css') }}" rel="stylesheet">
    <link href="{{ asset('Admin_Dashboard/assets/css/bootstrap-icons.min.css') }}" rel="stylesheet">
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">
    <nav class="app-header navbar navbar-expand bg-body"><div class="container-fluid">
        <a class="navbar-brand fw-semibold" href="{{ route('pusat.dashboard') }}">SMB Pusat</a>
        <div class="ms-auto">{{ auth()->user()->name ?? 'Pengelola Pusat' }}</div>
    </div></nav>
    <main class="app-main">
        <div class="app-content-header"><div class="container-fluid">
            <h1 class="mb-1">@yield('judul')</h1><div class="text-secondary">@yield('keterangan')</div>
        </div></div>
        <div class="app-content"><div class="container-fluid">
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            @yield('konten')
        </div></div>
    </main>
</div>
</body></html>
