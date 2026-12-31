@extends('layouts.app')
@section('page_title', 'Tambah Guru')

@section('breadcrumbs')
    {{ Breadcrumbs::render('tambah_guru') }}
@endsection
@section('content')
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.4.1/css/all.css"
        integrity="sha384-5sAR7xN1Nv6T6+dT2mhtzEpVJvfS3NScPQTrOxhwjIuvcA67KV2R5Jz6kr4abQsz" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
    <style>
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

        <form action="{{ secure_url(route('guru.store', ['slug' => request()->route('slug')])) }}" method="POST" class="needs-validation" novalidate>
            @csrf
            <!--begin::Body-->
            <div class="card-body">
                <!-- FORM WIZARD MULTISTEP: GURU -->
                <!-- FORM WIZARD MULTISTEP: GURU -->
                <div class="container py-5">
                    <div class="row">
                        <!-- Sidebar -->
                        <div class="col-md-3">
                            <div id="sidebar" class="d-flex flex-column">
                                <div class="sidebar-step active" data-step="0">
                                    <i class="bi bi-person-plus-fill"></i> Data Akun<br><small>Masukkan akun guru</small>
                                </div>
                                <div class="sidebar-step" data-step="1">
                                    <i class="bi bi-person-vcard-fill"></i> Data Pribadi<br><small>Isi identitas
                                        lengkap</small>
                                </div>

                            </div>
                        </div>
                        <!-- Form Wizard -->
                        <div class="col-md-9">
                            <!-- STEP 1: Akun -->
                            <div class="wizard-step active">
                                <h5 class="mb-4">Pengisian Akun Guru</h5>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="username" class="form-label">Username</label>
                                        <input type="text" name="username" id="username" class="form-control required"
                                            placeholder="Masukkan username">
                                        <div class="invalid-feedback">Username wajib diisi</div>
                                        <div class="valid-feedback">Username valid</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email" class="form-label">Email Admin</label>
                                        <input type="email" name="email" id="email" class="form-control required"
                                            placeholder="Masukkan email">
                                        <div class="invalid-feedback">Email wajib diisi</div>
                                        <div class="valid-feedback">Email valid</div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" name="password" id="password" class="form-control required"
                                        placeholder="Masukkan password">
                                    <div class="invalid-feedback">Password wajib diisi</div>
                                    <div class="valid-feedback">Password valid</div>
                                </div>
                                <div class="mb-3">
                                    <label for="confirm_password" class="form-label">Konfirmasi Password</label>
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                        class="form-control required" placeholder="Ulangi password">
                                    <div class="invalid-feedback">Konfirmasi password wajib diisi</div>
                                    <div class="valid-feedback">Konfirmasi cocok</div>
                                </div>
                                <button type="button" class="btn btn-danger" onclick="nextStep()">Next Step</button>
                            </div>

                            <!-- STEP 2: Data Pribadi -->
                            <div class="wizard-step">
                                <h5 class="mb-4">Pengisian Data Pribadi Guru</h5>
                                <div class="col-md-12 mb-3">
                                    <label for="nis" class="form-label">NIS</label>
                                    <input type="text" name="nis" id="nis" class="form-control required"
                                        placeholder="NIS (boleh alfanumerik)" value="{{ old('nis', $nextNis) }}" readonly>
                                    <div class="invalid-feedback">NIS wajib diisi</div>
                                    <div class="valid-feedback">NIS valid</div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="nama" class="form-label">Nama Lengkap</label>
                                        <input type="text" name="nama" id="nama"
                                            class="form-control @error('nama') is-invalid @enderror required"
                                            placeholder="Masukkan nama lengkap" required>
                                        <div class="invalid-feedback">Nama wajib diisi</div>
                                        <div class="valid-feedback">Nama sudah benar!</div>
                                        @error('nama')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                        <input type="text" name="tempat_lahir" id="tempat_lahir"
                                            class="form-control  @error('nama') is-invalid @enderror required"
                                            placeholder="Masukkan tempat lahir" required>
                                        <div class="invalid-feedback">Tempat lahir wajib diisi</div>
                                        <div class="valid-feedback">Valid</div>
                                        @error('tempat_lahir')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                        <input type="text" name="tanggal_lahir" id="tanggal_lahir"
                                            class="form-control @error('tanggal_lahir') is-invalid @enderror required"
                                            placeholder="Pilih tanggal lahir" required>
                                        <div class="invalid-feedback">Tanggal lahir wajib diisi</div>
                                        <div class="valid-feedback">Tanggal valid</div>
                                        @error('tanggal_lahir')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="umur" class="form-label">Umur</label>
                                        <input type="number" name="umur" id="umur"
                                            class="form-control @error('umur') is-invalid @enderror required" readonly>
                                        <div class="invalid-feedback">umur wajib diisi</div>
                                        <div class="valid-feedback">umur valid</div>
                                        @error('umur')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="nohp" class="form-label">No. HP</label>
                                        <input type="text" name="nohp" id="nohp" maxlength="15"
                                            class="form-control required" placeholder="Nomor HP">
                                        <div class="invalid-feedback">No. HP wajib diisi</div>
                                        <div class="valid-feedback">Nomor valid</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="alamat" class="form-label">Alamat</label>
                                        <textarea name="alamat" id="alamat" class="form-control required" placeholder="Alamat lengkap"></textarea>
                                        <div class="invalid-feedback">Alamat wajib diisi</div>
                                        <div class="valid-feedback">Alamat valid</div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <select id="choices-multiple-remove-button" placeholder="Select up to 3 tags" multiple
                                        class="form-control required-field" id="hobi" name="hobi[]" required>
                                        <optgroup label="Olahraga dan Aktivitas Fisik" style="font-size: 16px">
                                            <option value="berenang" onclick="filterSelection('Berenang')">Berenang
                                            </option>
                                            <option value="badminton">Badminton</option>
                                            <option value="basket">Basket</option>
                                            <option value="jogging">Jogging</option>
                                            <option value="pingpong">Ping Pong</option>
                                            <option value="sepak_bola">Sepak Bola</option>
                                            <option value="mendaki_gunung">Mendaki Gunung</option>
                                            <option value="yoga">Yoga</option>
                                        </optgroup>
                                        <optgroup label="Musik dan Pertunjukan">
                                            <option value="bermain_alat_musik">Bermain Alat Musik</option>
                                            <option value="bermain_teater">Bermain Teater</option>
                                            <option value="menari">Menari</option>
                                            <option value="menyanyi">Menyanyi</option>
                                        </optgroup>
                                        <optgroup label=" Literasi dan Pengetahuan">
                                            <option value="belajar_bahasa_asing">Belajar Bahasa Asing</option>
                                            <option value="membaca_buku">Membaca Buku</option>
                                            <option value="menulis_cerita">Menulis Cerita</option>
                                            <option value="menulis_puisi">Menulis Puisi</option>
                                        </optgroup>
                                        <optgroup label=" Gaya Hidup dan Sosial">
                                            <option value="blogging_vlogging">Blogging atau Vlogging</option>
                                            <option value="fashion">Fashion dan Styling</option>
                                            <option value="travelling">Travelling</option>
                                        </optgroup>
                                        <optgroup label=" Gaya Hidup dan Sosial">
                                            <option value="blogging_vlogging">Blogging atau Vlogging</option>
                                            <option value="fashion">Fashion dan Styling</option>
                                            <option value="travelling">Travelling</option>
                                        </optgroup>

                                    </select>
                                    <div class="valid-feedback">Hobi sudah benar!</div>
                                    <div class="invalid-feedback">Hobi wajib di isi.</div>
                                </div>
                                <div class="mb-3">
                                    <input type="text" class="form-control required-field" id="pendidikan_terakhir"
                                        name="pendidikan_terakhir" placeholder="Klik untuk memilih pendidikan" readonly
                                        data-bs-toggle="modal" data-bs-target="#modalPendidikan">
                                    <div class="valid-feedback">Pendidikan sudah benar!</div>
                                    <div class="invalid-feedback">Pendidikan wajib di isi.</div>
                                </div>
                                @if ($kelas->count())
                                    <div class="mb-3">
                                        <label for="kelas_id" class="form-label">Menjadi Wali Kelas</label>
                                        <select name="kelas_id" id="kelas_id" class="form-control">
                                            <option value="">-- Tidak Menjadi Wali Kelas --</option>
                                            @foreach ($kelas as $k)
                                                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">Opsional: Pilih jika menjadi wali kelas</div>
                                    </div>
                                @else
                                    @if (\App\Models\Kelas::count() == 0 || \App\Models\Kelas::where('active', 1)->count() == 0)
                                        <div class="alert alert-warning">
                                            Kelas belum tersedia atau semua kelas tidak aktif. Silakan hubungi admin untuk
                                            menambahkan atau mengaktifkan kelas.
                                        </div>
                                    @else
                                        <div class="alert alert-info">
                                            Semua kelas sudah memiliki wali kelas.
                                        </div>
                                    @endif
                                @endif

                                <div class="mb-3">
                                    <div class="container-checkbox">
                                        <div class="form-group">
                                            <label class="form-label">Mengajar di Kelas:</label>
                                            <ul class="ks-cboxtags">
                                                @foreach ($kelasAll as $kls)
                                                    <li>
                                                        <input type="checkbox" name="kelas_ids[]"
                                                            id="kelas_{{ $kls->id }}" value="{{ $kls->id }}"
                                                            {{ in_array($kls->id, old('kelas_ids', $kelasTerpilih ?? [])) ? 'checked' : '' }}>
                                                        <label
                                                            for="kelas_{{ $kls->id }}">{{ $kls->nama_kelas }}</label>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>

                                </div>
                                <div class="mb-3">
                                    <label for="mapel_id" class="form-label">Mata Pelajaran</label>
                                    <select name="mapel_id" id="mapel_id" class="form-control required">
                                        <option value="">-- Pilih Mata Pelajaran --</option>
                                        @foreach ($mapels as $mapel)
                                            <option value="{{ $mapel->id }}">{{ $mapel->nama_mapel }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">Mata pelajaran wajib dipilih</div>
                                    <div class="valid-feedback">Mapel valid</div>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-secondary"
                                        onclick="prevStep()">Previous</button>
                                    <button type="submit" class="btn btn-danger">Simpan</button>
                                </div>
                            </div>




                        </div>
                    </div>
                </div>


            </div>
        </form>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="modalPendidikan" tabindex="-1" aria-labelledby="modalPendidikanLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalPendidikanLabel">Pilih Pendidikan Terakhir</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    @php
                        $data1 = [
                            'SMA' => ['SMA', 'SMK'],
                            'D1 (Diploma 1)' => ['Administrasi', 'Komputer', 'Sekretari', 'Keuangan'],
                            'D2 (Diploma 2)' => ['Pendidikan Guru', 'Perpustakaan', 'Tata Boga'],
                            'D3 (Diploma 3)' => ['Teknik Komputer', 'Akuntansi', 'Kebidanan', 'Keperawatan'],
                            'D4 (Diploma 4)' => ['Rekam Medis', 'Teknik Informatika', 'Manajemen Rekayasa'],
                            'S1 (Sarjana)' => [
                                'Teknik Informatika',
                                'Sistem Informasi',
                                'Pendidikan',
                                'Teknik Sipil',
                                'Teknik Elektro',
                                'Hukum',
                                'Manajemen',
                                'Akuntansi',
                                'Psikologi',
                                'Keperawatan',
                                'Farmasi',
                                'Arsitektur',
                                'Manajemen Bisnis',
                                'Ilmu Komunikasi',
                            ],
                            'S2 (Magister)' => [
                                'Teknik Informatika',
                                'Sistem Informasi',
                                'Pendidikan',
                                'Teknik Sipil',
                                'Teknik Elektro',
                                'Hukum',
                                'Manajemen',
                                'Akuntansi',
                                'Psikologi',
                                'Keperawatan',
                                'Farmasi',
                                'Arsitektur',
                                'Manajemen Bisnis',
                            ],
                            'S3 (Doktoral)' => [
                                'Teknik Informatika',
                                'Sistem Informasi',
                                'Pendidikan',
                                'Teknik Sipil',
                                'Teknik Elektro',
                                'Hukum',
                                'Manajemen',
                                'Akuntansi',
                                'Psikologi',
                                'Keperawatan',
                                'Farmasi',
                                'Arsitektur',
                                'Manajemen Bisnis',
                            ],
                        ];
                    @endphp

                    @foreach ($data1 as $label => $options)
                        <h6 class="mt-3">{{ $label }}</h6>
                        <div class="row">
                            @foreach ($options as $opt)
                                @php
                                    $value = strtolower(str_replace(' ', '_', $label . ' ' . $opt));
                                    $labelText = strpos($opt, $label) !== false ? $opt : "$label $opt";
                                @endphp
                                <div class="col-md-4 mb-2">
                                    <button type="button" class="btn btn-outline-primary w-100 pilih-pendidikan"
                                        data-value="{{ $labelText }}">{{ $labelText }}</button>
                                </div>
                            @endforeach
                        </div>
                    @endforeach

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const checkboxes = document.querySelectorAll('input[name="kelas_ids[]"]');
            checkboxes.forEach(function(checkbox) {
                checkbox.addEventListener('change', function() {
                    const checked = document.querySelectorAll('input[name="kelas_ids[]"]:checked');
                    if (checked.length > 2) {
                        this.checked = false;
                        flasher.flash('warning', 'Hanya bisa memilih maksimal 2 kelas.');
                    }
                });
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const buttons = document.querySelectorAll('.pilih-pendidikan');
            const input = document.getElementById('pendidikan_terakhir');
            const modal = document.getElementById('modalPendidikan');

            buttons.forEach(button => {
                button.addEventListener('click', function() {
                    const value = this.getAttribute('data-value');
                    input.value = value;
                    // Tutup modal
                    const modalInstance = bootstrap.Modal.getInstance(modal);
                    modalInstance.hide();
                });
            });
            const nohpInput = document.getElementById('nohp');

            nohpInput.addEventListener('input', function() {
                // Hapus semua karakter kecuali angka
                let cleaned = this.value.replace(/\D/g, '');

                // Jika diawal tidak 08, paksa jadi 08
                if (!cleaned.startsWith('08')) {
                    cleaned = '08';
                }

                // Set ulang ke input
                this.value = cleaned;
            });
            const emailInput = document.getElementById("email");

            // Ketika user mengetik
            emailInput.addEventListener("input", function() {
                const value = emailInput.value;

                // Jika user baru mengetik "@" saja, atau mengetik sampai sebelum domain
                if (value.includes("@") && !value.includes("@gmail.com")) {
                    const parts = value.split("@");
                    // Cegah override jika user mengetik domain lain
                    if (parts.length === 2 && parts[1] === "") {
                        emailInput.value = parts[0] + "@gmail.com";
                    }
                }
            });

            // Saat user selesai mengetik (blur)
            emailInput.addEventListener("blur", function() {
                const value = emailInput.value.trim();

                // Kalau belum ada '@' sama sekali, tambahkan @gmail.com
                if (value !== "" && !value.includes("@")) {
                    emailInput.value = value + "@gmail.com";
                }
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Inisialisasi Choices.js
            let choicesInstance;
            if (typeof Choices === 'function') {
                choicesInstance = new Choices('#choices-multiple-remove-button', {
                    removeItemButton: true,
                    maxItemCount: 3,
                    searchResultLimit: 5,
                    renderChoiceLimit: 5
                });
            } else {
                console.error("Choices.js is not defined!");
            }
        });
        flatpickr("#tanggal_lahir", {
            dateFormat: "Y-m-d",
            maxDate: "today",
            onChange: function(selectedDates, dateStr, instance) {
                if (selectedDates.length > 0) {
                    const birthDate = selectedDates[0];
                    const today = new Date();

                    let age = today.getFullYear() - birthDate.getFullYear();
                    const m = today.getMonth() - birthDate.getMonth();

                    if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                        age--;
                    }

                    const umurInput = document.getElementById("umur");
                    umurInput.value = age;
                    umurInput.classList.add("is-valid");
                }
            }
        });
        document.addEventListener("DOMContentLoaded", function() {
            const nisInput = document.getElementById("nis");
            if (nisInput && nisInput.value.trim() !== '') {
                nisInput.classList.add("is-valid");
            }
        });
    </script>

    <script>
        let currentStep = 0;

        function showStep(index) {
            const steps = document.querySelectorAll('.wizard-step');
            const sidebar = document.querySelectorAll('.sidebar-step');

            steps.forEach((step, i) => step.classList.toggle('active', i === index));
            sidebar.forEach((el, i) => el.classList.toggle('active', i === index));
            currentStep = index;
        }

        document.querySelectorAll('.form-control.required').forEach(input => {
            input.addEventListener('input', () => {
                input.classList.toggle('is-valid', input.value.trim() !== '');
            });
        });

        function validateCurrentStep() {
            const currentForm = document.querySelectorAll('.wizard-step')[currentStep];
            const inputs = currentForm.querySelectorAll('.required');
            let valid = true;

            inputs.forEach(input => {
                const filled = input.value.trim() !== '';
                input.classList.toggle('is-valid', filled);
                if (!filled) valid = false;
            });

            return valid;
        }

        function nextStep() {
            if (validateCurrentStep()) {
                if (currentStep < 3) {
                    showStep(currentStep + 1);
                }
            } else {
                alert("Harap isi semua kolom wajib sebelum lanjut.");
            }
        }

        function prevStep() {
            if (currentStep > 0) {
                showStep(currentStep - 1);
            }
        }
    </script>
@endpush
