@extends('layouts.app')
@section('page_title', 'Tambah Jadwal GUru')

@section('breadcrumbs')
    {{ Breadcrumbs::render('tambah_jadwalguru') }}
@endsection
@section('content')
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

        .upload-box {
            border: 2px dashed #ccc;
            padding: 20px;
            width: 400px;
            font-family: Arial, sans-serif;
        }

        .browse-btn {
            background: #6b7280;
            color: white;
            padding: 6px 12px;
            border-radius: 5px;
            cursor: pointer;
            margin-right: 5px;
        }

        .file-item {
            margin-top: 15px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .file-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .file-name {
            font-size: 14px;
        }

        .file-size {
            font-size: 12px;
            color: #666;
        }

        .progress-bar {
            height: 6px;
            background: #e5e7eb;
            border-radius: 4px;
            overflow: hidden;
            margin-top: 6px;
        }

        .progress-fill {
            height: 100%;
            background: #2563eb;
            width: 0%;
            transition: width 0.3s;
        }

        .file-status {
            font-size: 12px;
            margin-top: 3px;
        }

        .success {
            color: green;
        }

        .icon-btn {
            background: none;
            border: none;
            font-size: 35px;
            /* Ukuran ikon lebih besar */
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
            width: 60px;
            height: 60px;
        }


        /* untuk file upload non converter */
        .upload-box-pdf {
            border: 2px dashed #ccc;
            padding: 20px;
            cursor: pointer;
            user-select: none;
            position: relative;
        }

        .upload-label-pdf {
            display: block;
            cursor: pointer;
            font-weight: bold;
            color: #444;
        }

        .browse-btn-pdf {
            background-color: #337ab7;
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            margin-right: 8px;
            display: inline-block;
        }

        .file-list-pdf {
            margin-top: 15px;
        }

        .file-item-pdf {
            border: 1px solid #ddd;
            padding: 10px;
            margin-bottom: 10px;
        }

        .file-top-pdf {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .file-name-pdf {
            font-weight: 600;
        }

        .file-size-pdf {
            color: #777;
            font-size: 0.9em;
        }

        .icon-btn-pdf {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 18px;
            user-select: none;
        }

        .progress-bar-pdf {
            background: #eee;
            height: 8px;
            border-radius: 4px;
            overflow: hidden;
            margin: 8px 0;
        }

        .progress-fill-pdf {
            background: #5cb85c;
            height: 100%;
            width: 0;
            transition: width 0.3s ease;
        }

        .file-status-pdf {
            font-size: 0.9em;
            color: #555;
        }

        .file-status-pdf.success {
            color: green;
        }

        .file-status-pdf.error {
            color: red;
        }

        .view-btn-pdf {
            background-color: #5bc0de;
            border: none;
            color: white;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
            font-size: 0.9em;
            margin-left: 10px;
        }

        #pdfPreview {
            margin-top: 20px;
            border: 1px solid #ccc;
            width: 600px;
            height: 500px;
        }
    </style>

    <div class="card card-info card-outline mb-4">
        <!--begin::Header-->
        <div class="card-header">
            <div class="card-title">Form Tambah Siswa</div>
            <a href="{{ route('jadwalguru.index', ['slug' => request()->route('slug')]) }}" class="btn btn-secondary btn-sm float-end">Back</a>
        </div>
        <!--end::Header-->
        <!--begin::Form-->

        <form action="{{ route('materi.update', ['slug' => request()->route('slug'), 'materi' => $materi->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') {{-- Method PUT untuk update --}}

            <div class="row p-3">
                <div class="mb-3">
                    <label>Judul</label>
                    <input type="text" name="judul" class="form-control" value="{{ old('judul', $materi->judul) }}">
                </div>
                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Enter ...">{{ old('deskripsi', $materi->deskripsi) }}</textarea>
                </div>
                <div class="mb-3">
                    <label for="mapel_id" class="form-label">Mapel</label>
                    <select name="mapel_id" id="mapel_id" class="form-select" required>
                        <option value="">-- Pilih Mapel --</option>
                        @foreach ($mapels as $mapel)
                            <option value="{{ $mapel->id }}" {{ $materi->mapel_id == $mapel->id ? 'selected' : '' }}>
                                {{ $mapel->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!---- menggunakan converter ---->
                <div id="uploadWithConverter" class="mg-3" style="display: none;">
                    <!-- Div upload PPT dengan converter -->
                    <div class="upload-box">
                        <label class="upload-label">
                            <input type="file" id="fileInput" multiple hidden>
                            <span class="browse-btn">Browse...</span> Or drop files here
                        </label>
                        <div id="fileList"></div>
                    </div>
                </div>
                <!----- end ------->

                <!----- tidak menggunakan converter --------->
                <div id="uploadWithoutConverter" class="m-3" style="display: none;">
                    <!-- Div upload PDF biasa -->
                    <div class="upload-box-pdf">
                        <label class="upload-label-pdf">
                            <input type="file" id="pdfUpload" name="file_path" accept="application/pdf" multiple hidden>
                            <span class="browse-btn-pdf">Browse PDF...</span> Or drop PDF files here
                        </label>
                        <div id="fileListPdf" class="file-list-pdf"></div>

                        {{-- Tambahkan ini agar link file saat ini muncul --}}
                        @if (isset($materi) && $materi->file_path)
                            <small>File saat ini:
                                <a href="{{ asset('storage/' . $materi->file_path) }}" target="_blank"
                                    rel="noopener noreferrer">Lihat PDF</a>
                            </small>
                        @endif
                    </div>
                </div>
                <!------- end -------->

                <div class="col-md-12 mb-3 mt-3">
                    <button type="submit" class="btn btn-primary w-100">Update</button>
                </div>
            </div>

        </form>
    </div>

    <iframe id="pdfPreview"
        style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; border:none; z-index:9999;"></iframe>


@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

    <script>
        const convertLimitReached = @json($convertLimitReached);
        document.addEventListener('DOMContentLoaded', () => {
            if (convertLimitReached) {
                // limit sudah tercapai, tampilkan PDF upload biasa
                document.getElementById('uploadWithoutConverter').style.display = 'block';
                document.getElementById('uploadWithConverter').style.display = 'none';
            } else {
                // limit belum tercapai, tampilkan upload ppt dengan converter
                document.getElementById('uploadWithConverter').style.display = 'block';
                document.getElementById('uploadWithoutConverter').style.display = 'none';
            }
        });
    </script>

    <!---- tidak menggunakan converter ----->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const fileInput = document.getElementById('pdfUpload');
            const fileList = document.getElementById('fileListPdf');

            let filesToUpload = [];

            // Simulasi upload dengan progress bar berjalan sampai 100%
            function simulateUpload(fileObj) {
                return new Promise((resolve) => {
                    let progress = 0;
                    fileObj.status.textContent = 'Uploading: 0%';

                    const interval = setInterval(() => {
                        progress += Math.floor(Math.random() * 10) + 5; // tambah progress random
                        if (progress > 100) progress = 100;

                        fileObj.progressFill.style.width = progress + '%';
                        fileObj.status.textContent = `Uploading: ${progress}%`;

                        if (progress === 100) {
                            clearInterval(interval);
                            fileObj.status.textContent = 'Upload complete (simulated)';
                            fileObj.status.classList.add('success');
                            resolve();
                        }
                    }, 300);
                });
            }

            function handleFiles(event) {
                const files = event.target.files;

                for (const file of files) {
                    if (file.type !== "application/pdf") {
                        alert('Only PDF files allowed!');
                        continue;
                    }

                    // Create file item element
                    const fileItem = document.createElement('div');
                    fileItem.classList.add('file-item-pdf');

                    fileItem.innerHTML = `
                <div class="file-top-pdf">
                    <div>
                        <div class="file-name-pdf">${file.name}</div>
                        <div class="file-size-pdf">${(file.size / 1024 / 1024).toFixed(2)} MB</div>
                    </div>
                    <div>
                        <button type="button" class="icon-btn-pdf remove-btn">➖</button>
                    </div>
                </div>
                <div class="progress-bar-pdf">
                    <div class="progress-fill-pdf"></div>
                </div>
                <div class="file-status-pdf">Ready to upload</div>
            `;

                    fileList.appendChild(fileItem);

                    const fileObj = {
                        file: file,
                        fileItem: fileItem,
                        progressFill: fileItem.querySelector('.progress-fill-pdf'),
                        status: fileItem.querySelector('.file-status-pdf'),
                        removeBtn: fileItem.querySelector('.remove-btn'),
                        uploaded: false
                    };

                    filesToUpload.push(fileObj);

                    fileObj.removeBtn.addEventListener('click', () => {
                        fileObj.fileItem.remove();
                        filesToUpload = filesToUpload.filter(f => f !== fileObj);
                    });

                    simulateUpload(fileObj).then(() => {
                        fileObj.uploaded = true;

                        // Buat tombol View setelah upload selesai
                        const viewBtn = document.createElement('button');
                        viewBtn.type = 'button'; // supaya tidak submit form/reload
                        viewBtn.textContent = 'View PDF';
                        viewBtn.classList.add('view-btn-pdf');
                        fileObj.fileItem.querySelector('.file-top-pdf > div:last-child').appendChild(
                            viewBtn);

                        viewBtn.addEventListener('click', () => {
                            const fileURL = URL.createObjectURL(fileObj.file);
                            window.open(fileURL, '_blank'); // buka di tab baru
                        });
                    });
                }
            }

            fileInput.addEventListener('change', handleFiles);

            // Drag & drop support
            const uploadBox = document.querySelector('.upload-box-pdf');
            uploadBox.addEventListener('dragover', e => {
                e.preventDefault();
                uploadBox.style.borderColor = '#337ab7';
            });
            uploadBox.addEventListener('dragleave', e => {
                e.preventDefault();
                uploadBox.style.borderColor = '#ccc';
            });
            uploadBox.addEventListener('drop', e => {
                e.preventDefault();
                uploadBox.style.borderColor = '#ccc';

                const dt = e.dataTransfer;
                const files = dt.files;
                fileInput.files = files;

                handleFiles({
                    target: {
                        files
                    }
                });
            });
        });
    </script>

    <!--------- end ----------->

    <!-------------- menggunakan converter --------------------->
    {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {
            let filesToUpload = [];

            function handleFiles(event) {
                const files = event.target.files;
                const fileList = document.getElementById("fileList");

                for (let file of files) {
                    const fileItem = document.createElement("div");
                    fileItem.classList.add("file-item");

                    fileItem.innerHTML = `
                    <div class="file-top">
                        <div>
                            <div class="file-name">${file.name}</div>
                            <div class="file-size">${(file.size / 1024 / 1024).toFixed(1)} MB</div>
                        </div>
                        <div>
                            <button class="icon-btn remove-btn">➖</button>
                        </div>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill"></div>
                    </div>
                    <div class="file-status">Ready to upload</div>
                `;

                    fileList.appendChild(fileItem);

                    const fileObj = {
                        file: file,
                        fileItem: fileItem,
                        progressFill: fileItem.querySelector(".progress-fill"),
                        status: fileItem.querySelector(".file-status"),
                        removeBtn: fileItem.querySelector(".remove-btn"),
                        uploaded: false
                    };

                    filesToUpload.push(fileObj);

                    fileObj.removeBtn.addEventListener("click", () => {
                        fileObj.fileItem.remove();
                        filesToUpload = filesToUpload.filter(f => f !== fileObj);
                    });

                    // Upload langsung
                    uploadFile(fileObj).then(() => {
                        fileObj.uploaded = true;
                    }).catch(err => {
                        console.error('Upload gagal', err);
                    });
                }
            }

            const fileInput = document.getElementById("fileInput");
            if (fileInput) {
                fileInput.addEventListener("change", handleFiles);
            } else {
                console.error('Element #fileInput tidak ditemukan di DOM');
            }

            function uploadFile(fileObj) {
                return new Promise((resolve, reject) => {
                    const formData = new FormData();
                    formData.append('ppt_file', fileObj.file);

                    const xhr = new XMLHttpRequest();
                    xhr.open('POST', "{{ route('upload.ppt', ['slug' => request()->route('slug')]) }}");
                    xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');

                    xhr.upload.onprogress = function(e) {
                        if (e.lengthComputable) {
                            const percent = (e.loaded / e.total) * 100;
                            fileObj.progressFill.style.width = percent + "%";
                            fileObj.status.textContent = `Uploading: ${Math.floor(percent)}%`;
                        }
                    };

                    xhr.onload = function() {
                        if (xhr.status >= 200 && xhr.status < 300) {
                            fileObj.progressFill.style.width = "100%";
                            fileObj.status.textContent = "File uploaded and converted successfully";
                            fileObj.status.classList.add("success");
                            fileObj.removeBtn.textContent = "🗑";

                            const res = JSON.parse(xhr.responseText);
                            const pdfFile = res.pdf_temp_file; // nama file PDF dari backend

                            // Buat tombol View
                            const viewBtn = document.createElement('button');
                            viewBtn.textContent = 'View';
                            viewBtn.classList.add('view-btn');
                            fileObj.fileItem.querySelector('.file-top > div:last-child').appendChild(
                                viewBtn);

                            // Event klik tombol View untuk buka modal
                            viewBtn.addEventListener('click', () => {
                                const modal = document.getElementById('pdfModal');
                                const iframe = document.getElementById('pdfPreviewFrame');

                                iframe.src = `/preview-pdf/${encodeURIComponent(pdfFile)}`;
                                modal.style.display = 'flex';
                            });

                            resolve(res);
                        } else {
                            fileObj.status.textContent = `Failed: ${xhr.statusText}`;
                            fileObj.status.classList.add("error");
                            reject(xhr.responseText);
                        }
                    };

                    xhr.onerror = function() {
                        fileObj.status.textContent = "Upload error";
                        fileObj.status.classList.add("error");
                        reject('Upload error');
                    };

                    xhr.send(formData);
                });
            }

            // Tutup modal
            // document.getElementById('closePdfModal').addEventListener('click', () => {
            //     const modal = document.getElementById('pdfModal');
            //     const iframe = document.getElementById('pdfPreviewFrame');

            //     iframe.src = '';
            //     modal.style.display = 'none';
            // });
        });
    </script> --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let filesToUpload = [];

            function handleFiles(event) {
                const files = event.target.files;
                const fileList = document.getElementById("fileList");

                for (let file of files) {
                    const fileItem = document.createElement("div");
                    fileItem.classList.add("file-item");

                    fileItem.innerHTML = `
                <div class="file-top">
                    <div>
                        <div class="file-name">${file.name}</div>
                        <div class="file-size">${(file.size / 1024 / 1024).toFixed(1)} MB</div>
                    </div>
                    <div>
                        <button class="icon-btn remove-btn">➖</button>
                    </div>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill"></div>
                </div>
                <div class="file-status">Ready to upload</div>
            `;

                    fileList.appendChild(fileItem);

                    const fileObj = {
                        file: file,
                        fileItem: fileItem,
                        progressFill: fileItem.querySelector(".progress-fill"),
                        status: fileItem.querySelector(".file-status"),
                        removeBtn: fileItem.querySelector(".remove-btn"),
                        uploaded: false
                    };

                    filesToUpload.push(fileObj);

                    fileObj.removeBtn.addEventListener("click", () => {
                        fileObj.fileItem.remove();
                        filesToUpload = filesToUpload.filter(f => f !== fileObj);
                    });

                    // Upload langsung
                    uploadFile(fileObj).then(() => {
                        fileObj.uploaded = true;
                    }).catch(err => {
                        console.error('Upload gagal', err);
                    });
                }
            }

            const fileInput = document.getElementById("fileInput");
            if (fileInput) {
                fileInput.addEventListener("change", handleFiles);
            } else {
                console.error('Element #fileInput tidak ditemukan di DOM');
            }

            function uploadFile(fileObj) {
                return new Promise((resolve, reject) => {
                    const formData = new FormData();
                    formData.append('ppt_file', fileObj.file);

                    const xhr = new XMLHttpRequest();
                    xhr.open('POST', "{{ route('upload.ppt', ['slug' => request()->route('slug')]) }}");
                    xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');

                    xhr.upload.onprogress = function(e) {
                        if (e.lengthComputable) {
                            const percent = (e.loaded / e.total) * 100;
                            fileObj.progressFill.style.width = percent + "%";
                            fileObj.status.textContent = `Uploading: ${Math.floor(percent)}%`;
                        }
                    };

                    xhr.onload = function() {
                        if (xhr.status >= 200 && xhr.status < 300) {
                            fileObj.progressFill.style.width = "100%";
                            fileObj.status.textContent = "File uploaded and converted successfully";
                            fileObj.status.classList.add("success");
                            fileObj.removeBtn.textContent = "🗑";

                            const res = JSON.parse(xhr.responseText);
                            const pdfFile = res.pdf_temp_file; // nama file PDF dari backend

                            // Buat tombol View
                            const viewBtn = document.createElement('button');
                            viewBtn.textContent = 'View';
                            viewBtn.classList.add('view-btn');
                            fileObj.fileItem.querySelector('.file-top > div:last-child').appendChild(
                                viewBtn);

                            viewBtn.addEventListener('click', () => {
                                const pdfUrl = `/preview-pdf/${encodeURIComponent(pdfFile)}`;

                                // Tampilkan di iframe di halaman
                                const iframe = document.getElementById('pdfPreviewFrame');
                                iframe.src = pdfUrl;
                                iframe.style.display = 'block'; // pastikan iframe tampil

                                // Buka di tab baru
                                window.open(pdfUrl, '_blank');
                            });

                            resolve(res);
                        } else {
                            fileObj.status.textContent = `Failed: ${xhr.statusText}`;
                            fileObj.status.classList.add("error");
                            reject(xhr.responseText);
                        }
                    };

                    xhr.onerror = function() {
                        fileObj.status.textContent = "Upload error";
                        fileObj.status.classList.add("error");
                        reject('Upload error');
                    };

                    xhr.send(formData);
                });
            }
        });
    </script>

    <!--------- end ----------->
@endpush
