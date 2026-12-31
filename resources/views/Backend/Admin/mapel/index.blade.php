@extends('layouts.app')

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
            <div class="card-title">Daftar Kelas</div>
            <button class="btn btn-primary float-end" data-bs-toggle="modal" data-bs-target="#createModal">Tambah
                Mata Pelajaran</button>
        </div>
        <!--end::Header-->
        <!--begin::Body-->
        <div class="card-body">
            <!--begin::Row-->
            {{ $dataTable->table(['class' => 'table table-bordered table-striped table-centered']) }}
            <!-- Edit Modal -->
            <!-- Modal for Editing -->
            <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form id="editForm" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title" id="editModalLabel">Edit Mata Pelajaran</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="nama_mapel" class="form-label">Nama Mata Pelajaran</label>
                                    <input type="text" class="form-control" id="nama_mapel" name="nama_mapel" required>
                                </div>
                                <div class="mb-3">
                                    <label for="active" class="form-label">Active</label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="active">Aktif</option>
                                        <option value="inactive">Tidak Aktif</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form id="createForm">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title" id="createModalLabel">Tambah Mata Pelajaran</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="nama_mapel" class="form-label">Nama Mata Pelajaran</label>
                                    <input type="text" class="form-control" id="nama_mapel" name="nama_mapel" required>
                                </div>
                                <div class="mb-3">
                                    <label for="active" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="active">Aktif</option>
                                        <option value="inactive">Tidak Aktif</option>

                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!--end::Row-->
        </div>
    </div>
@endsection

@push('scripts')
    {!! $dataTable->scripts() !!}
    <script src="https://unpkg.com/@flasher/flasher@2.1.5/dist/flasher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        echo.channel('mapels')
            .listen('.mapel.changed', (event) => {
                if (event.action === 'insert') {
                    console.log('Mapel inserted:', event.mapelData);
                    if (window.LaravelDataTables && window.LaravelDataTables["mapel-table"]) {
                        window.LaravelDataTables["mapel-table"].ajax.reload(null,
                            false); // false = tidak reset pagination
                    }
                } else if (event.action === 'update') {
                    console.log('mapel updated:', event.mapelData);
                    window.LaravelDataTables["mapel-table"].ajax.reload();
                } else if (event.action === 'delete') {
                    console.log('mapel deleted:', event.mapelData);
                    window.LaravelDataTables["mapel-table"].ajax.reload();
                } else if (event.action === 'status_active') {
                    console.log('mapel deleted:', event.mapelData);
                    window.LaravelDataTables["mapel-table"].ajax.reload();
                }
            });
    </script>
    <script>
        $(document).on('click', '.editButton', function() {
            let id = $(this).data('id');
            let nama_mapel = $(this).data('nama_mapel');
            let status = $(this).data('status');

            console.log("ID:", id);
            console.log("Nama Mapel:", nama_mapel);
            console.log("Status:", status);

            $('#nama_mapel').val(nama_mapel);
            $('#status').val(status).change();
            $('#editForm').data('id', id);
        });

        // Handle AJAX submit on form
        $('#editForm').on('submit', function(e) {
            e.preventDefault();

            let id = $(this).data('id');
            let nama_mapel = $('#nama_mapel').val();
            let status = $('#status').val();

            Swal.fire({
                title: 'Apakah Anda yakin?',
                html: `Apakah Anda ingin mengubah data kelas dengan nama <span style="color:blue;">(${nama_mapel})</span>?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, ubah!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `https://lynx-strong-absolutely.ngrok-free.app/mapel/${id}`, // Ganti sesuai route
                        type: 'PUT',
                        data: {
                            _token: '{{ csrf_token() }}',
                            nama_mapel: nama_mapel,
                            status: status
                        },
                        success: function(response) {
                            if (response.status === 'success') {
                                // Jika menggunakan Flasher JS
                                flasher.success(response.message); //✅ Ini yang kamu maksud
                                $('#editModal').modal('hide');
                                window.LaravelDataTables["mapel-table"].ajax.reload();
                                // Alternatif dengan toastr jika hanya pesan

                            } else {

                            }
                        },
                        error: function(xhr) {
                            Swal.fire(
                                'Gagal!',
                                'Terjadi kesalahan saat mengubah data.',
                                'error'
                            );
                        }
                    });
                }
            });
        });
    </script>
    <script>
        $(document).on('click', '.deleteButton', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            var name = $(this).data('name');
            Swal.fire({
                title: 'Apakah Anda yakin?',
                html: `Data Mapel Dengan Nama <span style="color: red;"> (${name})</span>  akan dihapus secara permanen!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: 'https://lynx-strong-absolutely.ngrok-free.app/mapel/' + id,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.status === 'success') {
                                // Jika menggunakan Flasher JS
                                flasher.success(response.message); //✅ Ini yang kamu maksud

                                window.LaravelDataTables["mapel-table"].ajax.reload();
                                // Alternatif dengan toastr jika hanya pesan

                            } else {

                            }
                        },
                        error: function(response) {
                            Swal.fire(
                                'Gagal!',
                                'Data gagal dihapus.',
                                'error'
                            );
                        }
                    });
                }
            });
        });
    </script>

    <script>
        $(document).on('submit', '#createForm', function(e) {
            e.preventDefault();

            let formData = $(this).serialize();
            $.ajax({
                url: "{{ route('mapel.store', ['slug' => request()->route('slug')]) }}",
                type: "POST",
                data: formData,
                success: function(response) {
                    if (response.status === 'success') {
                        // Jika menggunakan Flasher JS
                        flasher.success(response.message); //✅ Ini yang kamu maksud
                        $('#createModal').modal('hide');
                        window.LaravelDataTables["mapel-table"].ajax.reload();
                        // Alternatif dengan toastr jika hanya pesan

                    } else {

                    }
                },
                error: function(xhr) {
                    console.log(xhr);
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Terjadi kesalahan saat menyimpan data.'
                    });
                }
            });
        });
    </script>
@endpush
