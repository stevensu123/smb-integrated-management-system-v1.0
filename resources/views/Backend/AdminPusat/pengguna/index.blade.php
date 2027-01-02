@extends('Backend.AdminPusat._layout')
@section('judul', $cabang_dipilih ? 'Pengguna · '.$cabang_dipilih->nama_cabang : 'Pengguna cabang')
@section('konten')
<style>
.uc-hero{display:flex;align-items:center;justify-content:space-between;gap:18px;padding:24px 26px;border-radius:18px;background:linear-gradient(115deg,#17191b,#292c30);color:#fff;margin-bottom:20px;box-shadow:0 12px 28px rgba(20,22,24,.13)}
.uc-eyebrow{font-size:9px;letter-spacing:1.6px;text-transform:uppercase;color:#d8c28f;font-weight:800;margin-bottom:8px}.uc-hero h1{font:800 23px 'Manrope',sans-serif;margin:0 0 7px;color:#fff!important;letter-spacing:-.45px;text-shadow:0 1px 2px rgba(0,0,0,.18)}.uc-hero p{font-size:11px;color:rgba(255,255,255,.88)!important;margin:0}.uc-hero-icon{width:50px;height:50px;display:grid;place-items:center;border-radius:15px;background:rgba(255,255,255,.1);color:#e7d3a5;font-size:20px;flex:0 0 auto;border:1px solid rgba(255,255,255,.1)}
.uc-panel{background:var(--surface,#fff);border:1px solid var(--line,#e7e7e7);border-radius:17px;overflow:hidden;box-shadow:0 7px 25px rgba(0,0,0,.035)}
.uc-panel-head{padding:20px 23px;border-bottom:1px solid var(--line,#e7e7e7);display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap}.uc-panel-head h2{font:800 16px 'Manrope',sans-serif;margin:0;color:var(--ink,#202124)}.uc-panel-head p{font-size:11px;color:var(--muted,#73777d);margin:5px 0 0}
.uc-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(285px,1fr));gap:16px;padding:21px}.uc-grid-datatable{display:block}.uc-grid-datatable table{margin:0!important;border:0!important}.uc-grid-datatable thead{display:none}.uc-grid-datatable tbody{display:grid;grid-template-columns:repeat(auto-fill,minmax(285px,1fr));gap:16px}.uc-grid-datatable tbody tr{display:block;min-width:0}.uc-grid-datatable tbody td{display:block;padding:0!important;border:0!important;background:transparent!important}.uc-grid-datatable .dataTables_wrapper{width:100%}.uc-grid-datatable .dataTables_info,.uc-grid-datatable .dataTables_paginate,.uc-grid-datatable .dataTables_length{padding:12px 0!important;font-size:10px!important}.uc-grid-datatable .dataTables_paginate .paginate_button{border-radius:8px!important}.uc-branch-status.inactive{color:#b34c4c}.uc-branch-status.inactive:before{background:#c66a6a}
.uc-branch{position:relative;display:flex;align-items:center;gap:15px;min-height:126px;padding:19px 18px;border:1px solid #e8ebe9;border-radius:16px;background:linear-gradient(145deg,#fff,#fbfcfb);color:var(--ink,#202124);text-decoration:none!important;transition:transform .2s,border-color .2s,box-shadow .2s;overflow:hidden}
.uc-branch:before{content:'';position:absolute;left:0;top:17px;bottom:17px;width:3px;border-radius:0 4px 4px 0;background:#b9c8bd;transition:background .2s}.uc-branch:hover{transform:translateY(-3px);border-color:#c8d5cc;box-shadow:0 13px 28px rgba(25,45,34,.09);color:var(--ink,#202124)}.uc-branch:hover:before{background:#343a36}
.uc-branch-icon{width:52px;height:52px;border-radius:15px;background:#f0f3f1;color:#343b36;display:grid;place-items:center;font-size:19px;flex:0 0 auto;border:1px solid #e7ece8}
.uc-branch-info{min-width:0;flex:1}.uc-branch-name{display:block;font-size:13px;font-weight:800;line-height:1.4;overflow-wrap:anywhere;color:#252a27}.uc-branch-code{display:block;font-size:10px;color:#8a938d;margin-top:5px}.uc-branch-status{display:inline-flex;align-items:center;gap:5px;margin-top:9px;font-size:9px;font-weight:700;color:#47765a}.uc-branch-status:before{content:'';width:6px;height:6px;border-radius:50%;background:#5b9b70}
.uc-branch-total{flex:0 0 auto;min-width:67px;text-align:center;padding:10px 9px;border-radius:12px;background:#f5f7f5;border:1px solid #edf0ed}.uc-count{display:block;font:800 23px 'Manrope',sans-serif;color:#252a27;line-height:1.1}.uc-count-label{display:block;font-size:8px;color:#7d8780;margin-top:4px;white-space:nowrap}.uc-arrow{color:#a0aaa3;font-size:11px;align-self:flex-start;margin-top:2px;transition:transform .2s,color .2s}.uc-branch:hover .uc-arrow{transform:translateX(3px);color:#303833}
.uc-toolbar{display:flex;align-items:center;gap:10px;flex-wrap:wrap;padding:16px 20px;border-bottom:1px solid var(--line,#e7e7e7)}.uc-search{height:40px;min-width:230px;flex:1;border:1px solid var(--line,#ddd);border-radius:10px;background:var(--surface-soft,#fafafa);color:var(--ink,#222);padding:0 13px;font-size:11px}.uc-select{height:40px;min-width:160px;border:1px solid var(--line,#ddd);border-radius:10px;background:var(--surface-soft,#fafafa);color:var(--ink,#222);padding:0 12px;font-size:11px}.uc-btn{height:40px;padding:0 16px;border-radius:11px;display:inline-flex;align-items:center;justify-content:center;gap:8px;font-size:11px;font-weight:800;text-decoration:none!important;white-space:nowrap;transition:transform .18s,box-shadow .18s,background .18s}.uc-btn-primary{background:linear-gradient(135deg,#e7d5a8,#d4bc83);border:1px solid #d4bc83;color:#292820;box-shadow:0 4px 12px rgba(166,139,82,.16)}.uc-btn-primary:hover{background:linear-gradient(135deg,#efdfb8,#d9c38f);color:#24231f;transform:translateY(-1px);box-shadow:0 7px 16px rgba(166,139,82,.22)}.uc-btn-outline{background:var(--surface,#fff);border:1px solid var(--line,#ddd);color:var(--ink,#333)}
.uc-table-wrap{overflow-x:auto}.uc-table{width:100%;min-width:760px;border-collapse:separate;border-spacing:0}.uc-table th{padding:14px 17px;background:var(--surface-soft,#f7f9f8);border-bottom:1px solid var(--line,#e7e7e7);font-size:9px;letter-spacing:.7px;text-transform:uppercase;color:var(--muted,#777);white-space:nowrap}.uc-table td{padding:14px 17px;border-bottom:1px solid var(--line,#eee);font-size:11px;color:var(--ink,#333);vertical-align:middle}.uc-table tr:last-child td{border-bottom:0}
.uc-person{display:flex;align-items:center;gap:10px}.uc-avatar{width:35px;height:35px;border-radius:11px;background:#eaf2ec;color:#28634f;display:grid;place-items:center;font-weight:800;flex:0 0 auto}.uc-person strong{display:block;font-size:11px}.uc-person small{display:block;color:var(--muted,#888);font-size:9px;margin-top:3px}.uc-pill{display:inline-flex;padding:6px 10px;border-radius:20px;background:#edf3ef;color:#416b50;font-size:9px;font-weight:800}.uc-status{display:inline-flex;align-items:center;gap:6px;padding:6px 10px;border-radius:20px;font-size:9px;font-weight:800;text-transform:capitalize}.uc-status:before{content:'';width:6px;height:6px;border-radius:50%;background:currentColor}.uc-status.active{background:#e8f6ed;color:#27804b}.uc-status.inactive{background:#fceeee;color:#b34c4c}.uc-status.other{background:#fff4df;color:#9a7025}.uc-action{border:1px solid var(--line,#ddd);background:var(--surface,#fff);color:var(--ink,#333);border-radius:8px;padding:7px 10px;font-size:10px;font-weight:700}
.uc-foot{padding:14px 20px;border-top:1px solid var(--line,#e7e7e7);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;font-size:10px;color:var(--muted,#888)}.uc-empty{padding:42px 18px!important;text-align:center;color:var(--muted,#888)!important}
@media(max-width:650px){.uc-grid{grid-template-columns:1fr;padding:14px}.uc-hero{padding:19px}.uc-hero h1{font-size:20px}.uc-toolbar>*{width:100%;min-width:0}.uc-panel-head{padding:17px}.uc-branch{min-height:116px;padding:16px}.uc-branch-total{min-width:60px}}
</style>

<div class="uc-hero">
    <div><div class="uc-eyebrow"><i class="fas fa-users-cog me-1"></i> Manajemen akses</div><h1 style="color:#fff!important">{{ $cabang_dipilih ? 'Pengguna '.$cabang_dipilih->nama_cabang : 'Pengguna Cabang' }}</h1><p style="color:rgba(255,255,255,.9)!important">{{ $cabang_dipilih ? 'Daftar akun dan status keanggotaan pada cabang yang dipilih.' : 'Pilih cabang untuk melihat dan mengelola seluruh akun penggunanya.' }}</p></div>
    <div class="uc-hero-icon"><i class="fas fa-user-shield"></i></div>
</div>

@if(!$cabang_dipilih)
    <section class="uc-panel">
        <div class="uc-panel-head"><div><h2>Daftar cabang</h2><p>Klik kartu cabang untuk membuka tabel pengguna pada cabang tersebut.</p></div><a class="uc-btn uc-btn-primary" href="{{ route('pusat.pengguna.create') }}"><i class="fas fa-plus"></i> Buat akun cabang</a></div>
        <div class="uc-toolbar">
            <input id="ucBranchSearch" class="uc-search" type="search" placeholder="Cari nama atau kode cabang...">
            <select id="ucBranchStatus" class="uc-select">
                <option value="">Semua status cabang</option>
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
            </select>
            <button id="ucBranchFilter" class="uc-btn uc-btn-outline" type="button"><i class="fas fa-filter"></i> Terapkan</button>
            <button id="ucBranchReset" class="uc-btn uc-btn-outline" type="button"><i class="fas fa-rotate-left"></i> Reset</button>
        </div>
        <div class="uc-grid uc-grid-datatable">
            <table id="ucBranchTable" class="table w-100"><thead><tr><th>Cabang</th></tr></thead><tbody></tbody></table>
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
@push('css')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
@endpush
@push('scripts')
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded',function(){
    if(!window.jQuery || !jQuery.fn.DataTable) return;
    const table=jQuery('#ucBranchTable').DataTable({
        processing:true,serverSide:true,searching:true,ordering:true,autoWidth:false,pageLength:9,
        lengthMenu:[[9,18,36],[9,18,36]],
        ajax:{url:@json(route('pusat.pengguna.data')),data:function(d){d.grid=1;d.status_cabang=document.getElementById('ucBranchStatus').value;}},
        columns:[{data:'card',name:'nama_cabang',orderable:true,searchable:true}],
        order:[[0,'asc']],
        language:{processing:'Memuat daftar cabang...',lengthMenu:'Tampilkan _MENU_ cabang',zeroRecords:'Cabang tidak ditemukan',info:'Menampilkan _START_–_END_ dari _TOTAL_ cabang',infoEmpty:'Belum ada cabang',infoFiltered:'(dari _MAX_ cabang)',paginate:{first:'Awal',last:'Akhir',next:'›',previous:'‹'},emptyTable:'Belum ada cabang terdaftar'},
        dom:'rt<"d-flex flex-wrap justify-content-between align-items-center gap-2 px-1 pt-3"lip>'
    });
    let timer;
    document.getElementById('ucBranchSearch').addEventListener('input',function(){clearTimeout(timer);const value=this.value;timer=setTimeout(()=>table.search(value).draw(),350);});
    document.getElementById('ucBranchFilter').addEventListener('click',()=>table.ajax.reload());
    document.getElementById('ucBranchStatus').addEventListener('change',()=>table.ajax.reload());
    document.getElementById('ucBranchReset').addEventListener('click',function(){document.getElementById('ucBranchSearch').value='';document.getElementById('ucBranchStatus').value='';table.search('').ajax.reload();});
});
</script>
@endpush

