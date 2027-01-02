@extends('Backend.AdminPusat._layout')
@section('judul','Detail Pengguna')
@section('konten')
@php($user=$anggota->pengguna)
@php($profil=$user?->profilAdministrator)
<style>
.ud-wrap{max-width:1000px;margin:auto}.ud-card{background:var(--surface,#fff);border:1px solid var(--line,#e5e7e5);border-radius:17px;overflow:hidden;box-shadow:var(--shadow,0 8px 25px rgba(0,0,0,.04))}.ud-head{padding:23px 25px;background:linear-gradient(115deg,#17191b,#292c30);color:#fff;display:flex;justify-content:space-between;align-items:center;gap:15px}.ud-head h1{font-size:22px;font-weight:800;margin:0 0 5px;color:#fff}.ud-head p{font-size:11px;margin:0;color:#ddd}.ud-actions{display:flex;gap:8px;flex-wrap:wrap}.ud-btn{display:inline-flex;align-items:center;gap:7px;padding:10px 14px;border-radius:9px;border:1px solid var(--line,#ddd);background:var(--surface,#fff);color:var(--ink,#222);font-size:11px;font-weight:750;text-decoration:none}.ud-body{padding:23px}.ud-section{margin-bottom:22px}.ud-section h2{font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.7px;margin:0 0 13px;color:var(--muted,#788078)}.ud-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.ud-item{padding:13px 14px;background:var(--surface-soft,#f8f9f8);border:1px solid var(--line,#eceeec);border-radius:11px;min-width:0}.ud-item small{display:block;font-size:9px;color:var(--muted,#858b86);margin-bottom:5px}.ud-item strong{display:block;font-size:12px;color:var(--ink,#252925);overflow-wrap:anywhere}.ud-pill{display:inline-block;border-radius:20px;padding:5px 10px;background:#e9f3ec;color:#34704a;font-size:10px;font-weight:800}@media(max-width:650px){.ud-head{align-items:flex-start;flex-direction:column}.ud-grid{grid-template-columns:1fr}.ud-body{padding:15px}}
</style>
<div class="ud-wrap"><section class="ud-card">
<header class="ud-head"><div><div style="font-size:9px;letter-spacing:1.5px;color:#d8c28f;font-weight:800;margin-bottom:8px">MANAJEMEN AKSES · DETAIL PENGGUNA</div><h1>{{ $profil?->nama_lengkap ?: $user?->name }}</h1><p>Informasi utama akun dan keanggotaan cabang.</p></div><div class="ud-actions"><a class="ud-btn" href="{{ route('pusat.pengguna.index',['cabang_id'=>$anggota->cabang_id]) }}"><i class="fas fa-arrow-left"></i> Kembali</a><a class="ud-btn" href="{{ route('pusat.pengguna.edit',$anggota) }}"><i class="fas fa-pen"></i> Edit pengguna</a></div></header>
<div class="ud-body">
<div class="ud-section"><h2>Informasi akun</h2><div class="ud-grid">
<div class="ud-item"><small>Nama akun</small><strong>{{ $user?->name ?? '—' }}</strong></div>
<div class="ud-item"><small>Username</small><strong>{{ $user?->username ? '@'.$user->username : '—' }}</strong></div>
<div class="ud-item"><small>Email</small><strong>{{ $user?->email ?: '—' }}</strong></div>
<div class="ud-item"><small>Peran</small><strong>{{ $anggota->peran_cabang }}</strong></div>
<div class="ud-item"><small>Cabang</small><strong>{{ $anggota->cabang?->nama_cabang ?? '—' }}</strong></div>
<div class="ud-item"><small>Status akses</small><strong><span class="ud-pill">{{ ucfirst($anggota->status) }}</span></strong></div>
</div></div>
<div class="ud-section"><h2>Profil administrator</h2><div class="ud-grid">
<div class="ud-item"><small>Nama lengkap</small><strong>{{ $profil?->nama_lengkap ?: '—' }}</strong></div>
<div class="ud-item"><small>Jabatan</small><strong>{{ $profil?->jabatan ?: '—' }}</strong></div>
<div class="ud-item"><small>Nomor HP</small><strong>{{ $profil?->no_hp ?: '—' }}</strong></div>
<div class="ud-item"><small>Alamat</small><strong>{{ $profil?->alamat ?: '—' }}</strong></div>
<div class="ud-item"><small>Jenis kelamin</small><strong>{{ $profil?->jenis_kelamin ?: '—' }}</strong></div>
<div class="ud-item"><small>Tempat / tanggal lahir</small><strong>{{ trim(($profil?->tempat_lahir ?? '').($profil?->tanggal_lahir ? ', '.$profil->tanggal_lahir->format('d/m/Y') : '')) ?: '—' }}</strong></div>
<div class="ud-item"><small>Tanggal mulai bertugas</small><strong>{{ $profil?->tanggal_mulai_bertugas?->format('d/m/Y') ?? '—' }}</strong></div>
<div class="ud-item"><small>Tanggal ditetapkan pada cabang</small><strong>{{ $anggota->ditetapkan_pada?->format('d/m/Y H:i') ?? '—' }}</strong></div>
</div></div>
</div></section></div>
@endsection
