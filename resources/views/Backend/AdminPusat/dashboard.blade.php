@extends('Backend.AdminPusat._layout')
@section('judul','Dasbor SMB Pusat')
@section('keterangan','Pemantauan dan tata kelola seluruh SMB cabang dalam satu sistem.')
@section('konten')
<div class="row g-3">
@foreach([['Cabang aktif',$jumlah_cabang_aktif,'bi-building'],['Cabang nonaktif',$jumlah_cabang_nonaktif,'bi-building-slash'],['Seluruh akun',$jumlah_pengguna,'bi-people'],['Total siswa',$jumlah_siswa,'bi-person-vcard'],['Total guru',$jumlah_guru,'bi-person-workspace'],['Total kelas',$jumlah_kelas,'bi-door-open'],['Total absensi',$jumlah_absensi,'bi-calendar-check'],['Pengajuan menunggu',$pengajuan_menunggu,'bi-inbox'],['Periode laporan dibuka',$periode_berjalan,'bi-calendar-range']] as [$label,$nilai,$ikon])
<div class="col-12 col-sm-6 col-xl"><div class="card h-100"><div class="card-body"><div class="d-flex justify-content-between"><div><div class="text-secondary small">{{ $label }}</div><div class="fs-3 fw-semibold">{{ number_format($nilai) }}</div></div><i class="bi {{ $ikon }} fs-2 text-primary"></i></div></div></div></div>
@endforeach
</div>
<div class="row g-3 mt-1">
<div class="col-xl-7"><div class="card"><div class="card-header fw-semibold">Cabang terbaru</div><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Kode</th><th>Nama cabang</th><th>Kota</th><th>Status</th></tr></thead><tbody>
@forelse($cabang_terbaru as $c)<tr><td>{{ $c->kode_cabang }}</td><td>{{ $c->nama_cabang }}</td><td>{{ $c->kota ?: '—' }}</td><td>{{ ucfirst($c->status) }}</td></tr>@empty<tr><td colspan="4" class="text-center text-secondary py-4">Belum ada data cabang.</td></tr>@endforelse
</tbody></table></div></div></div>
<div class="col-xl-5"><div class="card"><div class="card-header fw-semibold">Aktivitas terbaru</div><div class="card-body"><ul class="list-unstyled mb-0">
@forelse($aktivitas_terbaru as $a)<li class="pb-3 mb-3 border-bottom"><div class="fw-semibold">{{ str_replace(['.','_'],' ',ucfirst($a->aksi)) }}</div><div class="small text-secondary">{{ $a->pengguna?->name ?? 'Sistem' }} · {{ $a->cabang?->nama_cabang ?? 'Pusat' }}</div><div class="small text-secondary">{{ $a->terjadi_pada?->format('d/m/Y H:i') }}</div></li>@empty<li class="text-secondary">Belum ada aktivitas tercatat.</li>@endforelse
</ul></div></div></div></div>
@endsection
