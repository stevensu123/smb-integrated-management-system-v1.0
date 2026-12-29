# SMB Integrated Management System v1.0

Platform manajemen Sekolah Minggu Buddha dengan pemisahan **SMB Pusat** dan **SMB Cabang**.

## Status unggahan

Repository ini sudah berisi kerangka dan modul awal SMB Pusat: controller, model, migration, middleware, route, dan tampilan dashboard/pengelolaan cabang.

**Catatan:** source code operasional lengkap dari arsip Absensi SMB VPM yang sudah direfactor belum seluruhnya diunggah ke repository ini. Repository belum dapat dianggap sebagai paket Laravel lengkap atau siap dipasang sampai seluruh file aplikasi cabang, dependensi, konfigurasi, seeder, dan pengujian dipindahkan serta diverifikasi.

## Arsitektur

- `app/Http/Controllers/Backend/AdminPusat/`: pengelolaan pusat.
- `app/Http/Controllers/Backend/AdminCabang/`: operasional cabang (impor source legacy masih perlu diselesaikan).
- `app/Models/Pusat/`: model tata kelola pusat.
- `database/migrations/pusat/`: skema pusat.
- `database/migrations/cabang/`: skema operasional cabang (impor source legacy masih perlu diselesaikan).
- `routes/pusat.php`: rute SMB Pusat.
- `routes/web.php`: rute operasional cabang setelah source legacy diimpor.

## Prinsip akses

- Pengelola pusat memiliki akses lintas cabang.
- Pengguna operasional hanya memiliki satu keanggotaan cabang.
- Admin cabang tidak boleh mengakses data cabang lain.
- Middleware konteks cabang tidak menggantikan pembatasan query tenant. Isolasi `cabang_id` pada seluruh tabel dan query operasional wajib diselesaikan sebelum produksi multi-cabang.

## Migrasi

Laravel tidak memuat subfolder migration secara otomatis. Setelah seluruh source dan konfigurasi terpasang, jalankan:

```bash
php artisan migrate
php artisan migrate --path=database/migrations/cabang
php artisan migrate --path=database/migrations/pusat
```

Jangan menjalankan `migrate:fresh` pada basis data produksi.

Lihat [DOKUMENTASI-ARSITEKTUR.md](DOKUMENTASI-ARSITEKTUR.md) untuk rincian pemisahan modul dan tahapan pengamanan multi-cabang.
