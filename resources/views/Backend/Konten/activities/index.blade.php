@extends('layouts.app')
@section('page_title', 'Data Activities')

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
            <div class="card-title">Daftar Activities</div>
            @if ($ActivitiesCount < 3)
                <a href="{{ route('activities.create', ['slug' => request()->route('slug')]) }}" class="btn btn-primary float-end">
                    Tambah Activities
                </a>
            @else
                <button type="button" class="btn btn-secondary float-end btn-activities-limit"
                    data-message="Data activities sudah mencapai batas maksimal (3)" style="cursor:not-allowed; opacity:.6;">
                    Tambah Activities
                </button>
            @endif

        </div>
        <!--end::Header-->
        <!--begin::Body-->
        <div class="card-body">
            <!--begin::Row-->

            {{ $dataTable->table(['class' => 'table table-bordered table-striped table-centered']) }}
            <!-- Edit Modal -->

            <!-- Modal for Editing -->




            <!--end::Row-->
        </div>
    </div>

@endsection

@push('scripts')
    {!! $dataTable->scripts() !!}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-activities-limit');
            if (!btn) return;

            Swal.fire({
                icon: 'info',
                title: 'Batas Maksimal',
                text: btn.dataset.message,
                confirmButtonText: 'Mengerti'
            });
        });
    </script>
    <script>
        $(document).on('click', '.deleteActivitiesButton', function(e) {
            e.preventDefault();

            let id = $(this).data('id');
            let title = $(this).data('title');
            let icon = $(this).data('icon');

            let iconHtml = icon ?
                `<img src="${icon}" width="60"
                 style="border-radius:8px;
                        background:#f8f9fa;
                        padding:8px;
                        margin-bottom:10px;">` :
                '';

            Swal.fire({
                title: 'Apakah Anda yakin?',
                html: `
            <div style="text-align:center;">
                ${iconHtml}
                <div>
                    Activity dengan judul
                    <span style="color:red;">(${title})</span>
                    akan dihapus secara permanen!
                </div>
            </div>
        `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('activities.destroy', ['slug' => request()->route('slug'), 'activity' => ':id']) }}'.replace(':id', id),
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.status === 'success') {
                                if (window.LaravelDataTables &&
                                    window.LaravelDataTables["activities-table"]) {
                                    window.LaravelDataTables["activities-table"].ajax.reload();
                                }
                            } else {
                                Swal.fire('Gagal!', response.message || 'Data gagal dihapus.',
                                    'error');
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
@endpush
