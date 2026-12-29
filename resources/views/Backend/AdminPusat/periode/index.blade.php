@extends('Backend.AdminPusat._layout')
@section('judul','Periode Pelaporan Cabang')
@section('konten')
<div class="card"><div class="card-header d-flex justify-content-end"><a class="btn btn-primary" href="{{ route('pusat.periode.create') }}">Buat periode</a></div>
<div class="table-responsive"><table class="table mb-0"><thead><tr><th>Cabang</th><th>Periode</th><th>Mulai</th><th>Selesai</th><th>Batas pengiriman</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($periode_laporan as $p)<tr><td>{{ $p->cabang?->nama_cabang }}</td><td>{{ $p->nama_periode }}</td><td>{{ $p->tanggal_mulai?->format('d/m/Y') }}</td><td>{{ $p->tanggal_selesai?->format('d/m/Y') }}</td><td>{{ $p->batas_pengiriman?->format('d/m/Y') ?? '—' }}</td><td>{{ $p->status }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('pusat.periode.edit',$p) }}">Ubah</a></td></tr>
@empty<tr><td colspan="7" class="text-center">Belum ada periode.</td></tr>@endforelse
</tbody></table></div><div class="card-footer">{{ $periode_laporan->links() }}</div></div>
@endsection
