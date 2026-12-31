@extends('layouts.app')
@section('page_title', 'Contact Information')


@push('css')
    <link rel="stylesheet" href="{{ smart_asset('Admin_Dashboard/assets/css/tabs.css') }}">
@endpush
@section('content')

    <div class="card card-info card-outline mb-4">
        <div class="card-header">
            <div class="card-title">Edit About Us</div>
        </div>

        <div class="card-body">
            <div class="setting-wrapper">
                <!-- ACCORDION 1 -->
                <div class="setting-accordion active" id="accordion1">
                    <div class="setting-header">
                        <span>Top Bar</span>
                        <div class="arrow"></div>
                    </div>
                    <div class="setting-body">
                        <form id="aboutForm">
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="text" name="email" value="{{ $topbarfooter->email ?? '' }}"
                                    class="form-control">
                            </div>
                            <div class="mb-3">
                                <label>Whatsapp</label>
                                <input type="text" name="whatsapp" value="{{ $topbarfooter->phone ?? '' }}"
                                    class="form-control">
                            </div>
                            <div class="mb-3">
                                <label>Alamat</label>
                                <input type="text" name="alamat" value="{{ $topbarfooter->alamat ?? '' }}"
                                    class="form-control">
                            </div>
                            <div class="row mb-3">
                                @foreach (['facebook', 'twitter', 'linkedin', 'instagram'] as $social)
                                    <div class="col-md-6 mb-3">
                                        <label>{{ ucfirst($social) }}</label>

                                        <input type="url" name="{{ $social }}" class="form-control"
                                            value="{{ $topbarfooter->{$social . '_url'} ?? '' }}">

                                        <div class="form-check form-switch mt-1">
                                            <input class="form-check-input" type="checkbox" id="{{ $social }}Toggle"
                                                name="{{ $social }}_active" value="1"
                                                {{ (int) ($topbarfooter->{$social . '_active'} ?? 0) === 1 ? 'checked' : '' }}>

                                            <label class="form-check-label">
                                                Aktifkan {{ ucfirst($social) }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="setting-footer">
                                <button type="submit" class="btn btn-save" id="simpanAccordion1">Simpan Perubahan</button>
                            </div>

                        </form>
                    </div>
                </div>
                <!-- ACCORDION 2 -->
                <div class="setting-accordion" id="accordion2">
                    <div class="setting-header">
                        <span>Footer</span>
                        <div class="arrow"></div>
                    </div>
                    <div class="setting-body">

                        <!-- ================= CARD ================= -->
                        <div class="card p-4">
                            <!-- ================= LIVE PREVIEW ATAS ================= -->
                            <label class="fw-semibold mb-2">Live Preview Footer</label>
                            <div class="border rounded p-3 bg-light mb-4" id="previewBox">
                                <div id="previewText"></div>
                                <div id="previewLinks" class="mt-2 d-flex flex-wrap gap-2"></div>
                            </div>
                            <!-- hidden input kirim ke database -->
                            <input type="hidden" name="copyright" value="{{ $topbarfooter->copyright ?? '' }}"
                                id="footerResult">
                            <!-- ================= MENU ================= -->

                            <hr>
                            <div class="row">
                                <div class="pcss3t pcss3t-height-auto " style="font-size: 20px;">
                                    <input type="radio" name="pcss3t" checked id="tab1"class="tab-content-first">
                                    <label for="tab1"><i class="icon-home"></i>Style Font</label>

                                    <input type="radio" name="pcss3t" id="tab3" class="tab-content-3">
                                    <label for="tab3"><i class="icon-tasks"></i>Website Link</label>

                                    <input type="radio" name="pcss3t" id="tab5" class="tab-content-4">
                                    <label for="tab5"><i class="icon-print"></i>Urutan Website Link</label>

                                    <input type="radio" name="pcss3t" id="tab6" class="tab-content-last">
                                    <label for="tab6"><i class="icon-print"></i>Tambah Text Footer Baru</label>
                                    <hr>
                                    <ul>
                                        <li class="tab-content tab-content-first typography">
                                            <!-- ================= STYLE (2 STYLE + GRADIENT) ================= -->
                                            <div class="col-md-12">
                                                <label class="fw-semibold  text-center d-block fs-4"
                                                    style="font-size: 24px; font-weight: bold;">Style Nama (2 versi)</label>

                                                <div class="row">
                                                    <!-- === Style 1 === -->
                                                    <div class="col-6">
                                                        <div class="mt-3 p-2 border rounded h-100" style="font-size: 18px;">
                                                            <div class="fw-semibold mb-2">Steven #1 (Copyright)</div>

                                                            <!-- Toggle gradient -->
                                                            <button type="button"
                                                                class="btn btn-sm btn-outline-dark mb-2 gradientToggle"
                                                                data-style="1">
                                                                Gradient: OFF
                                                            </button>
                                                            <!-- Tambahkan ini di bawah tombol gradient toggle untuk Style #1 -->
                                                            <input type="hidden" id="useGradient1" value="0"
                                                                name="use_gradient_style1" />

                                                            <!-- Single Color -->
                                                            <div id="singleWrap1">
                                                                <small>Warna</small><br>
                                                                <input type="color" id="colorPicker1" value="#ff0000"
                                                                    class="mb-3">
                                                            </div>

                                                            <!-- Gradient -->
                                                            <div id="gradientWrap1" style="display:none;">
                                                                <div class="d-flex gap-3 align-items-end mb-2">
                                                                    <div>
                                                                        <small>Gradient Start</small><br>
                                                                        <input type="color" id="gradStart1"
                                                                            value="#ff0000">
                                                                    </div>
                                                                    <div>
                                                                        <small>Gradient End</small><br>
                                                                        <input type="color" id="gradEnd1"
                                                                            value="#00aaff">
                                                                    </div>
                                                                </div>

                                                                <small>Arah</small><br>
                                                                <select id="gradDir1"
                                                                    class="form-select form-select-sm mb-3">
                                                                    <option value="to right">Kanan</option>
                                                                    <option value="to left">Kiri</option>
                                                                    <option value="to bottom">Bawah</option>
                                                                    <option value="to top">Atas</option>
                                                                    <option value="45deg">45deg</option>
                                                                    <option value="135deg">135deg</option>
                                                                </select>
                                                            </div>

                                                            <small>Font Size</small><br>
                                                            <input type="range" id="fontSize1" min="12"
                                                                max="50" value="18" class="mb-3">

                                                            <div>
                                                                <input type="checkbox" id="boldToggle1"> Bold
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- === Style 2 === -->
                                                    <div class="col-6">
                                                        <div class="mt-3 p-2 border rounded h-100">
                                                            <div class="fw-semibold mb-2">Steven #2 (Design By)</div>

                                                            <!-- Toggle gradient -->
                                                            <button type="button"
                                                                class="btn btn-sm btn-outline-dark mb-2 gradientToggle"
                                                                data-style="2">
                                                                Gradient: OFF
                                                            </button>
                                                            <!-- Tambahkan ini di bawah tombol gradient toggle untuk Style #2 -->
                                                            <input type="hidden" id="useGradient2" value="0"
                                                                name="use_gradient_style2" />

                                                            <!-- Single Color -->
                                                            <div id="singleWrap2">
                                                                <small>Warna</small><br>
                                                                <input type="color" id="colorPicker2" value="#00aaff"
                                                                    class="mb-3">
                                                            </div>

                                                            <!-- Gradient -->
                                                            <div id="gradientWrap2" style="display:none;">
                                                                <div class="d-flex gap-3 align-items-end mb-2">
                                                                    <div>
                                                                        <small>Gradient Start</small><br>
                                                                        <input type="color" id="gradStart2"
                                                                            value="#00aaff">
                                                                    </div>
                                                                    <div>
                                                                        <small>Gradient End</small><br>
                                                                        <input type="color" id="gradEnd2"
                                                                            value="#ff5722">
                                                                    </div>
                                                                </div>

                                                                <small>Arah</small><br>
                                                                <select id="gradDir2"
                                                                    class="form-select form-select-sm mb-3">
                                                                    <option value="to right">Kanan</option>
                                                                    <option value="to left">Kiri</option>
                                                                    <option value="to bottom">Bawah</option>
                                                                    <option value="to top">Atas</option>
                                                                    <option value="45deg">45deg</option>
                                                                    <option value="135deg">135deg</option>
                                                                </select>
                                                            </div>

                                                            <small>Font Size</small><br>
                                                            <input type="range" id="fontSize2" min="12"
                                                                max="50" value="18" class="mb-3">

                                                            <div>
                                                                <input type="checkbox" id="boldToggle2"> Bold
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>


                                        </li>
                                        <li class="tab-content tab-content-3">
                                            <!-- ================= WEBSITE ================= -->
                                            <div class="col-md-12">
                                                <label class="fw-semibold mb-2">Website Footer</label>
                                                <!-- BUTTON TAMBAH ATAS -->
                                                <div class="mb-3">
                                                    <button type="button"
                                                        class="btn btn-dark w-100 py-2 rounded-3 shadow-sm"
                                                        data-bs-toggle="modal" data-bs-target="#addWebsiteModal">
                                                        + Tambah Website Baru
                                                    </button>
                                                </div>
                                                <!-- LIST WEBSITE -->
                                                <div id="websiteButtons" class="website-list">
                                                    <!-- default -->
                                                    <div class="web-item" data-label="Google"
                                                        data-link="https://google.com"
                                                        style="background: linear-gradient(135deg,#4285F4,#0F9D58)">
                                                        <span>Google</span>
                                                        <i class="bi bi-plus-circle"></i>
                                                    </div>
                                                    <div class="web-item" data-label="Unsplash"
                                                        data-link="https://unsplash.com"
                                                        style="background: linear-gradient(135deg,#000,#434343)">
                                                        <span>Unsplash</span>
                                                        <i class="bi bi-plus-circle"></i>
                                                    </div>
                                                    <div class="web-item" data-label="Freepik"
                                                        data-link="https://freepik.com"
                                                        style="background: linear-gradient(135deg,#ffb703,#fb8500)">
                                                        <span>Freepik</span>
                                                        <i class="bi bi-plus-circle"></i>
                                                    </div>
                                                    <div class="web-item" data-label="Flaticon"
                                                        data-link="https://flaticon.com"
                                                        style="background: linear-gradient(135deg,#00c6ff,#0072ff)">
                                                        <span>Flaticon</span>
                                                        <i class="bi bi-plus-circle"></i>
                                                    </div>
                                                </div>
                                            </div>

                                        </li>
                                        <li class="tab-content tab-content-4">
                                            <!-- ================= URUTAN ================= -->
                                            <div class="col-md-12">
                                                <label class="fw-semibold">Urutan Link (drag)</label>
                                                <ul id="linkList" class="list-group mt-2"></ul>
                                            </div>
                                        </li>
                                        <li class="tab-content tab-content-last">
                                            <div class="typography">
                                                <div class="tesla-wrapper"
                                                    style="padding:30px;border-radius:12px;background:#f5f5f5">
                                                    <!-- TEXT AREA DINAMIS -->
                                                    <div class="class-1" id="textContainer"></div>
                                                    <!-- GRID AKSES -->
                                                    <div class="grid-row akses"
                                                        style="display:flex;gap:20px;margin-top:20px">
                                                        <!-- KOLOM 1 -->
                                                        <div class="grid-col grid-col-2">
                                                            <h3>Control</h3>
                                                            <button type="button" id="addText" class="btn-tmbh-txt">+
                                                                Tambah
                                                                Text</button>
                                                            <button type="button" id="removeText"
                                                                class="btn btn-danger">Hapus</button>
                                                        </div>
                                                        <!-- KOLOM 2 STYLE -->
                                                        <div class="grid-col grid-col-2">
                                                            <h3>Style</h3>
                                                            <button type="button"class="btn btn-success"
                                                                id="boldBtn">Bold</button>
                                                            <br><br>
                                                            Font Size:
                                                            <input type="range" id="fontSize" min="16"
                                                                max="80" value="32">
                                                            <span id="fontSizeValue">32px</span>
                                                            <br><br>
                                                            Font Family:
                                                            <select id="fontFamily">
                                                                <option>Loading...</option>
                                                            </select>
                                                            <br><br>
                                                            Font Color:
                                                            <input type="color" id="fontColor" value="#000000">
                                                        </div>
                                                        <!-- KOLOM 3 -->
                                                        <div class="grid-col grid-col-2">
                                                            <h3>Coming Soon</h3>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>


                            {{-- IMAGE UPLOAD --}}
                            <div class="file-uploader">
                                <div class="uploader-header">
                                    <h2 class="uploader-title">Upload About Us Image</h2>
                                    <h4 class="file-completed-status"></h4>
                                </div>

                                <ul class="file-list"></ul>

                                <div class="file-upload-box">
                                    <h2 class="box-title">
                                        <span class="file-instruction">Drag files here or</span>
                                        <span class="file-browse-button">browse</span>
                                    </h2>
                                    <input class="file-browse-input" type="file"
                                        accept="image/jpeg,image/png,image/webp" hidden>
                                </div>
                            </div>
                            <div id="currentWbsiteSettingWrapper" class="mb-3 d-none">
                                <div
                                    class="preview-header d-flex justify-content-between align-items-center px-3 py-2 mb-2">
                                    <label class="form-label fw-semibold mb-0 text-dark">
                                        Current About Us Image
                                    </label>
                                    <!-- TOGGLE BUTTON -->
                                    <button type="button" class="btn btn-toggle" id="toggleAboutBtn"
                                        onclick="toggleAboutPreview()">
                                        <i id="toggleAboutIcon" class="bi bi-chevron-up"></i>
                                    </button>
                                </div>
                                <!-- CONTENT (SMOOTH TOGGLE) -->
                                <div id="websiteSettingContent"
                                    class="websiteSetting-content border rounded-3 p-3 bg-white shadow-sm">
                                    <div class="row align-items-center">
                                        <!-- IMAGE -->
                                        <div class="col-md-6 text-center">
                                            <img id="currentAboutImage" src="" class="img-fluid rounded"
                                                style="object-fit:contain;">
                                        </div>

                                        <!-- DETAIL -->
                                        <div class="col-md-6 border-start">
                                            <p class="mb-1"><strong>Nama File</strong></p>
                                            <p id="currentAboutName" class="text-muted"></p>

                                            <p class="mb-1"><strong>Ukuran</strong></p>
                                            <p id="currentAboutSize" class="text-muted"></p>

                                            <p class="mb-1"><strong>Resolusi</strong></p>
                                            <p id="currentAboutDimension" class="text-muted"></p>

                                            <p class="mb-1"><strong>Extension</strong></p>
                                            <p id="currentAboutExt" class="text-muted"></p>
                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>

                        <div class="setting-footer">
                            <button type="button" class="btn btn-save " id="simpanAccordion2">Simpan Perubahan</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= MODAL TAMBAH WEBSITE ================= -->
        <div class="modal fade" id="addWebsiteModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Website</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Website</label>
                            <input type="text" id="newWebLabel" class="form-control" placeholder="contoh: Pinterest">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">URL Website</label>
                            <input type="text" id="newWebUrl" class="form-control"
                                placeholder="https://pinterest.com">
                            <small class="text-muted">Wajib pakai http:// atau https://</small>
                        </div>

                        <div class="alert alert-danger d-none" id="webError"></div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-primary" id="saveWebsiteBtn">Simpan</button>
                    </div>

                </div>
            </div>
        </div>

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
            function openAccordion(id) {
                document
                    .getElementById(id)
                    .classList.add("active");
            }

            function closeAccordion(id) {
                document
                    .getElementById(id)
                    .classList.remove("active");
            }
        </script>
        <script>
            const container = document.getElementById("textContainer");
            const previewText = document.getElementById("previewText");
            const hiddenInput = document.getElementById("footerResult");

            let textarea = null; // tetap ada untuk textarea aktif

            /* ================= UPDATE PREVIEW ================= */
            function updatePreview() {


                // ===== CUSTOM TEXTS =====
                let customHtml = "";

                document
                    .querySelectorAll("#textContainer textarea")
                    .forEach(txt => {
                        if (!txt.value.trim()) return;

                        const style = txt.style.cssText;

                        const value = txt.value.replace(/\n/g, "<br>");

                        customHtml += `
                <div style="margin-top:6px;${style}">
                    ${value}
                </div>
            `;
                    });


                previewText.innerHTML = html;
                hiddenInput.value = html;
            }


            /* ================= TAMBAH ================= */
            // document.getElementById("addText").onclick = () => {

            //     textarea = document.createElement("textarea"); // selalu buat baru
            //     textarea.placeholder = "Ketik judul disini...";
            //     textarea.className = "form-control mt-2";

            //     container.appendChild(textarea);

            //     // set textarea ini sebagai aktif
            //     textarea.addEventListener("focus", function() {
            //         textarea = this;
            //     });

            //     textarea.addEventListener("input", updatePreview);
            // };

            document.getElementById("addText").onclick = () => {
                textarea = document.createElement("textarea");

                textarea.placeholder = "Ketik judul disini...";

                textarea.className = "form-control mt-2";


                /*
                |--------------------------------------------------------------------------
                | INIT DATASET STATE
                |--------------------------------------------------------------------------
                */

                textarea.dataset.bold = "0";

                textarea.dataset.fontSize = "32";

                textarea.dataset.color = "#000000";

                textarea.dataset.fontFamily = "Poppins";


                /*
                |--------------------------------------------------------------------------
                | APPLY STYLE FROM DATASET
                |--------------------------------------------------------------------------
                */

                applyTextareaStyle(textarea);


                container.appendChild(textarea);


                textarea.addEventListener("focus", function() {
                    textarea = this;
                });


                textarea.addEventListener("input", updatePreview);
            };

            function applyTextareaStyle(txt) {
                txt.style.fontWeight =
                    txt.dataset.bold === "1" ?
                    "bold" :
                    "normal";


                txt.style.fontSize =
                    txt.dataset.fontSize + "px";


                txt.style.color =
                    txt.dataset.color;


                txt.style.fontFamily =
                    txt.dataset.fontFamily;
            }
            /* ================= HAPUS (HAPUS YANG AKTIF) ================= */
            document.getElementById("removeText").onclick = () => {

                if (!textarea) return;

                textarea.remove();
                textarea = null;

                updatePreview();
            };

            /* ================= BOLD ================= */
            document.getElementById("boldBtn").onclick = () => {
                if (!textarea) return;

                textarea.dataset.bold =
                    textarea.dataset.bold === "1" ?
                    "0" :
                    "1";

                applyTextareaStyle(textarea);

                updatePreview();
            };

            /* ================= FONT SIZE ================= */
            const sizeSlider = document.getElementById("fontSize");
            const sizeValue = document.getElementById("fontSizeValue");

            sizeSlider.oninput = (e) => {
                if (!textarea) return;

                textarea.dataset.fontSize = e.target.value;

                sizeValue.innerText =
                    e.target.value + "px";

                applyTextareaStyle(textarea);

                updatePreview();
            };

            function syncControlsWithTextarea(txt) {
                if (!txt) return;

                // FONT SIZE
                const size = txt.dataset.fontSize || 16;
                document.getElementById("fontSize").value = size;
                document.getElementById("fontSizeValue").innerText = size + "px";

                // COLOR
                document.getElementById("fontColor").value =
                    txt.dataset.color || "#000000";

                // FONT FAMILY
                document.getElementById("fontFamily").value =
                    txt.dataset.fontFamily || "Poppins";
            }

            /* ================= FONT COLOR ================= */
            document.getElementById("fontColor").oninput = (e) => {
                if (!textarea) return;

                textarea.dataset.color = e.target.value;

                applyTextareaStyle(textarea);

                updatePreview();
            };
            /* ================= LOAD FONT ================= */
            async function loadFonts() {
                try {
                    const res = await fetch(
                        "https://www.googleapis.com/webfonts/v1/webfonts?key=AIzaSyDtrDx7-HW3Io96iRYqcAOFaU4uHdeOBY0"
                    );
                    const data = await res.json();

                    const select = document.getElementById("fontFamily");
                    select.innerHTML = "";

                    data.items.slice(0, 50).forEach(font => {
                        const opt = document.createElement("option");
                        opt.value = font.family;
                        opt.innerText = font.family;
                        select.appendChild(opt);
                    });

                } catch (err) {

                    const fallback = ["Poppins", "Arial", "Georgia", "Times New Roman"];
                    const select = document.getElementById("fontFamily");
                    select.innerHTML = "";

                    fallback.forEach(f => {
                        const opt = document.createElement("option");
                        opt.value = f;
                        opt.innerText = f;
                        select.appendChild(opt);
                    });
                }
            }
            loadFonts();

            /* ================= APPLY FONT ================= */
            document.getElementById("fontFamily").onchange = (e) => {

                if (!textarea) return;

                textarea.style.fontFamily = e.target.value;

                const link = document.createElement("link");
                link.href =
                    `https://fonts.googleapis.com/css2?family=${e.target.value.replace(/ /g,"+")}:wght@400;700&display=swap`;
                link.rel = "stylesheet";
                document.head.appendChild(link);

                updatePreview();
            };
        </script>

        <!-- ============== SortableJS ============== -->
        <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
        <script>
            // marker aman dari PHP/Blade
            let baseText = 'Copyright © ' + new Date().getFullYear() + ' __NAME1__. Design By __NAME2__';

            // state gradient per style
            let useGradient = {
                1: false,
                2: false
            };
            // ================== JS HELPER (versi dari helper PHP kamu) ==================
            function hexToRgb(hex) {
                hex = hex.replace('#', '').trim();
                if (hex.length === 3) hex = hex.split('').map(c => c + c).join('');
                const r = parseInt(hex.substring(0, 2), 16);
                const g = parseInt(hex.substring(2, 4), 16);
                const b = parseInt(hex.substring(4, 6), 16);
                return {
                    r,
                    g,
                    b
                };
            }

            function getTextColorJS(color) {
                let r = 0,
                    g = 0,
                    b = 0;
                if (/^#([a-f0-9]{3}){1,2}$/i.test(color)) {
                    const rgb = hexToRgb(color);
                    r = rgb.r;
                    g = rgb.g;
                    b = rgb.b;
                } else {
                    return '#000000';
                }
                const luminance = (0.299 * r + 0.587 * g + 0.114 * b) / 255;
                return luminance > 0.5 ? '#000000' : '#ffffff';
            }

            function getTextColorFromGradientJS(gradientCss) {
                const matches = gradientCss.match(/#([a-f0-9]{6}|[a-f0-9]{3})/ig);
                if (matches && matches.length) return getTextColorJS(matches[0]);
                return '#ffffff';
            }

            function averageColorFromGradientJS(gradientCss) {
                const matches = gradientCss.match(/#([a-f0-9]{6}|[a-f0-9]{3})/ig);
                if (!matches || !matches.length) return '#000000';

                let totalR = 0,
                    totalG = 0,
                    totalB = 0;
                matches.forEach(h => {
                    const {
                        r,
                        g,
                        b
                    } = hexToRgb(h);
                    totalR += r;
                    totalG += g;
                    totalB += b;
                });

                const count = matches.length;
                const avgR = Math.round(totalR / count);
                const avgG = Math.round(totalG / count);
                const avgB = Math.round(totalB / count);

                const toHex = (n) => n.toString(16).padStart(2, '0');
                return `#${toHex(avgR)}${toHex(avgG)}${toHex(avgB)}`;
            }

            // ================== TEXT STYLE BUILDERS ==================
            function buildStyledSingle(name, color, size, bold) {
                return `<span style="color:${color};font-size:${size}px;font-weight:${bold}">${name}</span>`;
            }

            function buildStyledGradient(name, gradientCss, size, bold) {
                return `
      <span style="
        background:${gradientCss};
        -webkit-background-clip:text;
        background-clip:text;
        color:transparent;
        font-size:${size}px;
        font-weight:${bold};
        display:inline-block;
      ">${name}</span>
    `;
            }

            // ================== LINKS AS COLORED BADGES ==================
            function escapeHtml(str) {
                return str.replace(/[&<>"']/g, (m) => ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#039;"
                } [m]));
            }

            function getDomainLabel(url) {
                try {
                    const u = new URL(url);
                    return u.hostname.replace("www.", "");
                } catch (e) {
                    return url;
                }
            }

            function getBadgeClassByLabel(label, url) {
                const key = (label || "").toLowerCase();

                if (key.includes("google")) return "text-bg-primary";
                if (key.includes("unsplash")) return "text-bg-success";
                if (key.includes("freepik")) return "text-bg-warning";
                if (key.includes("flaticon")) return "text-bg-info";

                const domain = getDomainLabel(url).toLowerCase();
                if (domain.includes("google")) return "text-bg-primary";
                if (domain.includes("unsplash")) return "text-bg-success";
                if (domain.includes("freepik")) return "text-bg-warning";
                if (domain.includes("flaticon")) return "text-bg-info";

                return "text-bg-secondary";
            }

            function updateLinks() {
                let html = "";

                document.querySelectorAll("#linkList li").forEach(li => {
                    const url = li.dataset.url || li.innerText.trim();
                    const label = li.dataset.label || getDomainLabel(url);

                    // 🔥 ambil warna gradient dari button website
                    const bg = li.dataset.bg || "#6c757d";

                    html += `
        <a href="${escapeHtml(url)}" target="_blank"
           style="
            background:${bg};
            color:white;
            border-radius:20px;
            padding:6px 14px;
            font-size:13px;
            text-decoration:none;
            display:inline-block;
            margin:4px 4px;
            box-shadow:0 4px 10px rgba(0,0,0,.15);
           ">
           ${escapeHtml(label)}
        </a>`;
                });

                document.getElementById("previewLinks").innerHTML = html;
            }
            // ================== MAIN UPDATE ==================
            function getStyledFor(i) {
                const fontSizeEl =
                    document.getElementById(`fontSize${i}`);

                const boldEl =
                    document.getElementById(`boldToggle${i}`);

                const size =
                    fontSizeEl ?
                    parseInt(fontSizeEl.value || 18) :
                    18;

                const bold =
                    boldEl && boldEl.checked ?
                    "bold" :
                    "normal";


                // DEBUG (optional)
                // console.log("STYLE", i, size, bold);


                if (useGradient[i]) {
                    const start =
                        document.getElementById(`gradStart${i}`)?.value;

                    const end =
                        document.getElementById(`gradEnd${i}`)?.value;

                    const dir =
                        document.getElementById(`gradDir${i}`)?.value;


                    const gradientCss =
                        `linear-gradient(${dir}, ${start}, ${end})`;


                    return `
        <span style="
            background:${gradientCss};
            -webkit-background-clip:text;
            background-clip:text;
            color:transparent;
            font-size:${size}px;
            font-weight:${bold};
            display:inline-block;
        ">
            Steven
        </span>`;
                }


                const color =
                    document.getElementById(`colorPicker${i}`)?.value;


                return `
    <span style="
        color:${color};
        font-size:${size}px;
        font-weight:${bold};
    ">
        Steven
    </span>`;
            }

            // function updatePreview() {
            //     const styled1 = getStyledFor(1);
            //     const styled2 = getStyledFor(2);

            //     const finalText = baseText
            //         .replace("__NAME1__", styled1)
            //         .replace("__NAME2__", styled2);

            //     document.getElementById("previewText").innerHTML = finalText;

            //     updateLinks();

            //     document.getElementById("footerResult").value =
            //         document.getElementById("previewBox").innerHTML;

            // }

            function updatePreview() {
                // ====== COPYRIGHT STYLE ======
                const styled1 = getStyledFor(1);
                const styled2 = getStyledFor(2);

                const finalText = baseText
                    .replace("__NAME1__", styled1)
                    .replace("__NAME2__", styled2);

                let extraHtml = "";

                // ====== TEXT FOOTER TAMBAHAN ======
                if (textarea && textarea.value.trim() !== "") {
                    const style = textarea.style.cssText;
                    const value = textarea.value.replace(/\n/g, "<br>");

                    extraHtml = `<div style="margin-top:6px;${style}">${value}</div>`;
                }

                // ===== CUSTOM TEXT =====
                let customHtml = "";

                document
                    .querySelectorAll("#textContainer textarea")
                    .forEach(txt => {
                        if (!txt.value.trim()) return;

                        const style =
                            txt.style.cssText;

                        const value =
                            txt.value.replace(/\n/g, "<br>");

                        customHtml += `
                <div style="margin-top:6px;${style}">
                    ${value}
                </div>
            `;
                    });


                // ✅ FIX UTAMA DI SINI
                document.getElementById("previewText").innerHTML =
                    finalText + customHtml;




                // // ====== TAMPIL PREVIEW ======
                // document.getElementById("previewText").innerHTML = finalText + extraHtml;

                // ====== WEBSITE LINK ======
                updateLinks();

                // ====== SIMPAN KE DB ======
                document.getElementById("footerResult").value =
                    document.getElementById("previewBox").innerHTML;
            }


            // ================== EVENT: STYLE CONTROLS ==================
            function hookStyleControls(i) {
                document.getElementById(`colorPicker${i}`).addEventListener("input", updatePreview);

                document.getElementById(`gradStart${i}`).addEventListener("input", updatePreview);
                document.getElementById(`gradEnd${i}`).addEventListener("input", updatePreview);
                document.getElementById(`gradDir${i}`).addEventListener("change", updatePreview);

                document.getElementById(`fontSize${i}`).addEventListener("input", updatePreview);
                document.getElementById(`boldToggle${i}`).addEventListener("change", updatePreview);
            }

            hookStyleControls(1);
            hookStyleControls(2);


            /*
                |--------------------------------------------------------------------------
                | GRADIENT TOGGLE FINAL (BEST PRACTICE)
                |--------------------------------------------------------------------------
                | useGradient = source of truth
                | hidden input hanya untuk backup optional
                |--------------------------------------------------------------------------
                */

            document.querySelectorAll(".gradientToggle").forEach(button => {
                const styleNum = parseInt(button.dataset.style);

                const singleWrap =
                    document.getElementById(`singleWrap${styleNum}`);

                const gradientWrap =
                    document.getElementById(`gradientWrap${styleNum}`);

                const hiddenInput =
                    document.getElementById(`useGradient${styleNum}`);


                /*
                |--------------------------------------------------------------------------
                | INIT STATE (AMBIL DARI hidden input ATAU default)
                |--------------------------------------------------------------------------
                */

                if (hiddenInput)
                    useGradient[styleNum] = hiddenInput.value === "1";
                else
                    useGradient[styleNum] = useGradient[styleNum] ?? false;


                /*
                |--------------------------------------------------------------------------
                | APPLY UI STATE
                |--------------------------------------------------------------------------
                */

                function applyGradientState() {
                    if (useGradient[styleNum]) {
                        singleWrap.style.display = "none";
                        gradientWrap.style.display = "block";

                        button.textContent = "Gradient: ON";

                        if (hiddenInput)
                            hiddenInput.value = "1";
                    } else {
                        singleWrap.style.display = "block";
                        gradientWrap.style.display = "none";

                        button.textContent = "Gradient: OFF";

                        if (hiddenInput)
                            hiddenInput.value = "0";
                    }
                }


                /*
                |--------------------------------------------------------------------------
                | APPLY SAAT LOAD
                |--------------------------------------------------------------------------
                */

                applyGradientState();


                /*
                |--------------------------------------------------------------------------
                | CLICK EVENT
                |--------------------------------------------------------------------------
                */

                button.addEventListener("click", function() {
                    // TOGGLE STATE
                    useGradient[styleNum] = !useGradient[styleNum];

                    // UPDATE UI
                    applyGradientState();

                    // UPDATE PREVIEW
                    updatePreview();
                });

            });


            function bindWebButtonsNew() {
                document.querySelectorAll(".web-item").forEach(btn => {
                    btn.onclick = function() {

                        let link = this.dataset.link;
                        let label = this.dataset.label;
                        let bg = this.style.background; // 🔥 ambil gradient warna

                        let exist = [...document.querySelectorAll("#linkList li")]
                            .find(li => li.dataset.url === link);

                        if (exist) {
                            exist.remove();
                            this.style.opacity = "1";
                        } else {
                            let li = document.createElement("li");
                            li.className = "list-group-item";
                            li.innerText = link;
                            li.dataset.url = link;
                            li.dataset.label = label;
                            let bg = this.style.background;

                            li.dataset.bg = bg; // 🔥 simpan warna

                            document.getElementById("linkList").appendChild(li);
                            this.style.opacity = "0.5";
                        }

                        updatePreview();
                    }
                });
            }

            bindWebButtonsNew();
            // ================== DRAG SORT ==================
            new Sortable(document.getElementById("linkList"), {
                animation: 150,
                onEnd: updatePreview
            });

            // ================== TAMBAH WEBSITE VIA MODAL ==================
            function isValidUrl(url) {
                try {
                    const u = new URL(url);
                    return u.protocol === "http:" || u.protocol === "https:";
                } catch (e) {
                    return false;
                }
            }

            function showWebError(msg) {
                const el = document.getElementById("webError");
                el.textContent = msg;
                el.classList.remove("d-none");
            }

            function clearWebError() {
                const el = document.getElementById("webError");
                el.textContent = "";
                el.classList.add("d-none");
            }

            document.getElementById("saveWebsiteBtn").addEventListener("click", function() {

                clearWebError();

                const label = document.getElementById("newWebLabel").value.trim();
                const url = document.getElementById("newWebUrl").value.trim();

                if (!label) return showWebError("Nama website wajib diisi.");
                if (!url) return showWebError("URL wajib diisi.");
                if (!isValidUrl(url)) return showWebError("URL harus valid https://");

                // 🔥 ambil gradient dari Laravel helper
                fetch("{{ route('generate.gradient', ['slug' => request()->route('slug')]) }}") // route helper
                    .then(res => res.json())
                    .then(data => {

                        let gradient = data.gradient;

                        const item = document.createElement("div");
                        item.className = "web-item";
                        item.dataset.label = label;
                        item.dataset.link = url;
                        item.style.background = gradient;

                        item.innerHTML = `
            <span>${label}</span>
            <i class="bi bi-plus-circle"></i>
        `;

                        document.getElementById("websiteButtons").appendChild(item);

                        bindWebButtonsNew();

                        document.getElementById("newWebLabel").value = "";
                        document.getElementById("newWebUrl").value = "";

                        bootstrap.Modal.getInstance(document.getElementById('addWebsiteModal')).hide();
                    });

            });

            // init
            updatePreview();
        </script>

        <script>
            document.querySelectorAll(".setting-header").forEach(header => {
                header.addEventListener("click", function() {

                    const parent = this.parentElement;
                    const isOpen = parent.classList.contains("active");

                    document.querySelectorAll(".setting-accordion").forEach(acc => {
                        acc.classList.remove("active");
                    });

                    if (!isOpen) {
                        parent.classList.add("active");
                    }
                });
            });
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {

                // ================= LOAD COPYRIGHT =================
                const copyright = @json($topbarfooter->copyright);



                if (copyright) {
                    document.getElementById("previewText").innerHTML = copyright;
                    document.getElementById("footerResult").value = copyright;
                }


                // ================= LOAD IMAGE =================
                const imageMeta = @json($imageMeta);

                if (imageMeta) {
                    showInlineAboutPreview(imageMeta);
                }


                // ================= LOAD WEBSITE LINKS =================
                const footerLinks = @json($footerLinks ?? []);

                if (footerLinks.length > 0) {
                    const linkList = document.getElementById("linkList");

                    footerLinks.forEach(link => {

                        // tambah ke drag list
                        const li = document.createElement("li");

                        li.className = "list-group-item";

                        li.innerText = link.url;

                        li.dataset.url = link.url;

                        li.dataset.label = link.label;

                        li.dataset.bg =
                            link.gradient_css || link.bg_color || "#6c757d";

                        linkList.appendChild(li);


                        // aktifkan tombol web-item (opacity)
                        const btn = document.querySelector(
                            `.web-item[data-link="${link.url}"]`
                        );

                        if (btn) {
                            btn.style.opacity = "0.5";
                        }

                    });


                    // update preview website links
                    if (typeof updateLinks === "function") {
                        updateLinks();
                    }

                }
                const segments = @json($footerSegments);

                if (!segments) return;

                segments.forEach(seg => {
                    const i = parseInt(seg.sort_order);

                    // SET STATE
                    useGradient[i] = seg.use_gradient == 1;

                    // FONT SIZE
                    const fontSize =
                        document.getElementById(`fontSize${i}`);

                    if (fontSize)
                        fontSize.value = seg.font_size;


                    // BOLD
                    const bold =
                        document.getElementById(`boldToggle${i}`);

                    if (bold)
                        bold.checked = seg.is_bold == 1;


                    // COLOR / GRADIENT
                    if (useGradient[i]) {
                        document.getElementById(`gradStart${i}`).value =
                            seg.gradient_start;

                        document.getElementById(`gradEnd${i}`).value =
                            seg.gradient_end;

                        document.getElementById(`gradDir${i}`).value =
                            seg.gradient_direction;

                        document.getElementById(`singleWrap${i}`).style.display =
                            "none";

                        document.getElementById(`gradientWrap${i}`).style.display =
                            "block";
                    } else {
                        document.getElementById(`colorPicker${i}`).value =
                            seg.color;

                        document.getElementById(`singleWrap${i}`).style.display =
                            "block";

                        document.getElementById(`gradientWrap${i}`).style.display =
                            "none";
                    }


                    // BUTTON TEXT
                    const btn =
                        document.querySelector(
                            `.gradientToggle[data-style="${i}"]`
                        );

                    if (btn)
                        btn.textContent =
                        useGradient[i] ?
                        "Gradient: ON" :
                        "Gradient: OFF";
                });

                const customTexts = @json($footerCustomTexts ?? []);

                if (customTexts.length > 0) {
                    const container = document.getElementById("textContainer");

                    customTexts.forEach(ct => {
                        const txt = document.createElement("textarea");

                        txt.className = "form-control mt-2";

                        txt.value = ct.content;


                        // SOURCE OF TRUTH
                        txt.dataset.fontSize = ct.font_size ?? 16;
                        txt.dataset.bold = ct.is_bold == 1 ? "1" : "0";
                        txt.dataset.color = ct.color ?? "#000000";
                        txt.dataset.fontFamily = ct.font_family ?? "Poppins";


                        // APPLY STYLE
                        applyTextareaStyle(txt);


                        // SET ACTIVE textarea
                        txt.addEventListener("focus", function() {
                            textarea = this;
                            syncControlsWithTextarea(textarea);
                        });


                        txt.addEventListener("click", function() {
                            textarea = this;
                            syncControlsWithTextarea(textarea);
                        });

                        txt.addEventListener("input", updatePreview);


                        container.appendChild(txt);
                    });


                    // AUTO SELECT FIRST textarea
                    textarea = container.querySelector("textarea");

                    syncControlsWithTextarea(textarea);
                }

                updatePreview();

            });
        </script>


        <script>
            /* ================= Settings ================= */
            const storeUrl = "{{ route('topbarfooter.store', ['slug' => request()->route('slug')]) }}";
            const submitBtn = document.getElementById("submitAccordion2");
            const fileList = document.querySelector(".file-list");
            const fileBrowseButton = document.querySelector(".file-browse-button");
            const fileBrowseInput = document.querySelector(".file-browse-input");
            const fileUploadBox = document.querySelector(".file-upload-box");
            const fileCompletedStatus = document.querySelector(".file-completed-status");

            const uploadedFiles = new Map();
            let totalFiles = 0;
            let completedFiles = 0;


            /* ================= File HTML ================= */
            const createFileItemHTML = (file, uid) => {
                const ext = file.name.split(".").pop();
                const size = file.size >= 1024 * 1024 ? `${(file.size/(1024*1024)).toFixed(2)} MB` :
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
                        <button type="button" class="btn btn-sm btn-primary preview-button" data-preview-id="${uid}">Preview</button>
                        <button type="button" class="cancel-button">✖</button>
                    </div>
                </div>
                <div class="file-progress-bar"><div class="file-progress"></div></div>
            </div>
        </li>`;

            };

            /* ================= Upload Temp ================= */
            const uploadTempFile = (file, uid) => {

                // 🔴 VALIDASI SEBELUM UPLOAD
                if (file.size > 5 * 1024 * 1024) {
                    alert('Ukuran gambar maksimal 5MB');
                    resetUploader();
                    return null;
                }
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
                            tempPath: res.temp_path
                        });
                        completedFiles++;
                        status.innerText = "Completed";
                        status.style.color = "#00B125";
                        fileCompletedStatus.innerText = `${completedFiles} / ${totalFiles} files completed`;
                    } else if (xhr.status === 413) {
                        alert('Ukuran gambar maksimal 5MB');
                        resetUploader();
                    } else {
                        status.innerText = "Failed";
                        status.style.color = "#dc3545";
                    }
                };


                xhr.open("POST", "{{ route('topbarfooter.upload-temp', ['slug' => request()->route('slug')]) }}", true);
                xhr.setRequestHeader("X-CSRF-TOKEN", "{{ csrf_token() }}");
                xhr.send(formData);

                return xhr;
            };

            /* ================= Handle Selected Files ================= */
            const handleSelectedFiles = files => {
                const file = files[0];
                if (!file || !file.type.startsWith("image/")) {
                    alert("Hanya gambar diperbolehkan");
                    return;
                }

                // 🧹 hapus temp lama
                uploadedFiles.clear();
                fileList.innerHTML = "";

                totalFiles = 1;
                completedFiles = 0;

                const uid = Date.now();
                fileList.insertAdjacentHTML("afterbegin", createFileItemHTML(file, uid));
                uploadTempFile(file, uid);
            };

            /* ================= Preview ================= */
            document.addEventListener("click", e => {
                const btn = e.target.closest(".preview-button");
                if (!btn) return;
                e.preventDefault();
                const uid = Number(btn.dataset.previewId);
                const data = uploadedFiles.get(uid);
                if (!data) return;
                const reader = new FileReader();
                reader.onload = ev => {
                    document.getElementById("modalPreviewImage").src = ev.target.result;
                    new bootstrap.Modal(document.getElementById("imagePreviewModal")).show();
                };
                reader.readAsDataURL(data.file);
            });

            /* ================= Cancel Upload ================= */
            document.addEventListener("click", e => {
                const cancelBtn = e.target.closest(".cancel-button");
                if (!cancelBtn) return;

                const item = cancelBtn.closest(".file-item");
                if (!item) return;

                const uid = item.id.replace("file-item-", "");

                // 🔴 hapus dari map
                uploadedFiles.delete(Number(uid));

                // 🔴 hapus dari tampilan
                item.remove();

                // 🔴 reset counter
                totalFiles = 0;
                completedFiles = 0;
                fileCompletedStatus.innerText = "";

                // 🔴 reset input file supaya bisa upload ulang file sama
                const input = document.querySelector(".file-browse-input");
                if (input) input.value = "";
            });


            /* ================= Submit ================= */
            /* ================= GLOBAL CLICK (PRO ADMIN PANEL) ================= */
            document.addEventListener("click", function(e) {

                const btn1 = e.target.closest("#simpanAccordion1");
                if (btn1) {
                    e.preventDefault();
                    saveTopbar();
                    return;
                }

                const btn2 = e.target.closest("#simpanAccordion2");
                if (btn2) {
                    e.preventDefault();
                    console.log("CLICK FOOTER");
                    saveFooter();
                    return;
                }

            });


            async function saveTopbar() {

                const form = document.getElementById("aboutForm");
                if (!form) return;

                const payload = {
                    section: "topbar",
                    email: document.querySelector('[name=email]').value || null,
                    whatsapp: document.querySelector('[name=whatsapp]').value || null,
                    alamat: document.querySelector('[name=alamat]').value || null,

                    facebook_url: document.querySelector('[name=facebook]').value || null,
                    facebook_active: document.getElementById("facebookToggle").checked ? 1 : 0,

                    twitter_url: document.querySelector('[name=twitter]').value || null,
                    twitter_active: document.getElementById("twitterToggle").checked ? 1 : 0,

                    linkedin_url: document.querySelector('[name=linkedin]').value || null,
                    linkedin_active: document.getElementById("linkedinToggle").checked ? 1 : 0,

                    instagram_url: document.querySelector('[name=instagram]').value || null,
                    instagram_active: document.getElementById("instagramToggle").checked ? 1 : 0,
                };

                try {
                    const res = await fetch("{{ route('topbarfooter.store', ['slug' => request()->route('slug')]) }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify(payload)
                    });

                    const data = await res.json();

                    if (!res.ok) {
                        toastr.error(data.error ?? "Gagal simpan");
                        return;
                    }

                    toastr.success("Topbar berhasil disimpan 🔥");

                } catch (err) {
                    toastr.error("Server error");
                    console.error(err);
                }
            }

            // async function saveFooter() {
            //     try {
            //         const currentYear = new Date().getFullYear();
            //         const baseText = `Copyright © ${currentYear} __NAME1__. Design By __NAME2__`;

            //         let segments = [];
            //         let customTexts = [];
            //         let links = [];

            //         const textareas = document.querySelectorAll("#textContainer textarea");

            //         if (!textareas.length) {
            //             // default segments
            //             segments = [{
            //                     key: "NAME1",
            //                     text: "Steven",
            //                     color: "#000000",
            //                     font_size: 18,
            //                     bold: true,
            //                     gradient_start: null,
            //                     gradient_end: null,
            //                     gradient_direction: null,
            //                     sort_order: 1
            //                 },
            //                 {
            //                     key: "NAME2",
            //                     text: "Steven",
            //                     color: null,
            //                     font_size: 18,
            //                     bold: true,
            //                     gradient_start: "#000000",
            //                     gradient_end: "#ffffff",
            //                     gradient_direction: "to right",
            //                     sort_order: 2
            //                 }
            //             ];
            //         } else {
            //             textareas.forEach((txt, index) => {
            //                 if (!txt.value.trim()) return;
            //                 const obj = {
            //                     text: txt.value.trim(),
            //                     font_size: parseInt(txt.style.fontSize) || 16,
            //                     color: txt.style.color || null,
            //                     bold: txt.style.fontWeight === "bold",
            //                     gradient_start: txt.dataset.gradStart || null,
            //                     gradient_end: txt.dataset.gradEnd || null,
            //                     gradient_direction: txt.dataset.gradDir || null,
            //                     sort_order: index + 1
            //                 };
            //                 if (txt.dataset.isCustom === "1") {
            //                     customTexts.push(obj);
            //                 } else {
            //                     obj.key = txt.dataset.key || `SEGMENT${index + 1}`;
            //                     segments.push(obj);
            //                 }
            //             });
            //         }



            //         document.querySelectorAll("#linkList li").forEach((li, index) => {
            //             links.push({
            //                 label: li.dataset.label,
            //                 url: li.dataset.url,
            //                 background: li.dataset.bg || null,
            //                 sort_order: index + 1
            //             });
            //         });

            //         const payload = {
            //             section: "footer",
            //             footer_id: document.getElementById("footerResult")?.dataset.footerId || 1,
            //             copyright: {
            //                 base_text: baseText,
            //                 segments: segments
            //             },
            //             custom_texts: customTexts,
            //             links: links
            //         };

            //         console.log("Payload siap insert/update DB:", payload);

            //         const res = await fetch("/konten/websiteSetting", {
            //             method: "POST",
            //             headers: {
            //                 "Content-Type": "application/json",
            //                 "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute(
            //                     'content')
            //             },
            //             body: JSON.stringify(payload)
            //         });

            //         const data = await res.json();
            //         if (!res.ok) {
            //             toastr.error(data.error ?? "Gagal simpan footer");
            //             console.error(data);
            //             return;
            //         }

            //         toastr.success("Footer berhasil disimpan 🔥");
            //     } catch (err) {
            //         console.error(err);
            //         toastr.error("Server error saat simpan footer");
            //     }
            // }

            // document.getElementById("simpanAccordion2").addEventListener("click", saveFooter);



            async function saveFooter() {
                try {
                    const currentYear =
                        new Date().getFullYear();

                    const baseText =
                        `Copyright © ${currentYear} __NAME1__. Design By __NAME2__`;


                    /*
                    |--------------------------------------------------------------------------
                    | HELPER: ambil segment dari UI
                    |--------------------------------------------------------------------------
                    */
                    function getSegmentFromUI(i) {
                        const useGrad = useGradient[i];

                        return {

                            key: `NAME${i}`,

                            text: "Steven",

                            font_size: parseInt(
                                document.getElementById(`fontSize${i}`).value
                            ),

                            bold: document.getElementById(`boldToggle${i}`).checked,

                            color: useGrad ?
                                null : document.getElementById(`colorPicker${i}`).value,

                            use_gradient: useGrad,

                            gradient_start: useGrad ?
                                document.getElementById(`gradStart${i}`).value : null,

                            gradient_end: useGrad ?
                                document.getElementById(`gradEnd${i}`).value : null,

                            gradient_direction: useGrad ?
                                document.getElementById(`gradDir${i}`).value : null,

                            sort_order: i
                        };
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | SEGMENTS
                    |--------------------------------------------------------------------------
                    */
                    const segments = [
                        getSegmentFromUI(1),
                        getSegmentFromUI(2)
                    ];


                    /*
                    |--------------------------------------------------------------------------
                    | CUSTOM TEXT
                    |--------------------------------------------------------------------------
                    */
                    const customTexts = [];


                    document.querySelectorAll("#textContainer textarea")
                        .forEach((txt, index) => {
                            if (!txt.value.trim()) return;

                            customTexts.push({

                                content: txt.value.trim(),

                                font_size: parseInt(txt.dataset.fontSize),

                                color: txt.dataset.color,

                                bold: txt.dataset.bold === "1",

                                font_family: txt.dataset.fontFamily,

                                sort_order: index + 1
                            });
                        });


                    /*
                    |--------------------------------------------------------------------------
                    | LINKS
                    |--------------------------------------------------------------------------
                    */
                    const links = [];

                    document.querySelectorAll("#linkList li")
                        .forEach((li, index) => {
                            links.push({
                                label: li.dataset.label,

                                url: li.dataset.url,

                                gradient_css: li.dataset.bg || null,

                                bg_color: null,

                                sort_order: index + 1
                            });
                        });


                    /*
                    |--------------------------------------------------------------------------
                    | IMAGE
                    |--------------------------------------------------------------------------
                    */
                    let image = null;

                    if (uploadedFiles.size > 0) {
                        const firstKey =
                            uploadedFiles.keys().next().value;

                        image =
                            uploadedFiles.get(firstKey).tempPath;
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | PAYLOAD
                    |--------------------------------------------------------------------------
                    */
                    const payload = {
                        section: "footer",

                        footer_id: document.getElementById("footerResult")
                            ?.dataset.footerId || 1,

                        copyright: {
                            base_text: baseText,
                            segments: segments
                        },

                        custom_texts: customTexts,

                        links: links,

                        image: image
                    };


                    console.log("Payload:", payload);


                    /*
                    |--------------------------------------------------------------------------
                    | SEND TO LARAVEL
                    |--------------------------------------------------------------------------
                    */
                    const res = await fetch("/konten/topbarfooter", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": document
                                .querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify(payload)
                    });

                    const response = await res.json();
console.log("RESPONSE:", response);

if (response?.data?.image_meta)
{
    console.log("CALL PREVIEW:", response.data.image_meta);
    showInlineAboutPreview(response.data.image_meta);
}
else
{
    console.log("NO IMAGE META FOUND");
}
        if (!res.ok)
        {
            toastr.error(response.message ?? "Gagal simpan footer");
            return null;
        }

     toastr.success(response.message || "Footer berhasil disimpan 🔥");

        resetUploader();
        uploadedFiles.clear();

        return response;

                } catch (err) {
                    console.error(err);

                    toastr.error(
                        "Server error saat simpan footer"
                    );
                }
            }

document.getElementById("simpanAccordion2")
.addEventListener("click", async function(e)
{
    e.preventDefault();

    const response = await saveFooter();

    // update preview langsung
    if (response?.data?.image_meta)
    {
        showInlineAboutPreview(response.data.image_meta);
    }

    closeAccordion("accordion2");
    openAccordion("accordion1");
});

            function resetUploader() {
                uploadedFiles.clear();
                fileList.innerHTML = "";
                totalFiles = 0;
                completedFiles = 0;
                fileCompletedStatus.innerText = "";

                const input = document.getElementById("aboutImageInput");
                if (input) input.value = "";
            }

            // function updateBannerPreview(imagePath) {
            //     if (!imagePath) return;

            //     const wrapper = document.getElementById("currentBannerWrapper");
            //     const img = document.getElementById("currentBannerImage");

            //     img.src = `/storage/${imagePath}?v=${Date.now()}`; // cache buster
            //     wrapper.classList.remove("d-none");
            // }


            /* ================= Drag & Browse ================= */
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
            // toggle hide / show (smooth)
            function toggleAboutPreview() {
                const content = document.getElementById('websiteSettingContent');
                const icon = document.getElementById('toggleAboutIcon');

                const isCollapsed = content.classList.contains('collapsed');

                if (isCollapsed) {
                    content.classList.remove('collapsed');
                    icon.classList.remove('collapsed-icon');
                } else {
                    content.classList.add('collapsed');
                    icon.classList.add('collapsed-icon');
                }
            }

            function showAboutPreview() {
                const wrapper = document.getElementById('currentWbsiteSettingWrapper');
                const content = document.getElementById('websiteSettingContent');
                const icon = document.getElementById('toggleAboutIcon');

                wrapper.classList.remove('d-none');
                content.classList.remove('collapsed');
                icon.className = 'bi bi-chevron-up';
            }

            function hideAboutPreview() {
                document.getElementById('currentWbsiteSettingWrapper')
                    .classList.add('d-none');
            }
        </script>


        <script>
            function formatBytes(bytes, decimals = 2) {
                if (!bytes) return '-';

                const k = 1024;
                const dm = decimals < 0 ? 0 : decimals;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];

                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
            }

            function showInlineAboutPreview(meta) {
                if (!meta?.path) return;

                // ================= IMAGE =================
                document.getElementById('currentAboutImage').src =
                    `/storage/${meta.path}?v=${Date.now()}`;

                // ================= META =================
                document.getElementById('currentAboutName').innerText =
                    meta.name || '-';

                document.getElementById('currentAboutExt').innerText =
                    meta.name ? meta.name.split('.').pop().toUpperCase() : '-';

                document.getElementById('currentAboutSize').innerText =
                    meta.size ? formatBytes(meta.size) : '-';

                document.getElementById('currentAboutDimension').innerText =
                    meta.width && meta.height ?
                    `${meta.width} × ${meta.height} px` :
                    '-';

                // ================= SHOW WRAPPER =================
                const wrapper = document.getElementById('currentWbsiteSettingWrapper');
                const content = document.getElementById('websiteSettingContent');
                const icon = document.getElementById('toggleAboutIcon');

                if (wrapper) wrapper.classList.remove('d-none');

                // auto kebuka saat load
                if (content) content.classList.remove('collapsed');

                // icon panah ke atas
                if (icon) icon.className = 'bi bi-chevron-up';
            }
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {

                const socials = ['facebook', 'twitter', 'linkedin', 'instagram'];

                socials.forEach(name => {

                    const toggle = document.querySelector(`input[name="${name}_active"]`);
                    if (!toggle) return;

                    toggle.addEventListener('change', function() {

                        console.log("KIRIM", name, this.checked);

                        const formData = new FormData();
                        formData.append(`${name}_active`, this.checked ? 1 : 0);

                        fetch("{{ route('topbarfooter.toggle', ['slug' => request()->route('slug')]) }}", {
                                method: "POST",
                                headers: {
                                    "X-CSRF-TOKEN": document.querySelector(
                                        'meta[name="csrf-token"]').content
                                },
                                body: formData
                            })
                            .then(r => r.json())
                            .then(d => {
                                console.log(d);
                            });

                    });

                });

            });
        </script>
        <script>
            echo.channel('topbarfooters')
                .listen('.topbarfooters.updated', (e) => {
                    console.log("📣 Event AboutUsUpdated diterima:", e);

                    toastr.info('About Us diperbarui oleh admin lain', '', {
                        positionClass: 'toast-bottom-right',
                        timeOut: 10000,
                        closeButton: true,
                        progressBar: true
                    });

                    // Update semua input field
                    Object.entries(e).forEach(([key, value]) => {
                        if (key === 'image_meta') return; // tangani image terpisah

                        const field = document.querySelector(`[name="${key}"]`);
                        if (!field) return;

                        if (field.type === 'checkbox') {
                            field.checked = value ? true : false;
                        } else {
                            if (field.value !== value) {
                                field.value = value;
                                field.classList.add('border-warning');
                                setTimeout(() => field.classList.remove('border-warning'), 1200);
                            }
                        }
                    });

                    // Update preview gambar
                    if (e.image_meta) {
                        showInlineAboutPreview(e.image_meta);
                    }
                });
        </script>
    @endpush
