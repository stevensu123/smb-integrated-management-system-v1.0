@extends('layouts.app')
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-solid-rounded/css/uicons-solid-rounded.css">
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

    /* ⛔ Hilangkan garis bawah dan ubah style dropdown */
    a.badge.dropdown-toggle.change-status {
        text-decoration: none !important;
        font-size: 0.95rem !important;
        font-weight: 500;
    }

    /* Saat hover tetap tidak underline */
    a.badge.dropdown-toggle.change-status:hover {
        text-decoration: none !important;
    }

    .custom-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        font-weight: bold;
        font-size: 0.9rem;
        border-radius: 999px;
        padding: 0.5rem 1rem 0.5rem 0.5rem;
        background-color: transparent;
    }

    .icon-circle {
        width: 1.8em;
        height: 1.8em;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        color: #fff;
        /* warna icon */
    }

    /* Status-specific styling */
    .custom-badge.approved {
        background: linear-gradient(to right, #4CAF50, #43A047);
        color: #fff;
    }

    .custom-badge.rejected {
        background: linear-gradient(to right, #e53935, #d32f2f);
        color: #fff;
    }

    .custom-badge.pending {
        background: linear-gradient(to right, #f57c00, #ef6c00);
        color: #fff;
    }

    /* Circle background khusus agar kontras dengan modal */
    .custom-badge.pending .icon-circle {
        background-color: #6b3a00;
        /* coklat gelap/oranye tua */
    }

    .custom-badge.approved .icon-circle {
        background-color: #1b5e20;
    }

    .custom-badge.rejected .icon-circle {
        background-color: #b71c1c;
    }

    .fl-wrapper[data-position="top-right"] {
        top: auto !important;
        bottom: 20px !important;
        right: 20px !important;
        left: auto !important;
    }
</style>
@section('page_title', 'Data Siswa Approved')

@section('breadcrumbs')
    {{ Breadcrumbs::render('approval.siswa') }}
@endsection
@section('content')
    <div class="card card-info card-outline mb-4">
        <!--begin::Header-->
        <div class="card-header">
            <div class="card-title">Daftar Siswa Pending</div>
        </div>
        <!--end::Header-->
        <!--begin::Body-->
        <div class="card-body">
            <!--begin::Row-->
            {{ $dataTable->table(['class' => 'table table-bordered table-striped table-centered']) }}
            <!--end::Row-->
        </div>
    </div>
    <div class="modal fade" id="logModal" tabindex="-1" role="dialog" aria-labelledby="logModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Log Penolakan Siswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="logModalBody">
                    <!-- Konten akan dimuat via AJAX -->
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/@flasher/flasher@2.1.5/dist/flasher.min.js"></script>

    <script src=" https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        echo.channel('students')
            .listen('.student.changed', (event) => {
                if (event.action === 'approved') {
                    console.log('Student approved:', event.studentData);

                    if (window.LaravelDataTables && window.LaravelDataTables["approval-siswa-table"]) {
                        window.LaravelDataTables["approval-siswa-table"].ajax.reload(null,
                        false); // reload tanpa reset pagination
                    }
                }
            });
    </script>
    <script>
        $(document).ready(function() {
            // Tambahkan tombol ke div custom
            $('.custom-buttons').html(`
            <button class="btn btn-danger" id="logRejectedSiswa">
                <i class="fas fa-history"></i> Lihat Siswa Ditolak
            </button>
        `);

            // Event klik tombol
            $('#logRejectedSiswa').on('click', function() {
                $('#logModal').modal('show');
                $('#logModalBody').html('<p>Memuat data...</p>');

                // Ambil data via AJAX
                $.ajax({
                    url: "{{ route('siswa.log.rejected.ajax', ['slug' => request()->route('slug')]) }}",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        if (data.length === 0) {
                            $('#logModalBody').html(
                                '<p class="text-muted">Tidak ada Siswa yang ditolak.</p>');
                            return;
                        }

                        let table = `
                                <table class="table table-bordered" id="tableRejectedSiswa">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>NIS</th>
                                            <th>Username</th>
                                            <th>Sekolah</th>
                                            <th>Ditolak Oleh</th>
                                            <th>Role Penolak</th>
                                            <th>Ditolak Pada</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                `;

                        data.forEach(function(siswa, index) {
                            table += `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td>${siswa.nama ?? '-'}</td>
                                    <td>${siswa.nis ?? '-'}</td>
                                    <td>${siswa.username_siswa ?? '-'}</td>
                                    <td>${siswa.sekolah ?? '-'}</td>
                                    <td>${siswa.ditolak_oleh ?? '-'}</td>
                                    <td>${siswa.role_penolak ?? '-'}</td>
                                    <td>${new Date(siswa.rejected_at).toLocaleString()}</td>
                                </tr>
                            `;
                        });

                        table += '</tbody></table>';
                        $('#logModalBody').html(table);
                        $('.custom-toolbar-left').html(`
                            <button class="btn btn-sm btn-outline-danger" id="btnHapusSemuaLog">
                                <i class="bi bi-trash-fill"></i> Hapus Semua Log
                            </button>
                        `);
                        $('#tableRejectedSiswa').DataTable({
                            pageLength: 5,
                            ordering: false,
                            info: false,
                            lengthChange: false,
                            dom: '<"row align-items-center mb-3"' +
                                '<"col-md-6 d-flex align-items-center"l<"custom-toolbar-left">>' +
                                '<"col-md-6"f>' +
                                '>' +
                                'rt' +
                                '<"row mt-2"<"col-sm-12 d-flex justify-content-end"p>>',
                            language: {
                                search: "Cari:",
                                paginate: {
                                    previous: "Sebelumnya",
                                    next: "Berikutnya"
                                },
                                zeroRecords: "Tidak ada data ditemukan",
                            }
                        });
                        $('.custom-toolbar-left').html(`
                    <button class="btn btn-sm btn-outline-danger" id="btnHapusSemuaLog">
                        <i class="bi bi-trash-fill"></i> Hapus Semua Log
                    </button>
                `);
                    },

                    error: function() {
                        $('#logModalBody').html(
                            '<p class="text-danger">Gagal memuat data.</p>');
                    }
                });
            });
        });
    </script>
    <script>
        $(document).on('click', '#btnHapusSemuaLog', function() {
            Swal.fire({
                title: 'Yakin ingin hapus semua log Siswa yang ditolak?',
                text: 'Tindakan ini tidak bisa dibatalkan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('siswa.log.rejected.deleteAll', ['slug' => request()->route('slug')]) }}",
                        type: 'DELETE',
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            // Tutup modal
                            $('#logModal').modal('hide');

                            // Tampilkan notifikasi sukses
                            Swal.fire({
                                title: 'Berhasil!',
                                text: 'Semua log guru ditolak berhasil dihapus.',
                                icon: 'success'
                            });

                            // Kosongkan isi tabel/modal (opsional karena modal sudah tertutup)
                            $('#logModalBody').html(
                                '<p class="text-muted">Tidak ada guru yang ditolak.</p>');
                        },
                        error: function() {
                            Swal.fire({
                                title: 'Gagal!',
                                text: 'Gagal menghapus log. Silakan coba lagi.',
                                icon: 'error'
                            });
                        }
                    });
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#approval-siswa-table').on('click', '.approveBtn', function() {
                let id = $(this).data('id');
                $.ajax({
                    url: `/student/${id}/approve`,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.flasher) {
                            flasher.flash(response.flasher.type, response.flasher.message);
                        }
                        window.LaravelDataTables["approval-siswa-table"].ajax.reload();
                    },
                    error: function() {
                        Swal.fire('Gagal', 'Terjadi kesalahan', 'error');
                    }
                });
            });

            $('#approval-siswa-table').on('click', '.rejectBtn', function() {
                let id = $(this).data('id');
                $.ajax({
                    url: `/student/${id}/reject`,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.flasher) {
                            flasher.flash(response.flasher.type, response.flasher.message);
                        }
                        window.LaravelDataTables["approval-siswa-table"].ajax.reload();
                    },
                    error: function() {
                        Swal.fire('Gagal', 'Terjadi kesalahan', 'error');
                    }
                });
            });
        });
    </script>



    {!! $dataTable->scripts() !!}
@endpush
