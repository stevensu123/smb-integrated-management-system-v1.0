# Multi-Branch SMB — Implementasi dan Prosedur Aktivasi

## Arsitektur
Aplikasi menggunakan satu database operasional bersama. Data setiap cabang diberi identitas cabang; tidak dibuat database terpisah untuk setiap cabang. Admin Pusat memiliki akses lintas cabang, sedangkan akun cabang wajib memiliki tepat satu keanggotaan cabang aktif.

## Prinsip keselamatan
1. Migration multi-cabang hanya menambah kolom nullable dan indeks/foreign key. Tidak menghapus tabel, kolom, atau data lama.
2. Data lama SMB VPM harus dipetakan ke record cabang SMB VPM sebelum pembatasan cabang diberlakukan.
3. Jangan aktifkan akses operasional akun cabang sebelum keanggotaannya aktif dan data legacy sudah dipetakan.
4. Jangan menjalankan migration di produksi tanpa backup database dan uji restore.
5. Endpoint, export, DataTable, relasi, upload, dan webhook wajib diuji terhadap akses lintas cabang.

## Urutan aktivasi
1. Jalankan migration pada salinan database pengujian.
2. Buat record cabang untuk SMB VPM sebagai cabang legacy.
3. Backfill identitas cabang untuk seluruh data operasional lama ke cabang legacy. Periksa jumlah baris sebelum/sesudah; jangan menebak pemetaan jika data campuran.
4. Buat cabang baru dan tetapkan akun pengguna ke satu cabang.
5. Aktifkan middleware keanggotaan cabang pada seluruh route operasional terautentikasi.
6. Uji dua akun cabang dan satu akun Admin Pusat: cabang A tidak dapat membaca/mengubah data cabang B; Admin Pusat dapat melihat keduanya.
7. Uji absensi, jadwal, approval, laporan, export, materi, CMS, notifikasi, dan integrasi Fonnte.

## Status implementasi
Scope model adalah lapisan perlindungan tambahan, bukan pengganti validasi kepemilikan relasi dan otorisasi controller. Modul yang belum memakai scope atau belum memiliki identitas cabang wajib diselesaikan sebelum sistem dinyatakan siap produksi.
