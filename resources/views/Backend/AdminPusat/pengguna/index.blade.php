@extends('Backend.AdminPusat._layout')
@section('judul', $cabang_dipilih ? 'Pengguna · '.$cabang_dipilih->nama_cabang : 'Pengguna cabang')
@section('konten')
<style>
.uc-hero{display:flex;align-items:center;justify-content:space-between;gap:18px;padding:24px 26px;border-radius:18px;background:linear-gradient(115deg,#17191b,#292c30);color:#fff;margin-bottom:20px;box-shadow:0 12px 28px rgba(20,22,24,.13)}
.uc-eyebrow{font-size:9px;letter-spacing:1.6px;text-transform:uppercase;color:#d8c28f;font-weight:800;margin-bottom:8px}.uc-hero h1{font:800 23px 'Manrope',sans-serif;margin:0 0 7px;color:#fff!important;letter-spacing:-.45px;text-shadow:0 1px 2px rgba(0,0,0,.18)}.uc-hero p{font-size:11px;color:rgba(255,255,255,.88)!important;margin:0}.uc-hero-icon{width:50px;height:50px;display:grid;place-items:center;border-radius:15px;background:rgba(255,255,255,.1);color:#e7d3a5;font-size:20px;flex:0 0 auto;border:1px solid rgba(255,255,255,.1)}
.uc-panel{background:var(--surface,#fff);border:1px solid var(--line,#e7e7e7);border-radius:17px;overflow:hidden;box-shadow:0 7px 25px rgba(0,0,0,.035)}
.uc-panel-head{padding:20px 23px;border-bottom:1px solid var(--line,#e7e7e7);display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap}.uc-panel-head h2{font:800 16px 'Manrope',sans-serif;margin:0;color:var(--ink,#202124)}.uc-panel-head p{font-size:11px;color:var(--muted,#73777d);margin:5px 0 0}
.uc-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(285px,1fr));gap:16px;padding:21px}.uc-grid-datatable{display:block}.uc-grid-datatable table{margin:0!important;border:0!important}.uc-grid-datatable thead{display:none}.uc-grid-datatable tbody{display:grid;grid-template-columns:repeat(auto-fill,minmax(285px,1fr));gap:16px}.uc-grid-datatable tbody tr{display:block;min-width:0}.uc-grid-datatable tbody td{display:block;padding:0!important;border:0!important;background:transparent!important}.uc-grid-datatable .dataTables_wrapper{width:100%}.uc-grid-datatable .dataTables_wrapper>div:last-child{display:flex!important;align-items:center!important;justify-content:space-between!important;gap:14px!important;padding:18px 21px 20px!important;margin:0!important;border-top:1px solid #edf0ed}
.uc-grid-datatable .dataTables_info,.uc-grid-datatable .dataTables_paginate,.uc-grid-datatable .dataTables_length{padding:0!important;margin:0!important;font-size:11px!important;color:#7b837e!important;line-height:1.5}
.uc-grid-datatable .dataTables_length{display:flex;align-items:center;gap:7px;white-space:nowrap}
.uc-grid-datatable .dataTables_length label{display:flex;align-items:center;gap:7px;margin:0!important;color:#737c76!important;font-size:11px!important}
.uc-grid-datatable .dataTables_length select{height:37px!important;min-width:62px!important;border:1px solid #e2e7e3!important;border-radius:10px!important;background:#f8faf8!important;color:#252a27!important;padding:0 25px 0 11px!important;font-size:12px!important;box-shadow:none!important;outline:none!important}
.uc-grid-datatable .dataTables_length select:focus{border-color:#aebdb2!important;box-shadow:0 0 0 3px rgba(69,105,80,.09)!important}
.uc-grid-datatable .dataTables_info{flex:1;text-align:center!important;color:#858d87!important}
.uc-grid-datatable .dataTables_paginate{display:flex;align-items:center;justify-content:flex-end;gap:5px}
.uc-grid-datatable .dataTables_paginate .paginate_button{display:inline-flex!important;align-items:center!important;justify-content:center!important;min-width:36px!important;height:36px!important;margin:0 2px!important;padding:0 10px!important;border:1px solid #e6eae7!important;border-radius:10px!important;background:#fff!important;color:#58635b!important;font-size:12px!important;font-weight:700!important;line-height:1!important;box-shadow:none!important;transition:all .18s ease!important}
.uc-grid-datatable .dataTables_paginate .paginate_button.current,.uc-grid-datatable .dataTables_paginate .paginate_button.current:hover{background:#202522!important;border-color:#202522!important;color:#fff!important;box-shadow:0 4px 10px rgba(32,37,34,.16)!important}
.uc-grid-datatable .dataTables_paginate .paginate_button:hover{background:#f1f5f1!important;border-color:#d4ded6!important;color:#26372b!important}
.uc-grid-datatable .dataTables_paginate .paginate_button.disabled,.uc-grid-datatable .dataTables_paginate .paginate_button.disabled:hover{background:#f8f9f8!important;border-color:#eef0ee!important;color:#c1c7c2!important;cursor:default!important}
.uc-grid-datatable .dataTables_paginate .ellipsis{padding:0 5px;color:#9aa29c}
body[data-theme="dark"] .uc-grid-datatable .dataTables_wrapper>div:last-child{border-color:#303430}
body[data-theme="dark"] .uc-grid-datatable .dataTables_length select{background:#191d1a!important;border-color:#343b35!important;color:#f1f4f1!important}
body[data-theme="dark"] .uc-grid-datatable .dataTables_paginate .paginate_button{background:#171b18!important;border-color:#343b35!important;color:#dce4dd!important}
body[data-theme="dark"] .uc-grid-datatable .dataTables_paginate .paginate_button.current{background:#e8d5a8!important;border-color:#e8d5a8!important;color:#24251f!important}

/* Override Bootstrap DataTables pagination link defaults */
.uc-grid-datatable .dataTables_paginate .pagination{display:flex!important;align-items:center;gap:5px;margin:0!important}
.uc-grid-datatable .dataTables_paginate .pagination .page-item{margin:0!important}
.uc-grid-datatable .dataTables_paginate .pagination .page-link,
.uc-grid-datatable .dataTables_paginate .pagination .page-item .page-link{display:inline-flex!important;align-items:center!important;justify-content:center!important;min-width:36px!important;height:36px!important;padding:0 10px!important;border:1px solid #e6eae7!important;border-radius:10px!important;background:#fff!important;color:#58635b!important;font-size:12px!important;font-weight:700!important;line-height:1!important;box-shadow:none!important}
.uc-grid-datatable .dataTables_paginate .pagination .page-item.active .page-link,
.uc-grid-datatable .dataTables_paginate .pagination .page-item.active .page-link:hover,
.uc-grid-datatable .dataTables_paginate .pagination .page-link[aria-current="page"]{background:#202522!important;border-color:#202522!important;color:#fff!important}
.uc-grid-datatable .dataTables_paginate .pagination .page-link:hover{background:#f1f5f1!important;border-color:#d4ded6!important;color:#26372b!important}
.uc-grid-datatable .dataTables_paginate .pagination .page-item.disabled .page-link{background:#f8f9f8!important;border-color:#eef0ee!important;color:#c1c7c2!important}
body[data-theme="dark"] .uc-grid-datatable .dataTables_paginate .pagination .page-link{background:#171b18!important;border-color:#343b35!important;color:#dce4dd!important}
body[data-theme="dark"] .uc-grid-datatable .dataTables_paginate .pagination .page-item.active .page-link{background:#e8d5a8!important;border-color:#e8d5a8!important;color:#24251f!important}

@media(max-width:650px){.uc-grid-datatable .dataTables_wrapper>div:last-child{display:grid!important;grid-template-columns:1fr 1fr;gap:12px!important;padding:15px!important}.uc-grid-datatable .dataTables_info{grid-column:1/-1;grid-row:2;text-align:left!important}.uc-grid-datatable .dataTables_paginate{grid-column:1/-1;grid-row:3;justify-content:flex-start}.uc-grid-datatable .dataTables_length{grid-column:1/-1;grid-row:1}}.uc-branch-status.inactive{color:#b34c4c}.uc-branch-status.inactive:before{background:#c66a6a}
.uc-branch{position:relative;display:flex;align-items:center;gap:15px;min-height:126px;padding:19px 18px;border:1px solid #e8ebe9;border-radius:16px;background:linear-gradient(145deg,#fff,#fbfcfb);color:var(--ink,#202124);text-decoration:none!important;transition:transform .2s,border-color .2s,box-shadow .2s;overflow:hidden}
.uc-branch:before{content:'';position:absolute;left:0;top:17px;bottom:17px;width:3px;border-radius:0 4px 4px 0;background:#b9c8bd;transition:background .2s}.uc-branch:hover{transform:translateY(-3px);border-color:#c8d5cc;box-shadow:0 13px 28px rgba(25,45,34,.09);color:var(--ink,#202124)}.uc-branch:hover:before{background:#343a36}
.uc-branch-icon{width:52px;height:52px;border-radius:15px;background:#f0f3f1;color:#343b36;display:grid;place-items:center;font-size:19px;flex:0 0 auto;border:1px solid #e7ece8}
.uc-branch-info{min-width:0;flex:1}.uc-branch-name{display:block;font-size:13px;font-weight:800;line-height:1.4;overflow-wrap:anywhere;color:#252a27}.uc-branch-code{display:block;font-size:10px;color:#8a938d;margin-top:5px}.uc-branch-status{display:inline-flex;align-items:center;gap:5px;margin-top:9px;font-size:9px;font-weight:700;color:#47765a}.uc-branch-status:before{content:'';width:6px;height:6px;border-radius:50%;background:#5b9b70}
.uc-branch-total{flex:0 0 auto;min-width:67px;text-align:center;padding:10px 9px;border-radius:12px;background:#f5f7f5;border:1px solid #edf0ed}.uc-count{display:block;font:800 23px 'Manrope',sans-serif;color:#252a27;line-height:1.1}.uc-count-label{display:block;font-size:8px;color:#7d8780;margin-top:4px;white-space:nowrap}.uc-arrow{color:#a0aaa3;font-size:11px;align-self:flex-start;margin-top:2px;transition:transform .2s,color .2s}.uc-branch:hover .uc-arrow{transform:translateX(3px);color:#303833}
.uc-toolbar{display:flex;align-items:center;gap:10px;flex-wrap:wrap;padding:16px 20px;border-bottom:1px solid var(--line,#e7e7e7)}.uc-search{height:40px;min-width:230px;flex:1;border:1px solid var(--line,#ddd);border-radius:10px;background:var(--surface-soft,#fafafa);color:var(--ink,#222);padding:0 13px;font-size:11px}.uc-select{height:40px;min-width:160px;border:1px solid var(--line,#ddd);border-radius:10px;background:var(--surface-soft,#fafafa);color:var(--ink,#222);padding:0 12px;font-size:11px}.uc-btn{height:40px;padding:0 16px;border-radius:11px;display:inline-flex;align-items:center;justify-content:center;gap:8px;font-size:11px;font-weight:800;text-decoration:none!important;white-space:nowrap;transition:transform .18s,box-shadow .18s,background .18s}.uc-btn-primary{background:linear-gradient(135deg,#e7d5a8,#d4bc83);border:1px solid #d4bc83;color:#292820;box-shadow:0 4px 12px rgba(166,139,82,.16)}.uc-btn-primary:hover{background:linear-gradient(135deg,#efdfb8,#d9c38f);color:#24231f;transform:translateY(-1px);box-shadow:0 7px 16px rgba(166,139,82,.22)}.uc-btn-outline{background:var(--surface,#fff);border:1px solid var(--line,#ddd);color:var(--ink,#333)}
.uc-table-wrap{overflow-x:auto}.uc-table{width:100%;min-width:760px;border-collapse:separate;border-spacing:0}.uc-table th{padding:14px 17px;background:var(--surface-soft,#f7f9f8);border-bottom:1px solid var(--line,#e7e7e7);font-size:9px;letter-spacing:.7px;text-transform:uppercase;color:var(--muted,#777);white-space:nowrap}.uc-table td{padding:14px 17px;border-bottom:1px solid var(--line,#eee);font-size:11px;color:var(--ink,#333);vertical-align:middle}.uc-table tr:last-child td{border-bottom:0}
.uc-person{display:flex;align-items:center;gap:10px}.uc-avatar{width:35px;height:35px;border-radius:11px;background:#eaf2ec;color:#28634f;display:grid;place-items:center;font-weight:800;flex:0 0 auto}.uc-person strong{display:block;font-size:11px}.uc-person small{display:block;color:var(--muted,#888);font-size:9px;margin-top:3px}.uc-pill{display:inline-flex;padding:6px 10px;border-radius:20px;background:#edf3ef;color:#416b50;font-size:9px;font-weight:800}.uc-status{display:inline-flex;align-items:center;gap:6px;padding:6px 10px;border-radius:20px;font-size:9px;font-weight:800;text-transform:capitalize}.uc-status:before{content:'';width:6px;height:6px;border-radius:50%;background:currentColor}.uc-status.active{background:#e8f6ed;color:#27804b}.uc-status.inactive{background:#fceeee;color:#b34c4c}.uc-status.other{background:#fff4df;color:#9a7025}.uc-action{border:1px solid var(--line,#ddd);background:var(--surface,#fff);color:var(--ink,#333);border-radius:8px;padding:7px 10px;font-size:10px;font-weight:700}.uc-detail-modal{border:0;border-radius:20px;overflow:hidden;background:var(--surface,#fff);color:var(--ink,#252a27);box-shadow:0 24px 70px rgba(0,0,0,.22)}.uc-detail-modal .modal-header{padding:22px 25px;border-bottom:1px solid var(--line,#e7eae7)}.uc-detail-modal .modal-title{font-size:19px;font-weight:850;margin-top:5px}.uc-modal-kicker{font-size:9px;letter-spacing:1.5px;color:#a58b51;font-weight:850}.uc-detail-modal .modal-body{padding:22px 25px}.uc-modal-loading{padding:55px 10px;text-align:center;color:var(--muted,#888);font-size:12px}.uc-detail-tabs{display:flex;gap:6px;padding:5px;background:var(--surface-soft,#f4f6f4);border:1px solid var(--line,#e8ebe8);border-radius:12px;margin-bottom:19px}.uc-detail-tabs .nav-link{border:0;border-radius:9px;padding:10px 14px;color:var(--muted,#777);font-size:11px;font-weight:800}.uc-detail-tabs .nav-link.active{background:var(--surface,#fff);color:var(--ink,#202820);box-shadow:0 2px 8px rgba(0,0,0,.07)}.uc-detail-identity{display:flex;align-items:center;gap:14px;padding:16px;border:1px solid var(--line,#e8ebe8);border-radius:14px;margin-bottom:18px}.uc-detail-avatar{width:48px;height:48px;border-radius:15px;display:grid;place-items:center;background:#eaf1eb;color:#355b40;font-size:18px;font-weight:850}.uc-detail-identity strong{display:block;font-size:14px}.uc-detail-identity small{display:block;color:var(--muted,#888);font-size:10px;margin-top:4px}.uc-detail-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:11px}.uc-detail-item{padding:12px 13px;border:1px solid var(--line,#eceeec);border-radius:11px;background:var(--surface,#fff);min-width:0}.uc-detail-item small{display:block;color:var(--muted,#89908b);font-size:9px;margin-bottom:5px}.uc-detail-item strong{display:block;color:var(--ink,#252a27);font-size:11px;overflow-wrap:anywhere}.uc-modal-error{padding:30px 10px;text-align:center;color:#a33;font-size:12px}@media(max-width:575px){.uc-detail-modal .modal-header,.uc-detail-modal .modal-body{padding:16px}.uc-detail-grid{grid-template-columns:1fr}.uc-detail-tabs{overflow-x:auto}.uc-detail-tabs .nav-link{white-space:nowrap;padding:9px 11px}}
.uc-foot{padding:14px 20px;border-top:1px solid var(--line,#e7e7e7);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;font-size:10px;color:var(--muted,#888)}.uc-empty{padding:42px 18px!important;text-align:center;color:var(--muted,#888)!important}
@media(max-width:650px){.uc-grid{grid-template-columns:1fr;padding:14px}.uc-hero{padding:19px}.uc-hero h1{font-size:20px}.uc-toolbar>*{width:100%;min-width:0}.uc-panel-head{padding:17px}.uc-branch{min-height:116px;padding:16px}.uc-branch-total{min-width:60px}}
.uc-detail-overlay{position:fixed;inset:0;z-index:2500;display:none;align-items:center;justify-content:center;padding:24px;background:rgba(15,19,16,.58);backdrop-filter:blur(5px)}.uc-detail-overlay.is-open{display:flex}.uc-detail-dialog{width:min(920px,100%);max-height:min(760px,calc(100vh - 48px));display:flex;flex-direction:column;overflow:hidden;border-radius:22px;background:var(--surface,#fff);color:var(--ink,#252a27);box-shadow:0 28px 90px rgba(0,0,0,.28);animation:ucModalIn .2s ease-out}@keyframes ucModalIn{from{opacity:0;transform:translateY(12px) scale(.985)}to{opacity:1;transform:none}}.uc-detail-header{display:flex;align-items:center;justify-content:space-between;gap:15px;padding:22px 27px;border-bottom:1px solid var(--line,#e7eae7);background:linear-gradient(120deg,#fff,#f8faf8)}.uc-detail-header h2{font-size:20px;font-weight:850;margin:5px 0 3px;color:var(--ink,#222)}.uc-detail-header p{font-size:11px;color:var(--muted,#7b837d);margin:0}.uc-detail-close{width:37px;height:37px;border:1px solid var(--line,#e1e5e1);border-radius:11px;background:#fff;color:#525b54}.uc-detail-modal-body{padding:22px 26px;overflow:auto}.uc-modal-loading{padding:60px 10px;text-align:center;color:var(--muted,#888);font-size:12px}.uc-detail-layout{display:grid;grid-template-columns:205px minmax(0,1fr);gap:22px;min-height:350px}.uc-detail-sidebar{padding:8px;border:1px solid var(--line,#e8ebe8);border-radius:15px;background:var(--surface-soft,#f7f9f7)}.uc-detail-tab{width:100%;display:flex;align-items:center;gap:11px;padding:12px 13px;margin:2px 0;border:0;border-radius:10px;background:transparent;text-align:left;color:var(--muted,#727a74);font-size:11px;font-weight:750}.uc-detail-tab i{width:17px;text-align:center;font-size:13px}.uc-detail-tab.active{background:var(--surface,#fff);color:#2d5138;box-shadow:0 3px 12px rgba(25,45,30,.08)}.uc-detail-tab-panel{display:none}.uc-detail-tab-panel.active{display:block}.uc-detail-section-title{font-size:10px;font-weight:850;letter-spacing:1px;text-transform:uppercase;color:var(--muted,#7e8780);margin:3px 0 13px}.uc-detail-identity{display:flex;align-items:center;gap:13px;padding:15px;margin-bottom:17px;border:1px solid var(--line,#e8ebe8);border-radius:14px}.uc-detail-avatar{width:46px;height:46px;border-radius:14px;display:grid;place-items:center;background:#eaf1eb;color:#355b40;font-size:18px;font-weight:850}.uc-detail-identity strong{display:block;font-size:13px}.uc-detail-identity small{display:block;color:var(--muted,#888);font-size:10px;margin-top:4px}.uc-detail-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.uc-detail-item{padding:12px 13px;border:1px solid var(--line,#eceeec);border-radius:11px;background:var(--surface,#fff);min-width:0}.uc-detail-item small{display:block;color:var(--muted,#89908b);font-size:9px;margin-bottom:5px}.uc-detail-item strong{display:block;color:var(--ink,#252a27);font-size:11px;overflow-wrap:anywhere}.uc-modal-error{padding:35px 10px;text-align:center;color:#a33;font-size:12px}body.uc-modal-open{overflow:hidden}@media(max-width:650px){.uc-detail-overlay{padding:10px}.uc-detail-dialog{max-height:calc(100vh - 20px);border-radius:17px}.uc-detail-header{padding:17px}.uc-detail-modal-body{padding:14px}.uc-detail-layout{grid-template-columns:1fr;gap:13px}.uc-detail-sidebar{display:flex;overflow-x:auto;gap:5px}.uc-detail-tab{width:auto;white-space:nowrap;flex:0 0 auto}.uc-detail-grid{grid-template-columns:1fr}}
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
    <div class="uc-detail-overlay" id="ucUserDetailModal" aria-hidden="true"><section class="uc-detail-dialog" role="dialog" aria-modal="true" aria-labelledby="ucUserDetailTitle"><header class="uc-detail-header"><div><div class="uc-modal-kicker">MANAJEMEN AKSES · PROFIL PENGGUNA</div><h2 id="ucUserDetailTitle">Detail pengguna</h2><p>Ringkasan akun dan informasi keanggotaan.</p></div><button type="button" class="uc-detail-close" id="ucUserDetailClose" aria-label="Tutup"><i class="fas fa-times"></i></button></header><div class="uc-detail-modal-body" id="ucUserDetailContent"><div class="uc-modal-loading">Memuat informasi pengguna...</div></div></section></div>
    <section class="uc-panel">
        <div class="uc-panel-head">
            <div><h2><i class="fas fa-building me-2" style="color:#28634f"></i>{{ $cabang_dipilih->nama_cabang }}</h2><p>{{ $cabang_dipilih->kode_cabang }} · {{ $pengguna_cabang }} pengguna terdaftar</p></div>
            <div class="d-flex gap-2 flex-wrap"><a class="uc-btn uc-btn-outline" href="{{ route('pusat.pengguna.index') }}"><i class="fas fa-arrow-left"></i> Semua cabang</a><a class="uc-btn uc-btn-primary" href="{{ route('pusat.pengguna.create',['cabang_id'=>$cabang_dipilih->id]) }}"><i class="fas fa-plus"></i> Tambah pengguna</a></div>
        </div>
        <div class="uc-toolbar">
            <input id="ucUserSearch" class="uc-search" type="search" placeholder="Cari nama, username, atau email...">
            <select id="ucUserStatus" class="uc-select">
                <option value="">Semua status</option><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option><option value="ditangguhkan">Ditangguhkan</option>
            </select>
            <button id="ucUserReset" class="uc-btn uc-btn-outline" type="button"><i class="fas fa-rotate-left"></i> Reset</button>
        </div>
        <div class="uc-table-wrap">
            <table id="ucUserTable" class="uc-table w-100">
                <thead><tr><th>Pengguna</th><th>Peran</th><th>Status akses</th><th>Tanggal ditetapkan</th><th>Aksi</th></tr></thead>
                <tbody></tbody>
            </table>
        </div>
    </section>
@endif
@endsection
@push('css')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
@endpush
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded',function(){
    if(!window.jQuery || !jQuery.fn.DataTable) return;

    const branchTableElement=document.getElementById('ucBranchTable');
    if(branchTableElement){
        const table=jQuery(branchTableElement).DataTable({
            processing:true,serverSide:true,searching:true,ordering:true,autoWidth:false,pageLength:9,
            lengthMenu:[[9,18,36],[9,18,36]],
            ajax:{url:@json(route('pusat.pengguna.data')),data:function(d){
                d.grid=1;
                d.status_cabang=document.getElementById('ucBranchStatus').value;
            }},
            columns:[{data:'card',name:'nama_cabang',orderable:true,searchable:true}],
            order:[[0,'asc']],
            language:{processing:'Memuat daftar cabang...',lengthMenu:'Tampilkan _MENU_ cabang',zeroRecords:'Cabang tidak ditemukan',info:'Menampilkan _START_–_END_ dari _TOTAL_ cabang',infoEmpty:'Belum ada cabang',infoFiltered:'(dari _MAX_ cabang)',paginate:{first:'Awal',last:'Akhir',next:'›',previous:'‹'},emptyTable:'Belum ada cabang terdaftar'},
            dom:'rt<"d-flex flex-wrap justify-content-between align-items-center gap-2 px-1 pt-3"lip>'
        });
        let timer;
        document.getElementById('ucBranchSearch').addEventListener('input',function(){
            clearTimeout(timer);const value=this.value;timer=setTimeout(()=>table.search(value).draw(),350);
        });
        document.getElementById('ucBranchFilter').addEventListener('click',()=>table.ajax.reload());
        document.getElementById('ucBranchStatus').addEventListener('change',()=>table.ajax.reload());
        document.getElementById('ucBranchReset').addEventListener('click',function(){
            document.getElementById('ucBranchSearch').value='';
            document.getElementById('ucBranchStatus').value='';
            table.search('').ajax.reload();
        });
    }

    const userTableElement=document.getElementById('ucUserTable');
    if(userTableElement){
        const userTable=jQuery(userTableElement).DataTable({
            processing:true,serverSide:true,searching:true,ordering:false,autoWidth:false,pageLength:10,
            lengthMenu:[[10,25,50,100],[10,25,50,100]],
            ajax:{url:@json(route('pusat.pengguna.daftar-data')),data:function(d){
                d.users=1;
                d.cabang_id=@json($cabang_dipilih?->id);
                d.status=document.getElementById('ucUserStatus').value;
            }},
            columns:[
                {data:'pengguna_html',name:'pengguna_html',orderable:false,searchable:false},
                {data:'peran_html',name:'peran_html',orderable:false,searchable:false},
                {data:'status_html',name:'status_html',orderable:false,searchable:false},
                {data:'tanggal_html',name:'tanggal_html',orderable:false,searchable:false},
                {data:'aksi_html',name:'aksi_html',orderable:false,searchable:false}
            ],
            language:{processing:'Memuat pengguna...',lengthMenu:'Tampilkan _MENU_ pengguna',zeroRecords:'Pengguna tidak ditemukan',info:'Menampilkan _START_–_END_ dari _TOTAL_ pengguna',infoEmpty:'Belum ada pengguna',infoFiltered:'(dari _MAX_ pengguna)',paginate:{first:'Awal',last:'Akhir',next:'›',previous:'‹'},emptyTable:'Belum ada pengguna pada cabang ini'},
            dom:'rt<"d-flex flex-wrap justify-content-between align-items-center gap-2 px-3 py-3"lip>'
        });
        let userTimer;
        document.getElementById('ucUserSearch').addEventListener('input',function(){
            clearTimeout(userTimer);const value=this.value;userTimer=setTimeout(()=>userTable.search(value).draw(),350);
        });
        document.getElementById('ucUserStatus').addEventListener('change',()=>userTable.ajax.reload());
        document.getElementById('ucUserReset').addEventListener('click',function(){
            document.getElementById('ucUserSearch').value='';
            document.getElementById('ucUserStatus').value='';
            userTable.search('').ajax.reload();
        });
    }

    const detailModalElement=document.getElementById('ucUserDetailModal');
    const detailClose=document.getElementById('ucUserDetailClose');
    function closeUserDetail(){if(!detailModalElement)return;detailModalElement.classList.remove('is-open');detailModalElement.setAttribute('aria-hidden','true');document.body.classList.remove('uc-modal-open');}
    if(detailModalElement){
        document.addEventListener('click',async function(event){
            const trigger=event.target.closest('.uc-open-user-detail');
            if(!trigger)return;
            const target=document.getElementById('ucUserDetailContent');
            target.innerHTML='<div class="uc-modal-loading"><span class="spinner-border spinner-border-sm"></span> Memuat informasi pengguna...</div>';
            detailModalElement.classList.add('is-open');detailModalElement.setAttribute('aria-hidden','false');document.body.classList.add('uc-modal-open');
            try{const response=await fetch(trigger.dataset.detailUrl,{headers:{'X-Requested-With':'XMLHttpRequest','Accept':'text/html'}});if(!response.ok)throw new Error();target.innerHTML=await response.text();}
            catch(error){target.innerHTML='<div class="uc-modal-error">Informasi pengguna gagal dimuat. Silakan coba kembali.</div>';}
        });
        detailClose?.addEventListener('click',closeUserDetail);
        detailModalElement.addEventListener('click',event=>{if(event.target===detailModalElement)closeUserDetail();});
        document.addEventListener('keydown',event=>{if(event.key==='Escape')closeUserDetail();});
        detailModalElement.addEventListener('click',event=>{
            const tab=event.target.closest('[data-detail-tab]');if(!tab)return;
            const layout=tab.closest('.uc-detail-layout');if(!layout)return;
            layout.querySelectorAll('[data-detail-tab]').forEach(item=>item.classList.toggle('active',item===tab));
            layout.querySelectorAll('[data-detail-panel]').forEach(panel=>panel.classList.toggle('active',panel.dataset.detailPanel===tab.dataset.detailTab));
        });
    }

    document.addEventListener('submit',function(event){
        const form=event.target.closest('.uc-delete-user-form');
        if(!form)return;
        event.preventDefault();
        const nama=form.dataset.userName||'Pengguna';
        const peran=form.dataset.userRole||'—';
        if(!window.Swal){if(window.confirm('Hapus akun '+nama+' ('+peran+')? Tindakan ini tidak dapat dibatalkan.'))form.submit();return;}
        Swal.fire({
            title:'Hapus pengguna?',
            html:'Akun <strong>'+nama.replace(/[&<>"]/g,function(ch){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[ch];})+'</strong><br><span style="font-size:12px;color:#777">Peran: '+peran.replace(/[&<>"]/g,function(ch){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[ch];})+'</span><br><br>Data akun ini akan dihapus secara permanen.',
            icon:'warning',showCancelButton:true,confirmButtonText:'Ya, hapus pengguna',cancelButtonText:'Batal',
            confirmButtonColor:'#b42318',cancelButtonColor:'#6b7280',reverseButtons:true,focusCancel:true
        }).then(result=>{if(result.isConfirmed)form.submit();});
    });
});
</script>
@endpush

