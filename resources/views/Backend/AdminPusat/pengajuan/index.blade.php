@extends('Backend.AdminPusat._layout')
@section('judul','Pengajuan dari SMB Cabang')
@section('konten')
<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Tanggal</th><th>Cabang</th><th>Jenis</th><th>Judul</th><th>Pengaju</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($pengajuan as $p)<tr><td>{{ $p->created_at?->format('d/m/Y') }}</td><td>{{ $p->cabang?->nama_cabang }}</td><td>{{ $p->jenis_pengajuan }}</td><td>{{ $p->judul }}</td><td>{{ $p->pengaju?->name }}</td><td>{{ $p->status }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('pusat.pengajuan.show',$p) }}">Periksa</a></td></tr>
@empty<tr><td colspan="7" class="text-center">Belum ada pengajuan.</td></tr>@endforelse
</tbody></table></div><div class="card-footer">{{ $pengajuan->links() }}</div></div>
@endsection
