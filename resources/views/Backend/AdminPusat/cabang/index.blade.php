@extends('Backend.AdminPusat._layout')
@section('judul','Pengelolaan SMB Cabang')
@section('keterangan','Data induk, status operasional, dan identitas setiap cabang.')
@section('konten')
<div class="card">
<div class="card-header d-flex justify-content-between align-items-center">
<form class="d-flex gap-2"><input name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Cari kode, nama, kota"><select name="status" class="form-select"><option value="">Semua status</option>@foreach(['aktif','nonaktif','ditangguhkan'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>@endforeach</select><button class="btn btn-outline-primary">Filter</button></form>
<a class="btn btn-primary" href="{{ route('pusat.cabang.create') }}">Tambah cabang</a>
</div>
<div class="table-responsive"><table class="table table-striped mb-0"><thead><tr><th>Kode</th><th>Nama</th><th>Slug</th><th>Kota</th><th>Akun</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($cabang as $c)<tr><td>{{ $c->kode_cabang }}</td><td>{{ $c->nama_cabang }}</td><td>{{ $c->slug }}</td><td>{{ $c->kota ?: '—' }}</td><td>{{ $c->keanggotaan_pengguna_count }}</td><td>{{ ucfirst($c->status) }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('pusat.cabang.edit',$c) }}">Ubah</a><form class="d-inline" method="post" action="{{ route('pusat.cabang.status',$c) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="{{ $c->status==='aktif'?'nonaktif':'aktif' }}"><button class="btn btn-sm btn-outline-secondary">{{ $c->status==='aktif'?'Nonaktifkan':'Aktifkan' }}</button></form></td></tr>
@empty<tr><td colspan="7" class="text-center py-4">Data cabang belum tersedia.</td></tr>@endforelse
</tbody></table></div><div class="card-footer">{{ $cabang->links() }}</div></div>
@endsection
