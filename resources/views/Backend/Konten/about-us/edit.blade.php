@extends('layouts.app')
@section('page_title', 'Edit About Us')

@section('content')
    <style>
        /* ================= File uploader styles ================= */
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
            margin-bottom: 0;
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

        .fl-wrapper[data-position="top-right"] {
            top: auto !important;
            bottom: 20px !important;
            right: 20px !important;
            left: auto !important;
        }

        .toast-bottom-right {
            bottom: 100px !important;
            /* ganti 50px sesuai keinginan */
            right: 20px !important;
            /* jarak dari kanan */
        }

        .preview-header {
            background: linear-gradient(135deg, #f8f9fa, #ffffff);
            border: 1px solid #dee2e6;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        /* Button */
        .btn-toggle {
            width: 34px;
            height: 34px;
            padding: 0;
            border-radius: 50%;
            background: #fff;
            border: 1px solid #dee2e6;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.25s ease;
        }

        .btn-toggle i {
            font-size: 16px;
            transition: transform 0.3s ease;
        }

        .btn-toggle:hover {
            background: #f1f3f5;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transform: translateY(-1px);
        }

        .collapsed-icon {
            transform: rotate(180deg);
        }

        /* ================= SMOOTH HIDE / UNHIDE ================= */
        .about-content {
            overflow: hidden;
            transition:
                max-height 0.45s ease,
                opacity 0.35s ease,
                transform 0.35s ease;
            max-height: 1000px;
            opacity: 1;
            transform: translateY(0);
        }

        .about-content.collapsed {
            max-height: 0;
            opacity: 0;
            transform: translateY(-6px);
            padding-top: 0 !important;
            padding-bottom: 0 !important;
        }
    </style>

    <div class="card card-info card-outline mb-4">
        <div class="card-header">
            <div class="card-title">Edit About Us</div>
        </div>

        <div class="card-body">
            <form id="aboutForm" onsubmit="return false;">
                @csrf

                {{-- PHILOSOPHY TITLE --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Philosophy Title</label>
                    <input type="text" id="philosophyTitleInput" name="philosophy_title" class="form-control"
                        value="{{ $about->philosophy_title ?? '' }}">
                </div>

                {{-- CONTENT 1 --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Content 1</label>
                    <textarea id="content1Input" name="content_1" class="form-control" rows="4">{{ $about->content_1 ?? '' }}</textarea>
                </div>

                {{-- CONTENT 2 --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Content 2</label>
                    <textarea id="content2Input" name="content_2" class="form-control" rows="4">{{ $about->content_2 ?? '' }}</textarea>
                </div>

                <div class="row">
                    @foreach (['facebook', 'twitter', 'linkedin', 'instagram'] as $social)
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">{{ ucfirst($social) }}</label>
                            <input type="url" id="{{ $social }}Input" name="{{ $social }}"
                                class="form-control" value="{{ $about->$social ?? '' }}">
                            <div class="form-check form-switch mt-1">
                                <input class="form-check-input" type="checkbox" id="{{ $social }}Toggle"
                                    name="{{ $social }}_active" value="1"
                                    {{ $about->{$social . '_active'} ?? 0 ? 'checked' : '' }}>
                                <label class="form-check-label" for="{{ $social }}Toggle">Aktifkan
                                    {{ ucfirst($social) }}</label>
                            </div>
                        </div>
                    @endforeach
                </div>
                <!-- PREVIEW -->
                <div id="currentAboutWrapper" class="mb-3 d-none">

                    <div class="preview-header d-flex justify-content-between align-items-center px-3 py-2 mb-2">
                        <label class="form-label fw-semibold mb-0 text-dark">
                            Current About Us Image
                        </label>

                        <!-- TOGGLE BUTTON -->
                        <button type="button" class="btn btn-toggle" id="toggleAboutBtn" onclick="toggleAboutPreview()">
                            <i id="toggleAboutIcon" class="bi bi-chevron-up"></i>
                        </button>
                    </div>

                    <!-- CONTENT (SMOOTH TOGGLE) -->
                    <div id="aboutContent" class="about-content border rounded-3 p-3 bg-white shadow-sm">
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
                        <input class="file-browse-input" type="file" accept="image/jpeg,image/png,image/webp" hidden>
                    </div>
                </div>
                {{-- HIDDEN updated_at --}}
                <input type="hidden" id="updatedAtInput" value="{{ optional($about->updated_at)->toISOString() }}">
                {{-- ACTION --}}
                <div class="d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-light">Reset</button>
                    <button type="button" id="submitAbout" class="btn btn-primary">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>


@endsection

@push('scripts')
    <script></script>
    <script>
        /* ================= Settings ================= */
        const storeUrl = "{{ route('about-us.update', ['slug' => request()->route('slug')]) }}";
        const submitBtn = document.getElementById("submitAbout");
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


            xhr.open("POST", "{{ route('about-us.upload-temp', ['slug' => request()->route('slug')]) }}", true);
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

        /* ================= Submit ================= */
        submitBtn.addEventListener("click", async (event) => {
            event.preventDefault();

            let image = null;
            // 🔴 VALIDASI SAAT SUBMIT

            // ✅ deklarasi dulu
            const files = Object.values(uploadedFiles);

            // 🔴 validasi size
            if (files.length && files[0].file.size > 5 * 1024 * 1024) {
                alert('Ukuran gambar maksimal 5MB');
                resetUploader();
                return;
            }


            if (uploadedFiles.size > 0) {
                // Map.keys() → iterator, ambil pertama
                const firstKey = uploadedFiles.keys().next().value;
                image = uploadedFiles.get(firstKey).tempPath;
            }
            const payload = {
                philosophy_title: document.getElementById("philosophyTitleInput")?.value ?? null,
                content_1: document.getElementById("content1Input")?.value ?? null,
                content_2: document.getElementById("content2Input")?.value ?? null,
                facebook: document.getElementById("facebookInput")?.value ?? null,
                twitter: document.getElementById("twitterInput")?.value ?? null,
                linkedin: document.getElementById("linkedinInput")?.value ?? null,
                instagram: document.getElementById("instagramInput")?.value ?? null,
                updated_at: document.getElementById("updatedAtInput")?.value,
                image: image


            };

            try {
                const res = await fetch("{{ route('about-us.update', ['slug' => request()->route('slug')]) }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify(payload)
                });

                const response = await res.json();

                if (!res.ok) {
                    toastr.error(response.error ?? "Terjadi kesalahan saat menyimpan About Us");
                    throw new Error("Update gagal");
                }

                // 🔔 flasher untuk admin yang update
                if (response.flasher) {
                    flasher.flash(response.flasher.type, response.flasher.message);
                }

                if (response.data?.image_meta) {
                    showInlineAboutPreview(response.data.image_meta);
                    resetUploader();
                }
                // update updated_at supaya bisa sync ke admin lain
                document.getElementById("updatedAtInput").value = response.data.updated_at;

            } catch (err) {
                console.error(err);
            }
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
            const content = document.getElementById('aboutContent');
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
            const wrapper = document.getElementById('currentAboutWrapper');
            const content = document.getElementById('aboutContent');
            const icon = document.getElementById('toggleAboutIcon');

            wrapper.classList.remove('d-none');
            content.classList.remove('collapsed');
            icon.className = 'bi bi-chevron-up';
        }

        function hideAboutPreview() {
            document.getElementById('currentAboutWrapper')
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

        document.addEventListener('DOMContentLoaded', () => {
            const imageMeta = @json($imageMeta);

            if (imageMeta) {
                showInlineAboutPreview(imageMeta);
            }
        });


        function showInlineAboutPreview(meta) {
            if (!meta?.path) return;

            // 🖼 Image
            document.getElementById('currentAboutImage').src =
                `/storage/${meta.path}?v=${Date.now()}`;

            // 📄 File name
            document.getElementById('currentAboutName').innerText = meta.name || '-';

            // 📦 Extension
            document.getElementById('currentAboutExt').innerText =
                meta.name ? meta.name.split('.').pop().toUpperCase() : '-';

            // 📦 Size (KB / MB)
            document.getElementById('currentAboutSize').innerText =
                meta.size ? formatBytes(meta.size) : '-';

            // 📐 Dimension (px)
            document.getElementById('currentAboutDimension').innerText =
                meta.width && meta.height ?
                `${meta.width} × ${meta.height} px` :
                '-';

            // 👀 Show preview wrapper (smooth content tetap kebuka)
            const wrapper = document.getElementById('currentAboutWrapper');
            const content = document.getElementById('aboutContent');
            const icon = document.getElementById('toggleAboutIcon');

            wrapper.classList.remove('d-none');
            content.classList.remove('collapsed');
            icon.className = 'bi bi-chevron-up';
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const socials = ['facebook', 'twitter', 'linkedin', 'instagram'];

            socials.forEach(name => {
                const toggle = document.getElementById(`${name}Toggle`);
                if (!toggle) return;

                toggle.addEventListener('change', function() {
                    // ==================== Gunakan FormData ====================
                    const formData = new FormData();
                    formData.append(`${name}_active`, toggle.checked ? 1 : 0);

                    fetch("{{ route('about-us.toggle', ['slug' => request()->route('slug')]) }}", {
                            method: "POST",
                            headers: {
                                // Jangan pakai Content-Type JSON, biarkan browser set otomatis
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: formData
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.data) {
                                toastr.success(
                                    `${name.charAt(0).toUpperCase() + name.slice(1)} berhasil diperbarui!`
                                );
                            } else {
                                toggle.checked = !toggle.checked; // rollback jika gagal
                                toastr.error(data.error ?? `Gagal memperbarui ${name}`);
                            }
                        })
                        .catch(err => {
                            toggle.checked = !toggle.checked; // rollback jika error
                            toastr.error(`Gagal memperbarui ${name}`);
                            console.error(err);
                        });
                });
            });
        });
    </script>

<script>
echo.channel('aboutus')
    .listen('.about.updated', (e) => {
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
