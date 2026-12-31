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
</style>
@section('page_title', 'Data Siswa')

@section('breadcrumbs')
    {{ Breadcrumbs::render('siswa') }}
@endsection
@section('content')
    <div class="card card-info card-outline mb-4">
        <!--begin::Header-->
        <div class="card-header">
            <div class="card-title">Daftar Siswa</div>
            <a class="btn btn-primary float-end" href="{{ route('students.create', ['slug' => request()->route('slug')]) }}">Tambah Kelas</a>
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
                                Detail Siswa - NIS <span id="nis"></span>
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
                                        <th>Kelas</th>
                                        <td id="detailKelas"></td>
                                    </tr>
                                    <tr>
                                        <th>Umur</th>
                                        <td id="detailUmur"></td>
                                    </tr>
                                    <tr>
                                        <th>Sekolah</th>
                                        <td id="detailSekolah"></td>
                                    </tr>
                                    <tr>
                                        <th>No. HP</th>
                                        <td id="detailNohp"></td>
                                    </tr>
                                    <tr>
                                        <th>Alamat</th>
                                        <td id="detailAlamat"></td>
                                    </tr>
                                    <tr>
                                        <th>Hobi</th>
                                        <td>
                                            <span id="detailHobi" class="badge "></span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td><span id="detailStatus" class="badge"></span></td>
                                    </tr>
                                    <tr>
                                        <th>Kode QR Siswa</th>
                                        <td>

                                            <button class="btn btn-sm btn-primary mt-2" id="showQrButton">Lihat QR</button>
                                            <button class="btn btn-sm btn-primary mt-2" id="closeQrButton" hidden>Tutup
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
                            <!-- Tabel Detail Orang Tua -->
                            <h6 class="mt-4">Detail Orang Tua</h6>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Nama Ayah</th>
                                        <th>Nama Ibu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td id="detailNamaAyah"></td>
                                        <td id="detailNamaIbu"></td>
                                    </tr>
                                </tbody>
                                <thead>
                                    <tr>
                                        <th>Umur Ayah</th>
                                        <th>Umur Ibu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td id="detailUmurAyah"></td>
                                        <td id="detailUmurIbu"></td>
                                    </tr>
                                </tbody>
                                <thead>
                                    <tr>
                                        <th>No. HP Ayah</th>
                                        <th>No. HP Ibu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td id="detailNohpAyah"></td>
                                        <td id="detailNohpIbu"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="modal-footer justify-content-end">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>



        </div>
    </div>
@endsection

@push('scripts')
    <script src=" https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        echo.channel('students')
            .listen('.student.changed', (event) => {
                if (event.action === 'insert') {
                    console.log('Student inserted:', event.studentData);
                    if (window.LaravelDataTables && window.LaravelDataTables["siswa-table"]) {
                        window.LaravelDataTables["siswa-table"].ajax.reload(null,
                            false); // false = tidak reset pagination
                    }
                } else if (event.action === 'update') {
                    console.log('Student updated:', event.studentData);
                    window.LaravelDataTables["siswa-table"].ajax.reload();
                } else if (event.action === 'delete') {
                    console.log('Student deleted:', event.studentData);
                    window.LaravelDataTables["siswa-table"].ajax.reload();
                } else if (event.action === 'status_active') {
                    console.log('Student deleted:', event.studentData);
                    window.LaravelDataTables["siswa-table"].ajax.reload();
                }
            });
    </script>
    <script>
        $(document).ready(function() {
            let table = window.LaravelDataTables["siswa-table"];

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
                    html: "{!! session('success') !!}".replace(/Data siswa '(.*?)' berhasil ditambahkan\./,
                        "Data siswa <span style='color:green;'>$1</span> berhasil ditambahkan."),
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
            });
        </script>
    @endif


    <script>
        $(document).on('click', '.deleteButton', function(e) {
            e.preventDefault();

            const studentName = $(this).data('name');
            const studentId = $(this).data('id');

            Swal.fire({
                title: `Are you sure?`,
                text: `You are about to delete ${studentName}. This action cannot be undone!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Send delete request to server
                    $.ajax({
                        url: `https://lynx-strong-absolutely.ngrok-free.app/students/${studentId}`,
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {

                            if (response.status === 'success' || response.status === 'error') {
                                const toastrConfig = response.toastr;
                                toastr.options = {
                                    positionClass: toastrConfig.positionClass,
                                    closeButton: toastrConfig.closeButton,
                                    progressBar: toastrConfig.progressBar,
                                };
                                if (toastrConfig.type === 'success') {
                                    toastr.success(toastrConfig.message);
                                    window.LaravelDataTables["siswa-table"].ajax.reload();
                                } else if (toastrConfig.type === 'error') {
                                    toastr.error(toastrConfig.message);
                                }
                            }


                        },
                        error: function() {
                            toastr.error(`Failed to delete ${studentName}. Please try again.`);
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
                url: `https://lynx-strong-absolutely.ngrok-free.app/students/${id}`, // Endpoint Laravel
                method: 'GET',
                success: function(data) {
                    $('#nis').text(`: ${data.student.nis}`);
                    $('#detailNama').text(`: ${data.student.nama}`);
                    $('#detailKelas').text(`: ${data.student.class?.nama_kelas ?? '-'}`);
                    $('#detailUmur').text(`: ${data.student.umur}`);
                    $('#detailSekolah').text(`: ${data.student.sekolah}`);
                    $('#detailNohp').text(`: ${data.student.nohp}`);
                    $('#detailAlamat').text(`: ${data.student.alamat}`);

                    // Hobi dengan badge untuk setiap elemen
                    const hobiData = data.student.hobi; // Ambil data hobi
                    let hobiList = [];

                    try {
                        hobiList = Array.isArray(hobiData) ? hobiData : JSON.parse(
                            hobiData); // Ubah menjadi array jika diperlukan
                    } catch (error) {
                        console.error("Gagal memparsing hobi:", error);
                    }

                    // Warna badge
                    const hobiColors = ['bg-info', 'bg-success', 'bg-warning', 'bg-danger',
                        'bg-primary'
                    ];

                    $('#detailHobi').html(''); // Kosongkan elemen sebelum mengisi ulang

                    hobiList.forEach((hobi, index) => {
                        console.log("Hobi Data:", hobiList);
                        const badgeColor = hobiColors[index % hobiColors
                            .length]; // Rotasi warna jika jumlah hobi lebih banyak dari warna
                        $('#detailHobi').append(`
                        <span class="badge ${badgeColor} me-1" style="font-size: 0.9rem;">${hobi}</span>
                    `); // Tambahkan badge untuk setiap hobi
                    });

                    function normalizeStatus(status) {
                        return (status || '').toLowerCase().replace(/-/g, '_');
                    }

                    const statusBadge = {
                        active: 'badge bg-success',
                        in_active: 'badge bg-danger',
                        pending: 'badge bg-secondary',
                    };

                    const statusText = {
                        active: 'Active',
                        in_active: 'Non Active',
                        pending: 'Pending',
                    };

                    const statusKey = normalizeStatus(data.student.aktivasi_status);

                    $('#detailStatus')
                        .text(statusText[statusKey] || 'Unknown')
                        .removeClass()
                        .addClass(statusBadge[statusKey] || 'badge bg-warning');

                    // status approved
                    const statusVerifikasiBadge = {
                        aprroved: 'custom-badge approved',
                        pending: 'custom-badge pending',
                        reject: 'custom-badge rejected',
                    };

                    const statusVerifikasiText = {
                        approved: 'Approved',
                        pending: 'Pending',
                        reject: 'Reject',
                    };

                    const statusVerifikasiIcon = {
                        approved: '<i class="bi bi-check-lg"></i>',
                        pending: '<i class="bi bi-clock-history"></i>',
                        reject: '<i class="bi bi-x-lg"></i>',
                    };
                    const statusVerifikasiKey = normalizeStatus(data.student.verifikasi_status);

                    // Update badge tampilannya
                    $('#detailApproved')
                        .removeClass()
                        .addClass(statusVerifikasiBadge[statusVerifikasiKey] || 'custom-badge pending')
                        .html(`
                            <div class="icon-circle">${statusVerifikasiIcon[statusVerifikasiKey] || '?'}</div>
                            <span class="status-text">${statusVerifikasiText[statusVerifikasiKey] || 'Unknown'}</span>
                        `);
                        $('#qrCodeName').text(`Nama QR: ${data.qrCodeName || 'Tidak Diketahui'}`);
                    // QR Code
                    $('#qrCodeImage').attr('src', data.qrCodeUrl);
                    $('#qrCodeContainer').hide(); // Sembunyikan QR di awal
                    $('#showQrButton').show();
                    $('#closeQrButton').hide();

                    // Detail Orang Tua
                    $('#detailNamaAyah').text(`: ${data.student.details?.nama_ayah ?? '-'}`);
                    $('#detailNamaIbu').text(`: ${data.student.details?.nama_ibu ?? '-'}`);
                    $('#detailUmurAyah').text(`: ${data.student.details?.umur_ayah ?? '-'}`);
                    $('#detailUmurIbu').text(`: ${data.student.details?.umur_ibu ?? '-'}`);
                    $('#detailNohpAyah').text(`: ${data.student.details?.nohp_ayah ?? '-'}`);
                    $('#detailNohpIbu').text(`: ${data.student.details?.nohp_ibu ?? '-'}`);

                    $('#showModal').modal('show');
                },
                error: function() {
                    alert('Gagal mengambil data siswa.');
                },
            });
        });

        // Tampilkan QR Code
        $(document).on('click', '#showQrButton', function() {
            $('#qrCodeContainer').show();
            $(this).hide();
            $('#closeQrButton').show().removeAttr('hidden'); // Tampilkan dan pastikan atribut hidden dihapus
        });

        // Sembunyikan QR Code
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
                url: '{{ route('siswa.update-status', ['slug' => request()->route('slug')]) }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id,
                    status: status
                },
                success: function(response) {

                    if (response.status === 'success' || response.status === 'error') {
                        const toastrConfig = response.toastr;
                        toastr.options = {
                            positionClass: toastrConfig.positionClass,
                            closeButton: toastrConfig.closeButton,
                            progressBar: toastrConfig.progressBar,
                        };
                        if (toastrConfig.type === 'success') {
                            toastr.success(toastrConfig.message);
                            window.LaravelDataTables["siswa-table"].ajax.reload();
                        } else if (toastrConfig.type === 'error') {
                            toastr.error(toastrConfig.message);
                        }
                    }


                },
                error: function() {
                    toastr.error(`Failed to delete ${studentName}. Please try again.`);
                }
            });
        });
    </script>



    {!! $dataTable->scripts() !!}
@endpush
