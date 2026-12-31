@extends('Backend.AdminPusat._layout')
@section('judul','Pengelolaan SMB Cabang')
@section('keterangan','Data induk, status operasional, dan identitas setiap cabang.')
@section('konten')
<style>
.branch-page{display:grid;gap:18px}.branch-summary{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}.branch-stat{display:flex;align-items:center;gap:12px;padding:16px;border:1px solid var(--line);border-radius:14px;background:var(--surface);box-shadow:0 4px 16px rgba(0,0,0,.035)}.branch-stat-icon{width:42px;height:42px;display:grid;place-items:center;border-radius:12px;background:#edf5ef;color:#24794b;font-size:16px}.branch-stat:nth-child(2) .branch-stat-icon{background:#fff0f0;color:#dc4545}.branch-stat:nth-child(3) .branch-stat-icon{background:#edf4ff;color:#2872d8}.branch-stat:nth-child(4) .branch-stat-icon{background:#f4efff;color:#8052c8}.branch-stat strong{display:block;font:800 22px Manrope,sans-serif;color:var(--ink);line-height:1.1}.branch-stat small{display:block;color:var(--muted);font-size:11px;margin-top:4px}.branch-table-card{border:1px solid var(--line);border-radius:16px;background:var(--surface);box-shadow:0 8px 26px rgba(0,0,0,.045);overflow:hidden}.branch-card-head{padding:22px 24px 18px;display:flex;justify-content:space-between;align-items:center;gap:16px;border-bottom:1px solid var(--line)}.branch-card-head h2{font:800 19px Manrope,sans-serif;color:var(--ink);margin:0}.branch-card-head p{font-size:12px;color:var(--muted);margin:5px 0 0}.branch-toolbar{padding:17px 22px;display:flex;align-items:center;gap:10px;flex-wrap:wrap;border-bottom:1px solid var(--line)}.branch-toolbar .form-control,.branch-toolbar .form-select{height:42px;border:1px solid var(--line);border-radius:10px;background:var(--surface);color:var(--ink);font-size:12px;box-shadow:none}.branch-search{position:relative;flex:1 1 280px;max-width:420px}.branch-search i{position:absolute;left:14px;top:14px;color:var(--muted)}.branch-search input{padding-left:38px}.branch-toolbar .form-select{width:170px}.branch-toolbar .btn{height:42px;border-radius:10px;font-size:12px;font-weight:700;padding:0 16px}.branch-toolbar .btn-add{margin-left:auto;background:#0879ed;border-color:#0879ed}.branch-table-wrap{padding:0 18px}.branch-table{width:100%!important;border-collapse:separate!important;border-spacing:0!important;margin:0!important;color:var(--ink)!important}.branch-table thead th{padding:15px 13px!important;background:var(--surface-soft)!important;color:var(--muted)!important;border-top:0!important;border-bottom:1px solid var(--line)!important;font-size:10px!important;text-transform:uppercase;letter-spacing:.7px;font-weight:800!important;white-space:nowrap}.branch-table tbody td{padding:16px 13px!important;vertical-align:middle!important;border-bottom:1px solid var(--line)!important;font-size:12px;color:var(--ink)!important}.branch-cell{display:flex;align-items:center;gap:11px;min-width:180px}.branch-avatar{width:38px;height:38px;border-radius:11px;background:#f1eaff;color:#7950b7;display:grid;place-items:center;flex:0 0 38px}.branch-cell strong{display:block;font-size:12px;color:var(--ink)}.branch-cell small{display:block;color:var(--muted);font-size:10px;margin-top:3px}.slug-pill{display:inline-flex;padding:5px 9px;border-radius:20px;background:#edf5ff;color:#1769c2;font-size:10px;font-weight:700}.account-count{font-weight:800;color:var(--ink)}.account-count i{color:var(--muted);margin-right:5px}.status-pill{display:inline-flex;align-items:center;gap:7px;padding:6px 11px;border-radius:30px;font-size:10px;font-weight:800}.status-pill>span{width:7px;height:7px;border-radius:50%;background:currentColor}.status-pill.active{background:#e8f8ee;color:#16834a}.status-pill.inactive{background:#fff1e8;color:#b65a21}.table-actions{display:flex;align-items:center;gap:6px}.table-actions form{margin:0}.table-action{width:34px;height:34px;border:1px solid var(--line);border-radius:9px;background:var(--surface);color:var(--muted);display:grid;place-items:center;text-decoration:none}.table-action.edit{color:#0879ed;border-color:#cfe2ff}.table-action:hover{background:var(--surface-soft);transform:translateY(-1px)}.branch-table-footer{padding:15px 22px;border-top:1px solid var(--line);color:var(--muted);font-size:11px}.dataTables_wrapper .dataTables_length,.dataTables_wrapper .dataTables_info{color:var(--muted)!important;font-size:11px!important}.dataTables_wrapper .dataTables_length select{border:1px solid var(--line);border-radius:8px;padding:5px 22px 5px 8px;background:var(--surface);color:var(--ink)}.dataTables_wrapper .dataTables_paginate .paginate_button{border:1px solid var(--line)!important;border-radius:8px!important;margin:0 2px!important;color:var(--ink)!important}.dataTables_wrapper .dataTables_paginate .paginate_button.current{background:#0879ed!important;color:#fff!important;border-color:#0879ed!important}.dataTables_wrapper .dataTables_processing{background:var(--surface)!important;color:var(--ink)!important;border:1px solid var(--line)!important;border-radius:10px;box-shadow:0 5px 18px rgba(0,0,0,.1)}body[data-theme="dark"] .branch-stat,body[data-theme="dark"] .branch-table-card{background:#101010;border-color:#292929}body[data-theme="dark"] .branch-table tbody tr:hover{background:#191919}body[data-theme="dark"] .branch-table tbody td{border-color:#292929!important}body[data-theme="dark"] .branch-toolbar .form-control,body[data-theme="dark"] .branch-toolbar .form-select{background:#181818;color:#f5f5f5;border-color:#333}body[data-theme="dark"] .branch-table thead th{background:#181818!important}body[data-theme="dark"] .branch-stat-icon{filter:brightness(.82)}@media(max-width:900px){.branch-summary{grid-template-columns:repeat(2,minmax(0,1fr))}.branch-card-head{align-items:flex-start;flex-direction:column}}@media(max-width:575px){.branch-summary{gap:8px}.branch-stat{padding:12px}.branch-stat-icon{width:34px;height:34px}.branch-stat strong{font-size:18px}.branch-toolbar .branch-search{max-width:none;flex-basis:100%}.branch-toolbar .form-select{flex:1;width:auto}.branch-toolbar .btn-add{margin-left:0;width:100%}.branch-table-wrap{padding:0 8px}}
</style>
<div class="branch-page">
    <div class="branch-summary">
        <div class="branch-stat"><span class="branch-stat-icon"><i class="fas fa-building"></i></span><span><strong>{{ number_format($jumlahAktif) }}</strong><small>Cabang aktif</small></span></div>
        <div class="branch-stat"><span class="branch-stat-icon"><i class="fas fa-building-circle-xmark"></i></span><span><strong>{{ number_format($jumlahNonaktif) }}</strong><small>Cabang nonaktif / ditangguhkan</small></span></div>
        <div class="branch-stat"><span class="branch-stat-icon"><i class="fas fa-users"></i></span><span><strong>{{ number_format($jumlahAkun) }}</strong><small>Total keanggotaan akun</small></span></div>
        <div class="branch-stat"><span class="branch-stat-icon"><i class="fas fa-sitemap"></i></span><span><strong>{{ number_format($jumlahCabang) }}</strong><small>Total cabang terdaftar</small></span></div>
    </div>
    <section class="branch-table-card">
        <div class="branch-card-head"><div><h2>Data Cabang</h2><p>Kelola identitas, status, dan akses seluruh cabang SMB.</p></div></div>
        <div class="branch-toolbar">
            <div class="branch-search"><i class="fas fa-search"></i><input id="branchSearch" class="form-control" type="search" placeholder="Cari kode, nama, slug, atau kota..."></div>
            <select id="branchStatus" class="form-select"><option value="">Semua status</option><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option><option value="ditangguhkan">Ditangguhkan</option></select>
            <button id="branchFilter" class="btn btn-outline-primary" type="button"><i class="fas fa-filter me-1"></i> Filter</button>
            <a class="btn btn-primary btn-add" href="{{ route('pusat.cabang.create') }}"><i class="fas fa-plus me-1"></i> Tambah cabang</a>
        </div>
        <div class="branch-table-wrap table-responsive">
            <table id="branchTable" class="table branch-table align-middle">
                <thead><tr><th>Kode / Nama cabang</th><th>Slug</th><th>Kota</th><th>Akun</th><th>Status</th><th>Tindakan</th></tr></thead>
            </table>
        </div>
        <div class="branch-table-footer"><small><i class="fas fa-circle-info me-1"></i> Data dimuat langsung dari database melalui pemrosesan server-side.</small></div>
    </section>
</div>
@endsection
@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
@endpush
@push('scripts')
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded',function(){
    if(!window.jQuery||!jQuery.fn.DataTable){console.error('DataTables gagal dimuat.');return;}
    const table=jQuery('#branchTable').DataTable({
        processing:true,serverSide:true,searching:true,ordering:true,autoWidth:false,responsive:true,
        pageLength:10,lengthMenu:[[10,25,50,100],[10,25,50,100]],
        ajax:{url:@json(route('pusat.cabang.data')),data:function(d){d.status=document.getElementById('branchStatus').value;}},
        columns:[
            {data:'nama_tampilan',name:'nama_cabang',orderable:true,searchable:true},
            {data:'slug',name:'slug',orderable:true,searchable:true},
            {data:'kota',name:'kota',orderable:true,searchable:true},
            {data:'keanggotaan_pengguna_count',name:'keanggotaan_pengguna_count',orderable:false,searchable:false},
            {data:'status_label',name:'status',orderable:true,searchable:false},
            {data:'aksi',name:'aksi',orderable:false,searchable:false}
        ],
        order:[[0,'asc']],
        language:{processing:'Memuat data...',lengthMenu:'Tampilkan _MENU_ data',zeroRecords:'Data cabang tidak ditemukan',info:'Menampilkan _START_–_END_ dari _TOTAL_ cabang',infoEmpty:'Belum ada data cabang',infoFiltered:'(disaring dari _MAX_ total data)',paginate:{first:'Awal',last:'Akhir',next:'Berikutnya',previous:'Sebelumnya'},emptyTable:'Belum ada cabang terdaftar'},
        dom:'rt<"d-flex flex-wrap justify-content-between align-items-center gap-2 px-2 py-3"lip>'
    });
    let timer;document.getElementById('branchSearch').addEventListener('input',function(){clearTimeout(timer);const value=this.value;timer=setTimeout(()=>table.search(value).draw(),350);});
    document.getElementById('branchFilter').addEventListener('click',()=>table.ajax.reload());
    document.getElementById('branchStatus').addEventListener('change',()=>table.ajax.reload());
});
</script>
@endpush
