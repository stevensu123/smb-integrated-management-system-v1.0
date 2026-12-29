@extends('Backend.AdminPusat._layout')
@section('judul',$periode->exists?'Ubah Periode':'Buat Periode Laporan')
@section('konten')
<form class="card" method="post" action="{{ $periode->exists?route('pusat.periode.update',$periode):route('pusat.periode.store') }}">@csrf @if($periode->exists)@method('PUT')@endif
<div class="card-body row g-3">
<div class="col-md-6"><label class="form-label">Cabang</label><select name="cabang_id" class="form-select" required>@foreach($daftar_cabang as $c)<option value="{{ $c->id }}" @selected(old('cabang_id',$periode->cabang_id)==$c->id)>{{ $c->nama_cabang }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Nama periode</label><input name="nama_periode" class="form-control" required value="{{ old('nama_periode',$periode->nama_periode) }}"></div>
@foreach(['tanggal_mulai'=>'Tanggal mulai','tanggal_selesai'=>'Tanggal selesai','batas_pengiriman'=>'Batas pengiriman'] as $f=>$label)<div class="col-md-4"><label class="form-label">{{ $label }}</label><input type="date" name="{{ $f }}" class="form-control" value="{{ old($f,$periode->$f?->format('Y-m-d')) }}" {{ $f!=='batas_pengiriman'?'required':'' }}></div>@endforeach
<div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select"><option value="dibuka">Dibuka</option><option value="ditutup">Ditutup</option><option value="arsip">Arsip</option></select></div>
</div><div class="card-footer"><button class="btn btn-primary">Simpan periode</button></div></form>
@endsection
