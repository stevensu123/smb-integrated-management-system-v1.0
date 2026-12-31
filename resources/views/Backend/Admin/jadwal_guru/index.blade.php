@extends('layouts.app')
@section('page_title', 'Data Jadwal Guru')

@section('breadcrumbs')

@endsection
@section('content')

    <div class="card card-info card-outline mb-4">
        <!--begin::Header-->
        <div class="card-header">
            <div class="card-title">Jadwal Guru</div>
        </div>
        <!--end::Header-->
        <!--begin::Body-->
        <div class="card-body">
            <!--begin::Row-->

            <div class="row">
                @foreach ($bulanAll as $b)
                    @php
                        $namaBulan = \Carbon\Carbon::create()->month($b)->translatedFormat('F');
                        $adaData = $bulanAdaJadwal->contains($b);
                    @endphp

                    <div class="col-md-3 mb-3">
                        <div class="card shadow-sm p-3 text-center"
                            style="{{ $adaData ? '' : 'background:#e9ecef; opacity:0.6;' }}">

                            <h5>{{ $namaBulan }}</h5>
                            <span>Tahun {{ date('Y') }}</span>

                            {{-- Jika ada jadwal, tampil tombol --}}
                            @if ($adaData)
                                <a href="{{ route('jadwalguru.bulan', ['slug' => request()->route('slug'), 'bulan' => $b]) }}" class="stretched-link"></a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Edit Modal -->
        </div>
    </div>

 

           




@endsection

@push('scripts')
@endpush
