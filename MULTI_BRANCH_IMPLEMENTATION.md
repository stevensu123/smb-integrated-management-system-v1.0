## Aktivasi data legacy SMB VPM

Setelah seluruh migration diuji pada salinan database, jalankan `AssignLegacySmbVpmBranchSeeder` satu kali untuk membuat cabang SMB VPM, mengisi `cabang_id` yang masih NULL pada data operasional lama, dan membuat keanggotaan untuk akun lama yang belum memiliki cabang. Seeder mengecualikan SuperAdmin/AdminPusat dan tidak mengubah data yang sudah terikat cabang.

Konfigurasi opsional di `.env`: `SMB_LEGACY_BRANCH_CODE=SMB-VPM`, `SMB_LEGACY_BRANCH_NAME=SMB VPM`, `SMB_LEGACY_BRANCH_SLUG=smb-vpm`.

Backup dan uji restore wajib dilakukan sebelum aktivasi di database utama. Periksa jumlah data dan keanggotaan setelah seeder selesai.
