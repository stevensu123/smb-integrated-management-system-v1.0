# Refactoring Notifikasi SMB VPM

## Prinsip kompatibilitas
Perubahan ini mempertahankan nama route utama, nama event/channel, format data notifikasi database, role penerima yang sudah digunakan (Guru, Admin, SuperAdmin), dan alur penyimpanan notifikasi Laravel.

## Perubahan
- Menghapus dropdown notifikasi statis/dummy sehingga hanya ada satu dropdown dinamis berbasis database.
- Menghapus dua implementasi `markNotificationAsRead()` yang duplikat; memakai satu event-delegated handler.
- Memindahkan aksi tandai dibaca dari GET ke POST dengan CSRF dan scope notifikasi milik user yang sedang login.
- Endpoint latest sekarang mengembalikan HTML dan jumlah unread dalam JSON; daftar dropdown dibatasi 10 item terbaru.
- Tombol tandai semua dibaca memakai POST dan query update, bukan memuat seluruh koleksi notifikasi.
- Menyatukan refresh realtime untuk channel students, mapels, gurus, dan jadwal-guru.
- Menambahkan broadcast realtime untuk event JadwalGuruChanged.
- Menghapus dispatch event penghapusan jadwal guru yang sebelumnya dipanggil dua kali.
- Menghapus helper pengiriman notifikasi yang berada di dalam Event; pengiriman database tetap menjadi tanggung jawab Listener.
- Memperbaiki label notifikasi Mapel agar tidak menyebut Siswa.
- Meng-escape nama objek yang disisipkan ke HTML notifikasi dan membatasi tag markup yang dirender di Blade.
- Pusher memakai konfigurasi Laravel; fallback key/cluster lama dipertahankan agar integrasi lama tidak langsung terputus.

## Catatan konfigurasi
- Pusher key/cluster sebaiknya didefinisikan di `.env`:
  - `PUSHER_APP_KEY=...`
  - `PUSHER_APP_SECRET=...`
  - `PUSHER_APP_ID=...`
  - `PUSHER_APP_CLUSTER=ap1`
  - `BROADCAST_DRIVER=pusher`
- `.env` tidak disertakan dalam arsip.
- Database notifications tetap berjalan walaupun Pusher tidak tersedia; realtime hanya fitur tambahan.
- Penerima notifikasi tetap mengikuti role lama. Pembatasan per-cabang tidak diubah karena skema relasi cabang dan aturan bisnis penerima belum menjadi bagian dari perubahan ini.

## Validasi
- PHP lint berhasil untuk 329 file PHP.
- `vendor/` tidak tersedia dalam arsip sehingga `php artisan route:list`, test Laravel, dan pengujian integrasi browser/Pusher tidak dapat dijalankan di lingkungan audit ini.
