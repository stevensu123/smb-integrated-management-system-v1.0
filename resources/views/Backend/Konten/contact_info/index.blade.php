@extends('layouts.app')
@section('page_title', 'Contact Information')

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

                {{-- EMAIL --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="text" id="emailInput" name="email" class="form-control"
                        value="{{ $contact->email ?? '' }}">
                </div>

                {{-- NO WHATSAPP --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Whatsapp</label>
                    <input type="text" id="whatsappInput" name="whatsapp" class="form-control"
                        value="{{ $contact->whatsapp ?? '' }}">
                </div>

                {{-- ALAMAT --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat</label>
                    <input type="text" id="alamatInput" name="alamat" class="form-control"
                        value="{{ $contact->alamat ?? '' }}">
                </div>

                <div class="row">
                    @foreach (['facebook', 'twitter', 'linkedin', 'instagram'] as $social)
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">{{ ucfirst($social) }}</label>

                            <input type="url" id="{{ $social }}Input" name="{{ $social }}"
                                class="form-control" value="{{ $contact->$social ?? '' }}">

                            <div class="form-check form-switch mt-1">
                                <input class="form-check-input" type="checkbox" id="{{ $social }}Toggle"
                                    name="{{ $social }}_active" value="1"
                                      {{ (int) ($contact->{$social . '_active'} ?? 0) === 1 ? 'checked' : '' }}>

                                <label class="form-check-label">
                                    Aktifkan {{ ucfirst($social) }}
                                </label>
                            </div>
                        </div>
                    @endforeach

                </div>

                {{-- ACTION --}}
                <div class="d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-light">Reset</button>
                    <button type="button" id="submitContact" class="btn btn-primary">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>


@endsection

@push('scripts')
    <script>
        /* ================= Settings ================= */

        const submitBtn = document.getElementById("submitContact");

        /* ================= Submit ================= */
        submitBtn.addEventListener("click", async (event) => {
            event.preventDefault();

            const payload = {
                email: document.getElementById("emailInput").value || null,
                whatsapp: document.getElementById("whatsappInput").value || null,
                alamat: document.getElementById("alamatInput").value || null,

                facebook: document.getElementById("facebookInput").value || null,
                twitter: document.getElementById("twitterInput").value || null,
                linkedin: document.getElementById("linkedinInput").value || null,
                instagram: document.getElementById("instagramInput").value || null,
            };

            try {
                const res = await fetch("{{ route('contact_information.store', ['slug' => request()->route('slug')]) }}", {
                    method: "POST",
                    headers: {
                         "Content-Type": "application/json",   // wajib JSON
                "Accept": "application/json",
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
            } catch (err) {
                console.error(err);
            }
        });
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

                    fetch("{{ route('contact_info.toggle', ['slug' => request()->route('slug')]) }}", {
                            method: "POST",
                            headers: {
                                // Jangan pakai Content-Type JSON, biarkan browser set otomatis
                                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                                "Accept": "application/json"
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
        echo.channel('contactInformation')
            .listen('.contactInformation.updated', (e) => {
                console.log("📣 Event contactInformation.updated diterima:", e);

                toastr.info('About Us diperbarui oleh admin lain', '', {
                    positionClass: 'toast-bottom-right',
                    timeOut: 10000,
                    closeButton: true,
                    progressBar: true
                });

                // Update semua input field
                Object.entries(e).forEach(([key, value]) => {

                    const field = document.querySelector(`[name="${key}"]`);
                    if (!field) return;

                    if (field.type === 'checkbox') {
                        field.checked = !!Number(value);
                    } else {
                        if (field.value !== value) {
                            field.value = value;
                            field.classList.add('border-warning');
                            setTimeout(() => field.classList.remove('border-warning'), 1200);
                        }
                    }
                });
            });
    </script>
@endpush
