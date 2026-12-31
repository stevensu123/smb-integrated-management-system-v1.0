@extends('layouts.app')
@section('page_title', 'Data Jadwal Guru')

@section('breadcrumbs')
    {{ Breadcrumbs::render('jadwalguru') }}
@endsection
@section('content')
    <style>
        .dataTables_wrapper .row.mt-3 .col-sm-12.text-end {
            display: flex;
            flex-direction: column;
            /* Atur elemen dalam kolom */
            align-items: flex-end;
            /* Rata ke kanan */
        }

        .dataTables_wrapper .row.mt-3 .col-sm-12.text-end i {
            margin-bottom: 8px;
            /* Jarak antara elemen informasi dan pagination */
        }

        .dataTables_processing {
            background: transparent !important;
            /* Hilangkan background default */
            border: none !important;
            /* Hilangkan border default */
            color: transparent !important;
            /* Hilangkan teks default */
            text-align: center !important;
            z-index: 1050;
            /* Pastikan berada di atas elemen lain */
        }

        .dataTables_processing img {
            display: block;
            margin: 0 auto;
        }

        @keyframes loadBar {
            0% {
                width: 0;
            }

            50% {
                width: 75%;
            }

            100% {
                width: 100%;
            }
        }

        /* div.dt-processing > div:last-child:not(img) {
                                                    display: none !important;
                                                } */

        #progress-container {
            position: relative;
            width: 80%;
            height: 15px;
            margin: 1em auto;
            background: #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
        }

        #progress-bar {
            width: 0%;
            height: 100%;
            background: #3498db;
            animation: loadBar 3s linear infinite;
            /* Default animasi */
        }

        .fl-wrapper[data-position="top-right"] {
            top: auto !important;
            bottom: 20px !important;
            right: 20px !important;
        }
    </style>
    <div class="card card-info card-outline mb-4">
        <!--begin::Header-->
        <div class="card-header">
            <div class="card-title">Daftar Jadwal Guru</div>
            <a href="{{ route('jurnal-mengajar.create', ['slug' => request()->route('slug')]) }}" class="btn btn-primary float-end">Tambah Materi</a>
        </div>
        <!--end::Header-->
        <!--begin::Body-->
        <div class="card-body">
            <!--begin::Row-->

            {{ $dataTable->table(['class' => 'table table-bordered table-striped table-centered']) }}
            <!-- Edit Modal -->
        </div>
    </div>

@endsection

@push('scripts')
    {!! $dataTable->scripts() !!}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
   

    
    <script>
     $(document).on('click', '.deleteButton', function(e) {
    e.preventDefault();

    const id = $(this).data('id');
    const judul = $(this).data('judul');
    const file = $(this).data('file');

    Swal.fire({
        title: 'Apakah Anda yakin?',
        html: `
            Anda akan menghapus materi:<br><br>
            <strong>Judul:</strong> ${judul}<br>
            <strong>File PDF:</strong> ${file}<br><br>
            <span style="color: red;">Data ini akan dihapus secara permanen!</span>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '/materi/' + id, // ganti dengan route hapus kamu
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.status === 'success') {
                         if (response.flasher) {
                                    flasher.flash(response.flasher.type, response.flasher
                                        .message);
                                }
                        // reload datatable misal
                        window.LaravelDataTables["materi-table"].ajax.reload();
                    } else {
                        Swal.fire('Gagal!', 'Terjadi kesalahan saat menghapus data.', 'error');
                    }
                },
                error: function() {
                    Swal.fire('Gagal!', 'Data gagal dihapus.', 'error');
                }
            });
        }
    });
});

    </script>

    </script>
    <script>
        $(document).ready(function() {
            // Assign Siswa Modal Open
            $(document).on('click', '.assignSiswaButton', function() {
                let jadwalId = $(this).data('id');
                let siswaSelected = $(this).data('siswa');

                $('#jadwalGuruId').val(jadwalId);
                $('#siswaSelect').val(siswaSelected).trigger('change');

                $('#assignSiswaModal').modal('show');
            });

            // Submit Assign Siswa

        });
    </script>
@endpush
