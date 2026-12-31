@extends('layouts.app')
@section('page_title', 'Data Galleries')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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

        /* Fix teks Select2 supaya rata tengah, tidak ada spasi di atas */
        #animation_delay+.select2-container .select2-selection--single {
            border-radius: 12px;
            height: 45px;
            /* tinggi dropdown */
            padding: 0 12px;
            /* padding kiri kanan */
            display: flex;
            align-items: center;
            /* rata tengah vertical */
            border: 2px solid #4f46e5;
            /* border indigo */
            background-color: #fff;
        }

        /* Placeholder style */
        .select2-selection__placeholder {
            color: #9ca3af;
            font-style: italic;
            line-height: 45px;
            /* sama dengan container supaya rata tengah */
        }

        /* Selected text style */
        .select2-selection__rendered {
            line-height: normal;
            /* override default */
        }

        /* Hover effect */
        .select2-results__option--highlighted {
            background-color: #4f46e5 !important;
            color: #fff !important;
        }

        /* Optgroup label style */
        .select2-results__group {
            font-weight: bold;
            color: #2563eb;
            font-size: 14px;
        }

        #imagePreviewContainer {
            display: flex;
            flex-direction: column;
            gap: 16px;
            width: 100%;
            /* diperlebar */
            margin: 0 auto;
        }

        .preview-image-wrapper {
            display: flex;
            align-items: stretch;
            gap: 20px;
            padding: 16px;
            border: 1px solid #ddd;
            border-radius: 14px;
            background: #f9f9f9;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            height: 500px;
        }

        /* GAMBAR BESAR */
        .preview-image-wrapper img {
            width: 40%;
            /* ⬅️ perbesar */
            max-width: none;
            /* ⬅️ hapus batas */
            height: auto;
            object-fit: cover;
            border-radius: 10px;
        }

        /* INFO GAMBAR */
        .preview-image-info {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 8px;
            padding-left: 20px;
            border-left: 2px solid #ddd;
        }

        .preview-image-info span {
            font-size: 16px;
            /* info lebih besar */
            color: #333;
        }
    </style>
    <div class="card card-info card-outline mb-4">
        <div class="card-header">
            <div class="card-title">Tambah Kelas</div>
            <a href="{{ route('galleries.index', ['slug' => request()->route('slug')]) }}" class="btn btn-sm btn-secondary float-end">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            <form id="classForm" onsubmit="return false;">
                @csrf
                {{-- LINK IMAGE --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Link Image</label>
                    <input type="text" id="linkImage" class="form-control" required readonly
                        value="{{ $gallery->link }}">
                </div>

                {{-- ORDER --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Urutan</label>
                    <input type="number" id="orderNoInput" class="form-control" value="{{ $gallery->order_no }}" readonly>
                </div>

                {{-- STATUS --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Status</label>
                    <select id="isActiveInput" class="form-select">
                        <option value="1" {{ $gallery->is_active ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ !$gallery->is_active ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                {{-- ANIMATION DELAY --}}
                <div class="mb-3">
                    <label for="animation_delay" class="form-label fw-bold">Animation Delay</label>
                    <select name="animation_delay" id="animation_delay" class="form-select">
                        {{-- Lambat --}}
                        <optgroup label="Lambat">
                            @for ($i = 0; $i <= 10; $i++)
                                @php $value = number_format($i * 0.1, 1) . 's'; @endphp
                                <option value="{{ $value }}"
                                    {{ ($gallery->animation_delay ?? '') == $value ? 'selected' : '' }}>
                                    {{ $value }}
                                </option>
                            @endfor
                        </optgroup>

                        {{-- Medium --}}
                        <optgroup label="Medium">
                            @for ($i = 11; $i <= 20; $i++)
                                @php $value = number_format($i * 0.1, 1) . 's'; @endphp
                                <option value="{{ $value }}"
                                    {{ ($gallery->animation_delay ?? '') == $value ? 'selected' : '' }}>
                                    {{ $value }}
                                </option>
                            @endfor
                        </optgroup>

                        {{-- Cepat --}}
                        <optgroup label="Cepat">
                            @for ($i = 21; $i <= 24; $i++)
                                @php $value = number_format($i * 0.1, 1) . 's'; @endphp
                                <option value="{{ $value }}"
                                    {{ ($gallery->animation_delay ?? '') == $value ? 'selected' : '' }}>
                                    {{ $value }}
                                </option>
                            @endfor
                        </optgroup>
                    </select>
                </div>


             {{-- COLOR / GRADIENT --}}
<div class="mb-4 p-3 border rounded-3 bg-light">
    <div class="row align-items-start">
        <div class="col-md-7 pe-md-4 border-end border-2 border-secondary-subtle">
            <label class="form-label fw-semibold mb-2">🎨 Pilih Warna / Gradient</label>

            <div class="form-check form-switch mb-3">
                <input
                    class="form-check-input"
                    type="checkbox"
                    id="toggleGradient"
                    {{ $gallery->color_type === 'gradient' ? 'checked' : '' }}>
                <label class="form-check-label" for="toggleGradient">
                    Gunakan Gradient
                </label>
            </div>

            {{-- SINGLE COLOR --}}
            <div id="singleColorDiv"
                 class="{{ $gallery->color_type === 'gradient' ? 'd-none' : '' }}">
                <label class="fw-medium mb-1 d-block">Warna</label>
                <input
                    type="color"
                    class="form-control form-control-color"
                    id="color_single"
                    value="{{ $gallery->single_color ?? '#ff5722' }}">
            </div>

            {{-- GRADIENT --}}
            <div id="gradientDiv"
                 class="d-flex gap-2 mt-2 {{ $gallery->color_type === 'gradient' ? '' : 'd-none' }}">
                <div>
                    <label class="fw-medium small">Gradient Start</label>
                    <input
                        type="color"
                        class="form-control form-control-color"
                        id="color_start"
                        value="{{ $gallery->gradient_from ?? '#ff5722' }}">
                </div>
                <div>
                    <label class="fw-medium small">Gradient End</label>
                    <input
                        type="color"
                        class="form-control form-control-color"
                        id="color_end"
                        value="{{ $gallery->gradient_to ?? '#1976d2' }}">
                </div>
            </div>
        </div>

        {{-- PREVIEW --}}
        <div class="col-md-5 ps-md-4 d-flex flex-column align-items-center">
            <label class="form-label fw-semibold mb-3">👁️ Preview Gallery</label>

            <div
                id="preview"
                class="text-center shadow-sm"
                style="
                    padding:18px 28px;
                    border-radius:12px;
                    font-weight:600;
                    min-width:180px;
                    color:#fff;
                    transition:all .3s ease;
                    background:
                        {{ $gallery->color_type === 'gradient'
                            ? 'linear-gradient(135deg, '.$gallery->gradient_from.', '.$gallery->gradient_to.')'
                            : $gallery->single_color
                        }};
                ">
                Teks Preview
            </div>
        </div>
    </div>
</div>


                <div class="mb-3">
                    <label class="form-label fw-semibold">Preview Gambar</label>
                    <div id="imagePreviewContainer" class="d-flex flex-wrap gap-3">
                        {{-- Preview images akan diinject oleh JS --}}
                    </div>
                </div>

                {{-- IMAGE UPLOAD --}}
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
                        <input class="file-browse-input" type="file" accept="image/jpeg,image/png,image/webp" hidden>
                    </div>
                </div>


                {{-- ACTION --}}
                <div class="d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-light">Reset</button>
                    <button type="button" id="submitGalleries" class="btn btn-primary">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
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
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    {{-- Inisialisasi Select2 --}}
    <script>
        $(document).ready(function() {
            $('#animation_delay').select2({
                placeholder: "Pilih delay animasi...",
                width: '100%',
                dropdownCssClass: "custom-dropdown",
            });
        });

        const galleryImages = @json($galleryImages);

        const imagePreviewContainer = document.getElementById('imagePreviewContainer');

        function addImagePreviewFromMeta(meta) {
            const wrapper = document.createElement('div');
            wrapper.classList.add('preview-image-wrapper');

            // Gambar
            const img = document.createElement('img');
            img.src = `{{ asset('storage') }}/${meta.path}`;

            // Info
            const info = document.createElement('div');
            info.classList.add('preview-image-info');
            info.innerHTML = `
            <span>Nama: ${meta.name}</span>
            <span>Size: ${(meta.size / 1024).toFixed(2)} KB</span>
            ${meta.width && meta.height ? `<span>Dimensi: ${meta.width} x ${meta.height}</span>` : ''}
        `;

            wrapper.appendChild(img);
            wrapper.appendChild(info);
            imagePreviewContainer.appendChild(wrapper);
        }

        // Loop semua gambar lama
        galleryImages.forEach(meta => addImagePreviewFromMeta(meta));
    </script>

 <script>
    const toggle = document.getElementById('toggleGradient');
    const singleDiv = document.getElementById('singleColorDiv');
    const gradientDiv = document.getElementById('gradientDiv');
    const preview = document.getElementById('preview');

    const colorSingle = document.getElementById('color_single');
    const colorStart = document.getElementById('color_start');
    const colorEnd = document.getElementById('color_end');

    /* ==========================================================
       TEXT COLOR HELPER
    ========================================================== */
    function getTextColorJS(hex) {
        hex = hex.replace('#', '');
        if (hex.length === 3) {
            hex = hex.split('').map(h => h + h).join('');
        }

        const r = parseInt(hex.substr(0, 2), 16);
        const g = parseInt(hex.substr(2, 2), 16);
        const b = parseInt(hex.substr(4, 2), 16);

        const luminance = (0.299 * r + 0.587 * g + 0.114 * b) / 255;
        return luminance > 0.5 ? '#000000' : '#ffffff';
    }

    function updatePreview() {
        if (toggle.checked) {
            const gradient = `linear-gradient(135deg, ${colorStart.value}, ${colorEnd.value})`;
            preview.style.background = gradient;
            preview.style.color = getTextColorJS(colorStart.value);
        } else {
            preview.style.background = colorSingle.value;
            preview.style.color = getTextColorJS(colorSingle.value);
        }
    }

    function syncColorUI() {
        if (toggle.checked) {
            singleDiv.classList.add('d-none');
            gradientDiv.classList.remove('d-none');
        } else {
            singleDiv.classList.remove('d-none');
            gradientDiv.classList.add('d-none');
        }
        updatePreview();
    }

    toggle.addEventListener('change', syncColorUI);

    [colorSingle, colorStart, colorEnd].forEach(el => {
        el.addEventListener('input', updatePreview);
    });

    // 🔥 PENTING: sync saat pertama load
    document.addEventListener('DOMContentLoaded', syncColorUI);
</script>


    <script>
        /* ==========================================================
                                                                                   SETTINGS ROUTE & ELEMENTS
                                                                                ========================================================== */
        const updateUrl = "{{ route('galleries.update', ['slug' => request()->route('slug'), 'gallery' => $gallery->id]) }}"; // PASTIKAN store, bukan create
        const submitBtn = document.getElementById("submitGalleries");
        const fileList = document.querySelector(".file-list");
        const fileBrowseButton = document.querySelector(".file-browse-button");
        const fileBrowseInput = document.querySelector(".file-browse-input");
        const fileUploadBox = document.querySelector(".file-upload-box");
        const fileCompletedStatus = document.querySelector(".file-completed-status");
        const linkImageInput = document.getElementById("linkImage");
        const animationDelayEl = document.getElementById("animation_delay");
        let isLinkReady = false;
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
                        tempPath: res.temp_path, // PASTIKAN uploadTemp mengembalikan temp_path
                        link: res.url
                    });
                    // ✅ AUTO SET LINK IMAGE
                    // ✅ AUTO SET LINK IMAGE
                    if (linkImageInput && res.url) {
                        linkImageInput.value = res.url;
                        isLinkReady = true; // tandai link sudah tersedia

                        // Optional: notifikasi toast
                        Swal.fire({
                            icon: 'success',
                            title: 'Upload sukses!',
                            text: 'Link gambar otomatis telah diisi.',
                            timer: 2000,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end'
                        });
                    }

                    completedFiles++;
                    status.innerText = "Completed";
                    status.style.color = "#00B125";
                    fileCompletedStatus.innerText = `${completedFiles} / ${totalFiles} files completed`;
                } else {
                    status.innerText = "Failed";
                    status.style.color = "#dc3545";
                }
            };

            xhr.open("POST", "{{ route('galleries.upload-temp', ['slug' => request()->route('slug')]) }}", true);
            xhr.setRequestHeader("X-CSRF-TOKEN", "{{ csrf_token() }}");
            xhr.send(formData);

            return xhr;
        };
        // ❗ ALERT jika input diklik sebelum upload
        linkImageInput.addEventListener('click', function() {
            if (!isLinkReady) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Perhatian!',
                    text: 'Link gambar akan otomatis diisi setelah upload gambar.',
                    showConfirmButton: true, // tampilkan tombol OK
                    confirmButtonText: 'OK', // teks tombol
                    allowOutsideClick: false, // tidak bisa klik luar untuk menutup
                    allowEscapeKey: false, // tidak bisa tekan ESC untuk menutup
                    position: 'center' // pastikan di tengah layar
                });
            }
        });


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
                };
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
        submitBtn.addEventListener("click", e => {
            e.preventDefault();

            let payload = {
                color_type: toggle.checked ? 'gradient' : 'single',
                single_color: toggle.checked ? null : colorSingle.value,
                gradient_from: toggle.checked ? colorStart.value : null,
                gradient_to: toggle.checked ? colorEnd.value : null,
                order_no: Number(orderNoInput.value),
                is_active: Number(isActiveInput.value),
                   animation_delay: animationDelayEl ? animationDelayEl.value : null,
            };

            // ✅ HANYA TAMBAHKAN JIKA ADA UPLOAD GAMBAR
            if (uploadedFiles.size > 0) {
                const file = uploadedFiles.values().next().value;

                payload.image = file.tempPath; // tmp/galleries/xxx.webp
                payload.link = file.link; // URL baru
            }

            fetch(updateUrl, {
                    method: "PUT",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                         "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify(payload),
                })
                .then(res => res.json())
                .then(res => {
                    if (!res.success) throw new Error(res.error);
                    window.location.href = "{{ route('galleries.index', ['slug' => request()->route('slug')]) }}";
                })
                .catch(err => {
                    Swal.fire("Error", err.message, "error");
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

    {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {
            const orderInput = document.getElementById('orderNoInput');

            fetch('{{ route('galleries.check-order-zero', ['slug' => request()->route('slug')]) }}', {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    orderInput.value = data.suggestedOrder;
                    orderInput.setAttribute('data-fixed', data.suggestedOrder);
                });

            // Kalau ada yang maksa ubah via JS / DevTools
            orderInput.addEventListener('input', function() {
                orderInput.value = orderInput.dataset.fixed;
            });
        });
    </script> --}}
@endpush
