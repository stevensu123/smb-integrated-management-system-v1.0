@extends('layouts.app')
@section('page_title', 'Data Events')

@section('content')
    <style>
        .file-uploader {
            height: 100%;
            background: #fff;
            border-radius: 5px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .file-preview img {
            max-width: 120px;
            max-height: 80px;
            border-radius: 6px;
            border: 1px solid #ddd;
            object-fit: cover;
        }

        .d-none {
            display: none;
        }

        .file-uploader .uploader-header {
            display: flex;
            padding: 20px;
            background: #EEF1FB;
            align-items: center;
            border-radius: 5px 5px 0 0;
            justify-content: space-between;
        }

        .uploader-header .uploader-title {
            font-size: 1.2rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .uploader-header .file-completed-status {
            font-size: 1rem;
            font-weight: 500;
            color: #333;
        }

        .file-uploader .file-list {
            list-style: none;
            width: 100%;
            padding-bottom: 10px;
            max-height: 400px;
            overflow-y: auto;
            scrollbar-color: #999 transparent;
            scrollbar-width: thin;
        }

        .file-uploader .file-list:has(li) {
            padding: 20px;
        }

        .file-list .file-item {
            display: flex;
            gap: 14px;
            margin-bottom: 22px;
        }

        .file-list .file-item:last-child {
            margin-bottom: 0px;
        }

        .file-list .file-item .file-extension {
            height: 50px;
            width: 50px;
            color: #fff;
            display: flex;
            text-transform: uppercase;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: #5145BA;
        }

        .file-list .file-item .file-content-wrapper {
            flex: 1;
        }

        .file-list .file-item .file-content {
            display: flex;
            width: 100%;
            justify-content: space-between;
        }

        .file-list .file-item .file-name {
            font-size: 1rem;
            font-weight: 600;
        }

        .file-list .file-item .file-info {
            display: flex;
            gap: 5px;
        }

        .file-list .file-item .file-info small {
            color: #5c5c5c;
            margin-top: 5px;
            display: block;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .file-list .file-item .file-info .file-status {
            color: #5145BA;
        }

        .file-list .file-item .cancel-button {
            align-self: center;
            border: none;
            outline: none;
            background: none;
            cursor: pointer;
            font-size: 1.4rem;
        }

        .file-list .file-item .cancel-button:hover {
            color: #E3413F;
        }

        .file-list .file-item .file-progress-bar {
            width: 100%;
            height: 3px;
            margin-top: 10px;
            border-radius: 30px;
            background: #d9d9d9;
        }

        .file-list .file-item .file-progress-bar .file-progress {
            width: 0%;
            height: inherit;
            border-radius: inherit;
            background: #5145BA;
        }

        .file-uploader .file-upload-box {
            margin: 10px 20px 20px;
            border-radius: 5px;
            min-height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px dashed #B1ADD4;
            transition: all 0.2s ease;
        }

        .file-uploader .file-upload-box.active {
            border: 2px solid #5145BA;
            background: #F3F6FF;
        }

        .file-uploader .file-upload-box .box-title {
            font-size: 1.05rem;
            font-weight: 500;
            color: #626161;
        }

        .file-uploader .file-upload-box.active .box-title {
            pointer-events: none;
        }

        .file-upload-box .box-title .file-browse-button {
            color: #5145BA;
            cursor: pointer;
        }

        .file-upload-box .box-title .file-browse-button:hover {
            text-decoration: underline;
        }

        .preview-button {
            font-size: 12px;

        }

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


    <div class="card card-info card-outline mb-4">
        <div class="card-header">
            <div class="card-title">Tambah Event</div>
            <a href="{{ route('events.index', ['slug' => request()->route('slug')]) }}" class="btn btn-sm btn-secondary float-end">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
        <form id="eventForm" onsubmit="return false;" class="needs-validation" novalidate>
            @csrf
            <div class="card-body">
                <div class="accordion accordion-flush" id="accordionEvent">
                    {{-- Accordion 1: Judul, Lokasi, Deskripsi --}}
                    <div class="accordion-item rounded-3 border-0 shadow mb-2">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseOne" aria-expanded="false" aria-controls="flush-collapseOne"
                                id="accordionOneButton">
                                Data Event
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionEvent">
                            <div class="accordion-body">
                                <div class="mb-3">
                                    <label class="form-label">Judul Event</label>
                                    <input type="text" id="titleInput" class="form-control required-field"
                                        placeholder="Masukkan judul" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Lokasi</label>
                                    <input type="text" id="locationInput" class="form-control required-field"
                                        placeholder="Masukkan lokasi" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea id="descriptionInput" class="form-control required-field" rows="4" placeholder="Masukkan deskripsi"
                                        required></textarea>
                                </div>
                                <button type="button" class="btn btn-primary btn-next mt-3" disabled>Next</button>
                            </div>
                        </div>
                    </div>
                    {{-- Accordion 2: Tanggal, Waktu, Status --}}
                    <div class="accordion-item rounded-3 border-0 shadow mb-2">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseTwo" aria-expanded="false" id="accordionTwoButton"
                                aria-controls="flush-collapseTwo">
                                Waktu & Status
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionEvent">
                            <div class="accordion-body">
                                <div class="mb-3">
                                    <label class="form-label">Tanggal Mulai</label>
                                    <input type="date" id="startDateInput" class="form-control required-field" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tanggal Selesai</label>
                                    <input type="date" id="endDateInput" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Jam Mulai</label>
                                    <input type="time" id="startTimeInput" class="form-control required-field" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Jam Selesai</label>
                                    <input type="time" id="endTimeInput" class="form-control required-field" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select id="statusInput" class="form-select required-field">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                                <button type="button" class="btn btn-secondary btn-prev mt-3">Previous</button>
                                <button type="button" class="btn btn-primary btn-next mt-3" disabled>Next</button>
                            </div>
                        </div>
                    </div>
                    {{-- Accordion 3: Upload Banner --}}
                    <div class="accordion-item rounded-3 border-0 shadow mb-2">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseThree" aria-expanded="false" id="accordionThreeButton"
                                aria-controls="flush-collapseThree">
                                Upload Banner Event dan Warna Text
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionEvent">
                            <div class="accordion-body">
                                <div class="file-uploader">
                                    <div class="uploader-header">
                                        <h2 class="uploader-title">Upload Banner</h2>
                                        <h4 class="file-completed-status"></h4>
                                    </div>

                                    <ul class="file-list"></ul>

                                    <div class="file-upload-box">
                                        <h2 class="box-title">
                                            <span class="file-instruction">Drag files here or</span>
                                            <span class="file-browse-button">browse</span>
                                        </h2>
                                        <input class="file-browse-input required-field" type="file"
                                            accept="image/jpeg,image/png,image/webp" hidden required>
                                    </div>
                                </div>
                                <div class="mb-4 p-3 border rounded-3 bg-light">
                                    <div class="row align-items-start">
                                        <!-- LEFT: SETTING -->
                                        <div class="col-md-7 pe-md-4 border-end border-2 border-secondary-subtle">
                                            <label class="form-label fw-semibold mb-2">
                                                🎨 Pilih Warna / Gradient
                                            </label>

                                            <!-- Toggle Gradient -->
                                            <div class="form-check form-switch mb-3">
                                                <input class="form-check-input" type="checkbox" id="toggleGradient">
                                                <label class="form-check-label" for="toggleGradient">
                                                    Gunakan Gradient
                                                </label>
                                            </div>

                                            <!-- Warna Tunggal -->
                                            <div id="singleColorDiv">
                                                <label class="fw-medium mb-1 d-block">Warna</label>
                                                <input type="color" class="form-control form-control-color"
                                                    id="color_single" name="color_code" value="#ff5722">
                                            </div>

                                            <!-- Gradient -->
                                            <!-- Gradient -->
                                            <div id="gradientDiv" class="d-flex gap-2 mt-2 d-none">
                                                <div>
                                                    <label class="fw-medium small">Gradient Start</label>
                                                    <input type="color" class="form-control form-control-color"
                                                        id="color_start" value="#ff5722">
                                                </div>

                                                <div>
                                                    <label class="fw-medium small">Gradient End</label>
                                                    <input type="color" class="form-control form-control-color"
                                                        id="color_end" value="#1976d2">
                                                </div>
                                            </div>

                                        </div>

                                        <!-- RIGHT: PREVIEW -->
                                        <div class="col-md-5 ps-md-4 d-flex flex-column align-items-center">
                                            <label class="form-label fw-semibold mb-3">
                                                👁️ Preview Event
                                            </label>

                                            <div id="preview" class="text-white text-center shadow-sm"
                                                style="
                                                    padding: 18px 28px;
                                                    border-radius: 12px;
                                                    font-weight: 600;
                                                    background: #ff5722;
                                                    transition: all .3s ease;
                                                    min-width: 180px;
                                                ">
                                                Teks Preview
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2 mt-3">
                                    <button type="button" class="btn btn-secondary btn-prev">
                                        Previous
                                    </button>

                                    <button type="button" id="submitClasses" class="btn btn-primary">
                                        Simpan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- MODAL PREVIEW -->
    <div class="modal fade" id="imagePreviewModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Preview Banner</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalPreviewImage" class="img-fluid rounded" style="max-height:80vh;">
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        const toggle = document.getElementById('toggleGradient');
        const singleDiv = document.getElementById('singleColorDiv');
        const gradientDiv = document.getElementById('gradientDiv');
        const preview = document.getElementById('preview');

        const colorSingle = document.getElementById('color_single');
        const colorStart = document.getElementById('color_start');
        const colorEnd = document.getElementById('color_end');

        function updatePreview() {
            if (toggle.checked) {
                preview.style.background =
                    `linear-gradient(135deg, ${colorStart.value}, ${colorEnd.value})`;
            } else {
                preview.style.background = colorSingle.value;
            }
        }

        toggle.addEventListener('change', () => {
            if (toggle.checked) {
                singleDiv.classList.add('d-none'); // HILANG TOTAL
                gradientDiv.classList.remove('d-none');
            } else {
                singleDiv.classList.remove('d-none');
                gradientDiv.classList.add('d-none');
            }
            updatePreview();
        });

        [colorSingle, colorStart, colorEnd].forEach(el => {
            el.addEventListener('input', updatePreview);
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const accordions = document.querySelectorAll(".accordion-item");
            const nextButtons = document.querySelectorAll(".btn-next");
            const prevButtons = document.querySelectorAll(".btn-prev");
            const submitButton = document.getElementById("submitClasses");

            // ===== Fungsi validasi setiap accordion =====
            const isAccordionValid = (accordion) => {
                const fields = accordion.querySelectorAll(".required-field");
                let allValid = Array.from(fields).every(f => {
                    if (f.type === "file") {
                        return f.files && f.files.length > 0; // pastikan ada file
                    } else {
                        return f.value.trim() !== "";
                    }
                });

                return allValid;
            };


            // ===== Update tombol hijau accordion =====
            const updateAccordionButtonColors = () => {
                accordions.forEach((accordion) => {
                    const accordionButton = accordion.querySelector(".accordion-button");
                    if (isAccordionValid(accordion)) {
                        accordionButton.classList.add("btn-success");
                    } else {
                        accordionButton.classList.remove("btn-success");
                    }
                });
            };

            // ===== Update tombol Next & Submit =====
            const updateNextAndSubmit = () => {
                accordions.forEach((accordion, index) => {
                    const nextBtn = nextButtons[index];
                    if (nextBtn) nextBtn.disabled = !isAccordionValid(accordion);
                });

                const allAccordionsValid = Array.from(accordions).every(isAccordionValid);
                if (submitButton) submitButton.disabled = !allAccordionsValid;
            };

            // ===== Event listener input/textarea/select =====
            const requiredFields = document.querySelectorAll(".required-field");
            requiredFields.forEach(field => {
                field.addEventListener("input", () => {
                    updateAccordionButtonColors();
                    updateNextAndSubmit();
                });
                field.addEventListener("change", () => {
                    updateAccordionButtonColors();
                    updateNextAndSubmit();
                });
            });

            // Fungsi kunci dan buka accordion
            const lockAccordion = (index) => {
                const accordionButton = accordions[index].querySelector(".accordion-button");
                if (accordionButton) {
                    accordionButton.classList.add("disabled");
                    accordionButton.style.pointerEvents = ""; // Nonaktifkan klik manual
                }
            };

            const unlockAccordion = (index) => {
                const accordionButton = accordions[index].querySelector(".accordion-button");
                if (accordionButton) {
                    accordionButton.classList.remove("disabled");
                    accordionButton.style.pointerEvents = ""; // Izinkan klik kembali
                }
            };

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

            // ===== Event listener untuk klik manual accordion dengan validasi SweetAlert =====
            // const accordionFlushExample = document.querySelector("#accordionEvent");
            // accordionFlushExample.addEventListener("show.bs.collapse", function(e) {
            //     const targetId = e.target.id;

            //     if (targetId === "collapseTwo" && !isAccordionValid(document.getElementById(
            //             "collapseOne"))) {
            //         Swal.fire({
            //             icon: "warning",
            //             title: "Data Tidak Lengkap",
            //             text: "Harap lengkapi data Event terlebih dahulu!",
            //         });
            //         e.preventDefault();
            //     }

            //     if (targetId === "collapseThree" &&
            //         (!isAccordionValid(document.getElementById("collapseOne")) ||
            //             !isAccordionValid(document.getElementById("collapseTwo")))) {
            //         Swal.fire({
            //             icon: "warning",
            //             title: "Data Tidak Lengkap",
            //             text: "Harap lengkapi data Event dan Waktu terlebih dahulu!",
            //         });
            //         e.preventDefault();
            //     }
            // });

            // ===== Initial check dan set accordion pertama show =====
            accordions.forEach((accordion, index) => {
                const collapse = accordion.querySelector(".accordion-collapse");
                if (index === 0) collapse.classList.add("show");
                else collapse.classList.remove("show");
            });

            updateAccordionButtonColors();
            updateNextAndSubmit();

            refreshAccordionValidation(); // set awal tombol Next/Submit

        });
    </script>
    <script>
        /* ==========================================================
                                       SETTINGS ROUTE & ELEMENTS
                                    ========================================================== */
        const storeUrl = "{{ route('events.store', ['slug' => request()->route('slug')]) }}"; // PASTIKAN store, bukan create
        const submitBtn = document.getElementById("submitClasses");
        const fileList = document.querySelector(".file-list");
        const fileBrowseButton = document.querySelector(".file-browse-button");
        const fileBrowseInput = document.querySelector(".file-browse-input");
        const fileUploadBox = document.querySelector(".file-upload-box");
        const fileCompletedStatus = document.querySelector(".file-completed-status");

        const uploadedFiles = new Map(); // uid => { file, tempPath }
        let totalFiles = 0;
        let completedFiles = 0;

        /* ==========================================================
           CREATE FILE ITEM HTML
        ========================================================== */
        const createFileItemHTML = (file, uid) => {
            const ext = file.name.split(".").pop();
            const size = file.size >= 1024 * 1024 ?
                `${(file.size/(1024*1024)).toFixed(2)} MB` :
                `${(file.size/1024).toFixed(2)} KB`;

            return `
            <li class="file-item" id="file-item-${uid}">
                <div class="file-extension">${ext}</div>
                <div class="file-content-wrapper">
                    <div class="file-content d-flex justify-content-between align-items-center">
                        <div>
                            <strong>${file.name}</strong>
                            <div>
                                <small class="file-size">0 / ${size}</small> •
                                <small class="file-status">Uploading...</small>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                        <button type="button"
                    class="btn btn-sm btn-primary preview-button"
                    data-preview-id="${uid}">
                Preview
            </button>

            <button type="button" class="cancel-button">✖</button>
                        </div>
                    </div>
                    <div class="file-progress-bar">
                        <div class="file-progress"></div>
                    </div>
                </div>
            </li>`;
        };

        /* ==========================================================
           UPLOAD TEMP FILE
        ========================================================== */
        const uploadTempFile = (file, uid) => {
            const xhr = new XMLHttpRequest();
            const formData = new FormData();
            formData.append("image", file);

            xhr.upload.onprogress = e => {
                if (!e.lengthComputable) return;

                const progress = Math.round((e.loaded / e.total) * 100);
                document.querySelector(`#file-item-${uid} .file-progress`).style.width = progress + "%";

                const sizeText = file.size >= 1024 * 1024 ?
                    `${(e.loaded/(1024*1024)).toFixed(2)} / ${(e.total/(1024*1024)).toFixed(2)} MB` :
                    `${(e.loaded/1024).toFixed(2)} / ${(e.total/1024).toFixed(2)} KB`;
                document.querySelector(`#file-item-${uid} .file-size`).innerText = sizeText;
            };

            xhr.onload = () => {
                const item = document.getElementById(`file-item-${uid}`);
                const status = item.querySelector(".file-status");

                if (xhr.status === 200) {
                    const res = JSON.parse(xhr.responseText);
                    uploadedFiles.set(uid, {
                        file,
                        tempPath: res.temp_path // PASTIKAN uploadTemp mengembalikan temp_path
                    });
                    completedFiles++;
                    status.innerText = "Completed";
                    status.style.color = "#00B125";
                    fileCompletedStatus.innerText = `${completedFiles} / ${totalFiles} files completed`;
                } else {
                    status.innerText = "Failed";
                    status.style.color = "#dc3545";
                }
                refreshAccordionValidation(); // set awal tombol Next/Submit

            };

            xhr.open("POST", "{{ route('events.upload-temp', ['slug' => request()->route('slug')]) }}", true);
            xhr.setRequestHeader("X-CSRF-TOKEN", "{{ csrf_token() }}");
            xhr.send(formData);

            return xhr;
        };

        /* ==========================================================
           HANDLE SELECTED FILES
        ========================================================== */
        const handleSelectedFiles = files => {
            [...files].forEach((file, index) => {
                if (!file.type.startsWith("image/")) {
                    alert("Hanya gambar diperbolehkan");
                    return;
                }

                totalFiles++;
                const uid = Date.now() + index;

                fileList.insertAdjacentHTML("afterbegin", createFileItemHTML(file, uid));

                const item = document.getElementById(`file-item-${uid}`);
                const cancelBtn = item.querySelector(".cancel-button");
                const xhr = uploadTempFile(file, uid);

                cancelBtn.onclick = () => {
                    xhr.abort();
                    uploadedFiles.delete(uid);
                    item.remove();
                    // ✅ Update validasi setelah file dihapus
                    refreshAccordionValidation(); // set awal tombol Next/Submit


                };
                // ✅ Update validasi setelah file ditambahkan
                refreshAccordionValidation(); // set awal tombol Next/Submit


            });
        };

        /* ==========================================================
           PREVIEW IMAGE
        ========================================================== */
        document.addEventListener("click", e => {
            const btn = e.target.closest(".preview-button");
            if (!btn) return;

            e.preventDefault(); // ⬅️ WAJIB

            const uid = Number(btn.dataset.previewId);
            const data = uploadedFiles.get(uid);
            if (!data) return;

            const reader = new FileReader();
            reader.onload = ev => {
                document.getElementById("modalPreviewImage").src = ev.target.result;
                new bootstrap.Modal(
                    document.getElementById("imagePreviewModal")
                ).show();
            };
            reader.readAsDataURL(data.file);
        });


        /* ==========================================================
           SUBMIT FINAL (POST KE store)
        ========================================================== */
        submitBtn.addEventListener("click", (event) => {
            event.preventDefault();
            if (uploadedFiles.size === 0) {
                alert("Upload minimal 1 gambar");
                return;
            }
            const isGradient = document.getElementById("toggleGradient")?.checked ?? false;
            const payload = {
                /* ===============================
                 * ACCORDION 1 — DATA EVENT
                 * =============================== */
                title: document.getElementById("titleInput")?.value.trim() || null,
                location: document.getElementById("locationInput")?.value.trim() || null,
                description: document.getElementById("descriptionInput")?.value.trim() || null,

                /* ===============================
                 * ACCORDION 2 — WAKTU & STATUS
                 * =============================== */
                start_date: document.getElementById("startDateInput")?.value || null,
                end_date: document.getElementById("endDateInput")?.value || null,
                start_time: document.getElementById("startTimeInput")?.value || null,
                end_time: document.getElementById("endTimeInput")?.value || null,
                is_active: Number(document.getElementById("statusInput")?.value ?? 0),

                /* ===============================
                 * ACCORDION 3 — WARNA / GRADIENT
                 * =============================== */
                is_gradient: isGradient ? 1 : 0,

                color_code: !isGradient ?
                    document.getElementById("color_single")?.value ?? null :
                    null,

                color_start: isGradient ?
                    document.getElementById("color_start")?.value ?? null :
                    null,

                color_end: isGradient ?
                    document.getElementById("color_end")?.value ?? null :
                    null,

                /* ===============================
                 * ACCORDION 3 — BANNER
                 * =============================== */
                images: [...uploadedFiles.values()].map(file => file.tempPath),
            };


            fetch(storeUrl, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify(payload)
                })
                .then(async res => {
                    const data = await res.json();
                    
                    if (!res.ok) {
                        console.error("VALIDATION ERROR:", data);
                        alert(JSON.stringify(data.errors, null, 2));
                        throw new Error("Insert gagal");
                    }

                    return data;
                })
                .then(() => {
                    window.location.href = "{{ route('events.index', ['slug' => request()->route('slug')]) }}";
                })
                .catch(err => {
                    console.error(err);
                });

        });

        /* ==========================================================
           EVENTS DRAG & DROP / BROWSE
        ========================================================== */
        fileUploadBox.addEventListener("drop", e => {
            e.preventDefault();
            handleSelectedFiles(e.dataTransfer.files);
        });

        fileUploadBox.addEventListener("dragover", e => e.preventDefault());

        fileBrowseInput.addEventListener("change", e => {
            handleSelectedFiles(e.target.files);
            fileBrowseInput.value = "";
        });

        fileBrowseButton.addEventListener("click", () => fileBrowseInput.click());
    </script>
    <script>
        const refreshAccordionValidation = () => {
            const accordions = document.querySelectorAll(".accordion-item");
            const nextButtons = document.querySelectorAll(".btn-next");
            const submitButton = document.getElementById("submitClasses");

            accordions.forEach((accordion, index) => {
                const fields = accordion.querySelectorAll(".required-field");
                const allValid = Array.from(fields).every(f => {
                    if (f.type === "file") return uploadedFiles.size > 0;
                    else return f.value.trim() !== "";
                });

                const nextBtn = nextButtons[index];
                if (nextBtn) nextBtn.disabled = !allValid;

                const accordionButton = accordion.querySelector(".accordion-button");
                if (accordionButton) {
                    if (allValid) accordionButton.classList.add("btn-success");
                    else accordionButton.classList.remove("btn-success");
                }
            });

            const allValidAccordions = Array.from(accordions).every(accordion => {
                const fields = accordion.querySelectorAll(".required-field");
                return Array.from(fields).every(f => f.type === "file" ? uploadedFiles.size > 0 : f.value
                    .trim() !== "");
            });

            if (submitButton) submitButton.disabled = !allValidAccordions;
        };
    </script>
@endpush
