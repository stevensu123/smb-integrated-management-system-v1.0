@extends('Backend.AdminPusat._layout')
@section('judul','Akun dan Keanggotaan Cabang')
@section('keterangan','Setiap akun operasional hanya terikat pada satu SMB cabang.')
@section('konten')
<div class="card">
<div class="card-header d-flex justify-content-between">
<form class="d-flex gap-2"><select name="cabang_id" class="form-select"><option value="">Semua cabang</option>@foreach($daftar_cabang as $c)<option value="{{ $c->id }}" @selected(request('cabang_id')==$c->id)>{{ $c->nama_cabang }}</option>@endforeach</select><select name="status" class="form-select"><option value="">Semua status</option><option>aktif</option><option>nonaktif</option><option>ditangguhkan</option></select><button class="btn btn-outline-primary">Filter</button></form>
<a href="{{ route('pusat.pengguna.create') }}" class="btn btn-primary">Buat akun cabang</a>
</div>
<div class="table-responsive"><table class="table mb-0"><thead><tr><th>Nama</th><th>Nama pengguna</th><th>Cabang</th><th>Peran</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($pengguna_cabang as $m)<tr><td>{{ $m->pengguna?->name }}</td><td>{{ $m->pengguna?->username }}</td><td>{{ $m->cabang?->nama_cabang }}</td><td>{{ $m->peran_cabang }}</td><td>{{ $m->status }}</td><td><form method="post" action="{{ route('pusat.pengguna.status',$m) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="{{ $m->status==='aktif'?'nonaktif':'aktif' }}"><button class="btn btn-sm btn-outline-secondary">Ubah status</button></form></td></tr>
@empty<tr><td colspan="6" class="text-center">Belum ada akun cabang.</td></tr>@endforelse
</tbody></table></div><div class="card-footer">{{ $pengguna_cabang->links() }}</div></div>
@endsection
