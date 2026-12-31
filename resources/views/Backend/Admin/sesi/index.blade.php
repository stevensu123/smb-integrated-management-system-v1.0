@extends('layouts.app')
@section('page_title', 'Data Sesi')

@section('breadcrumbs')
    {{ Breadcrumbs::render('sesi') }}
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
            <div class="card-title">Daftar Sesi Belajar</div>
            <button class="btn btn-primary float-end" data-bs-toggle="modal" data-bs-target="#createModal">Tambah
                Sesi Belajar </button>
        </div>
        <!--end::Header-->
        <!--begin::Body-->
        <div class="card-body">
            <!--begin::Row-->
            {{ $dataTable->table(['class' => 'table table-bordered table-striped table-centered']) }}


            <!--end::Row-->
        </div>
    </div>
    <div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="createForm">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="createModalLabel">Tambah Mata Pelajaran</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nama_sesi" class="form-label">Sesi</label>
                            <select class="form-select" id="nama" name="nama" required>
                                <option value="" disabled selected>-- Pilih Sesi --</option>
                                <option value="sesi_1">Sesi 1</option>
                                <option value="sesi_2">Sesi 2</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <div class="time-picker-container">
                                <label for="timepicker">Jam Mulai</label>
                                <input type="time" name="jam_mulai" class="form-control" placeholder="--:-- --">
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="time-picker-container">
                                <label for="timepicker">Jam Selesai</label>
                                <input type="time" name="jam_selesai" class="form-control" placeholder="--:-- --">
                            </div>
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
    <!-- Modal for Editing -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="editForm">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel">Edit Mata Pelajaran</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_nama_sesi" class="form-label">Sesi</label>
                            <select class="form-select" id="edit_nama" name="nama" required>
                                <option value="" disabled>-- Pilih Sesi --</option>
                                <option value="sesi_1">Sesi 1</option>
                                <option value="sesi_2">Sesi 2</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <div class="time-picker-container">
                                <label for="edit_jam_mulai">Jam Mulai</label>
                                <input type="time" id="jam_mulai" name="jam_mulai" class="form-control"
                                    placeholder="--:-- --">
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="time-picker-container">
                                <label for="edit_jam_selesai">Jam Selesai</label>
                                <input type="time" id="jam_selesai" name="jam_selesai" class="form-control"
                                    placeholder="--:-- --">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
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
            let nama = $(this).data('nama');
            let jam_mulai = $(this).data('jam_mulai');
            let jam_selesai = $(this).data('jam_selesai');

            $('#editForm').data('id', id);
            $('#edit_nama').val(nama).change();
            $('#jam_mulai').val(jam_mulai);
            $('#jam_selesai').val(jam_selesai);
        });

        function timeToMinutes(timeStr) {
            let [hours, minutes] = timeStr.split(':').map(Number);
            return hours * 60 + minutes;
        }

        $('#editForm').on('submit', function(e) {
            e.preventDefault();

            let id = $(this).data('id');

            let jam_mulai = $('#jam_mulai').val().substring(0, 5);
            let jam_selesai = $('#jam_selesai').val().substring(0, 5);

            let nama = $('#edit_nama').val();
            let namaFormatted = nama.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase());

            let mulaiMinutes = timeToMinutes(jam_mulai);
            let selesaiMinutes = timeToMinutes(jam_selesai);

            // Validasi Jam Mulai tidak boleh dini hari - pagi buta (00:00 - 07:59)
            if (mulaiMinutes < 480) { // 480 menit = 8 * 60
                Swal.fire('Validasi Gagal!', 'Jam Mulai tidak boleh sebelum jam 08:00 pagi.', 'error');
                return;
            }

            // Validasi Jam Selesai tidak boleh lebih dari jam 12 siang (12:00)
            if (selesaiMinutes > 720) { // 720 menit = 12 * 60
                Swal.fire('Validasi Gagal!', 'Jam Selesai tidak boleh lebih dari jam 12:00 siang.', 'error');
                return;
            }

            // Validasi Jam Selesai harus setelah Jam Mulai
            if (selesaiMinutes <= mulaiMinutes) {
                Swal.fire('Validasi Gagal!', 'Jam Selesai harus setelah Jam Mulai.', 'error');
                return;
            }

            let form = $(this)[0];
            let formData = new FormData(form);
            formData.set('jam_mulai', jam_mulai);
            formData.set('jam_selesai', jam_selesai);

            Swal.fire({
                title: 'Apakah Anda yakin?',
                html: `Apakah Anda ingin mengubah data Sesi dengan nama <span style="color:blue;">(${namaFormatted})</span>?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, ubah!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/sesi/${id}`,
                        type: 'POST',
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            flasher.success(response.message);
                            $('#editModal').modal('hide');
                            window.LaravelDataTables["sesi-table"].ajax.reload();
                        },
                        error: function(xhr) {
                            if (xhr.status === 422) {
                                let errors = xhr.responseJSON.errors;
                                let errorMessages = '';
                                $.each(errors, function(key, value) {
                                    errorMessages += value + '<br>';
                                });
                                Swal.fire('Validasi Gagal', errorMessages, 'error');
                            } else {
                                Swal.fire('Gagal!', 'Terjadi kesalahan saat mengubah data.',
                                    'error');
                            }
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
            var nama = $(this).data('nama');
            console.log("Delete ID:", id);
            console.log("Delete Nama:", nama);
            Swal.fire({
                title: 'Apakah Anda yakin?',
                html: `Data Mapel Dengan Nama <span style="color: red;"> (${nama})</span>  akan dihapus secara permanen!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: 'https://lynx-strong-absolutely.ngrok-free.app/sesi/' + id,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.status === 'success') {
                                // Jika menggunakan Flasher JS
                                flasher.success(response.message); //✅ Ini yang kamu maksud

                                window.LaravelDataTables["sesi-table"].ajax.reload();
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
                url: "{{ route('sesi.store', ['slug' => request()->route('slug')]) }}",
                type: "POST",
                data: formData,
                success: function(response) {
                    if (response.status === 'success') {
                        // Jika menggunakan Flasher JS
                        flasher.success(response.message); //✅ Ini yang kamu maksud
                        $('#createModal').modal('hide');
                        window.LaravelDataTables["sesi-table"].ajax.reload();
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
