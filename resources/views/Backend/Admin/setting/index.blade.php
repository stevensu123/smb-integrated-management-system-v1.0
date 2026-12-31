@extends('layouts.app')

@section('content')
    <style>
        :root {
            --switch-width: 48px;
            --switch-height: 24px;
            --switch-padding: 2px;

            --switch-color-off: #f44336;
            /* merah */
            --switch-color-on: #4caf50;
            /* hijau */
            --switch-knob: #fff;
            --transition-speed: 0.3s;
        }

        fieldset.preferences {
            padding: 1em;
            margin-block: 2em;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        .preferences .legend {
            padding: 0.5em 1em;
            background-color: #f2f2f2;
            border-radius: 9999px;
            font-weight: 500;
            color: #111;
        }

        .switch-container {
            padding: 1em;
            width: min(14em, 100%);
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            row-gap: 1em;
            cursor: pointer;
            border-radius: 8px;
        }

        .switch-container:hover,
        .switch-container:has(input:focus),
        .switch-container:has(input:focus-visible) {
            outline: 2px solid #ccc;
        }

        .label {
            margin-right: 1em;
            color: #111;
        }

        .switch {
            position: relative;
            width: var(--switch-width);
            height: var(--switch-height);
            margin-right: 0.5em;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        /* Background track */
        .slider {
            position: absolute;
            inset: 0;
            background-color: var(--switch-color-off);
            border-radius: 9999px;
            cursor: pointer;
            transition: background-color var(--transition-speed);
        }

        /* Knob/bulatnya */
        .slider::before {
            content: "";
            position: absolute;
            height: calc(var(--switch-height) - var(--switch-padding) * 2);
            width: calc(var(--switch-height) - var(--switch-padding) * 2);
            left: var(--switch-padding);
            top: var(--switch-padding);
            background-color: var(--switch-knob);
            border-radius: 50%;
            transition: transform var(--transition-speed);
        }

        /* ON - checked state */
        .switch input:checked+.slider {
            background-color: var(--switch-color-on);
        }

        .switch input:checked+.slider::before {
            transform: translateX(calc(var(--switch-width) - var(--switch-height)));
        }

        .switch-status {
            color: #111;
            opacity: 0.85;
            font-weight: 500;
        }
    </style>
    <div class="row g-4 mb-4">
        <!-- /.col -->
        <div class="col-md-3">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title">Collapsable</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                            <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                            <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                        </button>
                    </div>
                    <!-- /.card-tools -->
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <fieldset class="preferences mt-4">
                        <legend class="legend">Notifikasi</legend>
                        <label for="switch-toggle" title="Aktifkan kirim WhatsApp saat siswa ditambahkan"
                            class="switch-container d-flex align-items-center gap-2">
                            <span id="switch-label" class="label">Kirim WhatsApp saat siswa ditambahkan</span>

                            <div class="switch">
                                <input id="switch-toggle" type="checkbox" role="switch" aria-labelledby="switch-label"
                                    {{ \App\Models\Setting::get('whatsapp_on_siswa_insert') ? 'checked' : '' }} />
                                <span class="slider"></span>
                            </div>

                            <span id="switch-status" class="switch-status" aria-hidden="true">
                                {{ \App\Models\Setting::get('whatsapp_on_siswa_insert') ? 'ON' : 'OFF' }}
                            </span>
                        </label>
                    </fieldset>
                    <fieldset class="preferences mt-4">
                        <legend class="legend">Converter PDF</legend>
                        <label for="switch-converter" title="Aktifkan fitur upload dengan converter"
                            class="switch-container d-flex align-items-center gap-2">
                            <span id="converter-label" class="label">Aktifkan Upload with Converter</span>

                            <div class="switch">
                                <input id="switch-converter" type="checkbox" role="switch"
                                    aria-labelledby="converter-label"
                                    {{ \App\Models\Setting::get('converter_pdf_status') ? 'checked' : '' }} />
                                <span class="slider"></span>
                            </div>

                            <span id="converter-status" class="switch-status" aria-hidden="true">
                                {{ \App\Models\Setting::get('converter_pdf_status') ? 'ON' : 'OFF' }}
                            </span>
                        </label>
                    </fieldset>

                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
        <!-- /.col -->

        <!-- /.col -->

        <!-- /.col -->
    </div>
@endsection
@push('scripts')

    <script>
        document.getElementById('switch-toggle').addEventListener('change', function() {
            let isChecked = this.checked;

            fetch("{{ route('settings.toggle-wa', ['slug' => request()->route('slug')]) }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        status: isChecked
                    })
                })
                .then(response => response.json())
                .then(data => {
                    const statusText = document.getElementById('switch-status');
                    statusText.textContent = isChecked ? 'ON' : 'OFF';
                })
                .catch(error => {
                    alert("Gagal mengubah pengaturan.");
                    console.error(error);
                });
        });
    </script>
    <script>
        const converterToggle = document.getElementById('switch-converter');
        const uploadBox = document.getElementById('uploadWithConverter');

        function updateUploadBoxVisibility(isChecked) {
            if (uploadBox) {
                uploadBox.style.display = isChecked ? 'block' : 'none';
            }
        }

        // Saat halaman load, cek status awal
        updateUploadBoxVisibility(converterToggle.checked);

        // Saat toggle berubah
        converterToggle.addEventListener('change', function() {
            let isChecked = this.checked;

            // Kirim ke server
            fetch("{{ route('settings.toggle-converter', ['slug' => request()->route('slug')]) }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        status: isChecked
                    })
                })
                .then(res => res.json())
                .then(data => {
                    document.getElementById('converter-status').textContent = isChecked ? 'ON' : 'OFF';
                    updateUploadBoxVisibility(isChecked);
                })
                .catch(err => console.error(err));
        });
    </script>
    @if (session('status'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('status') }}',
                confirmButtonText: 'OK'
            });
        </script>
    @endif
@endpush
