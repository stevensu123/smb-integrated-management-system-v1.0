@extends('Backend.AdminPusat._layout')
@section('judul', $cabang->exists ? 'Ubah Data Cabang' : 'Tambah SMB Cabang')
@section('konten')
@php
    $isEdit = $cabang->exists;
    $joinedDate = old('tanggal_bergabung', $cabang->tanggal_bergabung?->format('Y-m-d'));
    $fieldErrors = $errors->keys();
    $errorSection = collect([
        'branch-basic' => ['kode_cabang', 'nama_cabang', 'slug', 'tanggal_bergabung'],
        'branch-location' => ['alamat', 'kota', 'provinsi'],
        'branch-contact' => ['telepon', 'email'],
        'branch-owner' => ['nama_penanggung_jawab'],
        'branch-notes' => ['catatan'],
    ])->first(fn ($fields) => count(array_intersect($fields, $fieldErrors)) > 0);
    $openSection = $errorSection ? array_search($errorSection, [
        'branch-basic' => ['kode_cabang', 'nama_cabang', 'slug', 'tanggal_bergabung'],
        'branch-location' => ['alamat', 'kota', 'provinsi'],
        'branch-contact' => ['telepon', 'email'],
        'branch-owner' => ['nama_penanggung_jawab'],
        'branch-notes' => ['catatan'],
    ], true) : 'branch-basic';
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
.branch-form-item .accordion-button{display:flex;align-items:center;gap:15px;padding:16px 20px;background:var(--surface-soft);color:var(--ink);box-shadow:none!important}
.branch-form-item .accordion-button:not(.collapsed){background:linear-gradient(100deg,#eaf2ff,#f7faff);color:#172b49;border-bottom:1px solid #d8e6ff}
.branch-form-item .accordion-button:after{margin-left:auto;flex:0 0 auto}
.branch-form-step{width:34px;height:34px;flex:0 0 34px;border-radius:50%;display:grid;place-items:center;background:#e4efff;color:#075fc7;font:800 15px 'Manrope',sans-serif}
.branch-form-section-icon{width:24px;text-align:center;color:#1769c2;font-size:17px}
.branch-form-section-copy{min-width:0;display:block}
.branch-form-section-copy strong{display:block;font:800 14px 'Manrope',sans-serif}
.branch-form-section-copy small{display:block;margin-top:3px;color:var(--muted);font-size:11px;font-weight:400}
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
.branch-form-footer{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:17px 22px;border-top:1px solid var(--line);background:var(--surface-soft)}
.branch-form-footer-note{font-size:11px;color:var(--muted)}
.branch-form-actions{display:flex;gap:10px}
.branch-form-actions .btn{height:44px;padding:0 19px;border-radius:10px;font-size:12px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;gap:8px}
.branch-form-actions .btn-primary{background:#0879ed;border-color:#0879ed;box-shadow:0 5px 13px rgba(8,121,237,.16)}
body[data-theme="dark"] .branch-form-item .accordion-button:not(.collapsed){background:#172337;color:#f3f6fb;border-color:#293a54}
body[data-theme="dark"] .branch-form-field .form-control{border-color:#383838}
body[data-theme="dark"] .branch-form-field .form-control::placeholder{color:#888}
@media(max-width:767.98px){.branch-form-heading{padding:19px;gap:13px}.branch-form-heading-icon{width:50px;height:50px;flex-basis:50px;font-size:20px}.branch-form-heading h1{font-size:21px}.branch-form-body{padding:12px}.branch-form-grid{grid-template-columns:1fr;gap:15px}.branch-form-field.full{grid-column:auto}.branch-form-item .accordion-button{padding:13px}.branch-form-item .accordion-body{padding:17px}.branch-form-footer{align-items:stretch;flex-direction:column}.branch-form-actions{width:100%}.branch-form-actions .btn{flex:1}}
</style>

<div class="branch-form-page">
    <form method="POST" action="{{ $isEdit ? route('pusat.cabang.update', $cabang) : route('pusat.cabang.store') }}" class="branch-form-card" novalidate>
        @csrf
        @if($isEdit) @method('PUT') @endif

        <header class="branch-form-heading">
            <span class="branch-form-heading-icon"><i class="fas fa-building"></i></span>
            <div>
                <h1>{{ $isEdit ? 'Ubah Data Cabang' : 'Tambah Cabang' }}</h1>
                <p>{{ $isEdit ? 'Perbarui informasi dan identitas cabang SMB.' : 'Tambahkan cabang SMB baru dan lengkapi informasi berikut.' }}</p>
            </div>
        </header>

        <div class="branch-form-body">
            <div class="accordion branch-form-accordion" id="branchFormAccordion">
                <section class="accordion-item branch-form-item">
                    <h2 class="accordion-header" id="headingBasic">
                        <button class="accordion-button {{ $openSection === 'branch-basic' ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#branch-basic" aria-expanded="{{ $openSection === 'branch-basic' ? 'true' : 'false' }}" aria-controls="branch-basic">
                            <span class="branch-form-step">1</span><i class="fas fa-id-card branch-form-section-icon"></i>
                            <span class="branch-form-section-copy"><strong>Informasi Utama Cabang</strong><small>Data identitas dasar cabang SMB.</small></span>
                        </button>
                    </h2>
                    <div id="branch-basic" class="accordion-collapse collapse {{ $openSection === 'branch-basic' ? 'show' : '' }}" data-bs-parent="#branchFormAccordion">
                        <div class="accordion-body"><div class="branch-form-grid">
                            <div class="branch-form-field">
                                <label for="kode_cabang">Kode Cabang <span class="required">*</span></label>
                                <input id="kode_cabang" name="kode_cabang" value="{{ old('kode_cabang', $cabang->kode_cabang) }}" class="form-control @error('kode_cabang') is-invalid @enderror" placeholder="Contoh: SMB-001" maxlength="30" required>
                                @error('kode_cabang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="branch-form-field">
                                <label for="nama_cabang">Nama Cabang <span class="required">*</span></label>
                                <input id="nama_cabang" name="nama_cabang" value="{{ old('nama_cabang', $cabang->nama_cabang) }}" class="form-control @error('nama_cabang') is-invalid @enderror" placeholder="Contoh: SMB VPM" maxlength="180" required>
                                @error('nama_cabang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="branch-form-field">
                                <label for="slug">Alamat Singkat (Slug)</label>
                                <input id="slug" name="slug" value="{{ old('slug', $cabang->slug) }}" class="form-control @error('slug') is-invalid @enderror" placeholder="Contoh: smb-vpm" maxlength="180">
                                <div class="branch-form-hint">Digunakan sebagai alamat unik website cabang. Jika dikosongkan, slug dibuat dari nama cabang.</div>
                                @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="branch-form-field">
                                <label for="tanggal_bergabung">Tanggal Bergabung</label>
                                <input id="tanggal_bergabung" type="date" name="tanggal_bergabung" value="{{ $joinedDate }}" class="form-control @error('tanggal_bergabung') is-invalid @enderror">
                                @error('tanggal_bergabung')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div></div>
                    </div>
                </section>

                <section class="accordion-item branch-form-item">
                    <h2 class="accordion-header" id="headingLocation">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#branch-location" aria-expanded="false" aria-controls="branch-location">
                            <span class="branch-form-step">2</span><i class="fas fa-map-marker-alt branch-form-section-icon"></i>
                            <span class="branch-form-section-copy"><strong>Informasi Lokasi</strong><small>Alamat lengkap dan wilayah cabang.</small></span>
                        </button>
                    </h2>
                    <div id="branch-location" class="accordion-collapse collapse {{ $openSection === 'branch-location' ? 'show' : '' }}" data-bs-parent="#branchFormAccordion">
                        <div class="accordion-body"><div class="branch-form-grid">
                            <div class="branch-form-field">
                                <label for="kota">Kota / Kabupaten</label>
                                <input id="kota" name="kota" value="{{ old('kota', $cabang->kota) }}" class="form-control @error('kota') is-invalid @enderror" placeholder="Masukkan kota atau kabupaten">
                                @error('kota')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="branch-form-field">
                                <label for="provinsi">Provinsi</label>
                                <input id="provinsi" name="provinsi" value="{{ old('provinsi', $cabang->provinsi) }}" class="form-control @error('provinsi') is-invalid @enderror" placeholder="Masukkan provinsi">
                                @error('provinsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="branch-form-field full">
                                <label for="alamat">Alamat Lengkap</label>
                                <textarea id="alamat" name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3" placeholder="Nama jalan, nomor, kelurahan/desa, kecamatan, dan kode pos">{{ old('alamat', $cabang->alamat) }}</textarea>
                                @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div></div>
                    </div>
                </section>

                <section class="accordion-item branch-form-item">
                    <h2 class="accordion-header" id="headingContact">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#branch-contact" aria-expanded="false" aria-controls="branch-contact">
                            <span class="branch-form-step">3</span><i class="fas fa-envelope branch-form-section-icon"></i>
                            <span class="branch-form-section-copy"><strong>Informasi Kontak</strong><small>Kontak utama cabang SMB.</small></span>
                        </button>
                    </h2>
                    <div id="branch-contact" class="accordion-collapse collapse {{ $openSection === 'branch-contact' ? 'show' : '' }}" data-bs-parent="#branchFormAccordion">
                        <div class="accordion-body"><div class="branch-form-grid">
                            <div class="branch-form-field">
                                <label for="telepon">Nomor Telepon</label>
                                <input id="telepon" name="telepon" type="tel" value="{{ old('telepon', $cabang->telepon) }}" class="form-control @error('telepon') is-invalid @enderror" placeholder="Contoh: 0812xxxxxxxx">
                                @error('telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="branch-form-field">
                                <label for="email">Email Cabang</label>
                                <input id="email" name="email" type="email" value="{{ old('email', $cabang->email) }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@contoh.com">
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div></div>
                    </div>
                </section>

                <section class="accordion-item branch-form-item">
                    <h2 class="accordion-header" id="headingOwner">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#branch-owner" aria-expanded="false" aria-controls="branch-owner">
                            <span class="branch-form-step">4</span><i class="fas fa-user-tie branch-form-section-icon"></i>
                            <span class="branch-form-section-copy"><strong>Penanggung Jawab</strong><small>Data penanggung jawab cabang.</small></span>
                        </button>
                    </h2>
                    <div id="branch-owner" class="accordion-collapse collapse {{ $openSection === 'branch-owner' ? 'show' : '' }}" data-bs-parent="#branchFormAccordion">
                        <div class="accordion-body"><div class="branch-form-grid">
                            <div class="branch-form-field">
                                <label for="nama_penanggung_jawab">Nama Penanggung Jawab</label>
                                <input id="nama_penanggung_jawab" name="nama_penanggung_jawab" value="{{ old('nama_penanggung_jawab', $cabang->nama_penanggung_jawab) }}" class="form-control @error('nama_penanggung_jawab') is-invalid @enderror" placeholder="Nama lengkap penanggung jawab">
                                @error('nama_penanggung_jawab')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div></div>
                    </div>
                </section>

                <section class="accordion-item branch-form-item">
                    <h2 class="accordion-header" id="headingNotes">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#branch-notes" aria-expanded="false" aria-controls="branch-notes">
                            <span class="branch-form-step">5</span><i class="fas fa-sticky-note branch-form-section-icon"></i>
                            <span class="branch-form-section-copy"><strong>Catatan</strong><small>Informasi tambahan (opsional).</small></span>
                        </button>
                    </h2>
                    <div id="branch-notes" class="accordion-collapse collapse {{ $openSection === 'branch-notes' ? 'show' : '' }}" data-bs-parent="#branchFormAccordion">
                        <div class="accordion-body"><div class="branch-form-grid">
                            <div class="branch-form-field full">
                                <label for="catatan">Catatan Tambahan</label>
                                <textarea id="catatan" name="catatan" class="form-control @error('catatan') is-invalid @enderror" rows="4" placeholder="Tambahkan keterangan yang perlu diketahui administrator pusat...">{{ old('catatan', $cabang->catatan) }}</textarea>
                                @error('catatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div></div>
                    </div>
                </section>
            </div>
        </div>

        <footer class="branch-form-footer">
            <span class="branch-form-footer-note"><i class="fas fa-info-circle me-1"></i> Kolom bertanda <span class="text-danger">*</span> wajib diisi.</span>
            <div class="branch-form-actions">
                <a href="{{ route('pusat.cabang.index') }}" class="btn btn-light border"><i class="fas fa-arrow-left"></i>Kembali</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Cabang' }}</button>
            </div>
        </footer>
    </form>
</div>
@endsection
