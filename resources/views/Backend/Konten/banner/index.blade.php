@extends('layouts.app')
@section('page_title', 'Data Banner')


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
            <div class="card-title">Daftar Banner</div>
            @if ($bannerCount < 3)
                <a href="{{ route('banner.create', ['slug' => request()->route('slug')]) }}" class="btn btn-primary float-end">
                    Tambah Banner
                </a>
            @else
                  <button type="button" class="btn btn-secondary float-end btn-banner-limit"
                    data-message="Data Banner sudah mencapai batas maksimal (3)" style="cursor:not-allowed; opacity:.6;">
                    Tambah Banner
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

    <!-- Modal Preview Banner -->
    <div class="modal fade" id="bannerPreviewModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Preview Banner</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                    <!-- Tabel detail banner -->
                    <table class="table table-bordered text-center align-middle">
                        <tbody>
                            <tr>
                                <th>Title</th>
                                <th>Status</th>

                            </tr>
                            <tr>
                                <td id="modalTitle"></td>
                                <td id="modalStatus"></td>
                            </tr>
                            <tr>
                                <th>Urutan Banner</th>

                                <th>Updated By</th>

                            </tr>
                            <tr>
                                <td id="modalOrder"></td>
                                <td id="modalUpdateBy"></td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Gambar banner -->
                    <div class="text-center mt-3" id="modalImageContainer">
                        <div class="mb-2">
                            <strong id="modalImageName"></strong> • <small id="modalImageSize"></small>
                        </div>
                        <img id="modalPreviewImage" class="img-fluid rounded" style="max-height:300px;">
                    </div>

                </div>
            </div>
        </div>
    </div>



@endsection

@push('scripts')
    {!! $dataTable->scripts() !!}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-banner-limit');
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
        $(document).on('click', '.deleteBannerButton', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            var title = $(this).data('title');

            Swal.fire({
                title: 'Apakah Anda yakin?',
                html: `Banner dengan judul <span style="color: red;">(${title})</span> akan dihapus secara permanen!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('banner.destroy', ['slug' => request()->route('slug'), 'banner' => ':id']) }}'.replace(':id',
                            id), // route delete banner
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.status === 'success') {
                                // Jika menggunakan Flasher JS
                                if (response.flasher) {
                                    flasher.flash(response.flasher.type, response.flasher
                                        .message);
                                }
                                // Reload datatable banner
                                if (window.LaravelDataTables && window.LaravelDataTables[
                                        "banner-table"]) {
                                    window.LaravelDataTables["banner-table"].ajax.reload();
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

    <script>
        // event delegation karena row di-render DataTables secara dinamis
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.view-banner-btn');
            if (!btn) return;

            // Ambil data dari tombol
            const title = btn.dataset.title || '-';
            const order = btn.dataset.order || '-';
            const status = btn.dataset.status || '-';
            const updateBy = btn.dataset.updateBy || '-';
            const src = btn.dataset.image;

            // Set ke modal
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalOrder').textContent = order;
            document.getElementById('modalStatus').textContent = status;
            document.getElementById('modalUpdateBy').innerHTML = updateBy === '-' ?
                '<span class="badge bg-secondary">-</span>' : updateBy;

            // Set gambar
            const modalImg = document.getElementById('modalPreviewImage');
            modalImg.src = src;

            // Nama file
            const fileName = src.split('/').pop().split('?')[0];
            document.getElementById('modalImageName').textContent = fileName;

            // Ukuran file (HEAD request)
            const modalSize = document.getElementById('modalImageSize');
            fetch(src, {
                    method: 'HEAD'
                })
                .then(res => {
                    const size = res.headers.get('Content-Length');
                    if (size) {
                        const kb = size / 1024;
                        modalSize.textContent = kb > 1024 ? (kb / 1024).toFixed(2) + ' MB' : kb.toFixed(2) +
                            ' KB';
                    } else {
                        modalSize.textContent = '';
                    }
                });

            // Tampilkan modal
            const modal = new bootstrap.Modal(document.getElementById('bannerPreviewModal'));
            modal.show();
        });
    </script>
@endpush
