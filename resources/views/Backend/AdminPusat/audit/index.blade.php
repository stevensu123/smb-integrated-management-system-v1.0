@extends('Backend.AdminPusat._layout')
@section('judul','Jejak Audit Sistem')
@section('konten')
<div class="card"><div class="card-header"><form class="d-flex flex-wrap gap-2">
<select name="cabang_id" class="form-select" style="max-width:260px"><option value="">Semua cabang</option>@foreach($daftar_cabang as $c)<option value="{{ $c->id }}" @selected(request('cabang_id')==$c->id)>{{ $c->nama_cabang }}</option>@endforeach</select>
<input name="modul" class="form-control" style="max-width:180px" placeholder="Modul" value="{{ request('modul') }}"><input type="date" name="dari" class="form-control" value="{{ request('dari') }}"><input type="date" name="sampai" class="form-control" value="{{ request('sampai') }}"><button class="btn btn-outline-primary">Terapkan</button>
</form></div>
<div class="table-responsive"><table class="table mb-0"><thead><tr><th>Waktu</th><th>Pengguna</th><th>Cabang</th><th>Modul</th><th>Aktivitas</th><th>IP</th></tr></thead><tbody>
@forelse($aktivitas as $a)<tr><td>{{ $a->terjadi_pada?->format('d/m/Y H:i:s') }}</td><td>{{ $a->pengguna?->name ?? 'Sistem' }}</td><td>{{ $a->cabang?->nama_cabang ?? 'Pusat' }}</td><td>{{ $a->modul }}</td><td>{{ $a->aksi }}</td><td>{{ $a->alamat_ip }}</td></tr>
@empty<tr><td colspan="6" class="text-center">Belum ada aktivitas.</td></tr>@endforelse
</tbody></table></div><div class="card-footer">{{ $aktivitas->links() }}</div></div>
@endsection
