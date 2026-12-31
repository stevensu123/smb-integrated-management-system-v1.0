@extends('layouts.app')
@section('page_title', 'Assing Siswa Ke Jadwa ')
@section('breadcrumbs')
    {{ Breadcrumbs::render('assign_siswa', $jadwal) }}
@endsection
@section('content')
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.4.1/css/all.css"
        integrity="sha384-5sAR7xN1Nv6T6+dT2mhtzEpVJvfS3NScPQTrOxhwjIuvcA67KV2R5Jz6kr4abQsz" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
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

        .number-width {
            width: 30px;
            display: inline-block;
        }

        .list-group-item {
            min-height: 48px;
            padding-top: 10px;
            padding-bottom: 10px;
        }

        .border-vertical {
            border-left: 2px solid #ccc;
        }

        .scrollable-list {
            max-height: 400px;
            overflow-y: auto;
        }
    </style>
    <div class="card card-info card-outline mb-4">
        <!--begin::Header-->
        <div class="card-header">
            <div class="card-title">Form Tambah Assign Siswa</div>
            <a href="{{ route('jadwal.index', ['slug' => request()->route('slug')]) }}" class="btn btn-secondary btn-sm float-end">Back</a>
        </div>
        <!--end::Header-->
        <!--begin::Form-->
        <div class="row p-3">
            <div class="mb-3">
                <strong>Guru:</strong> {{ $jadwal->guru->nama }}<br>
                <strong>Kelas:</strong> {{ $jadwal->kelas->nama_kelas }}<br>
                <strong>Mapel:</strong> {{ $jadwal->mapel->nama_mapel }}<br>
                <strong>Sesi:</strong> {{ $jadwal->sesi->nama }} ({{ $jadwal->sesi->jam_mulai }} -
                {{ $jadwal->sesi->jam_selesai }})
            </div>
            <form method="POST" action="{{ route('jadwal.assignsiswa.store', ['slug' => request()->route('slug'), 'id' => $jadwal->id]) }}">
                @csrf
                <div class="row p-3">
                    <!-- Available Siswa -->
                    <div class="d-flex justify-content-between align-items-start border rounded p-3"
                        style="min-height: 400px;">
                        <div class="w-100 me-3">
                            <h5>Available Siswa</h5>
                            <ul class="list-group" id="availableSiswa">
                                @forelse ($siswaAvailable as $index => $siswa)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <div class="d-flex gap-3 align-items-center">
                                            <span class="fw-bold">{{ $index + 1 }}.</span>
                                            <span>{{ $siswa->nama }}</span>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-success assignSiswa"
                                            data-id="{{ $siswa->id }}" data-nama="{{ $siswa->nama }}">
                                            Assign
                                        </button>
                                    </li>
                                @empty
                                    <li class="list-group-item text-muted text-center">Tidak ada siswa yang tersedia di
                                        kelas ini.</li>
                                @endforelse
                            </ul>
                        </div>
                        {{-- Garis Vertikal --}}
                        <div class="border-end" style="height: 100%; width: 1px;"></div>
                        <!-- Assigned Siswa -->
                        <div class="w-100 ms-3">
                            <h5>Assigned Siswa</h5>
                            <ul class="list-group" id="assignedSiswa">
                                @forelse ($jadwal->siswa as $siswa)
                                    <li class="list-group-item d-flex justify-content-between align-items-center"
                                        id="siswa-item-{{ $siswa->id }}">
                                        <div class="d-flex gap-3 align-items-center">
                                            <span class="fw-bold number-width text-end">{{ $loop->iteration }}.</span>
                                            <span>{{ $siswa->nama }}</span>
                                        </div>
                                        <button class="btn btn-sm btn-danger btn-unassign"
                                            data-jadwal="{{ $jadwal->id }}" data-siswa="{{ $siswa->id }}">
                                            Unassign
                                        </button>
                                    </li>
                                @empty
                                    <li class="list-group-item text-muted text-center">Belum ada siswa yang di-assign.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <button class="btn btn-primary" type="submit">Simpan</button>
                    <a href="{{ route('jadwal.index', ['slug' => request()->route('slug')]) }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal -->
    <!-- Modal -->
    <!-- Modal -->
    <div class="modal fade" id="siswaModal" tabindex="-1" aria-labelledby="siswaModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="siswaModalLabel">Daftar Siswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul id="siswaList" class="list-group"></ul>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.body.addEventListener('click', function(e) {
                if (e.target.classList.contains('showSiswaModal')) {
                    console.log('TOMBOL DIKLIK');

                    // lanjutkan sisanya kalau muncul di console
                    const siswaData = e.target.getAttribute('data-siswas');
                    console.log("Isi data-siswas:", siswaData);

                    let siswaList = [];

                    try {
                        siswaList = JSON.parse(siswaData);
                    } catch (error) {
                        console.error('Gagal parse data siswa JSON:', error);
                        return;
                    }

                    const siswaListContainer = document.getElementById('siswaList');
                    siswaListContainer.innerHTML = '';

                    if (siswaList.length > 0) {
                        siswaList.forEach(function(nama) {
                            const li = document.createElement('li');
                            li.className = 'list-group-item';
                            li.textContent = nama;
                            siswaListContainer.appendChild(li);
                        });
                    } else {
                        siswaListContainer.innerHTML =
                            '<li class="list-group-item text-muted">Tidak ada siswa.</li>';
                    }

                    const modalEl = document.getElementById('siswaModal');
                    const modal = new bootstrap.Modal(modalEl);
                    modal.show();
                }
            });
        });
    </script>
    <script>
        // format: { kelas_id: [ {id, nama}, ... ] }
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('assignSiswa')) {
                const siswaId = e.target.dataset.id;
                const siswaNama = e.target.dataset.nama;

                // Hapus dari daftar available
                e.target.closest('li').remove();

                const assignedList = document.getElementById('assignedSiswa');

                // Jika list masih kosong, hapus placeholder
                const kosong = assignedList.querySelector('.text-muted');
                if (kosong) kosong.remove();

                const li = document.createElement('li');
                li.className = 'list-group-item d-flex justify-content-between align-items-center';
                li.innerHTML = `
                <div>${siswaNama}</div>
                <div>
                    <input type="hidden" name="siswa_ids[]" value="${siswaId}">
                    <button type="button" class="btn btn-sm btn-danger removeSiswa">Hapus</button>
                </div>
            `;
                assignedList.appendChild(li);
            }

            if (e.target.classList.contains('removeSiswa')) {
                e.target.closest('li').remove();

                const assignedList = document.getElementById('assignedSiswa');
                if (assignedList.children.length === 0) {
                    assignedList.innerHTML =
                        '<li class="list-group-item text-muted text-center">Belum ada siswa yang di-assign.</li>';
                }
            }
        });
    </script>
    <script>
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('btn-unassign')) {
                e.preventDefault();

                const siswaId = e.target.getAttribute('data-siswa');
                const jadwalId = e.target.getAttribute('data-jadwal');
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                if (!confirm('Yakin ingin unassign siswa ini?')) return;

                fetch(`${@json(url(request()->route('slug') . '/jadwal'))}/${jadwalId}/unassign-siswa/${siswaId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': token,
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Gagal unassign');
                        // Hapus dari tampilan
                        document.getElementById(`siswa-item-${siswaId}`).remove();
                    })
                    .catch(error => {
                        alert('Terjadi kesalahan: ' + error.message);
                    });
            }
        });
    </script>
@endpush
