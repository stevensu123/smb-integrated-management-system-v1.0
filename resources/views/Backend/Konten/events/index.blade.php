@extends('layouts.app')
@section('page_title', 'Data Events')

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
            <div class="card-title">Daftar Events</div>
            @if ($eventsCount < 3)
                <a href="{{ route('events.create', ['slug' => request()->route('slug')]) }}" class="btn btn-primary float-end">
                    Tambah Events
                </a>
            @else
                <button type="button" class="btn btn-secondary float-end btn-classes-limit"
                    data-message="Data Events sudah mencapai batas maksimal (3)" style="cursor:not-allowed; opacity:.6;">
                    Tambah Events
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
    <!-- Modal Preview Event -->
    <div class="modal fade" id="eventPreviewModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Preview Event</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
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
                                <th>Location</th>
                                <th>Date</th>
                            </tr>
                            <tr>
                                <td id="modalLocation"></td>
                                <td id="modalDate"></td>
                            </tr>
                            <tr>
                                <th>Time</th>
                                <th>Color</th>
                            </tr>
                            <tr>
                                <td id="modalTime"></td>
                                <td>
                                    <div id="modalColorPreview" style="width:100%; height:30px; border-radius:6px;">
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th colspan="2">Image Info</th>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <strong id="modalImageName">-</strong>
                                    •
                                    <small id="modalImageSize">-</small>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <!-- IMAGE PREVIEW -->
                    <div class="text-center mt-3">
                        <img id="modalPreviewImage" class="img-fluid rounded shadow-sm" style="max-height:300px;"
                            alt="Preview Image">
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
            const btn = e.target.closest('.btn-classes-limit');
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
        $(document).on('click', '.deleteClassButton', function(e) {
            e.preventDefault();

            const id = $(this).data('id');
            const title = $(this).data('title');

            Swal.fire({
                title: 'Apakah Anda yakin?',
                html: `Kelas dengan nama <span style="color:red;">(${title})</span> akan dihapus secara permanen!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('events.destroy', ['slug' => request()->route('slug'), 'event' => ':id']) }}'.replace(':id', id),
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.status === 'success') {

                                // Flasher (jika ada)
                                if (response.flasher) {
                                    flasher.flash(
                                        response.flasher.type,
                                        response.flasher.message
                                    );
                                }

                                // Reload datatable classes
                                if (window.LaravelDataTables &&
                                    window.LaravelDataTables["classes-table"]) {
                                    window.LaravelDataTables["classes-table"].ajax.reload();
                                }

                            } else {
                                Swal.fire(
                                    'Gagal!',
                                    response.message || 'Data gagal dihapus.',
                                    'error'
                                );
                            }
                        },
                        error: function() {
                            Swal.fire(
                                'Gagal!',
                                'Terjadi kesalahan saat menghapus data.',
                                'error'
                            );
                        }
                    });
                }
            });
        });
    </script>

    <script>
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.view-event-btn');
            if (!btn) return;

            // TITLE & BASIC
            document.getElementById('modalTitle').textContent = btn.dataset.title || '-';
            document.getElementById('modalLocation').textContent = btn.dataset.location || '-';
            document.getElementById('modalStatus').textContent = btn.dataset.status || '-';

            // DATE
            const startDate = btn.dataset.startDate;
            const endDate = btn.dataset.endDate;

            document.getElementById('modalDate').textContent =
                endDate ? `${startDate} → ${endDate}` : startDate;

            // TIME
            document.getElementById('modalTime').textContent =
                `${btn.dataset.startTime} - ${btn.dataset.endTime}`;

            // COLOR
            const colorBox = document.getElementById('modalColorPreview');

            if (btn.dataset.isGradient === "1") {
                colorBox.style.background =
                    `linear-gradient(90deg, ${btn.dataset.colorStart}, ${btn.dataset.colorEnd})`;
            } else if (btn.dataset.colorCode) {
                colorBox.style.background = btn.dataset.colorCode;
            } else {
                colorBox.style.background = '#e5e7eb';
            }

            // IMAGE
            const imgSrc = btn.dataset.image;
            const modalImg = document.getElementById('modalPreviewImage');
            modalImg.src = imgSrc;

            // IMAGE NAME
            const fileName = imgSrc.split('/').pop().split('?')[0];
            document.getElementById('modalImageName').textContent = fileName || '-';

            // IMAGE SIZE
            const sizeEl = document.getElementById('modalImageSize');
            sizeEl.textContent = 'Loading...';

            fetch(imgSrc, {
                    method: 'HEAD'
                })
                .then(res => {
                    const size = res.headers.get('Content-Length');
                    if (!size) return sizeEl.textContent = '-';

                    const kb = size / 1024;
                    sizeEl.textContent = kb > 1024 ?
                        (kb / 1024).toFixed(2) + ' MB' :
                        kb.toFixed(2) + ' KB';
                })
                .catch(() => sizeEl.textContent = '-');

            // SHOW MODAL
            new bootstrap.Modal(
                document.getElementById('eventPreviewModal')
            ).show();
        });
    </script>
@endpush
