@extends('Backend.AdminPusat._layout')
@section('judul','Akun & keanggotaan cabang')
@section('konten')
<style>
    .page-hero{display:flex;align-items:center;justify-content:space-between;gap:20px;padding:23px 26px;border-radius:16px;background:linear-gradient(112deg,#17392f,#28634f);color:#fff;box-shadow:0 10px 25px rgba(25,65,47,.1);margin-bottom:20px}
    .page-hero h1{font:800 20px 'Manrope',sans-serif;margin:0 0 6px}.page-hero p{font-size:11px;color:#d1e1d6;margin:0;line-height:1.6}.hero-icon{width:48px;height:48px;border-radius:14px;background:rgba(255,255,255,.13);display:grid;place-items:center;font-size:20px;color:#f0d49a;flex:0 0 auto}
    .management-card{border:1px solid #e5ece8;border-radius:15px;background:#fff;box-shadow:0 5px 18px rgba(25,55,40,.04);overflow:hidden}
    .management-toolbar{display:flex;align-items:center;justify-content:space-between;gap:14px;padding:16px 18px;border-bottom:1px solid #edf1ee;flex-wrap:wrap}
    .filter-form{display:flex;align-items:center;gap:9px;flex:1;flex-wrap:wrap}.filter-control{min-width:155px;max-width:220px;height:38px;border:1px solid #e2eae4;border-radius:9px;padding:0 12px;font-size:11px;color:#4c5f54;background:#fbfcfb;outline:none}.filter-control:focus{border-color:#7fa68a;box-shadow:0 0 0 3px rgba(63,123,83,.1)}
    .btn-filter,.btn-create{height:38px;border-radius:9px;padding:0 14px;font-size:11px;font-weight:700;display:inline-flex;align-items:center;gap:7px;text-decoration:none!important}
    .btn-filter{border:1px solid #dce7df;background:#f7faf7;color:#456b51}.btn-create{background:#28634f;color:#fff;border:1px solid #28634f;box-shadow:0 4px 10px rgba(40,99,79,.15)}.btn-create:hover{background:#1d4c3a;color:#fff}
    .table-wrap{width:100%;overflow-x:auto}.user-table{width:100%;min-width:760px;margin:0;border-collapse:separate;border-spacing:0}
    .user-table thead th{padding:13px 17px;background:#f8faf8;border-bottom:1px solid #e9efeb;color:#84938a;font-size:9px;font-weight:800;letter-spacing:.8px;text-transform:uppercase;white-space:nowrap}
    .user-table tbody td{padding:13px 17px;border-bottom:1px solid #eff3f0;font-size:11px;color:#53645a;vertical-align:middle}.user-table tbody tr:last-child td{border-bottom:0}.user-table tbody tr:hover{background:#fbfdfb}
    .person-cell{display:flex;align-items:center;gap:10px;min-width:150px}.person-avatar{width:31px;height:31px;border-radius:10px;display:grid;place-items:center;background:#eaf2ec;color:#427653;font-size:11px;font-weight:800;flex:0 0 auto}.person-name{font-weight:800;color:#2c4035}.person-handle{font-size:9px;color:#99a59e;margin-top:3px}
    .branch-chip{display:inline-flex;align-items:center;gap:6px;padding:5px 9px;border-radius:7px;background:#f0f5f1;color:#55715d;font-size:10px;font-weight:700}.role-chip{font-size:10px;color:#6b7182;background:#f2f2f7;border-radius:7px;padding:5px 8px;font-weight:700}
    .state-chip{display:inline-flex;align-items:center;gap:6px;padding:5px 9px;border-radius:30px;font-size:9px;font-weight:800;text-transform:capitalize}.state-chip:before{content:"";width:5px;height:5px;border-radius:50%;background:currentColor}.state-active{background:#eaf5ed;color:#47845a}.state-inactive{background:#f8eeee;color:#ad6262}.state-pending{background:#fbf4e6;color:#a77b37}
    .btn-status{border:1px solid #dce7df;background:#fff;border-radius:8px;padding:7px 10px;color:#62746a;font-size:10px;font-weight:700;white-space:nowrap}.btn-status:hover{background:#f3f8f4;color:#28634f;border-color:#b9d0bf}
    .table-empty{padding:38px 15px!important;text-align:center;color:#99a59e!important}.table-empty i{display:block;font-size:24px;color:#c6d4ca;margin-bottom:9px}
    .pagination-wrap{padding:14px 18px;border-top:1px solid #edf1ee;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}.pagination-wrap .pagination{margin:0}.pagination-wrap .page-link{font-size:10px;border-color:#e7eee9;color:#52705b}
    @media(max-width:767px){.page-hero{padding:18px;align-items:flex-start}.page-hero h1{font-size:17px}.management-toolbar{align-items:stretch}.filter-form{width:100%}.filter-control{min-width:0;max-width:none;flex:1 1 140px}.btn-create{justify-content:center;width:100%}.pagination-wrap{align-items:flex-start}}
</style>
<div class="page-hero">
    <div><div style="font-size:9px;letter-spacing:1.5px;text-transform:uppercase;color:#d8bd85;font-weight:800;margin-bottom:8px"><i class="fas fa-users-cog me-1"></i> Manajemen akses</div><h1>Akun & keanggotaan cabang</h1><p>Kelola akun pengguna, penempatan cabang, peran, dan status akses dalam satu tempat.</p></div>
    <div class="hero-icon"><i class="fas fa-user-shield"></i></div>
</div>
<div class="management-card">
    <div class="management-toolbar">
        <form class="filter-form" method="GET" action="{{ route('pusat.pengguna.index') }}">
            <select name="cabang_id" class="filter-control"><option value="">Semua cabang</option>@foreach($daftar_cabang as $c)<option value="{{ $c->id }}" @selected(request('cabang_id')==$c->id)>{{ $c->nama_cabang }}</option>@endforeach</select>
            <select name="status" class="filter-control"><option value="">Semua status</option><option value="aktif" @selected(request('status')==='aktif')>Aktif</option><option value="nonaktif" @selected(request('status')==='nonaktif')>Nonaktif</option><option value="ditangguhkan" @selected(request('status')==='ditangguhkan')>Ditangguhkan</option></select>
            <button class="btn-filter" type="submit"><i class="fas fa-filter"></i> Filter</button>
        </form>
        <a href="{{ route('pusat.pengguna.create') }}" class="btn-create"><i class="fas fa-plus"></i> Buat akun cabang</a>
    </div>
    <div class="table-wrap">
        <table class="user-table">
            <thead><tr><th>Pengguna</th><th>Cabang</th><th>Peran</th><th>Status akses</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($pengguna_cabang as $m)
                @php($state = strtolower($m->status))
                <tr>
                    <td><div class="person-cell"><span class="person-avatar">{{ strtoupper(substr($m->pengguna?->name ?? '?',0,1)) }}</span><div><div class="person-name">{{ $m->pengguna?->name ?? 'Pengguna tidak tersedia' }}</div><div class="person-handle">{{ '@'.($m->pengguna?->username ?? '-') }}</div></div></div></td>
                    <td><span class="branch-chip"><i class="fas fa-building"></i>{{ $m->cabang?->nama_cabang ?? 'Cabang tidak tersedia' }}</span></td>
                    <td><span class="role-chip">{{ $m->peran_cabang }}</span></td>
                    <td><span class="state-chip {{ $state === 'aktif' ? 'state-active' : ($state === 'nonaktif' ? 'state-inactive' : 'state-pending') }}">{{ $m->status }}</span></td>
                    <td><form method="POST" action="{{ route('pusat.pengguna.status',$m) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="{{ $state === 'aktif' ? 'nonaktif' : 'aktif' }}"><button class="btn-status" type="submit"><i class="fas fa-exchange-alt me-1"></i> Ubah status</button></form></td>
                </tr>
            @empty
                <tr><td colspan="5" class="table-empty"><i class="far fa-folder-open"></i>Belum ada akun cabang yang sesuai dengan filter.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap"><span style="font-size:10px;color:#9aa69f">Menampilkan daftar akun dan keanggotaan cabang</span>{{ $pengguna_cabang->links() }}</div>
</div>
@endsection
