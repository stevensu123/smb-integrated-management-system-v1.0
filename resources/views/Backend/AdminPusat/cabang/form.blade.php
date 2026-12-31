@extends('Backend.AdminPusat._layout')
@section('judul', $cabang->exists ? 'Ubah Data Cabang' : 'Tambah SMB Cabang')
@section('konten')
@php
    $isEdit = $cabang->exists;
    $joinedDate = old('tanggal_bergabung', $cabang->tanggal_bergabung?->format('Y-m-d'));
    $errorGroups = [
        'branch-basic' => ['kode_cabang', 'nama_cabang', 'slug', 'tanggal_bergabung'],
        'branch-location' => ['alamat', 'kota', 'provinsi'],
        'branch-contact' => ['telepon', 'email'],
        'branch-owner' => ['nama_penanggung_jawab'],
        'branch-notes' => ['catatan'],
    ];
    $openSection = 'branch-basic';
    foreach ($errorGroups as $section => $fields) {
        if ($errors->hasAny($fields)) { $openSection = $section; break; }
    }
    $stepIds = array_keys($errorGroups);
    $initialStep = array_search($openSection, $stepIds, true);
@endphp
<style>
.branch-form-page{max-width:1240px;margin:0 auto;color:var(--ink)}
.branch-form-card{background:var(--surface);border:1px solid var(--line);border-radius:18px;box-shadow:var(--shadow);overflow:hidden}
.branch-form-heading{display:flex;align-items:center;gap:18px;padding:25px 28px;border-bottom:1px solid var(--line)}
.branch-form-heading-icon{width:62px;height:62px;flex:0 0 62px;border-radius:17px;display:grid;place-items:center;background:#eaf2ff;color:#1269d3;font-size:25px}
.branch-form-heading h1{font:800 25px 'Manrope',sans-serif;margin:0 0 5px;color:var(--ink)}
.branch-form-heading p{margin:0;color:var(--muted);font-size:13px}
.branch-form-body{padding:20px}
.branch-form-accordion{display:grid;gap:11px}
.branch-form-item{border:1px solid var(--line)!important;border-radius:14px!important;overflow:hidden;background:var(--surface)!important}
.branch-form-item.is-current{border-color:#b9d5ff!important;box-shadow:0 0 0 2px rgba(37,132,237,.06)}
.branch-form-item .accordion-button{width:100%;display:flex;align-items:center;gap:15px;padding:16px 20px;background:var(--surface-soft);color:var(--ink);box-shadow:none!important;text-align:left;border:0}
.branch-form-item.is-current .accordion-button{background:linear-gradient(100deg,#eaf2ff,#f7faff);color:#172b49;border-bottom:1px solid #d8e6ff}
.branch-form-item .accordion-button:after{margin-left:auto;flex:0 0 auto}
.branch-form-item .accordion-button:disabled{cursor:not-allowed;opacity:.72}
.branch-form-item.is-locked .accordion-button:after{opacity:.35}
.branch-form-step{width:34px;height:34px;flex:0 0 34px;border-radius:50%;display:grid;place-items:center;background:#e4efff;color:#075fc7;font:800 15px 'Manrope',sans-serif}
.branch-form-item.is-locked .branch-form-step{background:#e7eaf0;color:#687386}
.branch-form-section-icon{width:24px;text-align:center;color:#1769c2;font-size:17px}
.branch-form-item.is-locked .branch-form-section-icon{color:#98a1af}
.branch-form-section-copy{min-width:0;display:block}
.branch-form-section-copy strong{display:block;font:800 14px 'Manrope',sans-serif}
.branch-form-section-copy small{display:block;margin-top:3px;color:var(--muted);font-size:11px;font-weight:400}
.branch-form-lock{margin-left:auto;display:none;align-items:center;gap:7px;border-radius:20px;padding:6px 10px;background:#eceff4;color:#667085;font-size:10px;font-weight:700;white-space:nowrap}
.branch-form-item.is-locked .branch-form-lock{display:inline-flex}
.branch-form-item .accordion-body{padding:22px 24px 24px;background:var(--surface)}
.branch-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px 22px}
.branch-form-field{min-width:0}
.branch-form-field.full{grid-column:1/-1}
.branch-form-field label{display:block;margin:0 0 8px;color:var(--ink);font-size:12px;font-weight:700}
.branch-form-field label .required{color:#dc3545}
.branch-form-field .form-control{height:46px;border:1px solid #d9dee7;border-radius:10px;padding:0 14px;background:var(--surface);color:var(--ink);font-size:13px;box-shadow:none}
.branch-form-field textarea.form-control{height:auto;min-height:104px;padding:12px 14px;resize:vertical}
.branch-form-field .form-control:focus{border-color:#2584ed;box-shadow:0 0 0 3px rgba(37,132,237,.12)}
.branch-form-field .form-control.is-invalid{border-color:#dc3545}
.branch-form-field .invalid-feedback{display:block;font-size:11px;margin-top:5px}
.branch-form-hint{font-size:11px;color:var(--muted);margin-top:6px}
.branch-form-slug{background:var(--surface-soft)!important;color:var(--muted)!important;cursor:not-allowed}
.branch-form-step-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:24px;padding-top:18px;border-top:1px solid var(--line)}
.branch-form-step-actions .btn,.branch-form-footer .btn{height:43px;padding:0 19px;border-radius:10px;font-size:12px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;gap:8px}
.branch-form-step-actions .btn-primary,.branch-form-footer .btn-primary{background:#0879ed;border-color:#0879ed;box-shadow:0 5px 13px rgba(8,121,237,.16)}
.branch-form-footer{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:17px 22px;border-top:1px solid var(--line);background:var(--surface-soft)}
.branch-form-footer-note{font-size:11px;color:var(--muted)}
.branch-form-actions{display:flex;gap:10px}
body[data-theme="dark"] .branch-form-item.is-current .accordion-button{background:#172337;color:#f3f6fb;border-color:#293a54}
body[data-theme="dark"] .branch-form-field .form-control{border-color:#383838}
body[data-theme="dark"] .branch-form-field .form-control::placeholder{color:#888}
body[data-theme="dark"] .branch-form-slug{background:#20242b!important}
@media(max-width:767.98px){.branch-form-heading{padding:19px;gap:13px}.branch-form-heading-icon{width:50px;height:50px;flex-basis:50px;font-size:20px}.branch-form-heading h1{font-size:21px}.branch-form-body{padding:12px}.branch-form-grid{grid-template-columns:1fr;gap:15px}.branch-form-field.full{grid-column:auto}.branch-form-item .accordion-button{padding:13px}.branch-form-item .accordion-body{padding:17px}.branch-form-footer{align-items:stretch;flex-direction:column}.branch-form-actions{width:100%}.branch-form-actions .btn{flex:1}.branch-form-lock{font-size:9px;padding:5px 7px}}
</style>

<div class="branch-form-page">
<form method="POST" action="{{ $isEdit ? route('pusat.cabang.update', $cabang) : route('pusat.cabang.store') }}" class="branch-form-card" id="branchForm">
    @csrf
    @if($isEdit) @method('PUT') @endif
    <header class="branch-form-heading">
        <span class="branch-form-heading-icon"><i class="fas fa-building"></i></span>
        <div><h1>{{ $isEdit ? 'Ubah Data Cabang' : 'Tambah Cabang' }}</h1><p>Lengkapi informasi cabang secara bertahap. Tekan Next untuk melanjutkan ke bagian berikutnya.</p></div>
    </header>

    <div class="branch-form-body">
        <div class="accordion branch-form-accordion" id="branchFormAccordion">
            <section class="accordion-item branch-form-item" data-step="0" id="item-basic">
                <h2 class="accordion-header"><button class="accordion-button" type="button" data-step-trigger="0" aria-expanded="true"><span class="branch-form-step">1</span><i class="fas fa-id-card branch-form-section-icon"></i><span class="branch-form-section-copy"><strong>Informasi Utama Cabang</strong><small>Data identitas dasar cabang SMB.</small></span><span class="branch-form-lock"><i class="fas fa-lock"></i> Selesaikan tahap sebelumnya</span></button></h2>
                <div id="branch-basic" class="accordion-collapse collapse show"><div class="accordion-body">
                    <div class="branch-form-grid">
                        <div class="branch-form-field"><label for="kode_cabang">Kode Cabang <span class="required">*</span></label><input id="kode_cabang" name="kode_cabang" value="{{ $isEdit ? $cabang->kode_cabang : ($nextKodeCabang ?? 'SMB-001') }}" class="form-control branch-form-slug @error('kode_cabang') is-invalid @enderror" placeholder="Kode dibuat otomatis" maxlength="30" required readonly aria-readonly="true"><div class="branch-form-hint"><i class="fas fa-lock me-1"></i> Kode dibuat otomatis mengikuti nomor urut data cabang di database.</div>@error('kode_cabang')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="branch-form-field"><label for="nama_cabang">Nama Cabang <span class="required">*</span></label><input id="nama_cabang" name="nama_cabang" value="{{ old('nama_cabang', $cabang->nama_cabang) }}" class="form-control @error('nama_cabang') is-invalid @enderror" placeholder="Contoh: SMB Jaya Manggala" maxlength="180" required>@error('nama_cabang')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="branch-form-field"><label for="slug">Alamat Singkat (Slug)</label><input id="slug" name="slug" value="{{ old('slug', $cabang->slug ?: \Illuminate\Support\Str::slug($cabang->nama_cabang ?? '')) }}" class="form-control branch-form-slug @error('slug') is-invalid @enderror" placeholder="Slug dibuat otomatis" maxlength="180" required readonly aria-readonly="true"><div class="branch-form-hint"><i class="fas fa-lock me-1"></i> Slug dibuat otomatis dari nama cabang dan tidak dapat diubah manual.</div>@error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="branch-form-field"><label for="tanggal_bergabung">Tanggal Bergabung</label><input id="tanggal_bergabung" type="text" name="tanggal_bergabung" value="{{ $joinedDate ? \Illuminate\Support\Carbon::parse($joinedDate)->format('d/m/Y') : '' }}" class="form-control @error('tanggal_bergabung') is-invalid @enderror" placeholder="DD/MM/YYYY" inputmode="numeric" autocomplete="off" maxlength="10" required>@error('tanggal_bergabung')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    </div>
                    <div class="branch-form-step-actions"><button type="button" class="btn btn-primary" data-next="1">Next <i class="fas fa-arrow-right"></i></button></div>
                </div></div>
            </section>

            <section class="accordion-item branch-form-item is-locked" data-step="1" id="item-location">
                <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-step-trigger="1" disabled aria-expanded="false"><span class="branch-form-step">2</span><i class="fas fa-map-marker-alt branch-form-section-icon"></i><span class="branch-form-section-copy"><strong>Informasi Lokasi</strong><small>Alamat lengkap dan wilayah cabang.</small></span><span class="branch-form-lock"><i class="fas fa-lock"></i> Selesaikan tahap sebelumnya</span></button></h2>
                <div id="branch-location" class="accordion-collapse collapse"><div class="accordion-body">
                    <div class="branch-form-grid">
                        <div class="branch-form-field"><label for="kota">Kota / Kabupaten</label><input id="kota" name="kota" value="{{ old('kota', $cabang->kota) }}" class="form-control @error('kota') is-invalid @enderror" placeholder="Masukkan kota atau kabupaten">@error('kota')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="branch-form-field"><label for="provinsi">Provinsi</label><input id="provinsi" name="provinsi" value="{{ old('provinsi', $cabang->provinsi) }}" class="form-control @error('provinsi') is-invalid @enderror" placeholder="Masukkan provinsi">@error('provinsi')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="branch-form-field full"><label for="alamat">Alamat Lengkap</label><textarea id="alamat" name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3" placeholder="Nama jalan, nomor, kelurahan/desa, kecamatan, dan kode pos">{{ old('alamat', $cabang->alamat) }}</textarea>@error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    </div>
                    <div class="branch-form-step-actions"><button type="button" class="btn btn-light border" data-prev="0"><i class="fas fa-arrow-left"></i> Kembali</button><button type="button" class="btn btn-primary" data-next="2">Next <i class="fas fa-arrow-right"></i></button></div>
                </div></div>
            </section>

            <section class="accordion-item branch-form-item is-locked" data-step="2" id="item-contact">
                <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-step-trigger="2" disabled aria-expanded="false"><span class="branch-form-step">3</span><i class="fas fa-envelope branch-form-section-icon"></i><span class="branch-form-section-copy"><strong>Informasi Kontak</strong><small>Kontak utama cabang SMB.</small></span><span class="branch-form-lock"><i class="fas fa-lock"></i> Selesaikan tahap sebelumnya</span></button></h2>
                <div id="branch-contact" class="accordion-collapse collapse"><div class="accordion-body">
                    <div class="branch-form-grid">
                        <div class="branch-form-field"><label for="telepon">Nomor Telepon</label><input id="telepon" name="telepon" type="tel" value="{{ old('telepon', $cabang->telepon) }}" class="form-control @error('telepon') is-invalid @enderror" placeholder="Contoh: 0812xxxxxxxx">@error('telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="branch-form-field"><label for="email">Email Cabang</label><input id="email" name="email" type="email" value="{{ old('email', $cabang->email) }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@contoh.com">@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    </div>
                    <div class="branch-form-step-actions"><button type="button" class="btn btn-light border" data-prev="1"><i class="fas fa-arrow-left"></i> Kembali</button><button type="button" class="btn btn-primary" data-next="3">Next <i class="fas fa-arrow-right"></i></button></div>
                </div></div>
            </section>

            <section class="accordion-item branch-form-item is-locked" data-step="3" id="item-owner">
                <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-step-trigger="3" disabled aria-expanded="false"><span class="branch-form-step">4</span><i class="fas fa-user-tie branch-form-section-icon"></i><span class="branch-form-section-copy"><strong>Penanggung Jawab</strong><small>Data penanggung jawab cabang.</small></span><span class="branch-form-lock"><i class="fas fa-lock"></i> Selesaikan tahap sebelumnya</span></button></h2>
                <div id="branch-owner" class="accordion-collapse collapse"><div class="accordion-body">
                    <div class="branch-form-grid"><div class="branch-form-field"><label for="nama_penanggung_jawab">Nama Penanggung Jawab</label><input id="nama_penanggung_jawab" name="nama_penanggung_jawab" value="{{ old('nama_penanggung_jawab', $cabang->nama_penanggung_jawab) }}" class="form-control @error('nama_penanggung_jawab') is-invalid @enderror" placeholder="Nama lengkap penanggung jawab">@error('nama_penanggung_jawab')<div class="invalid-feedback">{{ $message }}</div>@enderror</div></div>
                    <div class="branch-form-step-actions"><button type="button" class="btn btn-light border" data-prev="2"><i class="fas fa-arrow-left"></i> Kembali</button><button type="button" class="btn btn-primary" data-next="4">Next <i class="fas fa-arrow-right"></i></button></div>
                </div></div>
            </section>

            <section class="accordion-item branch-form-item is-locked" data-step="4" id="item-notes">
                <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-step-trigger="4" disabled aria-expanded="false"><span class="branch-form-step">5</span><i class="fas fa-sticky-note branch-form-section-icon"></i><span class="branch-form-section-copy"><strong>Catatan</strong><small>Informasi tambahan (opsional).</small></span><span class="branch-form-lock"><i class="fas fa-lock"></i> Selesaikan tahap sebelumnya</span></button></h2>
                <div id="branch-notes" class="accordion-collapse collapse"><div class="accordion-body">
                    <div class="branch-form-grid"><div class="branch-form-field full"><label for="catatan">Catatan Tambahan</label><textarea id="catatan" name="catatan" class="form-control @error('catatan') is-invalid @enderror" rows="4" placeholder="Tambahkan keterangan yang perlu diketahui administrator pusat...">{{ old('catatan', $cabang->catatan) }}</textarea>@error('catatan')<div class="invalid-feedback">{{ $message }}</div>@enderror</div></div>
                    <div class="branch-form-step-actions"><button type="button" class="btn btn-light border" data-prev="3"><i class="fas fa-arrow-left"></i> Kembali</button><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Cabang' }}</button></div>
                </div></div>
            </section>
        </div>
    </div>
    <footer class="branch-form-footer"><span class="branch-form-footer-note"><i class="fas fa-info-circle me-1"></i> Kolom bertanda <span class="text-danger">*</span> wajib diisi.</span><div class="branch-form-actions"><a href="{{ route('pusat.cabang.index') }}" class="btn btn-light border"><i class="fas fa-arrow-left"></i>Kembali ke daftar</a></div></footer>
</form>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('branchForm');
    if (!form) return;
    const items = [...form.querySelectorAll('.branch-form-item')];
    const triggers = [...form.querySelectorAll('[data-step-trigger]')];
    const panels = items.map(item => item.querySelector('.accordion-collapse'));
    let unlockedThrough = {{ (int) $initialStep }};
    let activeStep = {{ (int) $initialStep }};

    function showStep(index) {
        activeStep = index;
        items.forEach((item, i) => {
            const open = i === index;
            item.classList.toggle('is-current', open);
            item.classList.toggle('is-locked', i > unlockedThrough);
            panels[i].classList.toggle('show', open);
            triggers[i].classList.toggle('collapsed', !open);
            triggers[i].setAttribute('aria-expanded', open ? 'true' : 'false');
            // Header accordion hanya indikator tahap; navigasi wajib melalui tombol Next/Kembali.
            triggers[i].disabled = true;
        });
        const heading = items[index].querySelector('.accordion-button');
        if (heading) heading.focus({ preventScroll: true });
    }

    form.querySelectorAll('[data-next]').forEach(button => {
        button.addEventListener('click', function () {
            const next = Number(button.dataset.next);

            // Semua kolom pada Informasi Utama Cabang wajib diisi sebelum lanjut.
            if (activeStep === 0) {
                const requiredFields = [
                    document.getElementById('kode_cabang'),
                    document.getElementById('nama_cabang'),
                    document.getElementById('slug'),
                    document.getElementById('tanggal_bergabung')
                ];
                const emptyFields = requiredFields.filter(field => !field || !field.value.trim());

                if (emptyFields.length) {
                    emptyFields.forEach(field => {
                        if (field) field.classList.add('is-invalid');
                    });

                    if (window.Swal) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Data belum lengkap',
                            text: 'Wajib mengisi semua data utama cabang sebelum melanjutkan.',
                            confirmButtonText: 'Mengerti',
                            confirmButtonColor: '#0879ed'
                        }).then(() => {
                            const firstEmpty = emptyFields[0];
                            if (firstEmpty) firstEmpty.focus();
                        });
                    } else {
                        window.alert('Wajib mengisi semua data utama cabang sebelum melanjutkan.');
                        if (emptyFields[0]) emptyFields[0].focus();
                    }
                    return;
                }
            }

            unlockedThrough = Math.max(unlockedThrough, next);
            showStep(next);
            items[next].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });
    });

    const joinedDateInput = document.getElementById('tanggal_bergabung');
    if (joinedDateInput) {
        joinedDateInput.addEventListener('input', function () {
            const digits = this.value.replace(/\\D/g, '').slice(0, 8);
            this.value = digits.length > 4
                ? digits.slice(0, 2) + '/' + digits.slice(2, 4) + '/' + digits.slice(4)
                : digits.length > 2 ? digits.slice(0, 2) + '/' + digits.slice(2) : digits;
        });
        joinedDateInput.addEventListener('blur', function () {
            const match = this.value.match(/^(\\d{2})\\/(\\d{2})\\/(\\d{4})$/);
            if (!this.value || (match && Number(match[1]) >= 1 && Number(match[1]) <= 31 && Number(match[2]) >= 1 && Number(match[2]) <= 12 && Number(match[3]) >= 1900)) return;
            this.setCustomValidity('Gunakan format tanggal DD/MM/YYYY yang valid.');
        });
        joinedDateInput.addEventListener('input', () => joinedDateInput.setCustomValidity(''));
    }

    form.addEventListener('submit', function (event) {
        if (!joinedDateInput || !joinedDateInput.value) return;
        const match = joinedDateInput.value.match(/^(\\d{2})\\/(\\d{2})\\/(\\d{4})$/);
        if (!match) {
            event.preventDefault();
            joinedDateInput.setCustomValidity('Gunakan format tanggal DD/MM/YYYY.');
            joinedDateInput.reportValidity();
            return;
        }
        const [, day, month, year] = match;
        const date = new Date(Number(year), Number(month) - 1, Number(day));
        if (date.getFullYear() !== Number(year) || date.getMonth() !== Number(month) - 1 || date.getDate() !== Number(day)) {
            event.preventDefault();
            joinedDateInput.setCustomValidity('Tanggal yang dimasukkan tidak valid.');
            joinedDateInput.reportValidity();
            return;
        }
        joinedDateInput.setCustomValidity('');
        joinedDateInput.value = year + '-' + month + '-' + day;
    });

    form.querySelectorAll('#kode_cabang, #nama_cabang, #slug, #tanggal_bergabung').forEach(field => {
        field.addEventListener('input', () => field.classList.remove('is-invalid'));
        field.addEventListener('change', () => field.classList.remove('is-invalid'));
    });

    form.querySelectorAll('[data-prev]').forEach(button => {
        button.addEventListener('click', function () {
            showStep(Number(button.dataset.prev));
            items[Number(button.dataset.prev)].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });
    });

    const nameInput = document.getElementById('nama_cabang');
    const slugInput = document.getElementById('slug');
    const makeSlug = value => value.toString().normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').replace(/-{2,}/g, '-');
    if (nameInput && slugInput) {
        const syncSlug = () => { slugInput.value = makeSlug(nameInput.value); };
        nameInput.addEventListener('input', syncSlug);
        if (!slugInput.value && nameInput.value) syncSlug();
    }

    showStep(activeStep);
});
</script>
@endsection
