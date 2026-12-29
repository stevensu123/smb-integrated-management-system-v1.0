@extends('Backend.AdminPusat._layout')
@section('judul','Ringkasan Laporan Seluruh Cabang')
@section('keterangan','Ringkasan status dan kesiapan pelaporan per cabang. Rincian kehadiran tetap dikelola modul cabang.')
@section('konten')
<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Cabang</th><th>Status</th><th>Akun</th><th>Periode</th><th>Pengajuan</th><th>Periode terakhir</th></tr></thead><tbody>
@forelse($cabang as $c)<tr><td>{{ $c->nama_cabang }}</td><td>{{ $c->status }}</td><td>{{ $c->keanggotaan_pengguna_count }}</td><td>{{ $c->periode_laporan_count }}</td><td>{{ $c->pengajuan_count }}</td><td>{{ $c->periodeLaporan->first()?->nama_periode ?? 'Belum ada' }}</td></tr>
@empty<tr><td colspan="6" class="text-center">Belum ada cabang.</td></tr>@endforelse
</tbody></table></div><div class="card-footer">{{ $cabang->links() }}</div></div>
@endsection
