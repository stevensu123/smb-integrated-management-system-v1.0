@extends('layouts.app')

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
    </style>
    <div class="card card-info card-outline mb-4">
        <!--begin::Header-->
        <div class="card-header">
            <div class="card-title">Daftar Kelas</div>
            <a href="{{ route('banner.index', ['slug' => request()->route('slug')]) }}" class="btn btn-sm btn-secondary float-end">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
        <!--end::Header-->
        <!--begin::Body-->
        <div class="card-body">
            <!--begin::Row-->
            <form id="bannerForm" onsubmit="return false;">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Banner (H2)</label>
                    <input type="text" id="titleInput" name="title"
                        class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- BUTTON TEXT --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Teks Tombol (CTA)</label>
                    <input type="text" id="btnTextInput" name="button_text"
                        class="form-control @error('button_text') is-invalid @enderror" value="{{ old('button_text') }}"
                        placeholder="Contoh: Enroll Today">
                    @error('button_text')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- BUTTON URL --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Link Tombol</label>
                    <input type="url" id="btnUrlInput" name="button_url"
                        class="form-control @error('button_url') is-invalid @enderror" value="{{ old('button_url') }}"
                        placeholder="https://example.com">
                    @error('button_url')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                {{-- IMAGE --}}



                {{-- ORDER --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Urutan</label>
                    <input type="number" name="order" id="order" class="form-control" value="0" min="0"
                        readonly onkeydown="return false" onwheel="return false" />
                </div>

                {{-- STATUS --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="is_active" id="is_active" class="form-select">
                        <option value="1" selected>Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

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
                    <button type="button" class="btn btn-primary" id="submitBanner">
                        Simpan Banner
                    </button>
                </div>
            </form>





            <!--end::Row-->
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
    <script>
        /* ==========================================================
       SETTINGS ROUTE & ELEMENTS
    ========================================================== */
        const storeUrl = "{{ route('banner.store', ['slug' => request()->route('slug')]) }}"; // PASTIKAN store, bukan create
        const submitBtn = document.getElementById("submitBanner");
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
            };

            xhr.open("POST", "{{ route('banner.upload-temp', ['slug' => request()->route('slug')]) }}", true);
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
        submitBtn.addEventListener("click", (event) => {
            event.preventDefault();
            if (uploadedFiles.size === 0) {
                alert("Upload minimal 1 gambar");
                return;
            }

            const payload = {
                title: document.getElementById("titleInput").value,
                button_text: document.getElementById("btnTextInput").value,
                button_url: document.getElementById("btnUrlInput").value,
                images: [...uploadedFiles.values()].map(f => f.tempPath),
                order: Number(document.getElementById("order").value),
                is_active: Number(document.querySelector('select[name="is_active"]').value)
            };

            fetch(storeUrl, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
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
                    window.location.href = "{{ route('banner.index', ['slug' => request()->route('slug')]) }}";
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
        document.addEventListener('DOMContentLoaded', function() {
            const orderInput = document.getElementById('order');

            fetch('{{ route('banner.check-order-zero', ['slug' => request()->route('slug')]) }}', {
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
    </script>
@endpush
