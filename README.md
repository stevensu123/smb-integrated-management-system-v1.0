# SMB Integrated Management System

Sistem manajemen SMB yang memisahkan pengelolaan **SMB Pusat** dan operasional **SMB Cabang**.

## Unduh paket source code

Paket source code lengkap hasil perancangan tersedia sebagai arsip proyek pada percakapan ini. Repository ini sedang disusun secara bertahap agar setiap modul dan riwayat perubahannya dapat ditinjau.

## Arsitektur

- `app/Http/Controllers/Backend/AdminPusat/`: pengelolaan pusat.
- `app/Http/Controllers/Backend/AdminCabang/`: operasional cabang dari aplikasi Absensi SMB VPM.
- `database/migrations/pusat/`: skema tata kelola pusat.
- `database/migrations/cabang/`: skema operasional cabang.
- `routes/pusat.php`: rute SMB Pusat.
- `routes/web.php`: rute operasional lama yang dipertahankan.

Lihat `DOKUMENTASI-ARSITEKTUR.md` untuk panduan lengkap, migrasi, peran, dan strategi isolasi data cabang.
