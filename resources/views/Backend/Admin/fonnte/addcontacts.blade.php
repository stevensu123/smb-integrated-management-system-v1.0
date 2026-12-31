@extends('layouts.app')

@section('content')
    <div class="card card-info card-outline mb-4">
        <div class="card-header">
            <h5 class="mb-0">📱 Device WhatsApp (Fonnte)</h5>
        </div>
        <div class="card-body">
            {{-- DEVICE --}}
            <div class="mb-3">
                <label>Device</label>
                <input type="text" class="form-control" value="{{ $device->device_number }} ({{ $device->name ?? '-' }})"
                    readonly>
            </div>
            <hr>
            {{-- TABS --}}
            <ul class="nav nav-tabs" id="contactTab">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#manualTab">
                        Manual
                    </button>
                </li>

                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#importTab">
                        Import CSV
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#studentTab" type="button">
                        Import Data Siswa
                    </button>
                </li>

            </ul>
            <div class="tab-content mt-3">
                {{-- MANUAL --}}
                <div class="tab-pane fade show active" id="manualTab">

                    <form method="POST" action="{{ route('fonnte.contacts.store', ['slug' => request()->route('slug')]) }}">
                        @csrf

                        <input type="hidden" name="device_id" value="{{ $device->id }}">

                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Number</label>
                            <input type="text" name="number" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Type Contact</label>

                            <select name="type" class="form-select">

                                <option value="contact">Contact</option>
                                <option value="calon_siswa">Calon Siswa</option>
                                <option value="orangtua_siswa">Orang Tua Siswa</option>


                            </select>

                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-primary">
                                Save Contact
                            </button>
                            <a href="{{ route('devices.index', ['slug' => request()->route('slug')]) }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>

                </div>
                {{-- IMPORT --}}
                <div class="tab-pane fade" id="importTab">

                    <form method="POST" action="{{ route('fonnte.contacts.import', ['slug' => request()->route('slug')]) }}" enctype="multipart/form-data">

                        @csrf

                        <input type="hidden" name="device_id" value="{{ $device->id }}">

                        <div class="mb-3">
                            <label>Upload CSV / Excel</label>

                            <input type="file" name="file" class="form-control" accept=".csv,.xlsx" required>

                        </div>

                        <button class="btn btn-success">
                            Import CSV
                        </button>

                    </form>

                </div>
                {{-- IMPORT DATA SISWA --}}
                <div class="tab-pane fade" id="studentTab">

                    <form method="POST" action="{{ route('fonnte.contacts.import.selected', ['slug' => request()->route('slug')]) }}" id="studentImportForm">
                        @csrf

                        <input type="hidden" name="device_id" value="{{ $device->id }}">

                        <button type="button" class="btn btn-primary mb-3" onclick="openStudentModal()">
                            Lihat Kontak Orang Tua Siswa
                        </button>

                        <div id="selectedPreview" class="mb-3"></div>

                        <button class="btn btn-warning">
                            Import Selected
                        </button>

                    </form>

                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="studentModal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Daftar Siswa</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="studentList"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="parentModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Pilih Nomor Orang Tua</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="parentContent">
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const deviceSelect = document.getElementById('deviceSelect');

        if (deviceSelect) {
            const manualDevice = document.getElementById('manualDevice');
            const importDevice = document.getElementById('importDevice');

            function syncDevice() {
                manualDevice.value = deviceSelect.value;
                importDevice.value = deviceSelect.value;
            }

            deviceSelect.addEventListener('change', syncDevice);
            syncDevice();
        }
    </script>
    <script>
        let selectedNumbers = [];

        function isStudentSelected(studentName) {
            return selectedNumbers.some(n => n.student === studentName);
        }

        function isParentSelected(student, type) {
            return selectedNumbers.some(
                n => n.student === student && n.type === type
            );
        }

        function isStudentFullySelected(student) {
            let father = isParentSelected(student, 'Ayah');
            let mother = isParentSelected(student, 'Ibu');

            return father && mother;
        }

        function openStudentModal() {
            fetch("{{ route('fonnte.contacts.students.list', ['slug' => request()->route('slug')]) }}")
                .then(res => res.json())
                .then(data => {

                    let html = '<ul class="list-group">';

                    data.data.forEach(student => {

                        let disabled = '';
                        let onclick = `openParentModal(${student.id}, '${student.nama}')`;

                        if (isStudentFullySelected(student.nama)) {
                            disabled = 'disabled';
                            onclick = `showAlreadySelectedAlert()`;
                        }

                        html += `
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            ${student.nama}

                            <button class="btn btn-sm btn-primary"
                                ${disabled}
                                onclick="${onclick}">
                                Pilih Nomor
                            </button>
                        </li>
                    `;
                    });

                    html += '</ul>';

                    document.getElementById('studentList').innerHTML = html;

                    new bootstrap.Modal(
                        document.getElementById('studentModal')
                    ).show();

                });
        }

        function showAlreadySelectedAlert() {
            Swal.fire({
                icon: 'warning',
                title: 'Data sudah ada',
                text: 'Silahkan hapus nomor ayah / ibu terlebih dahulu'
            });
        }

        function openParentModal(id, studentName) {
            let urlTemplate = "{{ route('fonnte.contacts.students.detail', ['slug' => request()->route('slug'), 'id' => ':id']) }}";
            let url = urlTemplate.replace(':id', id);

            fetch(url)
                .then(res => res.json())
                .then(student => {

                    const detail = student.details || {};
                    let html = '';

                    let fatherChecked = isParentSelected(studentName, 'Ayah') ? 'checked' : '';
                    let motherChecked = isParentSelected(studentName, 'Ibu') ? 'checked' : '';

                    html += `<div class="container-fluid">`;

                    // ===== AYAH =====
                    if (detail.nohp_ayah) {
                        html += `
                <div class="card mb-3 shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="fw-bold text-primary mb-2">👨 Ayah</h6>
                        <table class="table table-sm mb-2">
                            <tr>
                                <td width="80">Nama</td>
                                <td>: ${detail.nama_ayah ?? '-'}</td>
                            </tr>
                            <tr>
                                <td>Nomor</td>
                                <td>: ${detail.nohp_ayah}</td>
                            </tr>
                        </table>
                        <div class="form-check">
                            <input class="form-check-input parent-checkbox"
                                type="checkbox"
                                value="${detail.nohp_ayah}"
                                data-name="${detail.nama_ayah ?? 'Ayah'}"
                                data-type="Ayah"
                                data-student="${student.nama}"
                                    ${fatherChecked}>
                            <label class="form-check-label">
                                Pilih Nomor Ayah
                            </label>
                        </div>
                    </div>
                </div>
            `;
                    }

                    // ===== IBU =====
                    if (detail.nohp_ibu) {
                        html += `
                <div class="card mb-3 shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="fw-bold text-danger mb-2">👩 Ibu</h6>
                        <table class="table table-sm mb-2">
                            <tr>
                                <td width="80">Nama</td>
                                <td>: ${detail.nama_ibu ?? '-'}</td>
                            </tr>
                            <tr>
                                <td>Nomor</td>
                                <td>: ${detail.nohp_ibu}</td>
                            </tr>
                        </table>
                        <div class="form-check">
                            <input class="form-check-input parent-checkbox"
                                type="checkbox"
                                value="${detail.nohp_ibu}"
                                  data-name="${detail.nama_ibu ?? 'Ibu'}"
                                    data-type="Ibu"
                                    data-student="${student.nama}" 
                                      ${motherChecked}>
                            <label class="form-check-label">
                                Pilih Nomor Ibu
                            </label>
                        </div>
                    </div>
                </div>
            `;
                    }

                    if (!detail.nohp_ayah && !detail.nohp_ibu) {
                        html += `
                <div class="alert alert-warning">
                    Nomor orang tua tidak tersedia.
                </div>
            `;
                    }

                    html += `
            <button class="btn btn-success w-100 mt-2"
                onclick="addNumbers()">
                Tambahkan
            </button>
        `;

                    html += `</div>`;

                    document.getElementById('parentContent').innerHTML = html;

                    new bootstrap.Modal(
                        document.getElementById('parentModal')
                    ).show();
                })
                .catch(err => {
                    console.error(err);
                    alert('Gagal mengambil data siswa');
                });
        }

        function addNumbers() {
            const checkboxes =
                document.querySelectorAll(
                    '#parentModal input[type=checkbox]'
                );

            checkboxes.forEach(cb => {

                let student = cb.dataset.student;
                let type = cb.dataset.type;
                let name = cb.dataset.name;
                let number = cb.value;

                if (cb.checked) {
                    if (!isParentSelected(student, type)) {
                        selectedNumbers.push({
                            student: student,
                            type: type,
                            name: name,
                            number: number
                        });
                    }
                } else {
                    selectedNumbers = selectedNumbers.filter(
                        n => !(n.student === student && n.type === type)
                    );
                }

            });

            renderPreview();

            bootstrap.Modal.getInstance(
                document.getElementById('parentModal')
            ).hide();

            // tutup modal daftar siswa juga
            bootstrap.Modal.getInstance(
                document.getElementById('studentModal')
            ).hide();
        }

        function renderPreview() {
            let grouped = {};

            // group by nama siswa
            selectedNumbers.forEach(n => {

                if (!grouped[n.student]) {
                    grouped[n.student] = [];
                }

                grouped[n.student].push(n);

            });

            let html = '';

            Object.keys(grouped).forEach(student => {

                html += `
            <div class="card mb-2">
                <div class="card-body p-2">
                    <strong>${student}</strong>
        `;

                grouped[student].forEach(parent => {

                    html += `
                <div class="d-flex justify-content-between mt-1">

                    <div>
                        ${parent.type} : ${parent.name} <br>
                        <small class="text-muted">${parent.number}</small>
                    </div>

                    <button class="btn btn-sm btn-danger"
                        onclick="removeNumber('${parent.number}')">
                        Hapus
                    </button>

                </div>
            `;

                });

                html += `
                </div>
            </div>
        `;

            });

            document.getElementById('selectedPreview').innerHTML = html;
        }

        function removeNumber(number) {
            selectedNumbers =
                selectedNumbers.filter(n => n.number !== number);

            renderPreview();
        }
        document.getElementById('studentImportForm')
            .addEventListener('submit', function() {

                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'students';
                input.value = JSON.stringify(selectedNumbers);

                this.appendChild(input);
            });
    </script>
@endpush
