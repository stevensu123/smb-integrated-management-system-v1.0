 @extends('layouts.app')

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
             color: #fff !important;
             border: 2px solid #0cd6f0;
         }

         ul.ks-cboxtags li input[type="checkbox"] {
             position: absolute;
             opacity: 0;
         }

         .choices__inner.is-valid {
             border: 1px solid #198754 !important;
             /* Bootstrap's green */
             padding-right: 2.5rem;
             /* Untuk beri ruang centang */
             background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23198754' class='bi bi-check' viewBox='0 0 16 16'%3e%3cpath d='M13.854 3.646a.5.5 0 0 1 0 .708l-7.5 7.5a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6 10.293l7.146-7.147a.5.5 0 0 1 .708 0z'/%3e%3c/svg%3e");
             background-repeat: no-repeat;
             background-position: right 0.75rem center;
             background-size: 1rem;
             border-radius: 0.375rem;
         }
     </style>
     <div class="card card-info card-outline mb-4">
         <!--begin::Header-->
         <div class="card-header">
             <div class="card-title">Form Tambah Siswa</div>
             <a href="{{ route('guru.index', ['slug' => request()->route('slug')]) }}" class="btn btn-secondary btn-sm float-end">Back</a>
         </div>
         <!--end::Header-->
         <!--begin::Form-->


         <form action="{{ route('guru.update', ['slug' => request()->route('slug'), 'guru' => $guru->id]) }}" method="POST" class="needs-validation" novalidate>
             @csrf
             @method('PUT')
             <div class="card-body">
                 <div class="container py-5">
                     <div class="row">
                         <div class="col-md-3">
                             <div id="sidebar" class="d-flex flex-column">
                                 <div class="sidebar-step active" data-step="0">
                                     <i class="bi bi-person-plus-fill"></i> Data Akun
                                     <br><small>Masukkan akun guru</small>
                                 </div>
                                 <div class="sidebar-step" data-step="1">
                                     <i class="bi bi-person-vcard-fill"></i> Data Pribadi
                                     <br><small>Isi identitas lengkap</small>
                                 </div>
                             </div>
                         </div>

                         <div class="col-md-9">
                             <div class="wizard-step active">
                                 <h5 class="mb-4">Edit Akun Guru</h5>
                                 <div class="row mb-3">
                                     <div class="col-md-6">
                                         <label for="username">Username</label>
                                         <input type="text" name="username"
                                             value="{{ old('username', $guru->user->username) }}"
                                             class="form-control required">
                                     </div>
                                     <div class="col-md-6">
                                         <label for="email">Email</label>
                                         <input type="email" name="email" value="{{ old('email', $guru->user->email) }}"
                                             class="form-control required">
                                     </div>
                                 </div>
                                 <div class="mb-3">
                                     <label for="password">Password (biarkan kosong jika tidak diubah)</label>
                                     <input type="password" name="password" class="form-control">
                                 </div>
                                 <div class="mb-3">
                                     <label for="password_confirmation">Konfirmasi Password</label>
                                     <input type="password" name="password_confirmation" class="form-control">
                                 </div>
                                 <button type="button" class="btn btn-danger" onclick="nextStep()">Next Step</button>
                             </div>

                             <div class="wizard-step">
                                 <h5 class="mb-4">Edit Data Pribadi Guru</h5>
                                 <div class="mb-3">
                                     <label for="nis">NIS</label>
                                     <input type="text" name="nis" value="{{ old('nis', $guru->nis) }}"
                                         class="form-control" readonly>
                                 </div>
                                 <div class="row mb-3">
                                     <div class="col-md-6">
                                         <label for="nama">Nama Lengkap</label>
                                         <input type="text" name="nama" value="{{ old('nama', $guru->nama) }}"
                                             class="form-control required">
                                     </div>
                                     <div class="col-md-6">
                                         <label for="tempat_lahir">Tempat Lahir</label>
                                         <input type="text" name="tempat_lahir"
                                             value="{{ old('tempat_lahir', $guru->tempat_lahir) }}"
                                             class="form-control required">
                                     </div>
                                 </div>
                                 <div class="row mb-3">
                                     <div class="col-md-6">
                                         <label for="tanggal_lahir">Tanggal Lahir</label>
                                         <input type="text" name="tanggal_lahir"
                                             value="{{ old('tanggal_lahir', $guru->tanggal_lahir) }}"
                                             class="form-control required" id="tanggal_lahir">
                                     </div>
                                     <div class="col-md-6">
                                         <label for="umur">Umur</label>
                                         <input type="number" name="umur" value="{{ old('umur', $guru->umur) }}"
                                             class="form-control" id="umur" readonly>
                                     </div>
                                 </div>
                                 <div class="row mb-3">
                                     <div class="col-md-6">
                                         <label for="nohp">No HP</label>
                                         <input type="text" name="nohp" value="{{ old('nohp', $guru->nohp) }}"
                                             class="form-control required">
                                     </div>
                                     <div class="col-md-6">
                                         <label for="alamat">Alamat</label>
                                         <textarea name="alamat" class="form-control required">{{ old('alamat', $guru->alamat) }}</textarea>
                                     </div>
                                 </div>
                                 <div class="mb-3">
                                     <label for="hobi">Hobi</label>
                                     <select id="choices-multiple-remove-button" name="hobi[]" multiple
                                         class="form-control required">
                                         <optgroup label="Olahraga dan Aktivitas Fisik" style="font-size: 16px">
                                             <option value="berenang "
                                                 {{ in_array('berenang', $guru->hobi ?? []) ? 'selected' : '' }}>Berenang
                                             </option>
                                             <option value="badminton"
                                                 {{ in_array('badminton', $guru->hobi ?? []) ? 'selected' : '' }}>Badminton
                                             </option>
                                             <option value="basket"
                                                 {{ in_array('basket', $guru->hobi ?? []) ? 'selected' : '' }}>Basket
                                             </option>
                                             <option value="jogging"
                                                 {{ in_array('jogging', $guru->hobi ?? []) ? 'selected' : '' }}>Jogging
                                             </option>
                                             <option value="pingpong"
                                                 {{ in_array('pingpong', $guru->hobi ?? []) ? 'selected' : '' }}>Ping Pong
                                             </option>
                                             <option value="sepak_bola"
                                                 {{ in_array('sepak_bola', $guru->hobi ?? []) ? 'selected' : '' }}>Sepak
                                                 Bola</option>
                                             <option value="mendaki_gunung"
                                                 {{ in_array('mendaki_gunung', $guru->hobi ?? []) ? 'selected' : '' }}>
                                                 Mendaki Gunung</option>
                                             <option value="yoga"
                                                 {{ in_array('yoga', $guru->hobi ?? []) ? 'selected' : '' }}>Yoga</option>
                                         </optgroup>
                                         <optgroup label="Musik dan Pertunjukan">
                                             <option value="bermain_alat_musik"
                                                 {{ in_array('bermain_alat_musik', $guru->hobi ?? []) ? 'selected' : '' }}>
                                                 Bermain Alat Musik</option>
                                             <option value="bermain_teater"
                                                 {{ in_array('bermain_teater', $guru->hobi ?? []) ? 'selected' : '' }}>
                                                 Bermain Teater</option>
                                             <option value="menari"
                                                 {{ in_array('menari', $guru->hobi ?? []) ? 'selected' : '' }}>Menari
                                             </option>
                                             <option value="menyanyi"
                                                 {{ in_array('menyanyi', $guru->hobi ?? []) ? 'selected' : '' }}>Menyanyi
                                             </option>
                                         </optgroup>
                                         <optgroup label="Literasi dan Pengetahuan">
                                             <option value="belajar_bahasa_asing"
                                                 {{ in_array('belajar_bahasa_asing', $guru->hobi ?? []) ? 'selected' : '' }}>
                                                 Belajar Bahasa Asing</option>
                                             <option value="membaca_buku"
                                                 {{ in_array('membaca_buku', $guru->hobi ?? []) ? 'selected' : '' }}>
                                                 Membaca Buku</option>
                                             <option value="menulis_cerita"
                                                 {{ in_array('menulis_cerita', $guru->hobi ?? []) ? 'selected' : '' }}>
                                                 Menulis Cerita</option>
                                             <option value="menulis_puisi"
                                                 {{ in_array('menulis_puisi', $guru->hobi ?? []) ? 'selected' : '' }}>
                                                 Menulis Puisi</option>
                                         </optgroup>
                                         <optgroup label="Gaya Hidup dan Sosial">
                                             <option value="blogging_vlogging"
                                                 {{ in_array('blogging_vlogging', $guru->hobi ?? []) ? 'selected' : '' }}>
                                                 Blogging atau Vlogging</option>
                                             <option value="fashion"
                                                 {{ in_array('fashion', $guru->hobi ?? []) ? 'selected' : '' }}>Fashion dan
                                                 Styling</option>
                                             <option value="travelling"
                                                 {{ in_array('travelling', $guru->hobi ?? []) ? 'selected' : '' }}>
                                                 Travelling</option>
                                         </optgroup>
                                         <!-- tambahkan hobi lainnya sesuai kebutuhan -->
                                     </select>
                                     <div class="valid-feedback">Hobi sudah benar!</div>
                                     <div class="invalid-feedback">Hobi wajib di isi.</div>
                                 </div>
                                 <div class="mb-3">
                                     <label for="pendidikan_terakhir">Pendidikan Terakhir</label>
                                     <input type="text" name="pendidikan_terakhir" id="pendidikan_terakhir"
                                         value="{{ old('pendidikan_terakhir', $guru->pendidikan_terakhir) }}"
                                         class="form-control" readonly data-bs-toggle="modal"
                                         data-bs-target="#modalPendidikan">
                                 </div>

                                 @if ($kelas->count())
                                     <div class="mb-3">
                                         <label for="kelas_id">Wali Kelas</label>
                                         <select name="kelas_id" class="form-control">
                                             <option value="">-- Tidak Menjadi Wali Kelas --</option>
                                             @foreach ($kelas as $k)
                                                 <option value="{{ $k->id }}"
                                                     {{ (string) old('kelas_id', $guru->kelas_id) === (string) $k->id ? 'selected' : '' }}>
                                                     {{ $k->nama_kelas }}</option>
                                             @endforeach
                                         </select>
                                     </div>
                                 @endif

                                 <div class="mb-3">
                                     <label>Mengajar di Kelas:</label>
                                     <ul class="ks-cboxtags">
                                         @foreach ($kelasAll as $kls)
                                             <li>
                                                 <input type="checkbox" name="kelas_ids[]"
                                                     id="kelas_{{ $kls->id }}" value="{{ $kls->id }}"
                                                     {{ in_array($kls->id, old('kelas_ids', $kelasTerpilih)) ? 'checked' : '' }}>
                                                 <label for="kelas_{{ $kls->id }}">{{ $kls->nama_kelas }}</label>
                                             </li>
                                         @endforeach
                                     </ul>
                                 </div>
                                 <div class="mb-3">
                                     <label for="mapel_id">Mata Pelajaran</label>
                                     <select name="mapel_id" class="form-control required">
                                         <option value="">-- Pilih Mata Pelajaran --</option>
                                         @foreach ($mapels as $mapel)
                                             <option value="{{ $mapel->id }}"
                                                 {{ old('mapel_id', $guru->mapel_id) == $mapel->id ? 'selected' : '' }}>
                                                 {{ $mapel->nama_mapel }}</option>
                                         @endforeach
                                     </select>
                                 </div>
                                 <div class="d-flex justify-content-between">
                                     <button type="button" class="btn btn-secondary"
                                         onclick="prevStep()">Previous</button>
                                     <button type="submit" class="btn btn-danger">Update</button>
                                 </div>
                             </div>

                         </div>
                     </div>
                 </div>
             </div>
         </form>
     </div>
     <div class="modal fade" id="modalPendidikan" tabindex="-1" aria-labelledby="modalPendidikanLabel"
         aria-hidden="true">
         <div class="modal-dialog modal-dialog-scrollable modal-lg">
             <div class="modal-content">
                 <div class="modal-header">
                     <h5 class="modal-title" id="modalPendidikanLabel">Pilih Pendidikan Terakhir</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                 </div>
                 <div class="modal-body">
                     @php
                         $data1 = [
                             'SMA' => ['SMA', 'SMK'],
                             'D1 (Diploma 1)' => ['Administrasi', 'Komputer', 'Sekretari', 'Keuangan'],
                             'D2 (Diploma 2)' => ['Pendidikan Guru', 'Perpustakaan', 'Tata Boga'],
                             'D3 (Diploma 3)' => ['Teknik Komputer', 'Akuntansi', 'Kebidanan', 'Keperawatan'],
                             'D4 (Diploma 4)' => ['Rekam Medis', 'Teknik Informatika', 'Manajemen Rekayasa'],
                             'S1 (Sarjana)' => [
                                 'Teknik Informatika',
                                 'Sistem Informasi',
                                 'Pendidikan',
                                 'Teknik Sipil',
                                 'Teknik Elektro',
                                 'Hukum',
                                 'Manajemen',
                                 'Akuntansi',
                                 'Psikologi',
                                 'Keperawatan',
                                 'Farmasi',
                                 'Arsitektur',
                                 'Manajemen Bisnis',
                                 'Ilmu Komunikasi',
                             ],
                             'S2 (Magister)' => [
                                 'Teknik Informatika',
                                 'Sistem Informasi',
                                 'Pendidikan',
                                 'Teknik Sipil',
                                 'Teknik Elektro',
                                 'Hukum',
                                 'Manajemen',
                                 'Akuntansi',
                                 'Psikologi',
                                 'Keperawatan',
                                 'Farmasi',
                                 'Arsitektur',
                                 'Manajemen Bisnis',
                             ],
                             'S3 (Doktoral)' => [
                                 'Teknik Informatika',
                                 'Sistem Informasi',
                                 'Pendidikan',
                                 'Teknik Sipil',
                                 'Teknik Elektro',
                                 'Hukum',
                                 'Manajemen',
                                 'Akuntansi',
                                 'Psikologi',
                                 'Keperawatan',
                                 'Farmasi',
                                 'Arsitektur',
                                 'Manajemen Bisnis',
                             ],
                         ];
                     @endphp

                     @foreach ($data1 as $label => $options)
                         <h6 class="mt-3">{{ $label }}</h6>
                         <div class="row">
                             @foreach ($options as $opt)
                                 @php
                                     $value = strtolower(str_replace(' ', '_', $label . ' ' . $opt));
                                     $labelText = strpos($opt, $label) !== false ? $opt : "$label $opt";
                                 @endphp
                                 <div class="col-md-4 mb-2">
                                     <button type="button" class="btn btn-outline-primary w-100 pilih-pendidikan"
                                         data-value="{{ $labelText }}">{{ $labelText }}</button>
                                 </div>
                             @endforeach
                         </div>
                     @endforeach

                 </div>
                 <div class="modal-footer">
                     <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                 </div>
             </div>
         </div>
     </div>
 @endsection
 @push('scripts')
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
     <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
     {{-- <script>
         document.addEventListener("DOMContentLoaded", function() {
             const checkboxes = document.querySelectorAll('input[name="kelas_ids[]"]');
             checkboxes.forEach(function(checkbox) {
                 checkbox.addEventListener('change', function() {
                     const checked = document.querySelectorAll('input[name="kelas_ids[]"]:checked');
                     if (checked.length > 2) {
                         this.checked = false;
                         flasher.flash('warning', 'Hanya bisa memilih maksimal 2 kelas.');
                     }
                 });
             });
         });
     </script>
     <script>
         document.addEventListener('DOMContentLoaded', function() {
             const buttons = document.querySelectorAll('.pilih-pendidikan');
             const input = document.getElementById('pendidikan_terakhir');
             const modal = document.getElementById('modalPendidikan');

             buttons.forEach(button => {
                 button.addEventListener('click', function() {
                     const value = this.getAttribute('data-value');
                     input.value = value;
                     // Tutup modal
                     const modalInstance = bootstrap.Modal.getInstance(modal);
                     modalInstance.hide();
                 });
             });
         });
     </script>
     <script>
         document.addEventListener("DOMContentLoaded", function() {
             // Inisialisasi Choices.js
             let choicesInstance;
             if (typeof Choices === 'function') {
                 choicesInstance = new Choices('#choices-multiple-remove-button', {
                     removeItemButton: true,
                     maxItemCount: 3,
                     searchResultLimit: 5,
                     renderChoiceLimit: 5
                 });
             } else {
                 console.error("Choices.js is not defined!");
             }
         });
         flatpickr("#tanggal_lahir", {
             dateFormat: "Y-m-d",
             maxDate: "today",
             onChange: function(selectedDates, dateStr, instance) {
                 if (selectedDates.length > 0) {
                     const birthDate = selectedDates[0];
                     const today = new Date();

                     let age = today.getFullYear() - birthDate.getFullYear();
                     const m = today.getMonth() - birthDate.getMonth();

                     if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                         age--;
                     }

                     document.getElementById("umur").value = age;
                 }
             }
         });
     </script>

     <script>
         let currentStep = 0;

         function showStep(index) {
             const steps = document.querySelectorAll('.wizard-step');
             const sidebar = document.querySelectorAll('.sidebar-step');

             steps.forEach((step, i) => step.classList.toggle('active', i === index));
             sidebar.forEach((el, i) => el.classList.toggle('active', i === index));
             currentStep = index;
         }

         document.querySelectorAll('.form-control.required').forEach(input => {
             input.addEventListener('input', () => {
                 input.classList.toggle('is-valid', input.value.trim() !== '');
             });
         });

         function validateCurrentStep() {
             const currentForm = document.querySelectorAll('.wizard-step')[currentStep];
             const inputs = currentForm.querySelectorAll('.required');
             let valid = true;

             inputs.forEach(input => {
                 const filled = input.value.trim() !== '';
                 input.classList.toggle('is-valid', filled);
                 if (!filled) valid = false;
             });

             return valid;
         }

         function nextStep() {
             if (validateCurrentStep()) {
                 if (currentStep < 3) {
                     showStep(currentStep + 1);
                 }
             } else {
                 alert("Harap isi semua kolom wajib sebelum lanjut.");
             }
         }

         function prevStep() {
             if (currentStep > 0) {
                 showStep(currentStep - 1);
             }
         }
     </script> --}}
     <script>
         document.addEventListener("DOMContentLoaded", function() {
             // ✅ 1. Batas maksimal kelas (maks 2)
             const checkboxes = document.querySelectorAll('input[name="kelas_ids[]"]');
             checkboxes.forEach(function(checkbox) {
                 checkbox.addEventListener('change', function() {
                     const checked = document.querySelectorAll('input[name="kelas_ids[]"]:checked');
                     if (checked.length > 2) {
                         this.checked = false;
                         flasher.flash('warning', 'Hanya bisa memilih maksimal 2 kelas.');
                     }
                 });
             });

             // ✅ 2. Pilih pendidikan dari modal
             const buttons = document.querySelectorAll('.pilih-pendidikan');
             const input = document.getElementById('pendidikan_terakhir');
             const modal = document.getElementById('modalPendidikan');
             buttons.forEach(button => {
                 button.addEventListener('click', function() {
                     const value = this.getAttribute('data-value');
                     input.value = value;
                     const modalInstance = bootstrap.Modal.getInstance(modal);
                     modalInstance.hide();
                 });
             });

             // ✅ 3. Inisialisasi Choices.js untuk multi select hobi
             if (typeof Choices === 'function') {
                 new Choices('#choices-multiple-remove-button', {
                     removeItemButton: true,
                     maxItemCount: 3,
                     searchResultLimit: 5,
                     renderChoiceLimit: 5
                 });
             }

             // ✅ 4. Inisialisasi Flatpickr dan hitung umur
             flatpickr("#tanggal_lahir", {
                 dateFormat: "Y-m-d",
                 maxDate: "today",
                 onChange: function(selectedDates, dateStr, instance) {
                     if (selectedDates.length > 0) {
                         const birthDate = selectedDates[0];
                         const today = new Date();

                         let age = today.getFullYear() - birthDate.getFullYear();
                         const m = today.getMonth() - birthDate.getMonth();
                         if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                             age--;
                         }
                         document.getElementById("umur").value = age;
                     }
                 }
             });

             // ✅ 5. Wizard stepper handler
             let currentStep = 0;

             function showStep(index) {
                 const steps = document.querySelectorAll('.wizard-step');
                 const sidebar = document.querySelectorAll('.sidebar-step');
                 steps.forEach((step, i) => step.classList.toggle('active', i === index));
                 sidebar.forEach((el, i) => el.classList.toggle('active', i === index));
                 currentStep = index;
             }

             window.nextStep = function() {
                 if (validateCurrentStep()) {
                     if (currentStep < 3) {
                         showStep(currentStep + 1);
                     }
                 } else {
                     alert("Harap isi semua kolom wajib sebelum lanjut.");
                 }
             }

             window.prevStep = function() {
                 if (currentStep > 0) {
                     showStep(currentStep - 1);
                 }
             }

             function validateCurrentStep() {
                 const currentForm = document.querySelectorAll('.wizard-step')[currentStep];
                 const inputs = currentForm.querySelectorAll('.required');
                 let valid = true;

                 inputs.forEach(input => {
                     const filled = input.value.trim() !== '';
                     input.classList.toggle('is-valid', filled);
                     if (!filled) valid = false;
                 });

                 return valid;
             }

             // ✅ 6. Hijaukan otomatis semua input yang sudah terisi saat edit
             const inputs = document.querySelectorAll(
                 'input.form-control, select.form-control, textarea.form-control');
             inputs.forEach(function(input) {
                 const value = input.value?.trim();
                 if (input.type !== 'password' && value !== '') {
                     input.classList.add('is-valid');
                 }
             });

             // ✅ 7. Hijaukan label checkbox/radio yang dicentang
             const checks = document.querySelectorAll('input[type="checkbox"], input[type="radio"]');
             checks.forEach(function(check) {
                 if (check.checked) {
                     const label = document.querySelector(`label[for="${check.id}"]`);
                     if (label) {
                         label.classList.add('text-success');
                         label.classList.add('fw-bold');
                     }
                 }
             });

             // ✅ 8. Reaktifkan validasi hijau ketika user mengetik
             document.querySelectorAll('.form-control.required').forEach(input => {
                 input.addEventListener('input', () => {
                     input.classList.toggle('is-valid', input.value.trim() !== '');
                 });
             });
         });

      // ✅ Inisialisasi Choices.js dengan validasi hijau
if (typeof Choices === 'function') {
    const hobiSelect = document.getElementById('choices-multiple-remove-button');

    const choicesInstance = new Choices(hobiSelect, {
        removeItemButton: true,
        maxItemCount: 3,
        searchResultLimit: 5,
        renderChoiceLimit: 5
    });

    // ✅ Beri border hijau kalau sudah ada isi
    setTimeout(() => {
        if (hobiSelect.selectedOptions.length > 0) {
            const wrapper = hobiSelect.closest('.choices');
            if (wrapper) {
                const inner = wrapper.querySelector('.choices__inner');
                if (inner) {
                    inner.classList.add('is-valid');
                }
            }
        }
    }, 100);
}

     </script>
 @endpush
