@extends('Backend.AdminPusat._layout')
@section('judul',$cabang->exists?'Ubah Data Cabang':'Tambah SMB Cabang')
@section('konten')
<form method="post" action="{{ $cabang->exists?route('pusat.cabang.update',$cabang):route('pusat.cabang.store') }}" class="card">
<div class="card-body row g-3">@csrf @if($cabang->exists) @method('PUT') @endif
@foreach(['kode_cabang'=>'Kode cabang','nama_cabang'=>'Nama cabang','slug'=>'Alamat singkat (slug)','kota'=>'Kota','provinsi'=>'Provinsi','telepon'=>'Telepon','email'=>'Email','nama_penanggung_jawab'=>'Penanggung jawab'] as $field=>$label)
<div class="col-md-6"><label class="form-label">{{ $label }}</label><input name="{{ $field }}" value="{{ old($field,$cabang->$field) }}" class="form-control" {{ in_array($field,['kode_cabang','nama_cabang'])?'required':'' }}></div>
@endforeach
<div class="col-md-6"><label class="form-label">Tanggal bergabung</label><input type="date" name="tanggal_bergabung" value="{{ old('tanggal_bergabung',$cabang->tanggal_bergabung?->format('Y-m-d')) }}" class="form-control"></div>
<div class="col-12"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control">{{ old('alamat',$cabang->alamat) }}</textarea></div>
<div class="col-12"><label class="form-label">Catatan</label><textarea name="catatan" class="form-control">{{ old('catatan',$cabang->catatan) }}</textarea></div>
</div><div class="card-footer d-flex gap-2"><button class="btn btn-primary">Simpan</button><a href="{{ route('pusat.cabang.index') }}" class="btn btn-light">Kembali</a></div></form>
@endsection
