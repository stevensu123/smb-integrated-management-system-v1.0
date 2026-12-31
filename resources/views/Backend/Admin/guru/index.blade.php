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
@section('page_title', 'Data Guru')

@section('breadcrumbs')
    {{ Breadcrumbs::render('guru') }}
@endsection
@section('content')
    <div class="card card-info card-outline mb-4">
        <!--begin::Header-->
        <div class="card-header">
            <div class="card-title">Daftar Siswa</div>
            <a href="{{ route('guru.create', ['slug' => request()->route('slug')]) }}" class="btn btn-primary float-end">Tambah Guru</a>
        </div>
        <!--end::Header-->
        <!--begin::Body-->
        <div class="card-body">
            <!--begin::Row-->

            <!-- Filter -->
            <div class="row mb-2">
                <div class="col-md-2">
                    <label for="filter-status">Filter Status:</label>
                    <select id="filter-status" class="form-select">
                        <option value="">Semua</option>
                        <option value="active">Active</option>
                        <option value="pending">Pending</option>
                        <option value="non-active">Non-active</option>
                    </select>
                </div>
            </div>
            {{ $dataTable->table(['class' => 'table table-bordered table-striped table-centered']) }}
            <!--end::Row-->
            <div class="modal fade" id="showModal" tabindex="-1" aria-labelledby="showModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <!-- Modal Header -->
                        <div class="modal-header d-flex justify-content-between align-items-center">
                            <h5 class="modal-title mb-0" id="showModalLabel">
                                Detail Guru - NIS <span id="detailNis"></span>
                            </h5>
                            <div class="d-flex align-items-center gap-2">
                                <span id="detailApproved" class="custom-badge approved">APPROVED</span>
                            </div>
                        </div>

                        <!-- Modal Body -->
                        <div class="modal-body">
                            <table class="table table-striped">
                                <tbody>
                                    <tr>
                                        <th>Nama</th>
                                        <td id="detailNama"></td>
                                    </tr>
                                    <tr>
                                        <th>Tempat Lahir</th>
                                        <td id="detailTempatLahir"></td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Lahir</th>
                                        <td id="detailTanggalLahir"></td>
                                    </tr>
                                    <tr>
                                        <th>Umur</th>
                                        <td id="detailUmur"></td>
                                    </tr>
                                    <tr>
                                        <th>Pendidikan Terakhir</th>
                                        <td id="detailPendidikan"></td>
                                    </tr>
                                    <tr>
                                        <th>No. HP</th>
                                        <td id="detailNohp"></td>
                                    </tr>
                                    <tr>
                                        <th>Status Aktivasi</th>
                                        <td><span id="detailStatus" class="badge"></span></td>
                                    </tr>
                                    <tr>
                                        <th>Kode QR</th>
                                        <td>
                                            <button class="btn btn-sm btn-primary mt-2" id="showQrButton">Lihat QR</button>
                                            <button class="btn btn-sm btn-danger mt-2" id="closeQrButton" hidden>Tutup
                                                QR</button>
                                            <div id="qrCodeContainer" style="display: none; text-align: center;">
                                                <img id="qrCodeImage" style="max-width: 150px; margin-bottom: 10px;"
                                                    alt="QR Code">
                                                <p id="qrCodeName" style="font-size: 0.9rem; color: #333;"></p>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- Bagian yang dulunya Detail Orang Tua -->
                            <h6 class="mt-4">Detail Mengajar dan Informasi Tambahan</h6>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Kelas Mengajar</th>
                                        <th>Hobi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td id="detailKelasMengajar"></td>
                                        <td id="detailHobi2"></td>
                                    </tr>
                                </tbody>
                                <thead>
                                    <tr>
                                        <th>Mapel</th>
                                        <th>Wali Kelas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td id="detailMapel2"></td>
                                        <td id="detailWaliKelas2"></td>
                                    </tr>
                                </tbody>
                                <thead>
                                    <tr>
                                        <th colspan="2">Alamat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td id="detailAlamat2" colspan="2"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Modal Footer -->
                        <div class="modal-footer justify-content-end">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>





        </div>
    </div>
@endsection

@push('scripts')
    <script src=" https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/@flasher/flasher@2.1.5/dist/flasher.min.js"></script>
    <script>
        echo.channel('gurus')
            .listen('.guru.changed', (event) => {
                if (event.action === 'insert') {
                    console.log('guru inserted:', event.guruData);
                    if (window.LaravelDataTables && window.LaravelDataTables["guru-table"]) {
                        window.LaravelDataTables["guru-table"].ajax.reload(null,
                            false); // false = tidak reset pagination
                    }
                } else if (event.action === 'update') {
                    console.log('guru updated:', event.guruData);
                    window.LaravelDataTables["guru-table"].ajax.reload();
                } else if (event.action === 'delete') {
                    console.log('guru deleted:', event.guruData);
                    window.LaravelDataTables["guru-table"].ajax.reload();
                } else if (event.action === 'status_active') {
                    console.log('guru deleted:', event.guruData);
                    window.LaravelDataTables["guru-table"].ajax.reload();
                }
            });
    </script>
    <script>
        $(document).ready(function() {
            let table = window.LaravelDataTables["guru-table"];

            // Tambahkan event saat filter diubah
            $('#filter-status').change(function() {
                table.ajax.reload();
            });

            // Kirim nilai filter ke server
            table.on('preXhr.dt', function(e, settings, data) {
                data.status = $('#filter-status').val();
            });
        });
    </script>
    <!--end::JavaScript-->
    @php $success = session()->pull('success'); @endphp
    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                console.log("SweetAlert triggered");
                Swal.fire({
                    title: 'Berhasil!',
                    html: "{!! session('success') !!}".replace(/Data Guru '(.*?)' berhasil ditambahkan\./,
                        "Data Guru <span style='color:green;'>$1</span> berhasil ditambahkan."),
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
            });
        </script>
    @endif


    <script>
        window.routes = {
            guruDestroy: @json(route('guru.destroy', ['slug' => request()->route('slug'), 'guru' => ':id']))
        };
        $(document).on('click', '.deleteButton', function(e) {
            e.preventDefault();

            const guruName = $(this).data('nama');
            const guruId = $(this).data('id');

            Swal.fire({
                title: `Are you sure?`,
                text: `You are about to delete ${guruName}. This action cannot be undone!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Send delete request to server
                     const deleteUrl = window.routes.guruDestroy.replace(':id', guruId);
                    $.ajax({
                        url: deleteUrl,
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {

                            if (response.flasher) {
                                flasher.flash(response.flasher.type, response.flasher.message);
                            }
                            window.LaravelDataTables["guru-table"].ajax.reload();


                        },
                        error: function() {
                            toastr.error(`Failed to delete ${guruName}. Please try again.`);
                        }
                    });
                }
            });
        });
    </script>

    <script>
        $(document).on('click', '.showButton', function() {
            const id = $(this).data('id');

            $.ajax({
                url: `https://jeffie-perfidious-unexperientially.ngrok-free.dev/guru/${id}`,
                method: 'GET',
                success: function(data) {
                    const guru = data.guru;

                    $('#detailNis').text(guru.nis);
                    $('#detailNama').text(guru.nama);
                    $('#detailTempatLahir').text(guru.tempat_lahir);
                    $('#detailTanggalLahir').text(guru.tanggal_lahir);
                    $('#detailUmur').text(guru.umur);
                    $('#detailPendidikan').text(guru.pendidikan_terakhir);
                    $('#detailNohp').text(guru.nohp);

                    // Aktivasi Status
                    const aktivasi = (guru.aktivasi_status || '').toLowerCase();
                    const statusBadge = {
                        active: 'badge bg-success',
                        in_active: 'badge bg-danger',
                        cuti: 'badge bg-warning',
                    };
                    const statusText = {
                        active: 'Active',
                        in_active: 'Non Active',
                        cuti: 'Cuti',
                    };
                    $('#detailStatus')
                        .removeClass()
                        .addClass(statusBadge[aktivasi] || 'badge bg-secondary')
                        .text(statusText[aktivasi] || 'Unknown');

                    // Verifikasi Status
                    const verif = (guru.verifikasi_status || '').toLowerCase();
                    const verifClass = {
                        approved: 'custom-badge approved',
                        pending: 'custom-badge pending',
                        rejected: 'custom-badge rejected',
                    };
                    const verifIcon = {
                        approved: '<i class="bi bi-check-lg"></i>',
                        pending: '<i class="bi bi-clock-history"></i>',
                        rejected: '<i class="bi bi-x-lg"></i>',
                    };
                    const verifText = {
                        approved: 'Approved',
                        pending: 'Pending',
                        rejected: 'Rejected',
                    };
                    $('#detailApproved')
                        .removeClass()
                        .addClass(verifClass[verif] || 'custom-badge pending')
                        .html(`
                    <div class="icon-circle">${verifIcon[verif] || '?'}</div>
                    <span class="status-text">${verifText[verif] || 'Unknown'}</span>
                `);

                    // QR Code
                    $('#qrCodeName').text(`Nama QR: ${data.qrCodeName || 'Tidak Diketahui'}`);
                    $('#qrCodeImage').attr('src', data.qrCodeUrl);
                    $('#qrCodeContainer').hide();
                    $('#showQrButton').show();
                    $('#closeQrButton').hide();

                    // Bagian tambahan
                    const kelasMengajar = guru.kelas_mengajar ?? [];
                    $('#detailKelasMengajar').html('');
                    kelasMengajar.forEach(kelas => {
                        $('#detailKelasMengajar').append(
                            `<span class="badge bg-secondary me-1">${kelas.nama_kelas}</span>`
                        );
                    });

                    // Hobi
                    let hobiList = [];
                    try {
                        hobiList = Array.isArray(guru.hobi) ? guru.hobi : JSON.parse(guru.hobi);
                    } catch (e) {
                        console.error('Gagal parsing hobi:', e);
                    }
                    $('#detailHobi2').html('');
                    hobiList.forEach((hobi, i) => {
                        const color = ['bg-primary', 'bg-success', 'bg-info'][i % 3];
                        $('#detailHobi2').append(
                            `<span class="badge ${color} me-1">${hobi}</span>`);
                    });

                    // Mapel & Wali Kelas & Alamat
                    $('#detailMapel2').text(guru.mapel?.nama_mapel ?? '-');
                    if (guru.wali_kelas) {
                        $('#detailWaliKelas2').text(guru.wali_kelas.nama_kelas);
                    } else {
                        // Periksa apakah semua kelas_mengajar punya wali_kelas_id
                        const kelasKosong = guru.kelas_mengajar.filter(k => k.wali_kelas_id === null);

                        if (kelasKosong.length === 0 && guru.kelas_mengajar.length > 0) {
                            $('#detailWaliKelas2').text('Semua kelas sudah memiliki wali kelas');
                        } else {
                            $('#detailWaliKelas2').text('-');
                        }
                    }
                    $('#detailAlamat2').text(guru.alamat);

                    $('#showModal').modal('show');
                },
                error: function() {
                    alert('Gagal mengambil data guru.');
                },
            });
        });

        // QR Code toggle
        $(document).on('click', '#showQrButton', function() {
            $('#qrCodeContainer').show();
            $(this).hide();
            $('#closeQrButton').show().removeAttr('hidden');
        });

        $(document).on('click', '#closeQrButton', function() {
            $('#qrCodeContainer').hide();
            $(this).hide();
            $('#showQrButton').show();
        });
    </script>


    <script>
        $(document).on('click', '.change-status', function(e) {
            e.preventDefault();
            let id = $(this).data('id');
            let status = $(this).data('status');

            $.ajax({
                url: '{{ route('guru.update-status', ['slug' => request()->route('slug')]) }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id,
                    status: status
                },
                success: function(response) {

                    if (response.flasher) {
                        flasher.flash(response.flasher.type, response.flasher.message);
                    }
                    window.LaravelDataTables["guru-table"].ajax.reload();

                },
                error: function() {
                    toastr.error(`Failed to delete ${guruName}. Please try again.`);
                }
            });
        });
    </script>



    {!! $dataTable->scripts() !!}
@endpush
