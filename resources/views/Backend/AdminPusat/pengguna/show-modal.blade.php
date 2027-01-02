@php
    $user = $anggota->pengguna;
    $profil = $user?->profilAdministrator;
    $initial = mb_strtoupper(mb_substr($profil?->nama_lengkap ?: $user?->name ?: 'U', 0, 1));
    $tanggal = fn ($value) => $value ? $value->format('d/m/Y') : '—';
    $statusClass = strtolower((string) $anggota->status) === 'aktif' ? 'active' : (strtolower((string) $anggota->status) === 'nonaktif' ? 'inactive' : 'other');
@endphp
<div class="uc-detail-identity">
    <span class="uc-detail-avatar">{{ $initial }}</span>
    <div class="flex-grow-1"><strong>{{ $profil?->nama_lengkap ?: $user?->name ?: 'Pengguna' }}</strong><small>{{ $user?->username ? '@'.$user->username : 'Username belum tersedia' }} · {{ $user?->email ?: 'Email belum tersedia' }}</small></div>
    <span class="uc-status {{ $statusClass }}">{{ ucfirst($anggota->status) }}</span>
</div>
<div class="uc-detail-layout">
    <nav class="uc-detail-sidebar" aria-label="Navigasi detail pengguna">
        <button type="button" class="uc-detail-tab active" data-detail-tab="account"><i class="fas fa-id-badge"></i> Informasi akun</button>
        <button type="button" class="uc-detail-tab" data-detail-tab="profile"><i class="fas fa-user-circle"></i> Profil pribadi</button>
        <button type="button" class="uc-detail-tab" data-detail-tab="placement"><i class="fas fa-building"></i> Keanggotaan cabang</button>
    </nav>
    <div class="uc-detail-content">
        <section class="uc-detail-tab-panel active" data-detail-panel="account">
            <h3 class="uc-detail-section-title">Informasi akun</h3>
            <div class="uc-detail-grid">
                <div class="uc-detail-item"><small>Nama akun</small><strong>{{ $user?->name ?: '—' }}</strong></div>
                <div class="uc-detail-item"><small>Username</small><strong>{{ $user?->username ? '@'.$user->username : '—' }}</strong></div>
                <div class="uc-detail-item"><small>Email</small><strong>{{ $user?->email ?: '—' }}</strong></div>
                <div class="uc-detail-item"><small>Peran akses</small><strong>{{ $anggota->peran_cabang ?: '—' }}</strong></div>
            </div>
        </section>
        <section class="uc-detail-tab-panel" data-detail-panel="profile">
            <h3 class="uc-detail-section-title">Profil pribadi administrator</h3>
            <div class="uc-detail-grid">
                <div class="uc-detail-item"><small>Nama lengkap</small><strong>{{ $profil?->nama_lengkap ?: '—' }}</strong></div>
                <div class="uc-detail-item"><small>Jabatan</small><strong>{{ $profil?->jabatan ?: '—' }}</strong></div>
                <div class="uc-detail-item"><small>Nomor HP</small><strong>{{ $profil?->no_hp ?: '—' }}</strong></div>
                <div class="uc-detail-item"><small>Jenis kelamin</small><strong>{{ $profil?->jenis_kelamin ?: '—' }}</strong></div>
                <div class="uc-detail-item"><small>Tempat lahir</small><strong>{{ $profil?->tempat_lahir ?: '—' }}</strong></div>
                <div class="uc-detail-item"><small>Tanggal lahir</small><strong>{{ $tanggal($profil?->tanggal_lahir) }}</strong></div>
                <div class="uc-detail-item" style="grid-column:1/-1"><small>Alamat</small><strong>{{ $profil?->alamat ?: '—' }}</strong></div>
            </div>
        </section>
        <section class="uc-detail-tab-panel" data-detail-panel="placement">
            <h3 class="uc-detail-section-title">Keanggotaan cabang</h3>
            <div class="uc-detail-grid">
                <div class="uc-detail-item"><small>Cabang SMB</small><strong>{{ $anggota->cabang?->nama_cabang ?: '—' }}</strong></div>
                <div class="uc-detail-item"><small>Kode cabang</small><strong>{{ $anggota->cabang?->kode_cabang ?: '—' }}</strong></div>
                <div class="uc-detail-item"><small>Status keanggotaan</small><strong>{{ ucfirst($anggota->status) }}</strong></div>
                <div class="uc-detail-item"><small>Tanggal ditetapkan</small><strong>{{ $tanggal($anggota->ditetapkan_pada) }}</strong></div>
                <div class="uc-detail-item"><small>Mulai bertugas</small><strong>{{ $tanggal($profil?->tanggal_mulai_bertugas) }}</strong></div>
            </div>
        </section>
    </div>
</div>
