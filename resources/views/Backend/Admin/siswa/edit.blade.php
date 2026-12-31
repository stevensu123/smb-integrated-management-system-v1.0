@extends('layouts.app')
@section('page_title', 'Edit Siswa')

@section('breadcrumbs')
    {{ Breadcrumbs::render('edit_siswa', $siswa) }}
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

        .accordion-button.text-success::after {
            width: 11px;
            height: 11px;
            border-radius: 100%;
            background-color: var(--bs-success) !important;
            /* Warna hijau */
            border: 2px solid white;
            /* Border putih */
            background-image: none !important;
            /* Hilangkan ikon default */
            content: "";
            /* Pastikan pseudo-element tampil */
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
        <form action="{{ secure_url(route('students.update', ['slug' => request()->route('slug'), 'student' => $siswa->id])) }}" method="POST" class="needs-validation"
            novalidate>
            @csrf
            @method('PATCH')
            <!--begin::Body-->
            <div class="card-body">

                <!--begin::Row-->


                <div class="accordion accordion-flush" id="accordionFlushExample">
                    {{-- 1. Data Login Siswa --}}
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
                                        value="{{ old('username', $siswa->user->username ?? '') }}" required>
                                    @error('username')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" id="email" name="email" class="form-control required-field"
                                        value="{{ old('email', $siswa->user->email ?? '') }}">
                                    @error('email')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Password -->
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password (biarkan kosong jika tidak ingin
                                        mengubah)</label>
                                    <input type="password" id="password" name="password"
                                        class="form-control required-field">
                                    @error('password')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Konfirmasi Password -->
                                <div class="mb-3">
                                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                    <input type="password" id="password_confirmation" name="password_confirmation"
                                        class="form-control required-field">
                                    @error('password_confirmation')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="button" class="btn btn-primary btn-next mt-3" disabled>Next</button>
                            </div>
                        </div>
                    </div>

                    {{-- 2. Data Pribadi Siswa --}}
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
                                    <input type="text" id="nis" name="nis" class="form-control required-field"
                                        value="{{ old('nis', $siswa->nis) }}" readonly>
                                </div>

                                <!-- Nama & Nama Panggilan -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="nama" class="form-label">Nama Lengkap</label>
                                        <input type="text" id="nama" name="nama"
                                            class="form-control required-field" value="{{ old('nama', $siswa->nama) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="nama_panggilan" class="form-label">Nama Panggilan</label>
                                        <input type="text" id="nama_panggilan" name="nama_panggilan"
                                            class="form-control required-field"
                                            value="{{ old('nama_panggilan', $siswa->nama_panggilan) }}">
                                    </div>
                                </div>

                                <!-- Kelas -->
                                <div class="mb-3">
                                    <label for="kelas" class="form-label">Kelas</label>
                                    <select id="kelas" name="kelas_id" class="form-select required-field">
                                        <option value="" disabled>Pilih Kelas</option>
                                        @foreach ($kelas as $kelasItem)
                                            <option value="{{ $kelasItem->id }}"
                                                {{ old('kelas_id', $siswa->kelas_id) == $kelasItem->id ? 'selected' : '' }}>
                                                {{ $kelasItem->nama_kelas }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Tempat & Tanggal Lahir -->
                                <div class="mb-3">
                                    <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                    <input type="text" id="tempat_lahir" name="tempat_lahir"
                                        class="form-control required-field"
                                        value="{{ old('tempat_lahir', $siswa->tempat_lahir) }}">
                                </div>
                                <div class="mb-3">
                                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                    <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                                        class="form-control required-field"
                                        value="{{ old('tanggal_lahir', $siswa->tanggal_lahir) }}">
                                </div>

                                <!-- Umur -->
                                <div class="mb-3">
                                    <label for="umur" class="form-label">Umur</label>
                                    <input type="number" id="umur" name="umur"
                                        class="form-control required-field" value="{{ old('umur', $siswa->umur) }}"
                                        readonly>
                                </div>

                                <!-- Sekolah -->
                                <div class="mb-3">
                                    <label for="sekolah" class="form-label">Sekolah</label>
                                    <input type="text" id="sekolah" name="sekolah"
                                        class="form-control required-field"
                                        value="{{ old('sekolah', $siswa->sekolah) }}">
                                </div>

                                <!-- Alamat -->
                                <div class="mb-3">
                                    <label for="alamat" class="form-label">Alamat</label>
                                    <textarea id="alamat" name="alamat" class="form-control required-field" rows="3">{{ old('alamat', $siswa->alamat) }}</textarea>
                                </div>

                                <!-- Nomor HP -->
                                <div class="mb-3">
                                    <label for="nohp" class="form-label">Nomor HP</label>
                                    <input type="tel" id="nohp" name="nohp"
                                        class="form-control required-field" value="{{ old('nohp', $siswa->nohp) }}">
                                </div>

                                <!-- Hobi -->
                                <div class="mb-3">
                                    <label for="hobi" class="form-label">Hobi</label>
                                    <select id="choices-multiple-remove-button" multiple name="hobi[]"
                                        class="form-control required-field">
                                        <optgroup label="Olahraga dan Aktivitas Fisik" style="font-size: 16px">
                                            <option value="berenang"
                                                {{ in_array('berenang', $siswa->hobi ?? []) ? 'selected' : '' }}>Berenang
                                            </option>
                                            <option value="badminton"
                                                {{ in_array('badminton', $siswa->hobi ?? []) ? 'selected' : '' }}>Badminton
                                            </option>
                                            <option value="basket"
                                                {{ in_array('basket', $siswa->hobi ?? []) ? 'selected' : '' }}>Basket
                                            </option>
                                            <option value="jogging"
                                                {{ in_array('jogging', $siswa->hobi ?? []) ? 'selected' : '' }}>Jogging
                                            </option>
                                            <option value="pingpong"
                                                {{ in_array('pingpong', $siswa->hobi ?? []) ? 'selected' : '' }}>Ping Pong
                                            </option>
                                            <option value="sepak_bola"
                                                {{ in_array('sepak_bola', $siswa->hobi ?? []) ? 'selected' : '' }}>Sepak
                                                Bola</option>
                                            <option value="mendaki_gunung"
                                                {{ in_array('mendaki_gunung', $siswa->hobi ?? []) ? 'selected' : '' }}>
                                                Mendaki Gunung</option>
                                            <option value="yoga"
                                                {{ in_array('yoga', $siswa->hobi ?? []) ? 'selected' : '' }}>Yoga</option>
                                        </optgroup>
                                        <optgroup label="Musik dan Pertunjukan">
                                            <option value="bermain_alat_musik"
                                                {{ in_array('bermain_alat_musik', $siswa->hobi ?? []) ? 'selected' : '' }}>
                                                Bermain Alat Musik</option>
                                            <option value="bermain_teater"
                                                {{ in_array('bermain_teater', $siswa->hobi ?? []) ? 'selected' : '' }}>
                                                Bermain Teater</option>
                                            <option value="menari"
                                                {{ in_array('menari', $siswa->hobi ?? []) ? 'selected' : '' }}>Menari
                                            </option>
                                            <option value="menyanyi"
                                                {{ in_array('menyanyi', $siswa->hobi ?? []) ? 'selected' : '' }}>Menyanyi
                                            </option>
                                        </optgroup>
                                        <optgroup label="Literasi dan Pengetahuan">
                                            <option value="belajar_bahasa_asing"
                                                {{ in_array('belajar_bahasa_asing', $siswa->hobi ?? []) ? 'selected' : '' }}>
                                                Belajar Bahasa Asing</option>
                                            <option value="membaca_buku"
                                                {{ in_array('membaca_buku', $siswa->hobi ?? []) ? 'selected' : '' }}>
                                                Membaca Buku</option>
                                            <option value="menulis_cerita"
                                                {{ in_array('menulis_cerita', $siswa->hobi ?? []) ? 'selected' : '' }}>
                                                Menulis Cerita</option>
                                            <option value="menulis_puisi"
                                                {{ in_array('menulis_puisi', $siswa->hobi ?? []) ? 'selected' : '' }}>
                                                Menulis Puisi</option>
                                        </optgroup>
                                        <optgroup label="Gaya Hidup dan Sosial">
                                            <option value="blogging_vlogging"
                                                {{ in_array('blogging_vlogging', $siswa->hobi ?? []) ? 'selected' : '' }}>
                                                Blogging atau Vlogging</option>
                                            <option value="fashion"
                                                {{ in_array('fashion', $siswa->hobi ?? []) ? 'selected' : '' }}>Fashion dan
                                                Styling</option>
                                            <option value="travelling"
                                                {{ in_array('travelling', $siswa->hobi ?? []) ? 'selected' : '' }}>
                                                Travelling</option>
                                        </optgroup>
                                    </select>
                                </div>

                                <!-- Status -->
                                <div class="mb-3">
                                    <label for="verifikasi_status" class="form-label">Status Verifikasi</label>
                                    <input type="text" id="verifikasi_status" name="verifikasi_status"
                                        class="form-control required-field"
                                        value="{{ $siswa->verifikasi_status ?? '' }}" readonly>
                                </div>
                                <div class="mb-3">
                                    <input type="text" id="aktivasi_status" name="aktivasi_status"
                                        class="form-control required-field"
                                        value="{{ $siswa->aktivasi_status ?? '' }}" readonly>
                                </div>
                                <button type="button" class="btn btn-secondary btn-prev mt-3">Previous</button>
                                <button type="button" class="btn btn-primary btn-next mt-3" disabled>Next</button>
                            </div>
                        </div>
                    </div>

                    {{-- 3. Data Ayah --}}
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
                                <div class="mb-3">
                                    <label for="nama_ayah" class="form-label">Nama Ayah</label>
                                    <input type="text" id="nama_ayah" name="nama_ayah"
                                        class="form-control required-field"
                                        value="{{ old('nama_ayah', $siswa->details->nama_ayah ?? '') }}">
                                </div>
                                <div class="mb-3">
                                    <label for="umur_ayah" class="form-label">Umur Ayah</label>
                                    <input type="number" id="umur_ayah" name="umur_ayah"
                                        class="form-control required-field"
                                        value="{{ old('umur_ayah', $siswa->details->umur_ayah ?? '') }}">
                                </div>
                                <div class="mb-3">
                                    <label for="no_hp_ayah" class="form-label">Nomor HP Ayah</label>
                                    <input type="tel" id="no_hp_ayah" name="no_hp_ayah"
                                        class="form-control required-field"
                                        value="{{ old('no_hp_ayah', $siswa->details->nohp_ayah ?? '') }}">
                                </div>
                                <button type="button" class="btn btn-secondary btn-prev mt-3">Previous</button>
                                <button type="button" class="btn btn-primary btn-next mt-3" disabled>Next</button>
                            </div>
                        </div>
                    </div>

                    {{-- 4. Data Ibu --}}
                    <div class="accordion-item rounded-3 border-0 shadow mb-2">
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
                                <div class="mb-3">
                                    <label for="nama_ibu" class="form-label">Nama Ibu</label>
                                    <input type="text" id="nama_ibu" name="nama_ibu"
                                        class="form-control required-field"
                                        value="{{ old('nama_ibu', $siswa->details->nama_ibu ?? '') }}">
                                </div>
                                <div class="mb-3">
                                    <label for="umur_ibu" class="form-label">Umur Ibu</label>
                                    <input type="number" id="umur_ibu" name="umur_ibu"
                                        class="form-control required-field"
                                        value="{{ old('umur_ibu', $siswa->details->umur_ibu ?? '') }}">
                                </div>
                                <div class="mb-3">
                                    <label for="no_hp_ibu" class="form-label">Nomor HP Ibu</label>
                                    <input type="tel" id="no_hp_ibu" name="no_hp_ibu"
                                        class="form-control required-field"
                                        value="{{ old('no_hp_ibu', $siswa->details->nohp_ibu ?? '') }}">
                                </div>
                                <div class="card-footer">
                                    <button type="button" class="btn btn-secondary btn-prev mt-3">Previous</button>
                                    <button type="submit" class="btn btn-success mt-3" id="button-update" hidden>Update
                                        Data</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Body-->
        </form>




        <!--end::Form-->
        <!--begin::JavaScript-->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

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
                const updateButton = document.getElementById("button-update");

                // Ganti ini dengan index accordion ibu (0-based)
                const ibuAccordionIndex = 3;

                // Fungsi untuk kunci semua accordion kecuali index aktif
                function lockAllExcept(activeIndex) {
                    accordions.forEach((accordion, i) => {
                        const btn = accordion.querySelector(".accordion-button");
                        if (btn) {
                            if (i === activeIndex) {
                                btn.classList.remove("disabled");
                                btn.style.pointerEvents = "";
                            } else {
                                btn.classList.add("disabled");
                                btn.style.pointerEvents = "none"; // nonaktif klik manual
                            }
                        }
                    });
                }

                // Fungsi validasi Choices.js
                let hasInteractedWithHobbies = false;

                function validateChoices() {
                    const selectedValues = choicesInstance.getValue();
                    const isValid = selectedValues.length === 3;
                    if (hasInteractedWithHobbies) {
                        choicesContainer.classList.toggle("is-valid", isValid);
                        choicesContainer.classList.toggle("is-invalid", !isValid);
                    }
                    return isValid;
                }

                // Fungsi validasi semua field
                function checkAllFieldsValid() {
                    const allRequiredFields = document.querySelectorAll(".required-field");
                    const allValid = Array.from(allRequiredFields).every((field) => {
                        if (field.id === "choices-multiple-remove-button") {
                            return validateChoices();
                        }
                        return field.classList.contains("is-valid");
                    });

                    if (allValid) {
                        updateButton.disabled = false;
                    } else {
                        updateButton.disabled = true;
                    }
                }

                // Mode edit (anggap true agar semua valid)
                const isEditMode = true;
                if (isEditMode) {
                    document.querySelectorAll(".required-field").forEach(field => {
                        if (field.id === "choices-multiple-remove-button") {
                            // Jika menggunakan Choices.js
                            choicesContainer.classList.add("is-valid");
                            choicesContainer.classList.remove("is-invalid");
                        } else {
                            // Periksa jika field memiliki nilai atau sudah terisi
                            const hasValue = field.value && field.value.trim() !== "";
                            if (hasValue) {
                                field.classList.add("is-valid");
                                field.classList.remove("is-invalid");
                            } else {
                                // Jika tidak ada nilai, tetap dianggap valid dalam mode edit
                                field.classList.add("is-valid");
                                field.classList.remove("is-invalid");
                            }
                        }
                    });

                    // Atur tombol update
                    updateButton.hidden = true; // Sembunyikan tombol update di awal
                    updateButton.disabled = false;
                }

                // Validasi awal dan event listener update validasi
                document.querySelectorAll(".required-field").forEach(field => {
                    field.addEventListener("input", checkAllFieldsValid);
                    field.addEventListener("change", checkAllFieldsValid);
                });
                checkAllFieldsValid();

                // Fungsi validasi nomor HP
                function validatePhoneInput(input) {
                    let value = input.value.replace(/[^0-9]/g, "");
                    if (!value.startsWith("08")) {
                        value = "08";
                    }
                    input.value = value;
                    const isValid = value.length >= 10 && value.length <= 13;
                    input.classList.toggle("is-valid", isValid);
                    input.classList.toggle("is-invalid", !isValid);
                    checkAllFieldsValid();
                    updateNextButtonStatus();
                }

                // Validasi umur input
                function validateAgeInput(input) {
                    let value = input.value.replace(/[^0-9]/g, "");
                    if (value.length > 2) value = value.slice(0, 2);
                    input.value = value;
                    const isValid = value.length > 0 && parseInt(value) >= 0;
                    input.classList.toggle("is-valid", isValid);
                    input.classList.toggle("is-invalid", !isValid);
                    checkAllFieldsValid();
                }
                if (umurAyahInput) umurAyahInput.addEventListener("input", () => validateAgeInput(umurAyahInput));
                if (umurIbuInput) umurIbuInput.addEventListener("input", () => validateAgeInput(umurIbuInput));

                // flatpickr untuk tanggal lahir dan hitung umur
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
                        checkAllFieldsValid();
                        updateNextButtonStatus();
                    }
                });

                // Event untuk validasi select dan input umum
                document.querySelectorAll(".needs-validation .form-select").forEach(select => {
                    select.addEventListener("change", function() {
                        this.classList.toggle("is-valid", this.value !== "");
                        this.classList.toggle("is-invalid", this.value === "");
                        checkAllFieldsValid();
                        updateNextButtonStatus();
                    });
                });
                document.querySelectorAll(".needs-validation .form-control").forEach(input => {
                    input.addEventListener("input", function() {
                        this.classList.toggle("is-valid", this.checkValidity());
                        this.classList.toggle("is-invalid", !this.checkValidity());
                        checkAllFieldsValid();
                        updateNextButtonStatus();
                    });
                });

                // Validasi Choices.js setelah interaksi
                selectElement.addEventListener("change", () => {
                    hasInteractedWithHobbies = true;
                    validateChoices();
                    checkAllFieldsValid();
                    updateNextButtonStatus();
                });

                // Fungsi update status tombol Next per accordion aktif
                function updateNextButtonStatus() {
                    accordions.forEach((accordion, index) => {
                        const accordionBody = accordion.querySelector(".accordion-collapse");
                        const requiredFields = accordionBody.querySelectorAll(".required-field");
                        const isActive = accordionBody.classList.contains("show");
                        if (!isActive) return;
                        const invalidFields = Array.from(requiredFields).filter(field => {
                            if (field.id === "choices-multiple-remove-button") {
                                return !validateChoices();
                            }
                            return !field.classList.contains("is-valid");
                        });
                        if (nextButtons[index]) {
                            nextButtons[index].disabled = invalidFields.length > 0;
                        }
                    });
                }

                // Lock semua accordion kecuali pertama saat load
                lockAllExcept(0);

                // Pastikan accordion pertama tampil
                accordions.forEach((accordion, i) => {
                    const collapse = accordion.querySelector(".accordion-collapse");
                    const btn = accordion.querySelector(".accordion-button");
                    if (i === 0) {
                        collapse.classList.add("show");
                        btn.setAttribute("aria-expanded", "true");
                    } else {
                        collapse.classList.remove("show");
                        btn.setAttribute("aria-expanded", "false");
                    }
                });

                // Hide tombol update di awal
                updateButton.hidden = true;

                // Tombol Next event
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

                            lockAllExcept(index + 1);

                            if (index + 1 === ibuAccordionIndex) {
                                updateButton.hidden = false;
                            } else {
                                updateButton.hidden = true;
                            }

                            updateNextButtonStatus();
                            checkAllFieldsValid();
                        }
                    });
                });

                // Tombol Prev event (prev di accordion ibu tetap aktif)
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

                            lockAllExcept(index - 1);

                            if (index - 1 === ibuAccordionIndex) {
                                updateButton.hidden = false;
                            } else {
                                updateButton.hidden = true;
                            }

                            updateNextButtonStatus();
                            checkAllFieldsValid();
                        }
                    });
                });

                // Validasi input nomor HP
                [noHpAyahInput, noHpIbuInput, noHpInput].forEach(input => {
                    if (input) {
                        input.addEventListener("input", () => validatePhoneInput(input));
                    }
                });

                // Initial update
                updateNextButtonStatus();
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

        <!--end::JavaScript-->
    </div>
@endsection
