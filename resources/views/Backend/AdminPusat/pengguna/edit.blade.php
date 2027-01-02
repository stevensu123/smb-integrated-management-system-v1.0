@extends('Backend.AdminPusat._layout')
@section('judul','Edit Akun Administrator')
@section('konten')
@php
    $user = $anggota->pengguna;
    $profil = $user?->profilAdministrator;
    $sections = [
        'account' => ['name','username','email','peran_cabang','cabang_id'],
        'profile' => ['nama_lengkap','no_hp','jabatan','alamat'],
        'personal' => ['jenis_kelamin','tempat_lahir','tanggal_lahir','tanggal_mulai_bertugas'],
        'security' => ['password','password_confirmation'],
    ];
    $activeStep = 0;
    foreach ($sections as $index => $fields) {
        if ($errors->hasAny($fields)) { $activeStep = array_search($index, array_keys($sections), true); break; }
    }
@endphp
<style>
.user-form-page{max-width:1120px;margin:0 auto;color:var(--ink)}.user-form-card{background:var(--surface);border:1px solid var(--line);border-radius:18px;box-shadow:var(--shadow);overflow:hidden}
.user-form-heading{display:flex;align-items:center;gap:16px;padding:24px 27px;border-bottom:1px solid var(--line)}.user-form-heading-icon{width:56px;height:56px;display:grid;place-items:center;border-radius:16px;background:#edf2f8;color:#27332b;font-size:23px}.user-form-heading h1{font:800 23px 'Manrope',sans-serif;margin:0 0 5px;color:var(--ink)}.user-form-heading p{font-size:12px;color:var(--muted);margin:0}
.user-form-body{padding:20px}.user-accordion{display:grid;gap:11px}.user-step{border:1px solid var(--line)!important;border-radius:14px!important;overflow:hidden;background:var(--surface)!important}.user-step.is-current{border-color:#c8d3ca!important;box-shadow:0 0 0 2px rgba(47,72,54,.06)}.user-step .accordion-button{display:flex;align-items:center;gap:13px;padding:16px 19px;background:var(--surface-soft);color:var(--ink);box-shadow:none!important}.user-step.is-current .accordion-button{background:linear-gradient(100deg,#edf2ee,#fafcfb);color:#202923;border-bottom:1px solid #e1e9e2}.user-step .accordion-button:after{margin-left:auto}.user-step .accordion-button:disabled{cursor:not-allowed;opacity:.75}.user-step-number{width:34px;height:34px;display:grid;place-items:center;flex:0 0 34px;border-radius:50%;background:#e8eee9;color:#344a39;font-weight:800}.user-step-copy{min-width:0}.user-step-copy strong{display:block;font:800 13px 'Manrope',sans-serif}.user-step-copy small{display:block;margin-top:3px;color:var(--muted);font-size:10px;font-weight:400}.user-step-lock{display:none;margin-left:auto;padding:5px 9px;border-radius:20px;background:#eceff0;color:#727b74;font-size:9px;font-weight:700}.user-step.is-locked .user-step-lock{display:inline-flex}.user-step .accordion-body{padding:22px;background:var(--surface)}
.user-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:17px 20px}.user-field{min-width:0}.user-field.full{grid-column:1/-1}.user-field label{display:block;margin-bottom:7px;font-size:11px;font-weight:750;color:var(--ink)}.user-field .form-control,.user-field .form-select{height:44px;border:1px solid #dce2dc;border-radius:10px;background:var(--surface);color:var(--ink);font-size:12px;padding:0 12px;box-shadow:none}.user-field textarea.form-control{height:auto;min-height:95px;padding:11px 12px}.user-field .form-control:focus,.user-field .form-select:focus{border-color:#9caf9f;box-shadow:0 0 0 3px rgba(73,105,80,.1)}.user-field .invalid-feedback{display:block;font-size:10px}.user-hint{font-size:10px;color:var(--muted);margin-top:5px}.user-step-actions{display:flex;justify-content:flex-end;gap:9px;margin-top:22px;padding-top:17px;border-top:1px solid var(--line)}.user-step-actions .btn,.user-form-footer .btn{height:41px;padding:0 17px;border-radius:9px;font-size:11px;font-weight:750;display:inline-flex;align-items:center;gap:7px}.user-step-actions .btn-primary,.user-form-footer .btn-primary{background:#242a26;border-color:#242a26;color:white}.user-form-footer{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:16px 21px;background:var(--surface-soft);border-top:1px solid var(--line)}.user-form-footer small{font-size:10px;color:var(--muted)}
@media(max-width:700px){.user-form-heading{padding:18px}.user-form-heading h1{font-size:19px}.user-form-body{padding:12px}.user-grid{grid-template-columns:1fr;gap:14px}.user-field.full{grid-column:auto}.user-step .accordion-body{padding:16px}.user-form-footer{align-items:stretch;flex-direction:column}}
</style>
<div class="user-form-page">
<form method="POST" action="{{ route('pusat.pengguna.update',$anggota) }}" class="user-form-card" id="userForm">
    @csrf
    @method('PUT')
    <header class="user-form-heading"><span class="user-form-heading-icon"><i class="fas fa-user-edit"></i></span><div><h1>Edit Akun Administrator</h1><p>Perbarui seluruh data pengguna melalui tahapan yang sama seperti formulir tambah pengguna.</p></div></header>
    <div class="user-form-body">
        <div class="accordion user-accordion" id="userFormAccordion">
            <section class="accordion-item user-step" data-step="0">
                <h2 class="accordion-header"><button class="accordion-button" type="button" disabled><span class="user-step-number">1</span><i class="fas fa-key"></i><span class="user-step-copy"><strong>Informasi Akun</strong><small>Identitas login dan penempatan peran administrator.</small></span><span class="user-step-lock"><i class="fas fa-lock me-1"></i> Selesaikan tahap sebelumnya</span></button></h2>
                <div class="accordion-collapse collapse show"><div class="accordion-body"><div class="user-grid">
                    <div class="user-field"><label>Nama akun <span class="text-danger">*</span></label><input name="name" value="{{ old('name',$user?->name) }}" required maxlength="150" class="form-control @error('name') is-invalid @enderror" placeholder="Nama yang digunakan di sistem">@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="user-field"><label>Username <span class="text-danger">*</span></label><input name="username" value="{{ old('username',$user?->username) }}" required maxlength="80" class="form-control @error('username') is-invalid @enderror" placeholder="Username untuk login">@error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="user-field"><label>Email</label><input name="email" type="email" value="{{ old('email',$user?->email) }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com">@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="user-field"><label>Peran administrator <span class="text-danger">*</span></label><select name="peran_cabang" id="userRole" required class="form-select @error('peran_cabang') is-invalid @enderror">@foreach($daftar_peran as $role)<option value="{{ $role->name }}" @selected(old('peran_cabang',$anggota->peran_cabang)===$role->name)>{{ $role->name }}</option>@endforeach</select>@error('peran_cabang')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="user-field full" id="branchField"><label>Cabang SMB <span class="text-danger">*</span></label><select name="cabang_id" id="userBranch" class="form-select @error('cabang_id') is-invalid @enderror"><option value="">Pilih cabang</option>@foreach($daftar_cabang as $c)<option value="{{ $c->id }}" @selected((string)old('cabang_id',$anggota->cabang_id)===(string)$c->id)>{{ $c->nama_cabang }} — {{ $c->kode_cabang }}</option>@endforeach</select><div class="user-hint">Wajib dipilih untuk pengguna yang ditempatkan pada cabang. AdminPusat tidak ditempatkan pada cabang tertentu.</div>@error('cabang_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                </div><div class="user-step-actions"><button type="button" class="btn btn-primary" data-next="1">Next <i class="fas fa-arrow-right"></i></button></div></div></div>
            </section>
            <section class="accordion-item user-step is-locked" data-step="1">
                <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" disabled><span class="user-step-number">2</span><i class="fas fa-address-card"></i><span class="user-step-copy"><strong>Profil Administrator</strong><small>Informasi kontak dan jabatan.</small></span><span class="user-step-lock"><i class="fas fa-lock me-1"></i> Selesaikan tahap sebelumnya</span></button></h2>
                <div class="accordion-collapse collapse"><div class="accordion-body"><div class="user-grid">
                    <div class="user-field"><label>Nama lengkap <span class="text-danger">*</span></label><input name="nama_lengkap" value="{{ old('nama_lengkap',$profil?->nama_lengkap) }}" required maxlength="150" class="form-control @error('nama_lengkap') is-invalid @enderror">@error('nama_lengkap')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    <div class="user-field"><label>Nomor HP</label><input name="no_hp" type="tel" value="{{ old('no_hp',$profil?->no_hp) }}" maxlength="30" class="form-control" placeholder="08xxxxxxxxxx"></div>
                    <div class="user-field"><label>Jabatan</label><input name="jabatan" value="{{ old('jabatan',$profil?->jabatan) }}" maxlength="120" class="form-control" placeholder="Contoh: Kepala Administrasi"></div>
                    <div class="user-field full"><label>Alamat</label><textarea name="alamat" class="form-control" rows="3" placeholder="Alamat domisili">{{ old('alamat',$profil?->alamat) }}</textarea></div>
                </div><div class="user-step-actions"><button type="button" class="btn btn-light border" data-prev="0"><i class="fas fa-arrow-left"></i> Kembali</button><button type="button" class="btn btn-primary" data-next="2">Next <i class="fas fa-arrow-right"></i></button></div></div></div>
            </section>
            <section class="accordion-item user-step is-locked" data-step="2">
                <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" disabled><span class="user-step-number">3</span><i class="fas fa-user"></i><span class="user-step-copy"><strong>Informasi Pribadi</strong><small>Data tambahan administrator (opsional).</small></span><span class="user-step-lock"><i class="fas fa-lock me-1"></i> Selesaikan tahap sebelumnya</span></button></h2>
                <div class="accordion-collapse collapse"><div class="accordion-body"><div class="user-grid">
                    <div class="user-field"><label>Jenis kelamin</label><select name="jenis_kelamin" class="form-select"><option value="">Pilih (opsional)</option><option value="Laki-laki" @selected(old('jenis_kelamin',$profil?->jenis_kelamin)==='Laki-laki')>Laki-laki</option><option value="Perempuan" @selected(old('jenis_kelamin',$profil?->jenis_kelamin)==='Perempuan')>Perempuan</option></select></div>
                    <div class="user-field"><label>Tempat lahir</label><input name="tempat_lahir" value="{{ old('tempat_lahir',$profil?->tempat_lahir) }}" maxlength="100" class="form-control"></div>
                    <div class="user-field"><label>Tanggal lahir</label><input name="tanggal_lahir" type="date" value="{{ old('tanggal_lahir',$profil?->tanggal_lahir?->format('Y-m-d')) }}" class="form-control"></div>
                    <div class="user-field"><label>Tanggal mulai bertugas</label><input name="tanggal_mulai_bertugas" type="date" value="{{ old('tanggal_mulai_bertugas',$profil?->tanggal_mulai_bertugas?->format('Y-m-d')) }}" class="form-control"></div>
                </div><div class="user-step-actions"><button type="button" class="btn btn-light border" data-prev="1"><i class="fas fa-arrow-left"></i> Kembali</button><button type="button" class="btn btn-primary" data-next="3">Next <i class="fas fa-arrow-right"></i></button></div></div></div>
            </section>
            <section class="accordion-item user-step is-locked" data-step="3">
                <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" disabled><span class="user-step-number">4</span><i class="fas fa-shield-alt"></i><span class="user-step-copy"><strong>Keamanan Akun</strong><small>Atur kata sandi administrator.</small></span><span class="user-step-lock"><i class="fas fa-lock me-1"></i> Selesaikan tahap sebelumnya</span></button></h2>
                <div class="accordion-collapse collapse"><div class="accordion-body"><div class="user-grid">
                    <div class="user-field"><label>Kata sandi baru</label><input name="password" type="password" minlength="14" autocomplete="new-password" class="form-control @error('password') is-invalid @enderror" placeholder="Kosongkan jika tidak diubah">@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror<div class="user-hint">Kosongkan jika tidak ingin mengganti password. Jika diisi, minimal 14 karakter.</div></div>
                    <div class="user-field"><label>Ulangi kata sandi baru</label><input name="password_confirmation" type="password" minlength="14" autocomplete="new-password" class="form-control" placeholder="Masukkan ulang kata sandi"></div>
                </div><div class="user-step-actions"><button type="button" class="btn btn-light border" data-prev="2"><i class="fas fa-arrow-left"></i> Kembali</button><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan perubahan</button></div></div></div>
            </section>
        </div>
    </div>
    <footer class="user-form-footer"><small><i class="fas fa-info-circle me-1"></i> Data akun yang sudah tersimpan ditampilkan sebagai nilai awal. Password hanya diubah jika diisi.</small><a href="{{ route('pusat.pengguna.index',['cabang_id'=>$anggota->cabang_id]) }}" class="btn btn-light border"><i class="fas fa-arrow-left"></i> Kembali ke daftar</a></footer>
</form>
</div>
<script>
document.addEventListener('DOMContentLoaded',function(){
    const form=document.getElementById('userForm');if(!form)return;
    const steps=[...form.querySelectorAll('.user-step')];
    const panels=steps.map(step=>step.querySelector('.accordion-collapse'));
    let unlocked={{ (int)$activeStep }},active={{ (int)$activeStep }};
    function showStep(index){
        active=index;
        steps.forEach((step,i)=>{const open=i===index;step.classList.toggle('is-current',open);step.classList.toggle('is-locked',i>unlocked);panels[i].classList.toggle('show',open);const trigger=step.querySelector('.accordion-button');trigger.classList.toggle('collapsed',!open);trigger.setAttribute('aria-expanded',open?'true':'false');trigger.disabled=true;});
    }
    function validateStep(index){
        const fields=[...steps[index].querySelectorAll('input,select,textarea')].filter(el=>el.willValidate&&!el.disabled&&el.offsetParent!==null);
        for(const field of fields){if(!field.checkValidity()){field.reportValidity();field.focus();return false;}}
        return true;
    }
    form.querySelectorAll('[data-next]').forEach(button=>button.addEventListener('click',()=>{if(!validateStep(active))return;const next=Number(button.dataset.next);unlocked=Math.max(unlocked,next);showStep(next);steps[next].scrollIntoView({behavior:'smooth',block:'nearest'});}));
    form.querySelectorAll('[data-prev]').forEach(button=>button.addEventListener('click',()=>{const prev=Number(button.dataset.prev);showStep(prev);steps[prev].scrollIntoView({behavior:'smooth',block:'nearest'});}));
    const role=document.getElementById('userRole'),branch=document.getElementById('userBranch'),branchField=document.getElementById('branchField');
    function syncBranch(){const needsBranch=role.value!=='AdminPusat';branchField.hidden=!needsBranch;branch.required=needsBranch;if(!needsBranch)branch.value='';}
    role.addEventListener('change',syncBranch);syncBranch();showStep(active);
});
</script>
@endsection
