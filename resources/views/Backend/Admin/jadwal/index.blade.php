@extends('layouts.app')
@section('page_title', 'Data Jadwal Guru')

@section('breadcrumbs')
    {{ Breadcrumbs::render('jadwal') }}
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

        .timeline-item {
            border-left: 3px solid #0d6efd;
            margin-left: 15px;
            padding: 6px 15px 6px 15px;
            margin-bottom: 12px;
        }

        .timeline-date {
            font-weight: bold;
            color: #0d6efd;
        }

        .timeline-bab {
            font-size: 15px;
        }

        .timeline-note {
            font-size: 14px;
            color: #555;
        }
    </style>
    <div class="card card-info card-outline mb-4">
        <!--begin::Header-->
        <div class="card-header">
            <div class="card-title">Daftar Jadwal Guru</div>
            <a href="{{ route('jadwal.create', ['slug' => request()->route('slug')]) }}" class="btn btn-primary float-end">Tambah Jadwal</a>
        </div>
        <!--end::Header-->
        <!--begin::Body-->
        <div class="card-body">
            <!--begin::Row-->

            {{ $dataTable->table(['class' => 'table table-bordered table-striped table-centered']) }}
            <!-- Edit Modal -->
        </div>
    </div>

    <!-- Modal Show Jadwal -->
    <div class="modal fade" id="showJadwalModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Jadwal Guru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <!-- Informasi Jadwal -->
                    <table class="table table-bordered table-sm">
                        <tbody>
                            <tr>
                                <th>Guru</th>
                                <td id="showGuru"></td>
                            </tr>
                            <tr>
                                <th>Kelas</th>
                                <td id="showKelas"></td>
                            </tr>
                            <tr>
                                <th>Mapel</th>
                                <td id="showMapel"></td>
                            </tr>
                            <tr>
                                <th>Sesi</th>
                                <td id="showSesi"></td>
                            </tr>
                            <tr>
                                <th>Tanggal</th>
                                <td id="showTanggal"></td>
                            </tr>
                            <tr>
                                <th>Jam Mulai</th>
                                <td id="showJamMulai"></td>
                            </tr>
                            <tr>
                                <th>Jam Selesai</th>
                                <td id="showJamSelesai"></td>
                            </tr>
                            <tr>
                                <th>Jumlah Siswa</th>
                                <td id="showJumlahSiswa"></td>
                            </tr>
                        </tbody>
                    </table>

                    <h6 class="mt-4">Daftar Materi</h6>
                    <div class="table-responsive" style="max-height:200px;overflow-y:auto;">
                        <table class="table table-bordered table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:50px;">No</th>
                                    <th>Judul Materi</th>
                                    <th style="width:120px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="showMateriTableBody"></tbody>
                        </table>
                    </div>

                    <!-- Tabel Siswa -->
                    <h6 class="mt-3">Daftar Siswa</h6>
                    <div class="table-responsive" style="max-height:300px;overflow-y:auto;">
                        <table class="table table-bordered table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:50px;">No</th>
                                    <th>Nama Siswa</th>
                                </tr>
                            </thead>
                            <tbody id="showSiswaTableBody"></tbody>
                        </table>
                    </div>
                    <h6 class="mt-4">Timeline Progress Materi</h6>
                    <div id="progressTimeline" style="max-height:300px;overflow-y:auto;"></div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>





@endsection

@push('scripts')
    {!! $dataTable->scripts() !!}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/@flasher/flasher@2.1.5/dist/flasher.min.js"></script>
    <script>
        echo.channel('jadwal-guru')
            .listen('jadwal.guru.changed', (event) => {
                if (event.action === 'insert') {
                    console.log('guru inserted:', event.guruData);
                    if (window.LaravelDataTables && window.LaravelDataTables["jadwal-guru-table"]) {
                        window.LaravelDataTables["jadwal-guru-table"].ajax.reload(null,
                            false); // false = tidak reset pagination
                    }
                } else if (event.action === 'update') {
                    console.log('guru updated:', event.guruData);
                    window.LaravelDataTables["jadwal-guru-table"].ajax.reload();
                } else if (event.action === 'delete') {
                    console.log('guru deleted:', event.guruData);
                    window.LaravelDataTables["jadwal-guru-table"].ajax.reload();
                } else if (event.action === 'status_active') {
                    console.log('guru deleted:', event.guruData);
                    window.LaravelDataTables["jadwal-guru-table"].ajax.reload();
                }
            });
    </script>
    <script>
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('showJadwalBtn')) {
                let id = e.target.getAttribute('data-id');

                fetch(`${@json(url(request()->route('slug') . '/jadwal'))}/${id}`)
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('showGuru').textContent = data.guru;
                        document.getElementById('showKelas').textContent = data.kelas;
                        document.getElementById('showMapel').textContent = data.mapel;
                        document.getElementById('showSesi').textContent = data.sesi;
                        document.getElementById('showTanggal').textContent = data.tanggal;
                        document.getElementById('showJamMulai').textContent = data.jam_mulai;
                        document.getElementById('showJamSelesai').textContent = data.jam_selesai;
                        document.getElementById('showJumlahSiswa').textContent = data.jumlah_siswa;

                        // isi tabel siswa
                        let tbody = document.getElementById('showSiswaTableBody');
                        tbody.innerHTML = '';
                        if (data.siswas.length > 0) {
                            data.siswas.forEach((nama, index) => {
                                let tr = document.createElement('tr');
                                tr.innerHTML = `
                    <td>${index + 1}</td>
                    <td>${nama}</td>
                `;
                                tbody.appendChild(tr);
                            });
                        } else {
                            tbody.innerHTML =
                                `<tr><td colspan="2" class="text-center">Tidak ada siswa</td></tr>`;
                        }

                        // isi tabel materi
                        // isi tabel materi
                        let materiTbody = document.getElementById('showMateriTableBody');
                        materiTbody.innerHTML = '';
                        if (data.materi) {
                            let tr = document.createElement('tr');
                            tr.innerHTML = `
                                <td>1</td>
                                <td>
                                    ${data.materi.judul}<br>
                                    <small class="text-muted">${data.materi.deskripsi ?? ''}</small>
                                </td>
                                <td>
                                    <a href="${data.materi.file_url}" target="_blank" class="btn btn-sm btn-primary">
                                        Lihat PDF
                                    </a>
                                    <a href="${data.materi.thumbnail}" target="_blank" class="btn btn-sm btn-secondary">
                                        Thumbnail
                                    </a>
                                </td>
                            `;
                            materiTbody.appendChild(tr);
                        } else {
                            materiTbody.innerHTML =
                                `<tr><td colspan="3" class="text-center">Belum ada materi</td></tr>`;
                        }


                        let timelineDiv = document.getElementById('progressTimeline');
                        timelineDiv.innerHTML = '';

                        if (data.progress_timeline && data.progress_timeline.length > 0) {
                            data.progress_timeline.forEach(item => {
                                timelineDiv.innerHTML += `
            <div class="timeline-item">
                <div class="timeline-date">${item.tanggal}</div>
                <div class="timeline-bab"><strong>${item.bab_terakhir}</strong></div>
                ${item.note ? `<div class="timeline-note">${item.note}</div>` : ''}
            </div>
        `;
                            });
                        } else {
                            timelineDiv.innerHTML =
                                `<p class="text-muted">Belum ada progress materi untuk jadwal ini.</p>`;
                        }


                        new bootstrap.Modal(document.getElementById('showJadwalModal')).show();
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Gagal memuat data jadwal.');
                    });

            }
        });
    </script>

    <script>
        $(document).on('click', '.editButton', function(e) {
            e.preventDefault();

            const url = $(this).attr('href');
            const guru = $(this).data('guru');
            const kelas = $(this).data('kelas');
            const mapel = $(this).data('mapel');

            Swal.fire({
                title: 'Konfirmasi Edit Jadwal',
                html: `Anda akan mengedit jadwal untuk:<br><br>
                   <strong>Guru:</strong> ${guru}<br>
                   <strong>Kelas:</strong> ${kelas}<br>
                   <strong>Mapel:</strong> ${mapel}<br><br>
                   <span style="color: red;">Data Siswa Pada Jadwal lama akan direset dan Anda harus meng-assign ulang murid ke jadwal ini.</span>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Lanjutkan Edit',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        });
    </script>
    <script>
        $(document).on('click', '.deleteButton', function(e) {
            e.preventDefault();

            const id = $(this).data('id');
            const guru = $(this).data('guru');
            const kelas = $(this).data('kelas');
            const mapel = $(this).data('mapel');

            Swal.fire({
                title: 'Apakah Anda yakin?',
                html: `Anda akan menghapus <strong>Jadwal Mengajar</strong> berikut:<br><br>
               <strong>Guru:</strong> ${guru}<br>
               <strong>Kelas:</strong> ${kelas}<br>
               <strong>Mapel:</strong> ${mapel}<br><br>
               <span style="color: red;">Data ini akan dihapus secara permanen!</span>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `${@json(url(request()->route('slug') . '/jadwal'))}/${id}`,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.status === 'success') {
                                // ✅ Jika pakai flasher.js
                                if (response.flasher) {
                                    flasher.flash(response.flasher.type, response.flasher
                                        .message);
                                }
                                // ✅ Reload DataTable
                                window.LaravelDataTables["jadwal-guru-table"].ajax
                                    .reload(); // Ganti ID sesuai datatable Anda
                            } else {
                                Swal.fire('Gagal!', 'Terjadi kesalahan saat menghapus data.',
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
