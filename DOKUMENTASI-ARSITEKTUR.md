# Arsitektur SMB Terintegrasi

## Pemisahan domain
- SMB Pusat mengelola cabang, akun cabang, periode pelaporan, pengajuan, ringkasan dan audit.
- SMB Cabang menjalankan operasional sekolah minggu: guru, siswa, kelas, mata pelajaran, jadwal, sesi, materi, absensi, laporan, notifikasi dan WhatsApp.

## Struktur
- app/Http/Controllers/Backend/AdminPusat/: fitur pusat.
- app/Http/Controllers/Backend/AdminCabang/: operasional cabang.
- app/Models/Pusat/: model tata kelola pusat.
- database/migrations/pusat/: skema pusat.
- database/migrations/cabang/: skema operasional cabang.
- routes/pusat.php: rute pusat.
- routes/web.php dan routes/cabang.php: alur cabang.

## Migrasi
Laravel tidak memuat subfolder migration otomatis. Jalankan:
```bash
php artisan migrate
php artisan migrate --path=database/migrations/cabang
php artisan migrate --path=database/migrations/pusat
```
Jangan gunakan migrate:fresh pada basis data produksi.

## Keamanan dan isolasi
Satu akun hanya boleh mempunyai satu keanggotaan cabang (user_id unik). Middleware konteks cabang bukan pengganti pembatasan query tenant. Sebelum multi-cabang produksi, seluruh tabel operasional yang dimiliki cabang harus mempunyai cabang_id, indeks, proses backfill yang tervalidasi, dan cakupan baca/tulis. Uji akses silang cabang sebelum go-live.

## Batas implementasi
Ringkasan pusat hanya boleh mengklaim data operasional yang sudah tersedia dan sudah dibatasi per cabang. Alur legacy dipertahankan selama transisi; jangan mengaktifkan multi-tenant produksi sebelum cakupan query selesai.
