# Hasil Audit & Refactoring — Absensi SMB VPM

Tanggal audit: 29 Desember 2026

## Prinsip perubahan
Perubahan dibuat secara konservatif: alur halaman, route utama, struktur database, model, dan tampilan yang tidak terbukti duplikat tidak diubah. Nama class lama untuk integrasi Fonnte tetap disediakan sebagai adapter kompatibilitas.

## Perbaikan yang dilakukan

1. **Satu implementasi utama Fonnte**
   - `app/Services/WhatsApp/FonnteService.php` menjadi pusat komunikasi API Fonnte.
   - `app/Services/fonteService.php` sekarang hanya adapter kompatibilitas yang mewarisi service utama, bukan salinan implementasi request/device lagi.
   - Import service lama yang tidak digunakan pada controller dibersihkan.

2. **Kontrak interface Fonnte diselaraskan**
   - Sebelumnya interface dan implementasi tidak cocok: pemanggilan QR, pengiriman pesan, dan disconnect menggunakan bentuk parameter/metode yang berbeda.
   - `WhatsAppGatewayInterface`, `FonnteService`, dan `DeviceConnectService` sekarang menggunakan kontrak QR yang konsisten.
   - `MessageService` memakai `sendTextMessage()` untuk alur pesan teks sederhana.
   - Pengiriman campaign di `FonteWhatsappController` tetap memakai `sendMessage($token, $payload, $file)` agar dukungan jadwal dan lampiran tidak hilang.

3. **Perbaikan alur disconnect dan delete Fonnte**
   - Menghapus token placeholder literal `TOKEN` pada controller disconnect.
   - Disconnect memakai token device yang tersimpan dan memeriksa status respons API.
   - Penghapusan device memakai token device, bukan kolom `fonnte_device_id` yang tidak ditemukan pada model/migration.
   - Respons API `status` dipakai untuk menentukan keberhasilan, bukan key `success` yang tidak sesuai format respons Fonnte.

4. **Perbaikan statistik device**
   - Mengganti `Devices::filter(...)` yang bukan operasi query Eloquent yang valid dengan filter pada collection hasil query.

5. **Pembatasan route debug**
   - Route `/tes-log` hanya didaftarkan pada environment `local`, sehingga tidak terbuka pada production.

6. **Pembersihan kode scaffold yang tidak berfungsi**
   - Menghapus `app/Http/Controllers/KelasController.php` dan `app/Http/Controllers/ProgressMateriController.php`. Keduanya hanya berisi method CRUD kosong dan tidak menjadi controller yang dipakai route. Controller aktif berada di namespace `Backend\Admin`.

7. **Pembersihan import route**
   - Merapikan nama import `KelasController` dan menghapus beberapa import yang tidak digunakan.

## Temuan yang sengaja tidak dihapus

- Nama method seperti `index`, `store`, `update`, dan `destroy` muncul pada banyak controller karena tiap controller menangani resource berbeda. Itu bukan duplikasi fungsi runtime dan menggabungkannya justru berisiko mengubah perilaku.
- Beberapa controller konten memiliki pola CRUD serupa. Belum dipindah ke base controller/trait karena validasi, upload, sorting, dan respons tiap modul perlu diuji satu per satu agar tidak merusak perilaku.
- Dua file view kosong yang memiliki isi identik dipertahankan karena nama/path view bisa saja dipanggil secara terpisah.
- Folder aset publik, template vendor, migration, dan file bisnis tidak dihapus hanya karena terlihat mirip.

## Pemeriksaan

- PHP syntax lint: **221 file PHP diperiksa, tidak ditemukan syntax error** pada folder `app`, `routes`, `database`, `tests`, dan `config`.
- Automated Laravel tests / `artisan route:list`: **belum dapat dijalankan** karena folder `vendor` tidak tersedia di arsip ini.
- Tidak ada pengujian koneksi langsung ke akun/API Fonnte karena memerlukan kredensial dan perangkat aktif.

## Catatan keamanan paket

File `.env` tidak disertakan pada ZIP hasil audit untuk mencegah kredensial database/API ikut tersebar. `.env.example` tetap disertakan. Simpan file `.env` lokal Anda yang lama; jangan menimpanya dengan `.env.example`. Jika arsip awal pernah dibagikan ke pihak lain, pertimbangkan rotasi token API dan password yang tersimpan di `.env`.

## Langkah verifikasi setelah dipasang

1. Jalankan `composer install`.
2. Pastikan konfigurasi `.env` lokal tetap benar.
3. Jalankan `php artisan optimize:clear`.
4. Jalankan `php artisan route:list`.
5. Uji login, absensi QR/manual, CRUD siswa/guru/jadwal/materi, upload, laporan, dan semua alur WhatsApp (QR, kirim teks, kirim file, jadwal, disconnect, delete).
6. Uji dengan device Fonnte non-produksi terlebih dahulu sebelum dipakai operasional.
