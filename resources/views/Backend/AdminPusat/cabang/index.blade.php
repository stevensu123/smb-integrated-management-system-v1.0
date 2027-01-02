@extends('Backend.AdminPusat._layout')
@section('judul','Pengelolaan SMB Cabang')
@section('keterangan','Data induk, status operasional, dan identitas setiap cabang.')
@section('konten')
<style>
.branch-page{display:grid;gap:18px;color:#17191d}
.branch-table-card{background:var(--surface);border:1px solid var(--line);border-radius:18px;overflow:hidden;box-shadow:0 10px 30px rgba(20,30,50,.055)}
.branch-heading{display:grid;grid-template-columns:minmax(250px,.95fr) minmax(0,2.05fr);align-items:center;gap:24px;padding:22px 24px;border-bottom:1px solid var(--line);background:var(--surface)}
.branch-heading-main{display:flex;align-items:center;gap:16px;min-width:0}
.branch-heading-icon{width:62px;height:62px;display:grid;place-items:center;border-radius:17px;background:#e8f3ff;color:#1769d2;font-size:26px;flex:0 0 auto}
.branch-heading h1{font:800 25px Manrope,sans-serif;letter-spacing:-.6px;margin:0;color:var(--ink);line-height:1.2}
.branch-heading p{margin:7px 0 0;color:var(--muted);font-size:13px;line-height:1.5;max-width:290px}
.branch-summary{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;min-width:0}
.branch-stat{display:flex;align-items:center;gap:10px;min-width:0;padding:12px 11px;border:1px solid var(--line);border-radius:14px;background:var(--surface);box-shadow:0 3px 10px rgba(20,30,50,.025);min-height:70px}
.branch-stat-icon{width:40px;height:40px;display:grid;place-items:center;border-radius:12px;background:#e8f3ff;color:#1769d2;font-size:16px;flex:0 0 40px}
.branch-stat:nth-child(2) .branch-stat-icon{background:#ffeaed;color:#dc3545}.branch-stat:nth-child(3) .branch-stat-icon{background:#e8f1ff;color:#1769d2}.branch-stat:nth-child(4) .branch-stat-icon{background:#f2eaff;color:#8246c5}
.branch-stat strong{display:block;font:800 22px Manrope,sans-serif;color:var(--ink);line-height:1.05}.branch-stat small{display:block;color:var(--muted);font-size:11px;margin-top:5px;line-height:1.25;white-space:normal}
.branch-toolbar{display:grid;grid-template-columns:minmax(205px,1.45fr) minmax(130px,.78fr) minmax(155px,1fr) 86px minmax(145px,.9fr) 104px;align-items:center;gap:8px;padding:17px 24px;border-bottom:1px solid var(--line);width:100%;box-sizing:border-box}
.branch-search{position:relative;min-width:0;width:100%}.branch-search i{position:absolute;left:15px;top:50%;transform:translateY(-50%);color:#626b78;font-size:15px;z-index:2;pointer-events:none}.branch-toolbar .form-control,.branch-toolbar .form-select{height:46px;width:100%;min-width:0;max-width:100%;box-sizing:border-box;border:1px solid #dfe3e9;border-radius:11px;background-color:#fff;color:#252a32;font-size:13px;box-shadow:none;padding:0 12px;overflow:hidden;text-overflow:ellipsis}.branch-toolbar .branch-search input{padding-left:42px!important;padding-right:12px!important}.branch-toolbar .form-select{appearance:none;-webkit-appearance:none;padding-right:34px!important;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23545d69' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 12px center;background-size:14px}.branch-toolbar .form-select:focus{border-color:#1683ed;box-shadow:0 0 0 3px rgba(22,131,237,.12);background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%230879ed' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 15 6-6 6 6'/%3E%3C/svg%3E")}.branch-toolbar .btn{height:46px;min-width:0;width:100%;display:inline-flex;align-items:center;justify-content:center;gap:7px;border-radius:11px;padding:0 10px;font-size:12px;font-weight:700;white-space:nowrap;box-sizing:border-box}.branch-toolbar .btn-filter{border:1.5px solid #0879ed;color:#0879ed;background:#fff}.branch-toolbar .btn-add{grid-column:5;grid-row:1;justify-self:stretch;margin:0;background:#0879ed;border-color:#0879ed}.branch-toolbar .btn-export{grid-column:6;grid-row:1;justify-self:stretch;background:#fff;border:1px solid #dfe3e9;color:#252a32}.branch-toolbar #branchFilter{grid-column:4;grid-row:1}
.branch-table-wrap{padding:0 24px;overflow-x:auto}.branch-table{width:100%!important;min-width:850px;border-collapse:separate!important;border-spacing:0 0!important;margin:0!important;color:var(--ink)!important}
.branch-table thead th{padding:18px 13px!important;background:#f7f8fa!important;color:#242a33!important;border-top:1px solid #e9edf2!important;border-bottom:1px solid #e9edf2!important;font-size:12px!important;font-weight:800!important;white-space:nowrap}
.branch-table thead th:first-child{border-radius:12px 0 0 0}.branch-table thead th:last-child{border-radius:0 12px 0 0}
.branch-table tbody td{padding:19px 13px!important;vertical-align:middle!important;border-bottom:1px solid #edf0f4!important;background:var(--surface)!important;font-size:13px;color:var(--ink)!important}
.branch-table tbody tr:hover td{background:#fafcff!important}
.branch-check{width:17px;height:17px;accent-color:#0879ed;cursor:pointer}
.branch-cell{display:flex;align-items:center;gap:12px;min-width:185px}.branch-avatar{width:48px;height:48px;border-radius:13px;background:#f3eaff;color:#7c3fc2;display:grid;place-items:center;flex:0 0 48px;font-size:18px}.branch-cell strong{display:block;font-size:14px;font-weight:800;color:var(--ink)}.branch-cell small{display:block;color:var(--muted);font-size:12px;margin-top:4px}
.slug-pill{display:inline-flex;padding:7px 12px;border-radius:22px;background:#e8f1ff;color:#1769c2;font-size:12px;font-weight:800}.account-count{font-weight:800;color:var(--ink);white-space:nowrap}.account-count i{color:#566273;margin-right:7px}
.status-pill{display:inline-flex;align-items:center;gap:8px;padding:8px 13px;border-radius:30px;font-size:12px;font-weight:800;white-space:nowrap}.status-pill>span{width:8px;height:8px;border-radius:50%;background:currentColor}.status-pill.active{background:#e6f8ee;color:#13834a}.status-pill.inactive{background:#fff0e8;color:#b65a21}
.table-actions{display:flex;align-items:center;gap:8px;white-space:nowrap}.table-actions form{margin:0}.table-action{width:42px;height:42px;border:1px solid #dfe3e9;border-radius:11px;background:#fff;color:#4d5968;display:grid;place-items:center;text-decoration:none;font-size:15px}.table-action.edit{color:#0879ed;border-color:#b9d8ff}.table-action.delete{color:#dc3545;border-color:#ffd0d4}.table-action:hover{background:#f5f8fc;transform:translateY(-1px)}
.branch-table-footer{display:flex;align-items:center;justify-content:space-between;gap:15px;padding:19px 24px 22px;border-top:1px solid #edf0f4;color:#424b57;font-size:13px}
.dataTables_wrapper .dataTables_length,.dataTables_wrapper .dataTables_info{color:#4b5563!important;font-size:13px!important;padding-top:0!important}.dataTables_wrapper .dataTables_length select{height:42px;border:1px solid #dfe3e9;border-radius:10px;padding:5px 25px 5px 10px;background:#fff;color:#20242b;margin:0 7px}
.dataTables_wrapper .dataTables_paginate{padding-top:0!important}.dataTables_wrapper .dataTables_paginate .paginate_button{min-width:42px;height:42px;line-height:26px;border:1px solid #dfe3e9!important;border-radius:10px!important;margin:0 3px!important;color:#303744!important;background:#fff!important}.dataTables_wrapper .dataTables_paginate .paginate_button.current{background:#0879ed!important;color:#fff!important;border-color:#0879ed!important}.dataTables_wrapper .dataTables_paginate .paginate_button:hover{background:#edf5ff!important;color:#0879ed!important;border-color:#b9d8ff!important}
.dataTables_wrapper .dataTables_processing{background:var(--surface)!important;color:var(--ink)!important;border:1px solid var(--line)!important;border-radius:10px;box-shadow:0 5px 18px rgba(0,0,0,.1)}
body[data-theme="dark"] .branch-table-card,body[data-theme="dark"] .branch-heading,body[data-theme="dark"] .branch-stat{background:#101010;border-color:#292929}body[data-theme="dark"] .branch-heading h1,body[data-theme="dark"] .branch-stat strong{color:#f5f5f5}body[data-theme="dark"] .branch-toolbar .form-control,body[data-theme="dark"] .branch-toolbar .form-select,body[data-theme="dark"] .branch-toolbar .btn-export{background:#181818;color:#f5f5f5;border-color:#333}body[data-theme="dark"] .branch-table thead th{background:#181818!important;color:#eee!important;border-color:#333!important}body[data-theme="dark"] .branch-table tbody td{background:#101010!important;color:#eee!important;border-color:#292929!important}body[data-theme="dark"] .branch-table tbody tr:hover td{background:#191919!important}body[data-theme="dark"] .dataTables_wrapper .dataTables_length select,body[data-theme="dark"] .dataTables_wrapper .paginate_button{background:#181818!important;color:#eee!important;border-color:#333!important}
@media(max-width:1200px){.branch-heading{grid-template-columns:1fr;gap:16px}.branch-summary{grid-template-columns:repeat(4,minmax(0,1fr))}}
@media(max-width:1100px){.branch-toolbar{grid-template-columns:minmax(190px,1.4fr) minmax(125px,.8fr) minmax(145px,1fr) 82px;}.branch-toolbar .btn-add{grid-column:3;grid-row:2}.branch-toolbar .btn-export{grid-column:4;grid-row:2}.branch-toolbar #branchFilter{grid-column:4;grid-row:1}}
@media(max-width:850px){.branch-toolbar{grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:10px}.branch-search{grid-column:1/-1}.branch-toolbar .form-select,.branch-toolbar #branchFilter{grid-column:auto;grid-row:auto}.branch-toolbar .btn-add{grid-column:1;grid-row:auto;justify-self:stretch}.branch-toolbar .btn-export{grid-column:2;grid-row:auto;justify-self:stretch}.branch-summary{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:575px){.branch-heading{padding:17px}.branch-heading-main{align-items:flex-start}.branch-heading-icon{width:48px;height:48px;font-size:20px}.branch-heading h1{font-size:21px}.branch-toolbar{padding:14px;grid-template-columns:1fr}.branch-search,.branch-toolbar .form-select,.branch-toolbar #branchFilter,.branch-toolbar .btn-add,.branch-toolbar .btn-export{grid-column:1;grid-row:auto;width:100%;justify-self:stretch}.branch-table-wrap{padding:0 10px}.branch-table-footer{align-items:flex-start;flex-direction:column;padding:16px}.branch-stat{padding:10px}.branch-stat-icon{width:34px;height:34px;flex-basis:34px}}
.bc-detail-overlay{position:fixed;inset:0;z-index:2600;display:none;align-items:center;justify-content:center;padding:24px;background:rgba(15,19,16,.58);backdrop-filter:blur(5px)}.bc-detail-overlay.is-open{display:flex}.bc-detail-dialog{width:min(940px,100%);max-height:min(780px,calc(100vh - 48px));display:flex;flex-direction:column;overflow:hidden;border-radius:22px;background:var(--surface,#fff);color:var(--ink,#252a32);box-shadow:0 28px 90px rgba(0,0,0,.28);animation:bcModalIn .2s ease-out}@keyframes bcModalIn{from{opacity:0;transform:translateY(12px) scale(.985)}to{opacity:1;transform:none}}.bc-detail-header{display:flex;align-items:center;justify-content:space-between;gap:15px;padding:22px 27px;border-bottom:1px solid var(--line,#e7eae7);background:linear-gradient(120deg,#fff,#f8faf8)}.bc-detail-header h2{font-size:20px;font-weight:850;margin:5px 0 3px;color:var(--ink,#222)}.bc-detail-header p{font-size:11px;color:var(--muted,#7b837d);margin:0}.bc-detail-kicker{font-size:9px;letter-spacing:1.5px;color:#a58b51;font-weight:850}.bc-detail-close{width:38px;height:38px;border:1px solid var(--line,#e1e5e1);border-radius:11px;background:#fff;color:#525b54}.bc-detail-body{padding:22px 26px;overflow:auto}.bc-detail-loading{padding:60px 10px;text-align:center;color:var(--muted,#888);font-size:12px}.bc-detail-layout{display:grid;grid-template-columns:210px minmax(0,1fr);gap:22px;min-height:340px}.bc-detail-sidebar{padding:8px;border:1px solid var(--line,#e8ebe8);border-radius:15px;background:var(--surface-soft,#f7f9f7)}.bc-detail-tab{width:100%;display:flex;align-items:center;gap:11px;padding:12px 13px;margin:2px 0;border:0;border-radius:10px;background:transparent;text-align:left;color:var(--muted,#727a74);font-size:11px;font-weight:750}.bc-detail-tab i{width:17px;text-align:center}.bc-detail-tab.active{background:var(--surface,#fff);color:#2d5138;box-shadow:0 3px 12px rgba(25,45,30,.08)}.bc-detail-panel{display:none}.bc-detail-panel.active{display:block}.bc-detail-panel h3{font-size:10px;font-weight:850;letter-spacing:1px;text-transform:uppercase;color:var(--muted,#7e8780);margin:3px 0 13px}.bc-detail-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.bc-detail-item{padding:12px 13px;border:1px solid var(--line,#eceeec);border-radius:11px;background:var(--surface,#fff);min-width:0}.bc-detail-item small{display:block;color:var(--muted,#89908b);font-size:9px;margin-bottom:5px}.bc-detail-item strong{display:block;color:var(--ink,#252a32);font-size:11px;overflow-wrap:anywhere}.bc-detail-note{padding:16px;border:1px solid var(--line,#eceeec);border-radius:12px;font-size:12px;line-height:1.7;white-space:pre-wrap}.bc-detail-overlay-open{overflow:hidden}@media(max-width:650px){.bc-detail-overlay{padding:10px}.bc-detail-dialog{max-height:calc(100vh - 20px);border-radius:17px}.bc-detail-header{padding:17px}.bc-detail-body{padding:14px}.bc-detail-layout{grid-template-columns:1fr;gap:13px}.bc-detail-sidebar{display:flex;overflow-x:auto;gap:5px}.bc-detail-tab{width:auto;white-space:nowrap;flex:0 0 auto}.bc-detail-grid{grid-template-columns:1fr}}
</style>
<div class="branch-page">
    <div class="bc-detail-overlay" id="branchDetailModal" aria-hidden="true"><section class="bc-detail-dialog" role="dialog" aria-modal="true" aria-labelledby="branchDetailTitle"><header class="bc-detail-header"><div><div class="bc-detail-kicker">GOVERNMENT CONTROL CENTER · DETAIL CABANG</div><h2 id="branchDetailTitle">Informasi cabang</h2><p>Identitas, kontak, dan ringkasan operasional SMB.</p></div><button type="button" class="bc-detail-close" id="branchDetailClose" aria-label="Tutup"><i class="fas fa-times"></i></button></header><div class="bc-detail-body" id="branchDetailContent"><div class="bc-detail-loading">Memuat informasi cabang...</div></div></section></div>
    <section class="branch-table-card">
        <div class="branch-heading">
            <div class="branch-heading-main">
                <span class="branch-heading-icon"><i class="fas fa-building"></i></span>
                <div><h1>Data Cabang</h1><p>Kelola seluruh cabang SMB yang terdaftar pada sistem.</p></div>
            </div>
            <div class="branch-summary">
                <div class="branch-stat"><span class="branch-stat-icon"><i class="fas fa-building"></i></span><span><strong>{{ number_format($jumlahAktif) }}</strong><small>Cabang Aktif</small></span></div>
                <div class="branch-stat"><span class="branch-stat-icon"><i class="fas fa-building-circle-xmark"></i></span><span><strong>{{ number_format($jumlahNonaktif) }}</strong><small>Cabang Nonaktif</small></span></div>
                <div class="branch-stat"><span class="branch-stat-icon"><i class="fas fa-users"></i></span><span><strong>{{ number_format($jumlahAkun) }}</strong><small>Total Akun</small></span></div>
                <div class="branch-stat"><span class="branch-stat-icon"><i class="fas fa-share-nodes"></i></span><span><strong>{{ number_format($jumlahCabang) }}</strong><small>Total Cabang</small></span></div>
            </div>
        </div>
        <div class="branch-toolbar">
            <div class="branch-search"><i class="fas fa-search"></i><input id="branchSearch" class="form-control" type="search" placeholder="Cari kode, nama, slug, atau kota..."></div>
            <select id="branchStatus" class="form-select"><option value="">Semua status</option><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option><option value="ditangguhkan">Ditangguhkan</option></select>
            <select id="branchDate" class="form-select date-select"><option value="">Semua tanggal daftar</option><option value="30">30 hari terakhir</option><option value="90">90 hari terakhir</option><option value="365">1 tahun terakhir</option></select>
            <button id="branchFilter" class="btn btn-filter" type="button"><i class="fas fa-filter me-2"></i>Filter</button>
            <a class="btn btn-primary btn-add" href="{{ route('pusat.cabang.create') }}"><i class="fas fa-plus me-2"></i>Tambah Cabang</a>
            <button class="btn btn-export" id="branchExport" type="button"><i class="fas fa-download me-2"></i>Ekspor <i class="fas fa-chevron-down ms-2"></i></button>
        </div>
        <div class="branch-table-wrap">
            <table id="branchTable" class="table branch-table align-middle">
                <thead><tr><th style="width:42px"><input type="checkbox" id="selectAllBranches" class="branch-check" aria-label="Pilih semua"></th><th>Kode</th><th>Nama Cabang</th><th>Slug</th><th>Kota</th><th>Akun</th><th>Status</th><th>Tanggal Daftar</th><th>Aksi</th></tr></thead>
            </table>
        </div>
        <div class="branch-table-footer"><small><i class="fas fa-database me-2"></i>Data cabang diproses langsung dari database secara server-side.</small></div>
    </section>
</div>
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
    if(!window.jQuery||!jQuery.fn.DataTable){console.error('DataTables gagal dimuat.');return;}
    const table=jQuery('#branchTable').DataTable({
        processing:true,serverSide:true,searching:true,ordering:true,autoWidth:false,responsive:false,
        pageLength:10,lengthMenu:[[10,25,50,100],[10,25,50,100]],
        ajax:{url:@json(route('pusat.cabang.data')),data:function(d){d.status=document.getElementById('branchStatus').value;d.registered_days=document.getElementById('branchDate').value;}},
        columns:[
            {data:'select',name:'id',orderable:false,searchable:false},
            {data:'kode_cabang',name:'kode_cabang'},
            {data:'nama_tampilan',name:'nama_cabang'},
            {data:'slug',name:'slug'},
            {data:'kota',name:'kota'},
            {data:'keanggotaan_pengguna_count',name:'keanggotaan_pengguna_count',orderable:false,searchable:false},
            {data:'status_label',name:'status'},
            {data:'tanggal_daftar',name:'created_at'},
            {data:'aksi',name:'aksi',orderable:false,searchable:false}
        ],
        order:[[7,'desc']],
        language:{processing:'Memuat data...',lengthMenu:'Tampilkan _MENU_ data per halaman',zeroRecords:'Data cabang tidak ditemukan',info:'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',infoEmpty:'Belum ada data cabang',infoFiltered:'(disaring dari _MAX_ total data)',paginate:{first:'«',last:'»',next:'›',previous:'‹'},emptyTable:'Belum ada cabang terdaftar'},
        dom:'rt<"d-flex flex-wrap justify-content-between align-items-center gap-3 px-2 py-4"lip>'
    });
    const detailModal=document.getElementById('branchDetailModal');
    const closeDetail=()=>{detailModal.classList.remove('is-open');detailModal.setAttribute('aria-hidden','true');document.body.classList.remove('bc-detail-overlay-open');};
    document.addEventListener('click',async function(event){
        const trigger=event.target.closest('.branch-detail-trigger');
        if(trigger){
            const target=document.getElementById('branchDetailContent');
            target.innerHTML='<div class="bc-detail-loading"><span class="spinner-border spinner-border-sm"></span> Memuat informasi cabang...</div>';
            detailModal.classList.add('is-open');detailModal.setAttribute('aria-hidden','false');document.body.classList.add('bc-detail-overlay-open');
            try{const response=await fetch(trigger.dataset.detailUrl,{headers:{'X-Requested-With':'XMLHttpRequest','Accept':'text/html'}});if(!response.ok)throw new Error();target.innerHTML=await response.text();}
            catch(error){target.innerHTML='<div class="bc-detail-loading text-danger">Detail cabang gagal dimuat. Silakan coba kembali.</div>';}
            return;
        }
        const tab=event.target.closest('[data-branch-tab]');
        if(tab){const layout=tab.closest('.bc-detail-layout');layout.querySelectorAll('[data-branch-tab]').forEach(item=>item.classList.toggle('active',item===tab));layout.querySelectorAll('[data-branch-panel]').forEach(panel=>panel.classList.toggle('active',panel.dataset.branchPanel===tab.dataset.branchTab));}
    });
    document.getElementById('branchDetailClose').addEventListener('click',closeDetail);
    detailModal.addEventListener('click',event=>{if(event.target===detailModal)closeDetail();});
    document.addEventListener('keydown',event=>{if(event.key==='Escape')closeDetail();});
    document.addEventListener('submit',function(event){
        const form=event.target.closest('.branch-delete-form');if(!form)return;
        event.preventDefault();
        const name=form.dataset.branchName||'Cabang SMB',code=form.dataset.branchCode||'';
        const confirmDelete=()=>form.submit();
        if(window.Swal){Swal.fire({icon:'warning',title:'Hapus cabang?',html:'Cabang <strong>'+name.replace(/[&<>"]/g,ch=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[ch]))+'</strong><br><span style="font-size:12px;color:#777">Kode: '+code+'</span><br><br>Cabang hanya dapat dihapus jika belum memiliki akun pengguna, periode laporan, atau pengajuan.',showCancelButton:true,confirmButtonText:'Ya, hapus cabang',cancelButtonText:'Batal',confirmButtonColor:'#c0392b',reverseButtons:true,focusCancel:true}).then(result=>{if(result.isConfirmed)confirmDelete();});}
        else if(window.confirm('Hapus cabang '+name+' ('+code+')?'))confirmDelete();
    });
    let timer;document.getElementById('branchSearch').addEventListener('input',function(){clearTimeout(timer);const value=this.value;timer=setTimeout(()=>table.search(value).draw(),350);});
    document.getElementById('branchFilter').addEventListener('click',()=>table.ajax.reload());
    document.getElementById('branchStatus').addEventListener('change',()=>table.ajax.reload());
    document.getElementById('branchDate').addEventListener('change',()=>table.ajax.reload());
    document.getElementById('selectAllBranches').addEventListener('change',function(){document.querySelectorAll('#branchTable tbody .branch-check').forEach(cb=>cb.checked=this.checked);});
    document.getElementById('branchExport').addEventListener('click',function(){
        const rows=table.rows({search:'applied'}).data().toArray();
        const clean=s=>String(s??'').replace(/<[^>]*>/g,' ').replace(/&mdash;/g,'-').replace(/\s+/g,' ').trim();
        const csv=[['Kode','Nama Cabang','Slug','Kota','Akun','Status','Tanggal Daftar'],...rows.map(r=>[clean(r.kode_cabang),clean(r.nama_plain||r.nama_cabang),clean(r.slug),clean(r.kota),clean(r.keanggotaan_pengguna_count),clean(r.status),clean(r.tanggal_daftar)])].map(row=>row.map(v=>'"'+String(v).replace(/"/g,'""')+'"').join(',')).join('\r\n');
        const blob=new Blob(['\ufeff'+csv],{type:'text/csv;charset=utf-8;'}),url=URL.createObjectURL(blob),a=document.createElement('a');a.href=url;a.download='data-cabang-smb.csv';a.click();URL.revokeObjectURL(url);
    });
});
</script>
@endpush
