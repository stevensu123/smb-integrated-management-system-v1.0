@extends('Backend.AdminPusat._layout')
@section('judul','Edit Pengguna')
@section('konten')
@php($user=$anggota->pengguna)
@php($profil=$user?->profilAdministrator)
<style>
.ue-wrap{max-width:1080px;margin:auto}.ue-card{background:var(--surface,#fff);border:1px solid var(--line,#e5e7e5);border-radius:17px;overflow:hidden;box-shadow:var(--shadow,0 8px 25px rgba(0,0,0,.04))}.ue-head{padding:23px 25px;background:linear-gradient(115deg,#17191b,#292c30);color:#fff}.ue-head h1{font-size:22px;font-weight:800;color:#fff;margin:0 0 5px}.ue-head p{font-size:11px;color:#ddd;margin:0}.ue-body{padding:22px}.ue-section{border:1px solid var(--line,#e5e7e5);border-radius:13px;margin-bottom:12px;overflow:hidden}.ue-section h2{font-size:12px;font-weight:800;margin:0;padding:15px 17px;background:var(--surface-soft,#f7f8f7);border-bottom:1px solid var(--line,#eee)}.ue-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:15px;padding:18px}.ue-field label{display:block;font-size:11px;font-weight:750;margin-bottom:6px;color:var(--ink,#222)}.ue-field .form-control,.ue-field .form-select{height:42px;border-radius:9px;font-size:12px;border:1px solid #dce2dc;background:var(--surface,#fff);color:var(--ink,#222)}.ue-field textarea.form-control{height:auto;padding:10px}.ue-field small{display:block;color:var(--muted,#888);font-size:9px;margin-top:4px}.ue-actions{display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;padding:16px 20px;background:var(--surface-soft,#f8f9f8);border-top:1px solid var(--line,#eee)}.ue-actions .btn{font-size:11px;font-weight:750;border-radius:9px;padding:10px 15px}.ue-actions .btn-dark{background:#242a26}@media(max-width:650px){.ue-grid{grid-template-columns:1fr;padding:14px}.ue-body{padding:12px}}
</style>
<div class="ue-wrap"><form class="ue-card" method="POST" action="{{ route('pusat.pengguna.update',$anggota) }}" id="editUserForm">@csrf @method('PUT')
<header class="ue-head"><div style="font-size:9px;letter-spacing:1.5px;color:#d8c28f;font-weight:800;margin-bottom:8px">MANAJEMEN AKSES · EDIT PENGGUNA</div><h1>Edit {{ $user?->name }}</h1><p>Perbarui informasi akun dan profil administrator. Bagian disusun seperti formulir tambah pengguna.</p></header>
<div class="ue-body">
<section class="ue-section"><h2><i class="fas fa-key me-2"></i>Informasi Akun</h2><div class="ue-grid">
<div class="ue-field"><label>Nama akun *</label><input class="form-control" name="name" required maxlength="150" value="{{ old('name',$user?->name) }}"></div>
<div class="ue-field"><label>Username *</label><input class="form-control" name="username" required maxlength="80" value="{{ old('username',$user?->username) }}"></div>
<div class="ue-field"><label>Email</label><input class="form-control" type="email" name="email" value="{{ old('email',$user?->email) }}"></div>
<div class="ue-field"><label>Peran *</label><select class="form-select" name="peran_cabang" id="editRole" required>@foreach($daftar_peran as $role)<option value="{{ $role->name }}" @selected(old('peran_cabang',$anggota->peran_cabang)===$role->name)>{{ $role->name }}</option>@endforeach</select></div>
<div class="ue-field" id="editBranchField"><label>Cabang SMB *</label><select class="form-select" name="cabang_id" id="editBranch"><option value="">Pilih cabang</option>@foreach($daftar_cabang as $c)<option value="{{ $c->id }}" @selected((string)old('cabang_id',$anggota->cabang_id)===(string)$c->id)>{{ $c->nama_cabang }} — {{ $c->kode_cabang }}</option>@endforeach</select></div>
</div></section>
<section class="ue-section"><h2><i class="fas fa-address-card me-2"></i>Profil Administrator</h2><div class="ue-grid">
<div class="ue-field"><label>Nama lengkap *</label><input class="form-control" name="nama_lengkap" required maxlength="150" value="{{ old('nama_lengkap',$profil?->nama_lengkap) }}"></div>
<div class="ue-field"><label>Nomor HP</label><input class="form-control" name="no_hp" value="{{ old('no_hp',$profil?->no_hp) }}"></div>
<div class="ue-field"><label>Jabatan</label><input class="form-control" name="jabatan" value="{{ old('jabatan',$profil?->jabatan) }}"></div>
<div class="ue-field"><label>Jenis kelamin</label><select class="form-select" name="jenis_kelamin"><option value="">Pilih</option><option value="Laki-laki" @selected(old('jenis_kelamin',$profil?->jenis_kelamin)==='Laki-laki')>Laki-laki</option><option value="Perempuan" @selected(old('jenis_kelamin',$profil?->jenis_kelamin)==='Perempuan')>Perempuan</option></select></div>
<div class="ue-field"><label>Tempat lahir</label><input class="form-control" name="tempat_lahir" value="{{ old('tempat_lahir',$profil?->tempat_lahir) }}"></div>
<div class="ue-field"><label>Tanggal lahir</label><input class="form-control" type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir',$profil?->tanggal_lahir?->format('Y-m-d')) }}"></div>
<div class="ue-field"><label>Tanggal mulai bertugas</label><input class="form-control" type="date" name="tanggal_mulai_bertugas" value="{{ old('tanggal_mulai_bertugas',$profil?->tanggal_mulai_bertugas?->format('Y-m-d')) }}"></div>
<div class="ue-field"><label>Alamat</label><textarea class="form-control" rows="2" name="alamat">{{ old('alamat',$profil?->alamat) }}</textarea></div>
</div></section>
<section class="ue-section"><h2><i class="fas fa-shield-alt me-2"></i>Keamanan Akun</h2><div class="ue-grid">
<div class="ue-field"><label>Kata sandi baru</label><input class="form-control" type="password" name="password" minlength="14" autocomplete="new-password"><small>Kosongkan jika tidak ingin mengganti kata sandi. Jika diisi minimal 14 karakter.</small></div>
<div class="ue-field"><label>Konfirmasi kata sandi baru</label><input class="form-control" type="password" name="password_confirmation" minlength="14" autocomplete="new-password"></div>
</div></section>
</div><footer class="ue-actions"><a class="btn btn-light border" href="{{ route('pusat.pengguna.index',['cabang_id'=>$anggota->cabang_id]) }}"><i class="fas fa-arrow-left me-1"></i>Kembali</a><button class="btn btn-dark" type="submit"><i class="fas fa-save me-1"></i>Simpan perubahan</button></footer>
</form></div>
<script>document.addEventListener('DOMContentLoaded',function(){const role=document.getElementById('editRole'),branch=document.getElementById('editBranch'),wrap=document.getElementById('editBranchField');function sync(){const yes=role.value==='AdminCabang';wrap.hidden=!yes;branch.required=yes;}role.addEventListener('change',sync);sync();});</script>
@endsection
