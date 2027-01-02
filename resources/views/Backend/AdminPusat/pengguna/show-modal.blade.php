@php
    $user = $anggota->pengguna;
    $profil = $user?->profilAdministrator;
    $initial = mb_strtoupper(mb_substr($profil?->nama_lengkap ?: $user?->name ?: 'U', 0, 1));
    $tanggal = fn ($value) => $value ? $value->format('d/m/Y') : '—';
@endphp
<div class="uc-detail-identity">
    <span class="uc-detail-avatar">{{ $initial }}</span>
    <div class="flex-grow-1"><strong>{{ $profil?->nama_lengkap ?: $user?->name ?: 'Pengguna' }}</strong><small>{{ $user?->username ? '@'.$user->username : 'Username belum tersedia' }} · {{ $user?->email ?: 'Email belum tersedia' }}</small></div>
    <span class="uc-status {{ strtolower($anggota->status)==='aktif'?'active':(strtolower($anggota->status)==='nonaktif'?'inactive':'other') }}">{{ ucfirst($anggota->status) }}</span>
</div>
<ul class="nav nav-pills uc-detail-tabs" role="tablist">
    <li class="nav-item" role="presentation"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#ucDetailAccount" type="button" role="tab"><i class="fas fa-id-badge me-1"></i> Akun</button></li>
    <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#ucDetailProfile" type="button" role="tab"><i class="fas fa-user me-1"></i> Profil</button></li>
    <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#ucDetailPlacement" type="button" role="tab"><i class="fas fa-building me-1"></i> Keanggotaan</button></li>
</ul>
<div class="tab-content">
    <div class="tab-pane fade show active" id="ucDetailAccount" role="tabpanel">
        <div class="uc-detail-grid">
            <div class="uc-detail-item"><small>Nama akun</small><strong>{{ $user?->name ?: '—' }}</strong></div>
            <div class="uc-detail-item"><small>Username</small><strong>{{ $user?->username ? '@'.$user->username : '—' }}</strong></div>
            <div class="uc-detail-item"><small>Email</small><strong>{{ $user?->email ?: '—' }}</strong></div>
            <div class="uc-detail-item"><small>Peran akses</small><strong>{{ $anggota->peran_cabang ?: '—' }}</strong></div>
        </div>
    </div>
    <div class="tab-pane fade" id="ucDetailProfile" role="tabpanel">
        <div class="uc-detail-grid">
            <div class="uc-detail-item"><small>Nama lengkap</small><strong>{{ $profil?->nama_lengkap ?: '—' }}</strong></div>
            <div class="uc-detail-item"><small>Jabatan</small><strong>{{ $profil?->jabatan ?: '—' }}</strong></div>
            <div class="uc-detail-item"><small>Nomor HP</small><strong>{{ $profil?->no_hp ?: '—' }}</strong></div>
            <div class="uc-detail-item"><small>Jenis kelamin</small><strong>{{ $profil?->jenis_kelamin ?: '—' }}</strong></div>
            <div class="uc-detail-item"><small>Tempat lahir</small><strong>{{ $profil?->tempat_lahir ?: '—' }}</strong></div>
            <div class="uc-detail-item"><small>Tanggal lahir</small><strong>{{ $tanggal($profil?->tanggal_lahir) }}</strong></div>
            <div class="uc-detail-item" style="grid-column:1/-1"><small>Alamat</small><strong>{{ $profil?->alamat ?: '—' }}</strong></div>
        </div>
    </div>
    <div class="tab-pane fade" id="ucDetailPlacement" role="tabpanel">
        <div class="uc-detail-grid">
            <div class="uc-detail-item"><small>Cabang SMB</small><strong>{{ $anggota->cabang?->nama_cabang ?: '—' }}</strong></div>
            <div class="uc-detail-item"><small>Kode cabang</small><strong>{{ $anggota->cabang?->kode_cabang ?: '—' }}</strong></div>
            <div class="uc-detail-item"><small>Status keanggotaan</small><strong>{{ ucfirst($anggota->status) }}</strong></div>
            <div class="uc-detail-item"><small>Tanggal ditetapkan</small><strong>{{ $tanggal($anggota->ditetapkan_pada) }}</strong></div>
            <div class="uc-detail-item"><small>Mulai bertugas</small><strong>{{ $tanggal($profil?->tanggal_mulai_bertugas) }}</strong></div>
        </div>
    </div>
</div>
