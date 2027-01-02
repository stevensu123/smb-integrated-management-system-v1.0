@php
    $date = fn ($value) => $value ? $value->format('d/m/Y') : '—';
    $statusClass = $cabang->status === 'aktif' ? 'active' : 'inactive';
@endphp
<div class="bc-detail-layout">
    <nav class="bc-detail-sidebar" aria-label="Navigasi detail cabang">
        <button type="button" class="bc-detail-tab active" data-branch-tab="identity"><i class="fas fa-building"></i> Identitas cabang</button>
        <button type="button" class="bc-detail-tab" data-branch-tab="contact"><i class="fas fa-address-book"></i> Kontak & lokasi</button>
        <button type="button" class="bc-detail-tab" data-branch-tab="operation"><i class="fas fa-chart-pie"></i> Operasional</button>
        <button type="button" class="bc-detail-tab" data-branch-tab="notes"><i class="fas fa-clipboard"></i> Catatan</button>
    </nav>
    <div class="bc-detail-content">
        <section class="bc-detail-panel active" data-branch-panel="identity"><h3>Identitas cabang</h3><div class="bc-detail-grid">
            <div class="bc-detail-item"><small>Nama cabang</small><strong>{{ $cabang->nama_cabang }}</strong></div>
            <div class="bc-detail-item"><small>Kode cabang</small><strong>{{ $cabang->kode_cabang }}</strong></div>
            <div class="bc-detail-item"><small>Slug website</small><strong>{{ $cabang->slug ?: '—' }}</strong></div>
            <div class="bc-detail-item"><small>Status</small><strong><span class="status-pill {{ $statusClass }}"><span></span>{{ ucfirst($cabang->status) }}</span></strong></div>
            <div class="bc-detail-item"><small>Tanggal bergabung</small><strong>{{ $date($cabang->tanggal_bergabung) }}</strong></div>
            <div class="bc-detail-item"><small>Terdaftar di sistem</small><strong>{{ $date($cabang->created_at) }}</strong></div>
        </div></section>
        <section class="bc-detail-panel" data-branch-panel="contact"><h3>Kontak & lokasi</h3><div class="bc-detail-grid">
            <div class="bc-detail-item"><small>Alamat</small><strong>{{ $cabang->alamat ?: '—' }}</strong></div>
            <div class="bc-detail-item"><small>Kota</small><strong>{{ $cabang->kota ?: '—' }}</strong></div>
            <div class="bc-detail-item"><small>Provinsi</small><strong>{{ $cabang->provinsi ?: '—' }}</strong></div>
            <div class="bc-detail-item"><small>Telepon</small><strong>{{ $cabang->telepon ?: '—' }}</strong></div>
            <div class="bc-detail-item"><small>Email</small><strong>{{ $cabang->email ?: '—' }}</strong></div>
            <div class="bc-detail-item"><small>Penanggung jawab</small><strong>{{ $cabang->nama_penanggung_jawab ?: '—' }}</strong></div>
        </div></section>
        <section class="bc-detail-panel" data-branch-panel="operation"><h3>Ringkasan operasional</h3><div class="bc-detail-grid">
            <div class="bc-detail-item"><small>Total akun terdaftar</small><strong>{{ number_format($cabang->keanggotaan_pengguna_count) }} akun</strong></div>
            <div class="bc-detail-item"><small>Periode laporan</small><strong>{{ number_format($cabang->periode_laporan_count) }} periode</strong></div>
            <div class="bc-detail-item"><small>Pengajuan</small><strong>{{ number_format($cabang->pengajuan_count) }} pengajuan</strong></div>
            <div class="bc-detail-item"><small>Terakhir diperbarui</small><strong>{{ $date($cabang->updated_at) }}</strong></div>
        </div></section>
        <section class="bc-detail-panel" data-branch-panel="notes"><h3>Catatan cabang</h3><div class="bc-detail-note">{{ $cabang->catatan ?: 'Belum ada catatan untuk cabang ini.' }}</div></section>
    </div>
</div>
