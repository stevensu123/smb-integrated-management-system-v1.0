@extends('Backend.AdminPusat._layout')
@section('judul', $cabang_dipilih ? 'Pengguna · '.$cabang_dipilih->nama_cabang : 'Pengguna cabang')
@section('konten')
<style>
    .uc-hero{display:flex;align-items:center;justify-content:space-between;gap:18px;padding:22px 25px;border-radius:16px;background:linear-gradient(115deg,#123d31,#126b55);color:#fff;margin-bottom:20px;box-shadow:0 10px 28px rgba(18,75,55,.12)}
    .uc-eyebrow{font-size:9px;letter-spacing:1.5px;text-transform:uppercase;color:#d7c18c;font-weight:800;margin-bottom:7px}.uc-hero h1{font:800 21px 'Manrope',sans-serif;margin:0 0 5px}.uc-hero p{font-size:11px;color:#d7e7df;margin:0}.uc-hero-icon{width:48px;height:48px;display:grid;place-items:center;border-radius:14px;background:#ffffff20;color:#f3d79c;font-size:20px;flex:0 0 auto}
    .uc-panel{background:var(--surface,#fff);border:1px solid var(--line,#e7e7e7);border-radius:16px;overflow:hidden;box-shadow:0 5px 20px rgba(0,0,0,.035)}
    .uc-panel-head{padding:20px 22px;border-bottom:1px solid var(--line,#e7e7e7);display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap}.uc-panel-head h2{font:800 16px 'Manrope',sans-serif;margin:0;color:var(--ink,#202124)}.uc-panel-head p{font-size:11px;color:var(--muted,#73777d);margin:5px 0 0}
    .uc-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;padding:20px}
    .uc-branch{display:flex;align-items:center;gap:14px;min-height:112px;padding:18px;border:1px solid var(--line,#e7e7e7);border-radius:14px;background:var(--surface,#fff);color:var(--ink,#202124);text-decoration:none!important;transition:transform .18s,border-color .18s,box-shadow .18s}
    .uc-branch:hover{transform:translateY(-3px);border-color:#9bbca6;box-shadow:0 10px 24px rgba(24,75,48,.09);color:var(--ink,#202124)}
    .uc-branch-icon{width:48px;height:48px;border-radius:13px;background:#eaf4ee;color:#28634f;display:grid;place-items:center;font-size:19px;flex:0 0 auto}
    .uc-branch-info{min-width:0;flex:1}.uc-branch-name{font-size:13px;font-weight:800;line-height:1.35;overflow-wrap:anywhere}.uc-branch-code{font-size:10px;color:var(--muted,#858e88);margin-top:4px}.uc-count{font:800 25px 'Manrope',sans-serif;color:#28634f;line-height:1}.uc-count-label{font-size:9px;color:var(--muted,#858e88);margin-top:5px}.uc-arrow{color:#9aa69f;font-size:12px;align-self:flex-start}
    .uc-toolbar{display:flex;align-items:center;gap:10px;flex-wrap:wrap;padding:16px 20px;border-bottom:1px solid var(--line,#e7e7e7)}.uc-search{height:40px;min-width:230px;flex:1;border:1px solid var(--line,#ddd);border-radius:10px;background:var(--surface-soft,#fafafa);color:var(--ink,#222);padding:0 13px;font-size:11px}.uc-select{height:40px;min-width:160px;border:1px solid var(--line,#ddd);border-radius:10px;background:var(--surface-soft,#fafafa);color:var(--ink,#222);padding:0 12px;font-size:11px}.uc-btn{height:40px;padding:0 15px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;gap:8px;font-size:11px;font-weight:800;text-decoration:none!important;white-space:nowrap}.uc-btn-primary{background:#087de2;border:1px solid #087de2;color:#fff}.uc-btn-outline{background:var(--surface,#fff);border:1px solid var(--line,#ddd);color:var(--ink,#333)}
    .uc-table-wrap{overflow-x:auto}.uc-table{width:100%;min-width:760px;border-collapse:separate;border-spacing:0}.uc-table th{padding:14px 17px;background:var(--surface-soft,#f7f9f8);border-bottom:1px solid var(--line,#e7e7e7);font-size:9px;letter-spacing:.7px;text-transform:uppercase;color:var(--muted,#777);white-space:nowrap}.uc-table td{padding:14px 17px;border-bottom:1px solid var(--line,#eee);font-size:11px;color:var(--ink,#333);vertical-align:middle}.uc-table tr:last-child td{border-bottom:0}
    .uc-person{display:flex;align-items:center;gap:10px}.uc-avatar{width:35px;height:35px;border-radius:11px;background:#eaf2ec;color:#28634f;display:grid;place-items:center;font-weight:800;flex:0 0 auto}.uc-person strong{display:block;font-size:11px}.uc-person small{display:block;color:var(--muted,#888);font-size:9px;margin-top:3px}.uc-pill{display:inline-flex;padding:6px 10px;border-radius:20px;background:#edf3ef;color:#416b50;font-size:9px;font-weight:800}.uc-status{display:inline-flex;align-items:center;gap:6px;padding:6px 10px;border-radius:20px;font-size:9px;font-weight:800;text-transform:capitalize}.uc-status:before{content:'';width:6px;height:6px;border-radius:50%;background:currentColor}.uc-status.active{background:#e8f6ed;color:#27804b}.uc-status.inactive{background:#fceeee;color:#b34c4c}.uc-status.other{background:#fff4df;color:#9a7025}.uc-action{border:1px solid var(--line,#ddd);background:var(--surface,#fff);color:var(--ink,#333);border-radius:8px;padding:7px 10px;font-size:10px;font-weight:700}
    .uc-foot{padding:14px 20px;border-top:1px solid var(--line,#e7e7e7);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;font-size:10px;color:var(--muted,#888)}.uc-empty{padding:42px 18px!important;text-align:center;color:var(--muted,#888)!important}
    @media(max-width:1100px){.uc-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:600px){.uc-grid{grid-template-columns:1fr;padding:14px}.uc-hero{padding:18px}.uc-hero h1{font-size:18px}.uc-toolbar>*{width:100%;min-width:0}.uc-panel-head{padding:17px}}
</style>

<div class="uc-hero">
    <div><div class="uc-eyebrow"><i class="fas fa-users-cog me-1"></i> Manajemen akses</div><h1>{{ $cabang_dipilih ? 'Pengguna '.$cabang_dipilih->nama_cabang : 'Pengguna Cabang' }}</h1><p>{{ $cabang_dipilih ? 'Daftar akun dan status keanggotaan pada cabang yang dipilih.' : 'Pilih cabang untuk melihat dan mengelola seluruh akun penggunanya.' }}</p></div>
    <div class="uc-hero-icon"><i class="fas fa-user-shield"></i></div>
</div>

@if(!$cabang_dipilih)
    <section class="uc-panel">
        <div class="uc-panel-head"><div><h2>Daftar cabang</h2><p>Klik kartu cabang untuk membuka tabel pengguna pada cabang tersebut.</p></div><a class="uc-btn uc-btn-primary" href="{{ route('pusat.pengguna.create') }}"><i class="fas fa-plus"></i> Buat akun cabang</a></div>
        <div class="uc-grid">
            @forelse($daftar_cabang as $cabang)
                <a class="uc-branch" href="{{ route('pusat.pengguna.index',['cabang_id'=>$cabang->id]) }}">
                    <span class="uc-branch-icon"><i class="fas fa-building"></i></span>
                    <span class="uc-branch-info"><span class="uc-branch-name">{{ $cabang->nama_cabang }}</span><span class="uc-branch-code">{{ $cabang->kode_cabang }} · {{ ucfirst($cabang->status) }}</span></span>
                    <span><span class="uc-count">{{ $cabang->total_pengguna }}</span><span class="uc-count-label">Total pengguna</span></span>
                    <i class="fas fa-chevron-right uc-arrow"></i>
                </a>
            @empty
                <div class="uc-empty">Belum ada cabang yang terdaftar.</div>
            @endforelse
        </div>
    </section>
@else
    <section class="uc-panel">
        <div class="uc-panel-head">
            <div><h2><i class="fas fa-building me-2" style="color:#28634f"></i>{{ $cabang_dipilih->nama_cabang }}</h2><p>{{ $cabang_dipilih->kode_cabang }} · {{ $pengguna_cabang->total() }} pengguna sesuai filter</p></div>
            <div class="d-flex gap-2 flex-wrap"><a class="uc-btn uc-btn-outline" href="{{ route('pusat.pengguna.index') }}"><i class="fas fa-arrow-left"></i> Semua cabang</a><a class="uc-btn uc-btn-primary" href="{{ route('pusat.pengguna.create',['cabang_id'=>$cabang_dipilih->id]) }}"><i class="fas fa-plus"></i> Tambah pengguna</a></div>
        </div>
        <form class="uc-toolbar" method="GET" action="{{ route('pusat.pengguna.index') }}">
            <input type="hidden" name="cabang_id" value="{{ $cabang_dipilih->id }}">
            <input class="uc-search" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, username, atau email...">
            <select class="uc-select" name="status"><option value="">Semua status</option><option value="aktif" @selected(request('status')==='aktif')>Aktif</option><option value="nonaktif" @selected(request('status')==='nonaktif')>Nonaktif</option><option value="ditangguhkan" @selected(request('status')==='ditangguhkan')>Ditangguhkan</option></select>
            <button class="uc-btn uc-btn-outline" type="submit"><i class="fas fa-filter"></i> Filter</button>
        </form>
        <div class="uc-table-wrap"><table class="uc-table">
            <thead><tr><th>Pengguna</th><th>Peran</th><th>Status akses</th><th>Tanggal ditetapkan</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($pengguna_cabang as $anggota)
                @php($state = strtolower($anggota->status))
                <tr>
                    <td><div class="uc-person"><span class="uc-avatar">{{ strtoupper(substr($anggota->pengguna?->name ?? '?',0,1)) }}</span><span><strong>{{ $anggota->pengguna?->name ?? 'Pengguna tidak tersedia' }}</strong><small>{{ '@'.($anggota->pengguna?->username ?? '-') }} · {{ $anggota->pengguna?->email ?? 'Email tidak tersedia' }}</small></span></div></td>
                    <td><span class="uc-pill">{{ $anggota->peran_cabang }}</span></td>
                    <td><span class="uc-status {{ $state==='aktif'?'active':($state==='nonaktif'?'inactive':'other') }}">{{ $anggota->status }}</span></td>
                    <td>{{ $anggota->ditetapkan_pada?->format('d/m/Y') ?? '—' }}</td>
                    <td><form method="POST" action="{{ route('pusat.pengguna.status',$anggota) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="{{ $state==='aktif'?'nonaktif':'aktif' }}"><button class="uc-action" type="submit"><i class="fas fa-exchange-alt me-1"></i> {{ $state==='aktif'?'Nonaktifkan':'Aktifkan' }}</button></form></td>
                </tr>
            @empty
                <tr><td colspan="5" class="uc-empty">Belum ada pengguna pada cabang ini atau tidak ada hasil yang cocok.</td></tr>
            @endforelse
            </tbody>
        </table></div>
        <div class="uc-foot"><span>Menampilkan {{ $pengguna_cabang->firstItem() ?? 0 }}–{{ $pengguna_cabang->lastItem() ?? 0 }} dari {{ $pengguna_cabang->total() }} pengguna</span>{{ $pengguna_cabang->links('pagination::bootstrap-5') }}</div>
    </section>
@endif
@endsection
