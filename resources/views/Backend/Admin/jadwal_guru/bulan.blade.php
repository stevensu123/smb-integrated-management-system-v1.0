@extends('layouts.app')
@section('page_title', 'Data Jadwal Guru')

@section('breadcrumbs')

@endsection
@section('content')

    <div class="card card-info card-outline mb-4">
        <!--begin::Header-->
        <div class="card-header">
            <div class="card-title">Daftar Jadwal Guru</div>
          <a href="{{ url()->previous() }}" class="btn btn-secondary float-end">⬅ Kembali</a>

        </div>
        <!--end::Header-->
        <!--begin::Body-->
        <div class="card-body">
            <!--begin::Row-->

            @php $namaBulan = \Carbon\Carbon::create()->month($bulan)->translatedFormat('F'); @endphp

            <h4>Jadwal Bulan {{ $namaBulan }} {{ date('Y') }}</h4>

            <div class="row mt-4">
                @foreach ($jadwal as $item)
                    <div class="col-md-4 mb-3">
                        <div class="card p-3 shadow-sm">
                            <h5>{{ $item->mapel->nama_mapel }}</h5>
                            <p>
                                Kelas : {{ $item->kelas->nama_kelas }} <br>
                                Tanggal : {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }} <br>
                                Minggu ke : {{ $item->minggu_ke }}<br>
                                Guru : {{ $item->guru->nama }}<br>
                                Sesi : {{  $item->sesi->nama}}<br>
                            </p>

                            @php
                                $tglJadwal = \Carbon\Carbon::parse($item->tanggal);
                                $hariIni = \Carbon\Carbon::today();
                            @endphp

                            @if ($tglJadwal->isPast() && !$tglJadwal->isToday())
                                <button class="btn btn-secondary w-100" disabled>
                                    🚫 Kelas Berakhir
                                </button>
                            @else
                                <a href="{{ route('jadwalguru.start', ['slug' => request()->route('slug'), 'id' => $item->id]) }}" target="_blank"
                                    class="btn btn-primary w-100">
                                    🚀 Mulai Kelas
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            <!-- Edit Modal -->
        </div>
    </div>

    <!-- Modal Show Jadwal -->






@endsection

@push('scripts')
@endpush
