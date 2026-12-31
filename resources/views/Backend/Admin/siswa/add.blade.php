@extends('layouts.app')
@section('page_title', 'Tambah Siswa')

@section('breadcrumbs')
    {{ Breadcrumbs::render('tambah_siswa') }}
@endsection
@section('content')
    <style>
        .accordion-button:not(.collapsed),
        .accordion-button:focus {
            outline: none;
            border-color: transparent;
            box-shadow: none;
            background-color: transparent;
        }

        .accordion-button::after {
            width: 11px;
            height: 11px;
            border-radius: 100%;
            background-color: var(--bs-danger);
            background-image: none !important;
        }

        .accordion-button.collapsed::after {
            background-color: var(--bs-gray-300);
        }


        .blink-red {
            animation: blink-red 3s ease-in-out;
            /* Smooth dengan ease-in-out */
        }

        @keyframes blink-red {

            0%,
            100% {
                border-color: red;
            }

            25%,
            50%,
            75% {
                border-color: transparent;
            }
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

        .btn-success {
            background-color: #28a745 !important;
            border-color: #28a745 !important;
            color: white !important;
        }

        .accordion-button.btn-success::after {
            background-color: var(--bs-success) !important;
            /* Warna hijau */
            border-color: white !important;
            /* Border putih */
            transition: background-color 0.3s ease, border-color 0.3s ease;
            /* Animasi */
        }

        .accordion-button::after {
            content: '';
            display: inline-block;
            width: 11px;
            height: 11px;
            border-radius: 100%;
            background-color: var(--bs-danger);
            /* Default merah */
            border: 2px solid transparent;
            /* Border default */
            background-image: none !important;
        }
    </style>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
    <div class="card card-info card-outline mb-4">
        <!--begin::Header-->
        <div class="card-header">
            <div class="card-title">Form Tambah Siswa</div>
            <a href="{{ route('students.index', ['slug' => request()->route('slug')]) }}" class="btn btn-secondary btn-sm float-end">Back</a>
        </div>
        <!--end::Header-->
        <!--begin::Form-->
        <form action="{{ secure_url(route('students.store', ['slug' => request()->route('slug')])) }}" method="POST" class="needs-validation" novalidate>
            @csrf
            <!--begin::Body-->
            <div class="card-body">

                <!--begin::Row-->
                <div class="accordion accordion-flush" id="accordionFlushExample">
                    <div class="accordion-item rounded-3 border-0 shadow mb-2">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button border-bottom collapsed fw-semibold" type="button"
                                id="accordionOneButton" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne"
                                aria-expanded="false" aria-controls="flush-collapseOne">
                                Data Login Siswa
                            </button>
                        </h2>
                        <div id="flush-collapseOne" class="accordion-collapse collapse"
                            data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">

                                <!-- Username -->
                                <div class="mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" id="username" name="username" class="form-control required-field"
                                        placeholder="Masukkan username siswa" required>
                                    <div class="valid-feedback">Username sudah benar!</div>
                                    <div class="invalid-feedback">Username wajib diisi.</div>
                                    @error('username')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" id="email" name="email" class="form-control required-field"
                                        placeholder="Masukkan email siswa" required>
                                    <div class="valid-feedback">Email sudah benar!</div>
                                    <div class="invalid-feedback">Email wajib diisi.</div>
                                    @error('email')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Password -->
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" id="password" name="password"
                                        class="form-control required-field" placeholder="Masukkan password siswa" required>
                                    <div class="valid-feedback">Password sudah benar!</div>
                                    <div class="invalid-feedback">Password wajib diisi.</div>
                                    @error('password')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Konfirmasi Password -->
                                <div class="mb-3">
                                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                    <input type="password" id="password_confirmation" name="password_confirmation"
                                        class="form-control required-field" placeholder="Ulangi password" required>
                                    <div class="valid-feedback">Konfirmasi password cocok!</div>
                                    <div class="invalid-feedback">Konfirmasi password wajib diisi.</div>
                                    @error('password_confirmation')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="button" class="btn btn-secondary btn-prev mt-3">Previous</button>
                                <button type="button" class="btn btn-primary btn-next mt-3" disabled>Next</button>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item rounded-3 border-0 shadow mb-2">
                        <h2 class="accordion-header">
                            <button class="accordion-button border-bottom collapsed fw-semibold" id="accordionTwoButton"
                                type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo"
                                aria-expanded="false" aria-controls="flush-collapseTwo">
                                Data Pribadi Siswa
                            </button>
                        </h2>
                        <div id="flush-collapseTwo" class="accordion-collapse collapse"
                            data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <!-- NIS -->
                                <div class="mb-3">
                                    <label for="nis" class="form-label">NIS</label>
                                    <input type="text" id="nis" name="nis" class="form-control"
                                        value="{{ $nextNis }}" readonly>
                                </div>
                                <!-- Nama & Nama Panggilan -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="nama" class="form-label">Nama Lengkap</label>
                                        <input type="text" id="nama" name="nama"
                                            class="form-control required-field " placeholder="Masukkan nama lengkap"
                                            value="{{ old('nama') }}" required>
                                        <div class="invalid-feedback">Nama wajib di isi</div>
                                        <div class="valid-feedback">Nama sudah benar!</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="nama_panggilan" class="form-label">Nama Panggilan</label>
                                        <input type="text" id="nama_panggilan" name="nama_panggilan"
                                            class="form-control" placeholder="Masukkan nama panggilan" required>
                                        <div class="invalid-feedback">Nama panggilan wajib di isi</div>
                                        <div class="valid-feedback">Nama panggilan sudah benar!</div>
                                    </div>
                                </div>
                                @if ($kelasAktifTersedia)
                                    <div class="mb-3">
                                        <label for="kelas_id" class="form-label">Kelas</label>
                                        <select name="kelas_id" id="kelas_id" class="form-control">
                                            <option value="">-- Kelas --</option>
                                            @foreach ($kelasAktif as $k)
                                                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                                            @endforeach
                                        </select>
                                        <div class="valid-feedback">Kelas sudah dipilih!</div>
                                        <div class="invalid-feedback">Silakan pilih kelas.</div>
                                    </div>
                                @elseif ($semuaKelasKosongAtauNonAktif)
                                    <div class="alert alert-warning">
                                        Kelas belum tersedia atau semua kelas tidak aktif. Silakan hubungi admin untuk
                                        menambahkan atau mengaktifkan kelas.
                                    </div>
                                @endif

                                <!-- Tempat & Tanggal Lahir -->
                                <div class="mb-3">
                                    <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                    <input type="text" id="tempat_lahir" name="tempat_lahir"
                                        class="form-control required-field" placeholder="Masukkan tempat lahir" required>
                                    <div class="valid-feedback">Tempat lahir sudah benar!</div>
                                    <div class="invalid-feedback">Tempat lahir wajib di isi.</div>
                                </div>
                                <div class="mb-3">
                                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-calendar"></i>
                                        </span>
                                        <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                                            class="form-control required-field" required>
                                    </div>
                                    <div class="valid-feedback">Tanggal lahir sudah benar!</div>
                                    <div class="invalid-feedback">Tanggal lahir wajib diisi.</div>
                                </div>


                                <!-- Umur -->
                                <div class="mb-3" id="umur-container" hidden>
                                    <label for="umur" class="form-label">Umur</label>
                                    <input type="number" id="umur" name="umur"
                                        class="form-control required-field" placeholder="Masukkan umur" required readonly>
                                    <div class="valid-feedback" id="umur-valid-feedback" style="display: none;">Umur
                                        sudah
                                        benar!</div>
                                    <div class="invalid-feedback">Umur wajib di isi.</div>
                                </div>

                                <!-- Sekolah -->
                                <div class="mb-3">
                                    <label for="sekolah" class="form-label">Sekolah</label>
                                    <input type="text" id="sekolah" name="sekolah"
                                        class="form-control required-field" placeholder="Masukkan nama sekolah" required>
                                    <div class="valid-feedback">Sekolah sudah benar!</div>
                                    <div class="invalid-feedback">Sekolah wajib di isi.</div>
                                </div>

                                <!-- Alamat -->
                                <div class="mb-3">
                                    <label for="alamat" class="form-label">Alamat</label>
                                    <textarea id="alamat" name="alamat" class="form-control required-field" placeholder="Masukkan alamat lengkap"
                                        rows="3" required></textarea>
                                    <div class="valid-feedback">Alamat sudah benar!</div>
                                    <div class="invalid-feedback">Alamat wajib di isi.</div>
                                </div>

                                <!-- Nomor HP -->
                                <div class="mb-3">
                                    <label for="no_hp" class="form-label">Nomor HP</label>
                                    <input type="tel" id="nohp" name="nohp"
                                        class="form-control required-field" placeholder="Masukkan nomor HP" required>
                                    <div class="valid-feedback">Nomor Hp sudah benar!</div>
                                    <div class="invalid-feedback">Nomor Hp wajib di isi.</div>
                                </div>
                                <!-- Hobi -->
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


                                <!--Status -->
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <input type="text" id="verifikasi_status" name="verifikasi_status"
                                        class="form-control" value="pending" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="status" class="form-label" hidden>Status</label>
                                    <input type="text" id="aktivasi_status" name="aktivasi_status"
                                        class="form-control" value="in_active" readonly hidden>
                                </div>
                                <button type="button" class="btn btn-primary btn-next mt-3" disabled>Next</button>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item rounded-3 border-0 shadow mb-2">
                        <h2 class="accordion-header">
                            <button class="accordion-button border-bottom collapsed fw-semibold" type="button"
                                id="accordionThreeButton" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree"
                                aria-expanded="false" aria-controls="flush-collapseThree">
                                Data Ayah
                            </button>
                        </h2>
                        <div id="flush-collapseThree" class="accordion-collapse collapse"
                            data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <!-- Nama Ayah -->
                                <div class="mb-3">
                                    <label for="nama_ayah" class="form-label">Nama Ayah</label>
                                    <input type="text" id="nama_ayah" name="nama_ayah"
                                        class="form-control required-field" placeholder="Masukkan nama ayah" required>
                                    <div class="valid-feedback">Nama ayah sudah benar!</div>
                                    <div class="invalid-feedback">Nama ayah wajib di isi.</div>
                                </div>

                                <!-- Umur Ayah -->
                                <div class="mb-3">
                                    <label for="umur_ayah" class="form-label">Umur Ayah</label>
                                    <input type="number" id="umur_ayah" name="umur_ayah"
                                        class="form-control required-field" placeholder="Masukkan umur ayah" required>
                                    <div class="valid-feedback">Umur ayah sudah benar!</div>
                                    <div class="invalid-feedback">Umur ayah wajib di isi.</div>
                                </div>

                                <!-- Nomor HP Ayah -->
                                <div class="mb-3">
                                    <label for="no_hp_ayah" class="form-label">Nomor HP Ayah</label>
                                    <input type="tel" id="no_hp_ayah" name="no_hp_ayah"
                                        class="form-control required-field" placeholder="Masukkan nomor HP ayah" required>
                                    <div class="valid-feedback">Nomor Hp sudah benar!</div>
                                    <div class="invalid-feedback">Nomor Hp wajib di isi.</div>
                                </div>
                                <button type="button" class="btn btn-secondary btn-prev mt-3">Previous</button>
                                <button type="button" class="btn btn-primary btn-next mt-3" disabled>Next</button>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item rounded-3 border-0 mb-2 shadow">
                        <h2 class="accordion-header">
                            <button class="accordion-button border-bottom collapsed fw-semibold" type="button"
                                id="accordionFourButton" data-bs-toggle="collapse" data-bs-target="#flush-collapseFour"
                                aria-expanded="false" aria-controls="flush-collapseFour">
                                Data Ibu
                            </button>
                        </h2>
                        <div id="flush-collapseFour" class="accordion-collapse collapse"
                            data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <!-- Nama Ibu -->
                                <div class="mb-3">
                                    <label for="nama_ibu" class="form-label">Nama Ibu</label>
                                    <input type="text" id="nama_ibu" name="nama_ibu"
                                        class="form-control required-field" placeholder="Masukkan nama ibu" required>
                                    <div class="valid-feedback">Nama ibu sudah benar!</div>
                                    <div class="invalid-feedback">Nama ibu wajib di isi.</div>
                                </div>

                                <!-- Umur Ibu -->
                                <div class="mb-3">
                                    <label for="umur_ibu" class="form-label">Umur Ibu</label>
                                    <input type="number" id="umur_ibu" name="umur_ibu"
                                        class="form-control required-field" placeholder="Masukkan umur ibu" required>
                                    <div class="valid-feedback">Umur ibu sudah benar!</div>
                                    <div class="invalid-feedback">Umur ibu wajib di isi.</div>
                                </div>

                                <!-- Nomor HP Ibu -->
                                <div class="mb-3">
                                    <label for="no_hp_ibu" class="form-label">Nomor HP Ibu</label>
                                    <input type="tel" id="no_hp_ibu" name="no_hp_ibu"
                                        class="form-control required-field" placeholder="Masukkan nomor HP ibu" required>
                                    <div class="valid-feedback">Nomor Hp ibu sudah benar!</div>
                                    <div class="invalid-feedback">Nomor Hp ibu wajib di isi.</div>
                                </div>
                                <div class="card-footer">
                                    <button type="button" class="btn btn-secondary btn-prev mt-3">Previous</button>
                                    <button class="btn btn-primary mt-3" id="btn-submit" hidden>Submit Data</button>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Row-->
            </div>
            <!--end::Body-->
            <!--begin::Footer-->
            <!--end::Footer-->
        </form>
        <!--end::Form-->
        <!--begin::JavaScript-->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
        <!--end::JavaScript-->
    </div>
@endsection
@push('scripts')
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

            // Elemen penting
            const selectElement = document.getElementById("choices-multiple-remove-button");
            const choicesContainer = selectElement.closest('.choices');
            const accordions = document.querySelectorAll(".accordion-item");
            const nextButtons = document.querySelectorAll(".btn-next");
            const prevButtons = document.querySelectorAll(".btn-prev");
            const noHpAyahInput = document.getElementById("no_hp_ayah");
            const noHpIbuInput = document.getElementById("no_hp_ibu");
            const noHpInput = document.getElementById("nohp");
            const tanggalLahirInput = document.getElementById("tanggal_lahir");
            const umurField = document.getElementById("umur");
            const umurContainer = document.getElementById("umur-container");
            const umurFeedback = document.getElementById("umur-valid-feedback");
            const umurAyahInput = document.getElementById("umur_ayah");
            const umurIbuInput = document.getElementById("umur_ibu");
            const submitButton = document.getElementById("btn-submit");

            // Fungsi untuk mengecek validasi semua field
            const checkAllFieldsValid = () => {
                const allRequiredFields = document.querySelectorAll(".required-field");
                const allValid = Array.from(allRequiredFields).every((field) => {
                    if (field.id === "choices-multiple-remove-button") {
                        return validateChoices(); // Validasi Choices.js secara khusus
                    }
                    return field.classList.contains("is-valid");
                });

                // Jika semua valid, tampilkan tombol Submit
                if (allValid) {
                    submitButton.hidden = false;
                    submitButton.disabled = false;
                } else {
                    submitButton.hidden = true;
                    submitButton.disabled = true;
                }
            };

            // Perbarui validasi setiap kali input berubah
            document.querySelectorAll(".required-field").forEach((field) => {
                field.addEventListener("input", checkAllFieldsValid);
                field.addEventListener("change", checkAllFieldsValid); // Untuk select dan Choices.js
            });

            // Validasi awal
            checkAllFieldsValid();

            const validateAgeInput = (input) => {
                let value = input.value.replace(/[^0-9]/g, ""); // Hanya angka
                if (value.length > 2) {
                    value = value.slice(0, 2); // Batasi panjang maksimal 2 karakter
                }
                input.value = value;

                const isValid = value.length > 0 && parseInt(value) >= 0;
                input.classList.toggle("is-valid", isValid);
                input.classList.toggle("is-invalid", !isValid);
            };

            // Tambahkan event listener pada input umur
            if (umurAyahInput) {
                umurAyahInput.addEventListener("input", () => validateAgeInput(umurAyahInput));
            }
            if (umurIbuInput) {
                umurIbuInput.addEventListener("input", () => validateAgeInput(umurIbuInput));
            }

            let hasInteractedWithHobbies = false;

            // Fungsi validasi Choices.js
            const validateChoices = () => {
                const selectedValues = choicesInstance.getValue();
                const isValid = selectedValues.length === 3;
                if (hasInteractedWithHobbies) {
                    choicesContainer.classList.toggle("is-valid", isValid);
                    choicesContainer.classList.toggle("is-invalid", !isValid);
                }
                return isValid;
            };

            // Fungsi validasi umum untuk tombol "Next"
            const updateNextButtonStatus = () => {
                accordions.forEach((accordion, index) => {
                    const accordionBody = accordion.querySelector(".accordion-collapse");
                    const requiredFields = accordionBody.querySelectorAll(".required-field");
                    const isActive = accordionBody.classList.contains("show");
                    if (!isActive) return;

                    const invalidFields = Array.from(requiredFields).filter((field) => {
                        if (field.id === "choices-multiple-remove-button") {
                            return !validateChoices();
                        }
                        return !field.classList.contains("is-valid");
                    });

                    if (nextButtons[index]) {
                        nextButtons[index].disabled = invalidFields.length > 0;
                    }
                });
            };

            // Fungsi kunci dan buka accordion
            const lockAccordion = (index) => {
                const accordionButton = accordions[index].querySelector(".accordion-button");
                if (accordionButton) {
                    accordionButton.classList.add("disabled");
                    accordionButton.style.pointerEvents = "none"; // Nonaktifkan klik manual
                }
            };

            const unlockAccordion = (index) => {
                const accordionButton = accordions[index].querySelector(".accordion-button");
                if (accordionButton) {
                    accordionButton.classList.remove("disabled");
                    accordionButton.style.pointerEvents = ""; // Izinkan klik kembali
                }
            };

            // Validasi nomor HP
            const validatePhoneInput = (input) => {
                let value = input.value.replace(/[^0-9]/g, "");
                if (!value.startsWith("08")) {
                    value = "08";
                }
                input.value = value;

                const isValid = value.length >= 10 && value.length <= 13;
                input.classList.toggle("is-valid", isValid);
                input.classList.toggle("is-invalid", !isValid);

                updateNextButtonStatus();
                return isValid;
            };

            // Hitung umur berdasarkan tanggal lahir
            flatpickr("#tanggal_lahir", {
                dateFormat: "Y-m-d",
                maxDate: new Date(),
                minDate: "1925-01-01",
                onChange: function(selectedDates, dateStr) {
                    const birthDate = new Date(dateStr);
                    const today = new Date();
                    let umur = today.getFullYear() - birthDate.getFullYear();
                    const monthDiff = today.getMonth() - birthDate.getMonth();

                    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                        umur--;
                    }

                    if (umur >= 0 && umur <= 100) {
                        umurContainer.hidden = false;
                        umurField.value = umur;
                        umurField.classList.add("is-valid");
                        umurField.classList.remove("is-invalid");
                        umurFeedback.style.display = "block";
                    } else {
                        umurContainer.hidden = true;
                        umurField.value = "";
                        umurField.classList.remove("is-valid");
                        umurField.classList.add("is-invalid");
                        umurFeedback.style.display = "none";
                        alert("Tanggal lahir tidak valid. Umur harus di antara 0 dan 100 tahun.");
                    }

                    updateNextButtonStatus();
                },
            });

            // Event listener untuk validasi input
            document.querySelectorAll(".needs-validation .form-select").forEach((select) => {
                select.addEventListener("change", function() {
                    this.classList.toggle("is-valid", this.value !== "");
                    this.classList.toggle("is-invalid", this.value === "");
                    updateNextButtonStatus();
                });
            });

            document.querySelectorAll(".needs-validation .form-control").forEach((input) => {
                input.addEventListener("input", function() {
                    this.classList.toggle("is-valid", this.checkValidity());
                    this.classList.toggle("is-invalid", !this.checkValidity());
                    updateNextButtonStatus();
                });
            });

            // Validasi Choices.js setelah interaksi
            selectElement.addEventListener("change", () => {
                hasInteractedWithHobbies = true;
                validateChoices();
                updateNextButtonStatus();
            });

            // Event listener untuk tombol "Next"
            nextButtons.forEach((button, index) => {
                button.addEventListener("click", () => {
                    if (index < accordions.length - 1) {
                        const currentAccordion = accordions[index];
                        const nextAccordion = accordions[index + 1];

                        currentAccordion.querySelector(".accordion-collapse").classList.remove(
                            "show");
                        currentAccordion.querySelector(".accordion-button").setAttribute(
                            "aria-expanded", "false");

                        nextAccordion.querySelector(".accordion-collapse").classList.add("show");
                        nextAccordion.querySelector(".accordion-button").setAttribute(
                            "aria-expanded", "true");

                        lockAccordion(index); // Kunci accordion yang sudah dilalui
                        lockAccordion(index +
                            1); // Kunci manual untuk memastikan hanya Next yang digunakan
                    }
                });
            });

            // Event listener untuk tombol "Previous"
            prevButtons.forEach((button) => {
                button.addEventListener("click", () => {
                    const currentAccordion = button.closest(".accordion-item");
                    const index = Array.from(accordions).indexOf(currentAccordion);

                    if (index > 0) {
                        const prevAccordion = accordions[index - 1];

                        currentAccordion.querySelector(".accordion-collapse").classList.remove(
                            "show");
                        currentAccordion.querySelector(".accordion-button").setAttribute(
                            "aria-expanded", "false");

                        prevAccordion.querySelector(".accordion-collapse").classList.add("show");
                        prevAccordion.querySelector(".accordion-button").setAttribute(
                            "aria-expanded", "true");

                        lockAccordion(index); // Kunci accordion saat ini
                    }
                });
            });

            // Validasi input nomor HP
            [noHpAyahInput, noHpIbuInput, noHpInput].forEach((input) => {
                if (input) {
                    input.addEventListener("input", () => validatePhoneInput(input));
                }
            });

            // Initial update
            updateNextButtonStatus();

            // Fungsi untuk mengubah tombol accordion menjadi hijau jika semua data valid
            const updateAccordionButtonColors = () => {
                accordions.forEach((accordion) => {
                    const accordionBody = accordion.querySelector(".accordion-collapse");
                    const requiredFields = accordionBody.querySelectorAll(".required-field");
                    const accordionButton = accordion.querySelector(".accordion-button");

                    const allFieldsValid = Array.from(requiredFields).every((field) => {
                        if (field.id === "choices-multiple-remove-button") {
                            return validateChoices();
                        }
                        return field.classList.contains("is-valid");
                    });

                    // Tambahkan atau hapus kelas 'btn-success' berdasarkan status validasi
                    if (allFieldsValid) {

                        accordionButton.classList.add("btn-success");
                    } else {
                        accordionButton.classList.remove("btn-success");
                    }
                });
            };

            // Event listener untuk memperbarui status warna tombol
            document.querySelectorAll(".required-field").forEach((field) => {
                field.addEventListener("input", updateAccordionButtonColors);
                field.addEventListener("change",
                    updateAccordionButtonColors); // Untuk select dan Choices.js
            });

            // Panggil fungsi ini secara manual untuk validasi awal
            updateAccordionButtonColors();
        });
    </script>
    <script>
        // Example starter JavaScript for disabling form submissions if there are invalid fields
        (() => {
            'use strict';
            const forms = document.querySelectorAll('.needs-validation');
            Array.from(forms).forEach((form) => {
                form.addEventListener('submit', (event) => {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();
        document.addEventListener("DOMContentLoaded", function() {
            const accordionFlushExample = document.querySelector("#accordionFlushExample");

            // Fungsi validasi
            const validateAccordion = (accordionId) => {
                const fields = document.querySelectorAll(`#${accordionId} .required-field`);
                return Array.from(fields).every((field) => field.value.trim() !== "");
            };

            // Event listener untuk mencegah pembukaan accordion
            accordionFlushExample.addEventListener("show.bs.collapse", function(e) {
                const targetId = e.target.id; // ID dari accordion yang ingin dibuka

                if (targetId === "flush-collapseTwo" && !validateAccordion("flush-collapseOne")) {
                    Swal.fire({
                        icon: "warning",
                        title: "Data Tidak Lengkap",
                        text: "Harap lengkapi data pribadi siswa terlebih dahulu!",
                    });
                    e.preventDefault(); // Mencegah pembukaan
                }

                if (targetId === "flush-collapseThree" &&
                    (!validateAccordion("flush-collapseOne") || !validateAccordion("flush-collapseTwo"))) {
                    Swal.fire({
                        icon: "warning",
                        title: "Data Tidak Lengkap",
                        text: "Harap lengkapi data pribadi siswa dan data ayah terlebih dahulu!",
                    });
                    e.preventDefault(); // Mencegah pembukaan
                }
            });
        });
    </script>
@endpush
