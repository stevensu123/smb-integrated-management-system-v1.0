@extends('Backend.AdminPusat._layout')
@section('judul','Buat Akun SMB Cabang')
@section('konten')
<form method="post" action="{{ route('pusat.pengguna.store') }}" class="card"><div class="card-body row g-3">@csrf
<div class="col-md-6"><label class="form-label">Nama lengkap</label><input name="name" required class="form-control" value="{{ old('name') }}"></div>
<div class="col-md-6"><label class="form-label">Nama pengguna</label><input name="username" required class="form-control" value="{{ old('username') }}"></div>
<div class="col-md-6"><label class="form-label">Email</label><input name="email" type="email" class="form-control" value="{{ old('email') }}"></div>
<div class="col-md-6"><label class="form-label">Cabang</label><select name="cabang_id" required class="form-select">@foreach($daftar_cabang as $c)<option value="{{ $c->id }}">{{ $c->nama_cabang }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Peran</label><select name="peran_cabang" required class="form-select"><option value="">Pilih peran</option>@foreach($daftar_peran as $role)<option value="{{ $role->name }}" @selected(old('peran_cabang', 'AdminCabang') === $role->name)>{{ $role->name }}</option>@endforeach</select>@error('peran_cabang')<small class="text-danger">{{ $message }}</small>@enderror</div>
<div class="col-md-6"><label class="form-label">Kata sandi (minimal 14 karakter)</label><input name="password" type="password" required minlength="14" class="form-control"></div>
<div class="col-md-6"><label class="form-label">Ulangi kata sandi</label><input name="password_confirmation" type="password" required class="form-control"></div>
</div><div class="card-footer"><button class="btn btn-primary">Buat akun</button></div></form>
@endsection
