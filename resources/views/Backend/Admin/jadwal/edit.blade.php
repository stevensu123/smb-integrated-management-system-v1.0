@extends('layouts.app')
@section('page_title', 'Edit Jadwal')

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_jadwal', $jadwal) }}
@endsection
@section('content')
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.4.1/css/all.css"
        integrity="sha384-5sAR7xN1Nv6T6+dT2mhtzEpVJvfS3NScPQTrOxhwjIuvcA67KV2R5Jz6kr4abQsz" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
    <style>
        .materi-hidden {
            display: none !important;
        }

        .mySwiper {
            width: 100%;
            height: auto;
        }

        .mySwiper .swiper-slide {
            display: flex;
            justify-content: center;
            align-items: stretch;
            /* semua card sama tinggi */
        }

        .materi-card {
            width: 100%;
            height: 100% display: flex;
            gap: 1rem;
            align-items: center;
            padding: 1rem;
            border-radius: 1rem;
            background: #ede7f6;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        /* Efek Buku */
        .book {
            position: relative;
            width: 120px;
            height: 160px;
            transform-style: preserve-3d;
            transform: rotateY(-20deg);
            transition: transform 0.4s ease;
        }

        .book:hover {
            transform: rotateY(-35deg);
        }

        .book-cover {
            position: absolute;
            width: 120px;
            height: 160px;
            background-size: cover;
            background-position: center;
            border: 1px solid #ccc;
            border-radius: 4px 0 0 4px;
            box-shadow: 5px 8px 18px rgba(0, 0, 0, 0.25);
            transform: translateZ(20px);
        }

        .book::before {
            content: "";
            position: absolute;
            top: 0;
            right: -20px;
            width: 20px;
            height: 160px;
            background: linear-gradient(to right, #eee, #ddd);
            transform: rotateY(90deg);
            transform-origin: left;
            border-radius: 0 4px 4px 0;
        }

        .book::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 120px;
            height: 160px;
            background: #fefefe;
            border: 1px solid #ddd;
            transform: rotateY(180deg) translateZ(20px);
            border-radius: 0 4px 4px 0;
        }

        /* Info */
        .materi-info {
            flex: 1;
        }

        .materi-title {
            font-weight: 700;
            color: #311b92;
        }

        .materi-author {
            font-size: 0.9rem;
            font-style: italic;
            color: #4527a0;
            margin-bottom: 0.5rem;
        }

        .materi-desc {
            font-size: 0.85rem;
            color: #333;
            margin-bottom: 0.75rem;
        }

        .btn-pill {
            border-radius: 50px;
            padding: 0.4rem 1.2rem;
            font-size: 0.9rem;
            font-weight: 600;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }

        .wizard-step {
            display: none;
        }

        .wizard-step.active {
            display: block;
        }

        .sidebar-step {
            padding: 20px;
            border-left: 4px solid transparent;
            cursor: pointer;
        }

        .sidebar-step.active {
            background-color: #fff;
            border-left: 4px solid red;
            font-weight: bold;
            color: red;
        }

        .sidebar-step i {
            font-size: 1.2rem;
            margin-right: 10px;
        }

        .btn-danger {
            background-color: red;
            border: none;
        }

        .form-control {
            height: 45px;
        }

        .form-control.is-valid {
            border-color: #198754;
        }

        .choices.is-valid .choices__inner {
            border-color: #198754;
            padding-right: 2.25rem;
            /* Ruang untuk ikon */
            background-image: url('data:image/svg+xml,%3csvg xmlns="http://www.w3.org/2000/svg" fill="%23198754" viewBox="0 0 16 16"%3e%3cpath d="M10.97 4.97a.75.75 0 011.07 1.05L8.475 10.98a.75.75 0 01-1.07 0L4.954 8.528a.75.75 0 111.07-1.05l1.939 1.945 3.007-3.503z"/%3e%3c/svg%3e');
            background-repeat: no-repeat;
            background-position: right calc(0.375em + 0.1875rem) center;
            background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
        }

        .choices.is-invalid .choices__inner {
            border-color: #dc3545;
            padding-right: 2.25rem;
            /* Ruang untuk ikon */
            background-image: url('data:image/svg+xml,%3csvg xmlns="http://www.w3.org/2000/svg" fill="%23dc3545" viewBox="0 0 16 16"%3e%3cpath d="M4.646 4.646a.5.5 0 01.708 0L8 7.293l2.646-2.647a.5.5 0 01.708.708L8.707 8l2.647 2.646a.5.5 0 01-.708.708L8 8.707l-2.646 2.647a.5.5 0 01-.708-.708L7.293 8 4.646 5.354a.5.5 0 010-.708z"/%3e%3c/svg%3e');
            background-repeat: no-repeat;
            background-position: right calc(0.375em + 0.1875rem) center;
            background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
        }

        /* Menghilangkan margin bawah pada elemen .choices */
        .choices {
            margin-bottom: 0 !important;
        }

        .choices__heading {
            font-size: 16px;
        }

        .modal-body h6 {
            border-bottom: 1px solid #ddd;
            padding-bottom: 4px;
        }

        .pilih-pendidikan:hover {
            background-color: #0d6efd;
            color: white;
        }

        .container-checkbox {
            max-width: 640px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 13px;
        }

        ul.ks-cboxtags {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        ul.ks-cboxtags li {
            display: inline-block;
            margin: 3px;
        }

        ul.ks-cboxtags li label {
            display: inline-block;
            background-color: rgba(255, 255, 255, .9);
            border: 2px solid rgba(139, 139, 139, .3);
            color: #adadad;
            border-radius: 25px;
            padding: 8px 18px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.2s ease-in-out;
            position: relative;
            font-weight: 600;
        }

        ul.ks-cboxtags li label::before {
            font-family: "Font Awesome 5 Free";
            content: "\f067";
            font-weight: 900;
            margin-right: 6px;
            font-size: 12px;
            transition: all 0.3s ease-in-out;
        }

        ul.ks-cboxtags li input[type="checkbox"]:checked+label::before {
            content: "\f00c";
            /* check icon */
            transform: rotate(-360deg);
            color: white;
        }

        ul.ks-cboxtags li input[type="checkbox"]:checked+label {
            background-color: #00c9d8;
            color: #fff;
            border: 2px solid #0cd6f0;
        }

        ul.ks-cboxtags li input[type="checkbox"] {
            position: absolute;
            opacity: 0;
        }
    </style>
    <div class="card card-info card-outline mb-4">
        <!--begin::Header-->
        <div class="card-header">
            <div class="card-title">Form Tambah Siswa</div>
            <a href="{{ route('guru.index', ['slug' => request()->route('slug')]) }}" class="btn btn-secondary btn-sm float-end">Back</a>
        </div>
        <!--end::Header-->
        <!--begin::Form-->

        <form action="{{ route('jadwal.update', ['slug' => request()->route('slug'), 'jadwal' => $jadwal->id]) }}" method="POST">
            @csrf
            @method('PUT')
            <!-- Hidden data lama -->
            <input type="hidden" id="jadwalId" value="{{ $jadwal->id }}">
            <input type="hidden" id="guruLama" value="{{ $jadwal->guru_id }}">
            <div class="row p-3">
                <div class="mb-3">
                    <label>Guru</label>
                    <select name="guru_id" id="guruSelect" class="form-select">
                        <option value="">-- Pilih Guru --</option>
                        @foreach ($gurus as $guru)
                            <option value="{{ $guru->id }}" {{ $jadwal->guru_id == $guru->id ? 'selected' : '' }}>
                                {{ $guru->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Kelas</label>
                    <select name="kelas_id" id="kelasSelect" class="form-select">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach ($kelas as $kls)
                            <option value="{{ $kls->id }}" {{ $jadwal->kelas_id == $kls->id ? 'selected' : '' }}>
                                {{ $kls->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Materi Terpilih</label>
                    <div class="input-group">
                        <input type="hidden" name="materi_id" id="materi_id" value="{{ $jadwalguru->materi_id ?? '' }}">
                        <input type="text" id="materi_nama" class="form-control bg-light"
                            value="{{ $jadwalguru->materi->judul ?? '' }}" readonly data-bs-toggle="modal"
                            data-bs-target="#materiModal" placeholder="Klik untuk pilih materi">
                    </div>
                    <small class="text-muted">Klik pada kotak di atas untuk memilih materi</small>
                </div>



                <div class="mb-3">
                    <label>Mapel</label>
                    <input type="text" class="form-control" value="{{ $mapelDariGuru->nama_mapel ?? '-' }}" readonly>
                    <input type="hidden" name="mapel_id" value="{{ $mapelDariGuru->id ?? '' }}">
                </div>

                <div class="mb-3">
                    <label>Minggu Ke</label>
                    <input type="number" name="minggu_ke" class="form-control" min="1" max="5"
                        value="{{ $jadwalguru->minggu_ke }}">
                </div>

                <div class="mb-3">
                    <label>Sesi</label>
                    <select name="sesi_id" id="sesiSelect" class="form-select">
                        @foreach ($sesis as $sesi)
                            <option value="{{ $sesi->id }}" data-jam-mulai="{{ $sesi->jam_mulai }}"
                                data-jam-selesai="{{ $sesi->jam_selesai }}"
                                {{ $jadwal->sesi_id == $sesi->id ? 'selected' : '' }}>
                                {{ ucwords(str_replace('_', ' ', $sesi->nama)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Jam info -->
                <div class="row" id="jamInfo" style="display: none;">
                    <div class="col-md-6 mb-2">
                        <div class="p-3 rounded text-white" style="background-color: #87CEFA;">
                            <strong>Jam Mulai:</strong> <span id="jamMulaiText"></span>
                        </div>
                    </div>
                    <div class="col-md-6 mb-2">
                        <div class="p-3 rounded text-dark" style="background-color: #FFFACD;">
                            <strong>Jam Selesai:</strong> <span id="jamSelesaiText"></span>
                        </div>
                    </div>
                </div>

                <div class="col-md-12 mb-3 mt-3">
                    <button type="submit" class="btn btn-warning w-100">Update Jadwal</button>
                </div>
            </div>
        </form>

    </div>
    <!-- Modal -->
    <div class="modal fade" id="materiModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content rounded-4 shadow-lg">

                <!-- HEADER MODAL -->
                <div class="modal-header bg-light border-bottom-0 rounded-top-4">
                    <h5 class="modal-title fw-bold">📚 Pilih Materi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- BODY MODAL -->
                <div class="modal-body">

                    <!-- 🔍 Search & Filter -->
                    <div class="d-flex gap-3 mb-3">
                        <input type="text" id="searchMateri" class="form-control" placeholder="Cari materi...">

                        <select id="filterMapel" class="form-select" style="max-width: 250px;">
                            <option value="">Semua Mapel</option>
                            @foreach ($mapels as $mapel)
                                <option value="{{ $mapel->id }}">{{ $mapel->nama_mapel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Swiper -->
                    <div class="swiper mySwiper">
                        <div class="swiper-wrapper" id="materiList">
                            @foreach ($materis as $materi)
                                <div class="swiper-slide materi-item" data-judul="{{ strtolower($materi->judul) }}"
                                    data-deskripsi="{{ strtolower($materi->deskripsi ?? '') }}"
                                    data-mapel="{{ $materi->mapel_id }}">
                                    <div class="materi-card d-flex align-items-center p-3 shadow-sm rounded-3">

                                        <!-- Buku 3D -->
                                        <div class="book">
                                            <div class="book-cover"
                                                style="background-image: url('{{ $materi->thumbnail_url }}')"></div>
                                        </div>


                                        <!-- Info -->
                                        <div class="materi-info ms-3">
                                            <h5 class="materi-title fw-semibold mb-1">{{ $materi->judul }}</h5>

                                            <p class="materi-date text-muted mb-1">
                                                📅 {{ $materi->created_at->format('d M Y') }}
                                            </p>

                                            <p class="materi-mapel text-secondary mb-2">
                                                📘 {{ $materi->mapel->nama_mapel ?? '-' }}
                                            </p>

                                            <p class="materi-desc small text-secondary mb-2">
                                                {{ Str::limit($materi->deskripsi, 80) }}
                                            </p>

                                            <button type="button" class="btn btn-primary btn-sm pilih-materi"
                                                data-id="{{ $materi->id }}" data-nama="{{ $materi->judul }}"
                                                data-bs-dismiss="modal">
                                                Pilih Materi
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Navigasi Swiper -->
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.pilih-materi').forEach(btn => {
                btn.addEventListener('click', function() {
                    let id = this.getAttribute('data-id');
                    let nama = this.getAttribute('data-nama');
                    document.getElementById('materi_id').value = id;
                    document.getElementById('materi_nama').value = nama;
                });
            });
            document.querySelector("form").addEventListener("submit", function(e) {
                let materiId = document.getElementById("materi_id").value;
                if (!materiId) {
                    e.preventDefault(); // stop submit
                    alert("⚠️ Silakan pilih materi terlebih dahulu!");
                }
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let swiper;

            // inisialisasi Swiper
            function initSwiper() {
                return new Swiper(".mySwiper", {
                    slidesPerView: 2,
                    grid: {
                        rows: 2,
                        fill: "row"
                    },
                    spaceBetween: 20,
                    pagination: {
                        el: ".swiper-pagination",
                        clickable: true
                    },
                    navigation: {
                        nextEl: ".swiper-button-next",
                        prevEl: ".swiper-button-prev"
                    },
                    breakpoints: {
                        320: {
                            slidesPerView: 1,
                            grid: {
                                rows: 1
                            }
                        },
                        768: {
                            slidesPerView: 2,
                            grid: {
                                rows: 2
                            }
                        },
                        1200: {
                            slidesPerView: 3,
                            grid: {
                                rows: 2
                            }
                        }
                    }
                });
            }

            const materiModal = document.getElementById('materiModal');
            const materiList = document.getElementById('materiList');
            const searchInput = document.getElementById('searchMateri');
            const filterMapel = document.getElementById('filterMapel');

            // Simpan semua slide asli
            const allSlides = Array.from(materiList.querySelectorAll('.swiper-slide'));

            // fungsi filter
            function filterMateri() {
                let searchText = searchInput.value.toLowerCase();
                let selectedMapel = filterMapel.value;

                // hapus semua slide dari swiper
                swiper.removeAllSlides();

                // filter slide
                const filtered = allSlides.filter(item => {
                    let judul = item.getAttribute('data-judul');
                    let deskripsi = item.getAttribute('data-deskripsi');
                    let mapel = item.getAttribute('data-mapel');

                    let matchSearch = judul.includes(searchText) || deskripsi.includes(searchText);
                    let matchMapel = (selectedMapel === "" || selectedMapel === mapel);

                    return matchSearch && matchMapel;
                });

                // tambahkan slide yang lolos filter
                swiper.appendSlide(filtered);
                swiper.update();
            }

            // jalankan setelah modal tampil
            materiModal.addEventListener('shown.bs.modal', function() {
                if (!swiper) {
                    swiper = initSwiper();
                } else {
                    swiper.update();
                }
            });

            // event listener filter
            searchInput.addEventListener('keyup', filterMateri);
            filterMapel.addEventListener('change', filterMateri);
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const guruKelasMap = @json($guruKelasMap);
            const jadwalId = '{{ $jadwal->id ?? '' }}';
            const guruSelect = document.getElementById('guruSelect');
            const kelasSelect = document.getElementById('kelasSelect');
            const sesiSelect = document.getElementById('sesiSelect');

            const jamInfo = document.getElementById('jamInfo');
            const jamMulaiText = document.getElementById('jamMulaiText');
            const jamSelesaiText = document.getElementById('jamSelesaiText');

            const selectedGuruId = '{{ old('guru_id', $jadwal->guru_id ?? '') }}';
            const selectedKelasId = '{{ old('kelas_id', $jadwal->kelas_id ?? '') }}';
            const selectedSesiId = '{{ old('sesi_id', $jadwal->sesi_id ?? '') }}';

            // Fungsi isi kelas saat guru dipilih
            function populateKelas(guruId, selectedKelas = null) {
                const kelasList = guruKelasMap[guruId] || [];
                kelasSelect.innerHTML = '<option value="">-- Pilih Kelas --</option>';

                kelasList.forEach(function(kelas) {
                    const option = document.createElement('option');
                    option.value = kelas.id;
                    option.text = kelas.nama_kelas;
                    if (kelas.id == selectedKelas) {
                        option.selected = true;
                    }
                    kelasSelect.appendChild(option);
                });
            }

            if (guruSelect) {
                // Untuk edit: jika guru sudah dipilih, langsung populate kelas
                if (selectedGuruId) {
                    populateKelas(selectedGuruId, selectedKelasId);
                }

                guruSelect.addEventListener('change', function() {
                    const guruId = this.value;
                    const guruNama = this.options[this.selectedIndex].text;

                    if (guruId && guruId !== selectedGuruId) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Konfirmasi Ganti Guru',
                            html: `Apakah Anda yakin ingin mengganti guru menjadi <strong>${guruNama}</strong>?<br><br>Data kelas akan berubah dan siswa yang telah di-assign akan <strong>dihapus</strong>.`,
                            showCancelButton: true,
                            confirmButtonText: 'Ya, ganti dan hapus siswa',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Hapus siswa
                                fetch(`${@json(url(request()->route('slug') . '/jadwal'))}/${guruId}/delete-siswa`, {
                                        method: 'DELETE',
                                        headers: {
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                            'Content-Type': 'application/json'
                                        }
                                    })
                                    .then(response => {
                                        if (!response.ok) {
                                            throw new Error('Gagal menghapus data siswa.');
                                        }
                                        return response.json();
                                    })
                                    .then(data => {
                                        populateKelas(guruId); // tampilkan kelas baru

                                        Swal.fire({
                                            icon: 'info',
                                            title: 'Guru Telah Dipilih',
                                            html: `Guru dengan nama <strong>${guruNama}</strong> telah dipilih.<br>Silakan pilih kelas untuk jadwal belajar.`,
                                            timer: 2500,
                                            timerProgressBar: true,
                                            showConfirmButton: false
                                        });
                                    })
                                    .catch(error => {
                                        Swal.fire('Error', error.message, 'error');
                                    });
                            } else {
                                // Batal: kembalikan ke guru sebelumnya
                                guruSelect.value = selectedGuruId;
                            }
                        });
                    } else if (guruId === selectedGuruId) {
                        // Kasus user memilih guru yang sama
                        Swal.fire({
                            icon: 'info',
                            title: 'Guru Sama Dipilih',
                            text: 'Guru yang sama telah dipilih kembali.',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                });
            }

            // Untuk edit: langsung tampilkan jam mulai/selesai jika sesi sudah dipilih
            if (sesiSelect) {
                const selectedSesiOption = sesiSelect.querySelector(`option[value='${selectedSesiId}']`);
                if (selectedSesiOption) {
                    const jamMulai = selectedSesiOption.getAttribute('data-jam-mulai');
                    const jamSelesai = selectedSesiOption.getAttribute('data-jam-selesai');
                    if (jamMulai && jamSelesai) {
                        jamMulaiText.textContent = jamMulai;
                        jamSelesaiText.textContent = jamSelesai;
                        jamInfo.style.display = 'flex';
                    }
                }

                sesiSelect.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    const jamMulai = selectedOption.getAttribute('data-jam-mulai');
                    const jamSelesai = selectedOption.getAttribute('data-jam-selesai');

                    if (jamMulai && jamSelesai) {
                        jamMulaiText.textContent = jamMulai;
                        jamSelesaiText.textContent = jamSelesai;
                        jamInfo.style.display = 'flex';
                    } else {
                        jamInfo.style.display = 'none';
                    }
                });
            }
        });
    </script>
@endpush
