@extends('Backend.AdminPusat._layout')
@section('judul','Rincian Pengajuan Cabang')
@section('konten')
<div class="card"><div class="card-body"><h5>{{ $pengajuan->judul }}</h5><p class="text-secondary">{{ $pengajuan->cabang?->nama_cabang }} · {{ $pengajuan->jenis_pengajuan }} · {{ $pengajuan->status }}</p><p>{{ $pengajuan->uraian }}</p>
<h6>Data yang diajukan</h6><pre class="bg-body-secondary p-3 rounded">{{ json_encode($pengajuan->data_pengajuan,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre>
<form method="post" action="{{ route('pusat.pengajuan.proses',$pengajuan) }}">@csrf @method('PATCH')
<div class="mb-3"><label class="form-label">Keputusan</label><select name="status" class="form-select"><option value="disetujui">Setujui</option><option value="perlu_perbaikan">Minta perbaikan</option><option value="ditolak">Tolak</option></select></div>
<div class="mb-3"><label class="form-label">Catatan untuk cabang</label><textarea name="catatan_pusat" class="form-control"></textarea></div>
<button class="btn btn-primary" @disabled($pengajuan->status!=='menunggu')>Simpan keputusan</button>
</form></div></div>
@endsection
