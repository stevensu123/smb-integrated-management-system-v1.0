
<?php

use App\Http\Controllers\Backend\Admin\AbsenManualController;
use App\Http\Controllers\Backend\Admin\AbsensiController;
use App\Http\Controllers\Backend\Admin\DashboardController;
use App\Http\Controllers\Backend\Admin\FonnteWebHookController;
use App\Http\Controllers\Backend\Admin\FonteWhatsappController;
use App\Http\Controllers\Backend\Admin\GuruApprovalController;
use App\Http\Controllers\Backend\Admin\GuruController;
use App\Http\Controllers\Backend\Admin\JadwalController;
use App\Http\Controllers\Backend\Admin\JadwalGuruController;
use App\Http\Controllers\Backend\Admin\KelasController;
use App\Http\Controllers\Backend\Admin\LaporanAbsensiController;
use App\Http\Controllers\Backend\Admin\MapelController;
use App\Http\Controllers\Backend\Admin\MateriAjarController;
use App\Http\Controllers\Backend\Admin\MateriController;
use App\Http\Controllers\Backend\Admin\MengajarController;
use App\Http\Controllers\Backend\Admin\ProgressMateriController;
use App\Http\Controllers\Backend\Admin\SesiController;
use App\Http\Controllers\Backend\Admin\SettingAdminController;
use App\Http\Controllers\Backend\Admin\SiswaApprovalController;
use App\Http\Controllers\Backend\Admin\SiswaController;

use App\Http\Controllers\Backend\Konten\About_usController;
use App\Http\Controllers\Backend\Konten\ActivitiesController;
use App\Http\Controllers\Backend\Konten\BannerController;
use App\Http\Controllers\Backend\Konten\ClassesController;
use App\Http\Controllers\Backend\Konten\ContactInformationController;
use App\Http\Controllers\Backend\Konten\EventsController;
use App\Http\Controllers\Backend\Konten\GalleriesController;
use App\Http\Controllers\Backend\Konten\TopBarFooterController;

use App\Http\Controllers\Frontend\Konten\WebsiteController;
use App\Http\Controllers\Auth\LoginController;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| ROUTE WEBSITE UTAMA
|--------------------------------------------------------------------------
*/

// Halaman utama
Route::get('/', [WebsiteController::class, 'index'])
    ->name('home');

// Website publik masing-masing cabang
Route::get('/{cabang:slug}', [WebsiteController::class, 'showCabang'])
    ->where(
        'cabang',
        '^(?!login$|register$|dashboard$|pusat$|fonnte$|konten$|Guru$|webhook$)[A-Za-z0-9-]+$'
    )
    ->name('website.cabang');


/*
|--------------------------------------------------------------------------
| LOGIN UTAMA
|--------------------------------------------------------------------------
*/
// Semua pengguna login melalui satu halaman
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');
    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.submit');
});

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| WEBHOOK FONNTE
|--------------------------------------------------------------------------
|
| Tetap di luar middleware auth karena dipanggil oleh server Fonnte.
|
*/
Route::match(
    ['get', 'post'],
    '/webhook/fonnte',
    [FonnteWebHookController::class, 'receive']
);

/*
|--------------------------------------------------------------------------
| DEBUG LOCAL
|--------------------------------------------------------------------------
*/
if (app()->environment('local')) {

    Route::get('/tes-log', function () {
        Log::error('INI TEST ERROR DARI ROUTE!');

        return 'Log ditulis';
    })->name('debug.test-log');
}

/*
|--------------------------------------------------------------------------
| BACKEND CABANG
|--------------------------------------------------------------------------
|
| Semua halaman backend cabang menggunakan URL:
|
| /{slug}/dashboard
| /{slug}/kelas
| /{slug}/guru
| /{slug}/Guru/jadwalguru
| /{slug}/konten/banner
| /{slug}/fonnte/devices
|
*/

Route::prefix('{slug}')
    ->where(['slug' => '^(?!pusat$)[A-Za-z0-9-]+$'])
    ->middleware(['auth', 'keanggotaan.cabang'])
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | ABSENSI
        |--------------------------------------------------------------------------
        */
        Route::get('/absen', [AbsensiController::class, 'index'])
            ->name('absen.index');

        Route::post('/absen-qr', [AbsensiController::class, 'absenQr'])
            ->name('absen.qr');

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD CABANG
        |--------------------------------------------------------------------------
        */
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard.index');


        /*
        |--------------------------------------------------------------------------
        | KELAS
        |--------------------------------------------------------------------------
        */
        Route::resource('kelas', KelasController::class);


        /*
        |--------------------------------------------------------------------------
        | MATA PELAJARAN
        |--------------------------------------------------------------------------
        */
        Route::resource('mapel', MapelController::class);


        /*
        |--------------------------------------------------------------------------
        | PENGATURAN ADMIN
        |--------------------------------------------------------------------------
        */
        Route::resource('setting', SettingAdminController::class);

        Route::post('/settings/toggle-wa', [SettingAdminController::class, 'toggleWa'])
            ->name('settings.toggle-wa');

        Route::post('/settings/toggle-converter', [SettingAdminController::class, 'toggleConverter'])
            ->name('settings.toggle-converter');


        /*
        |--------------------------------------------------------------------------
        | SESI
        |--------------------------------------------------------------------------
        */
        Route::resource('sesi', SesiController::class);


        /*
        |--------------------------------------------------------------------------
        | SISWA
        |--------------------------------------------------------------------------
        */
        Route::resource('students', SiswaController::class);

        Route::get('/student/approval', [SiswaApprovalController::class, 'approval'])
            ->name('student.approval');

        Route::post('/student/{id}/approve', [SiswaApprovalController::class, 'approve'])
            ->name('student.approve');

        Route::post('/student/{id}/reject', [SiswaApprovalController::class, 'reject'])
            ->name('student.reject');

        Route::post('/siswa/update-status', [SiswaController::class, 'updateStatus'])
            ->middleware(['role:Admin|SuperAdmin'])
            ->name('siswa.update-status');

        Route::get('/siswa/approval/log-rejected/ajax', [SiswaApprovalController::class, 'ajaxRejected'])
            ->name('siswa.log.rejected.ajax');

        Route::delete('/siswa/log-rejected/delete-all', [SiswaApprovalController::class, 'deleteAllRejectedLogs'])
            ->name('siswa.log.rejected.deleteAll');


        /*
        |--------------------------------------------------------------------------
        | GURU - PENGELOLAAN ADMIN
        |--------------------------------------------------------------------------
        */
        Route::delete('/guru/log-rejected/delete-all', [GuruApprovalController::class, 'deleteAllRejectedLogs'])
            ->name('guru.log.rejected.deleteAll');

        Route::post('/guru/update-status', [GuruController::class, 'updateStatus'])
            ->middleware(['role:Admin|SuperAdmin'])
            ->name('guru.update-status');

        Route::get('/guru/approval', [GuruApprovalController::class, 'approval'])
            ->name('guru.approval');

        Route::post('/guru/{id}/approve', [GuruApprovalController::class, 'approve'])
            ->name('guru.approve');

        Route::post('/guru/{id}/reject', [GuruApprovalController::class, 'reject'])
            ->name('guru.reject');

        Route::get('/guru/approval/log-rejected/ajax', [GuruApprovalController::class, 'ajaxRejected'])
            ->name('guru.log.rejected.ajax');

        Route::resource('guru', GuruController::class);


        /*
        |--------------------------------------------------------------------------
        | JADWAL
        |--------------------------------------------------------------------------
        */
        Route::get('/jadwal/{id}/assignsiswa', [JadwalController::class, 'assignSiswaForm'])
            ->name('jadwal.assignsiswa');

        Route::post('/jadwal/{id}/assignsiswa', [JadwalController::class, 'assignSiswaStore'])
            ->name('jadwal.assignsiswa.store');

        Route::delete('/jadwal/{id}/unassign-siswa/{siswaId}', [JadwalController::class, 'unassignSiswa'])
            ->name('jadwal.unassignsiswa');

        Route::delete('/jadwal/{guruId}/delete-siswa', [JadwalController::class, 'deleteSiswaByGuru']);

        Route::resource('jadwal', JadwalController::class);


        /*
        |--------------------------------------------------------------------------
        | MATERI
        |--------------------------------------------------------------------------
        */
        Route::post('/upload-ppt', [MateriController::class, 'uploadPpt'])
            ->name('upload.ppt');

        Route::get('/preview-pdf/{filename}', [MateriController::class, 'previewPdf'])
            ->name('preview.pdf');

        Route::resource('materi', MateriController::class);

        Route::resource('jurnal-mengajar', MateriAjarController::class);


        /*
        |--------------------------------------------------------------------------
        | MENGAJAR
        |--------------------------------------------------------------------------
        */
        Route::get('/jadwal-saya', [MengajarController::class, 'jadwalSaya'])
            ->name('jadwal-saya');
        Route::get('/mengajar/{jadwal}', [MengajarController::class, 'show'])
            ->name('mengajar.show');


        /*
        |--------------------------------------------------------------------------
        | LAPORAN ABSENSI
        |--------------------------------------------------------------------------
        */
        Route::resource('/laporanabsensi', LaporanAbsensiController::class);
        Route::get('/filter-absensi', [LaporanAbsensiController::class, 'filterAbsensi']);
        Route::get('/export-absensi', [LaporanAbsensiController::class, 'exportPdf']);

        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI
        |--------------------------------------------------------------------------
        */

        Route::post('/notifications/read-all', function () {
            $user = auth()->user();
            $user->unreadNotifications()->update([
                'read_at' => now()
            ]);
            return request()->expectsJson()
                ? response()->json([
                    'success' => true,
                    'unread_count' => 0
                ])
                : back()->with(
                    'success',
                    'Semua notifikasi telah ditandai dibaca.'
                );
        })->name('notifications.readAll');


        Route::post('/notifications/read/{id}', function (string $id) {
            $notification = auth()->user()
                ->unreadNotifications()
                ->whereKey($id)
                ->firstOrFail();
            $notification->markAsRead();
            return response()->json([
                'success' => true,
                'id' => $notification->id,
                'unread_count' => auth()->user()
                    ->unreadNotifications()
                    ->count(),
            ]);
        })->name('notifications.read');


        Route::get('/notifications/latest', function () {
            $user = auth()->user();
            return response()->json([
                'html' => view('partial_.notification_items', [
                    'notifications' => $user->unreadNotifications()
                        ->latest()
                        ->limit(10)
                        ->get(),
                ])->render(),
                'unread_count' => $user->unreadNotifications()->count(),
            ]);
        })->name('notifications.latest');


        /*
        |--------------------------------------------------------------------------
        | BACKEND GURU
        |--------------------------------------------------------------------------
        |
        | Contoh:
        | /smb-vpm/Guru/jadwalguru
        |
        */
        Route::prefix('Guru')
            ->middleware(['role:Guru|SuperAdmin'])
            ->group(function () {
                Route::get('/jadwalguru', [JadwalGuruController::class, 'index'])
                    ->name('jadwalguru.index');
                Route::get('/jadwalguru/{bulan}', [JadwalGuruController::class, 'showBulan'])
                    ->name('jadwalguru.bulan');
                Route::get('/jadwalguru/detail/{id}', [JadwalGuruController::class, 'detail'])
                    ->name('jadwalguru.detail');
                Route::get('/jadwalguru/mulai/{id}', [JadwalGuruController::class, 'mulaikelas'])
                    ->name('jadwalguru.start');
                Route::get('/jadwalguru/materi/{id}', [JadwalGuruController::class, 'materi'])
                    ->name('jadwalguru.materi');

                // Progress materi
                Route::get('/progress/{jadwal}', [ProgressMateriController::class, 'form'])
                    ->name('guru.progress.form');

                Route::post('/progress/{jadwal}', [ProgressMateriController::class, 'store'])
                    ->name('jadwalguru.progress.store');

                Route::get('/progress/load/{jadwal}', [ProgressMateriController::class, 'load'])
                    ->name('jadwalguru.progress.load');

                // Absensi guru
                Route::get('/jadwalguru/absen/{id}', [AbsenManualController::class, 'absenView'])
                    ->name('jadwal.absen.view');

                Route::post('/jadwalguru/absen/{id}', [AbsenManualController::class, 'absenStore'])
                    ->name('jadwal.absen.store');
            });

        /*
        |--------------------------------------------------------------------------
        | MANAJEMEN KONTEN WEBSITE CABANG
        |--------------------------------------------------------------------------
        |
        | Contoh:
        | /smb-vpm/konten/banner
        |
        */
        Route::prefix('konten')
            ->group(function () {
                // Banner
                Route::get('/banner/check-order-zero', [BannerController::class, 'checkOrderZero'])
                    ->name('banner.check-order-zero');
                Route::post('/banner/upload-temp', [BannerController::class, 'uploadTemp'])
                    ->name('banner.upload-temp');
                Route::resource('banner', BannerController::class);

                // Activities
                Route::get('/activities/check-order-zero', [ActivitiesController::class, 'checkOrderZero'])
                    ->name('activities.check-order-zero');
                Route::get('/activities/icons', [ActivitiesController::class, 'getIcons'])
                    ->name('activities.icons');
                Route::resource('activities', ActivitiesController::class);

                // Classes
                Route::get('/classes/check-order-zero', [ClassesController::class, 'checkOrderZero'])
                    ->name('classes.check-order-zero');
                Route::post('/classes/upload-temp', [ClassesController::class, 'uploadTemp'])
                    ->name('classes.upload-temp');
                Route::resource('classes', ClassesController::class);

                // About Us
                Route::post('/about-us/toggle', [About_usController::class, 'toggle'])
                    ->name('about-us.toggle');
                Route::get('/about-us', [About_usController::class, 'edit'])
                    ->name('about-us.index');
                Route::post('/about-us/update', [About_usController::class, 'update'])
                    ->name('about-us.update');
                Route::post('/about-us/upload-temp', [About_usController::class, 'uploadTemp'])
                    ->name('about-us.upload-temp');

                // Events
                Route::get('/events/check-order-zero', [EventsController::class, 'checkOrderZero'])
                    ->name('events.check-order-zero');
                Route::post('/events/upload-temp', [EventsController::class, 'uploadTemp'])
                    ->name('events.upload-temp');
                Route::resource('events', EventsController::class);

                // Galleries
                Route::get('/galleries/check-order-zero', [GalleriesController::class, 'checkOrderZero'])
                    ->name('galleries.check-order-zero');
                Route::post('/galleries/upload-temp', [GalleriesController::class, 'uploadTemp'])
                    ->name('galleries.upload-temp');
                Route::resource('galleries', GalleriesController::class);

                // Contact Information
                Route::post('/contact_information/toggle', [ContactInformationController::class, 'toggle'])
                    ->name('contact_info.toggle');
                Route::resource('contact_information', ContactInformationController::class);

                // Generate gradient
                Route::get('/generate-gradient', function () {
                    return response()->json([
                        'gradient' => generateUniqueGradient()
                    ]);
                })->name('generate.gradient');

                // Topbar Footer
                Route::post('/topbarfooter/upload-temp', [TopBarFooterController::class, 'uploadTemp'])
                    ->name('topbarfooter.upload-temp');
                Route::post('/topbarfooter/toggle', [TopBarFooterController::class, 'toggle'])
                    ->name('topbarfooter.toggle');
                Route::resource('topbarfooter', TopBarFooterController::class);
            });


        /*
        |--------------------------------------------------------------------------
        | INTEGRASI FONNTE
        |--------------------------------------------------------------------------
        |
        | Contoh:
        | /smb-vpm/fonnte/devices
        |
        */
        Route::prefix('fonnte')
            ->middleware(['auth.404'])
            ->group(function () {
                Route::get('/devices', [FonteWhatsappController::class, 'index'])
                    ->name('devices.index');
                Route::post('/devices/store', [FonteWhatsappController::class, 'store'])
                    ->name('fonnte.add-device');
                Route::post('/devices/{device}/qr', [FonteWhatsappController::class, 'qr'])
                    ->name('devices.qr');
                Route::get('/devices/{device}/status', [FonteWhatsappController::class, 'status'])
                    ->name('devices.status');
                Route::get('/dashboard/stats', [FonteWhatsappController::class, 'stats'])
                    ->name('dashboard.stats');
                Route::get('/devices/create', [FonteWhatsappController::class, 'create'])
                    ->name('devices.create');
                Route::post('/disconnect-device', [FonteWhatsappController::class, 'disconnect']);
                Route::delete('/devices/{id}', [FonteWhatsappController::class, 'destroy']);
                Route::get('/devices/search', [FonteWhatsappController::class, 'search'])
                    ->name('devices.search');

                // Kontak Fonnte
                Route::get('/fonnte/contacts/create', [FonteWhatsappController::class, 'Contact_create'])
                    ->name('fonnte.contacts.create');
                Route::post('/fonnte/contacts/store', [FonteWhatsappController::class, 'contact_store'])
                    ->name('fonnte.contacts.store');
                Route::post('/fonnte/contacts/import', [FonteWhatsappController::class, 'import_contact_csv'])
                    ->name('fonnte.contacts.import');

                // Kontak siswa
                Route::get('/contacts/students/list', [FonteWhatsappController::class, 'getStudents'])
                    ->name('fonnte.contacts.students.list');
                Route::get('/contacts/students/{id}/detail', [FonteWhatsappController::class, 'getStudentDetail'])
                    ->name('fonnte.contacts.students.detail');
                Route::post('/contacts/import-selected', [FonteWhatsappController::class, 'importSelectedStudents'])
                    ->name('fonnte.contacts.import.selected');
                Route::get('/devices/{id}/contacts', [FonteWhatsappController::class, 'list_contacts'])
                    ->name('devices.list.contacts');

                // Kirim pesan
                Route::get('/message', [FonteWhatsappController::class, 'view_send_message']);
                Route::post('/send/group', [FonteWhatsappController::class, 'sendGroup'])
                    ->name('fonnte.send.group');

                // Grup dan status webhook
                Route::get('/devices/{device}/groups', [FonteWhatsappController::class, 'groups'])
                    ->name('fonnte.devices.groups');
                Route::get('/fonnte/contacts', [FonteWhatsappController::class, 'contacts_list'])
                    ->name('fonnte.devices.contacts');
                Route::get('/devices/{device}/webhook-status', [FonteWhatsappController::class, 'statuswebhook']);
                Route::post('/set-webhook', [FonteWhatsappController::class, 'setWebhook']);
            });
    });
])
    ->middleware(['auth', 'keanggotaan.cabang'])
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | ABSENSI
        |--------------------------------------------------------------------------
        */
        Route::get('/absen', [AbsensiController::class, 'index'])
            ->name('absen.index');

        Route::post('/absen-qr', [AbsensiController::class, 'absenQr'])
            ->name('absen.qr');

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD CABANG
        |--------------------------------------------------------------------------
        */
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard.index');


        /*
        |--------------------------------------------------------------------------
        | KELAS
        |--------------------------------------------------------------------------
        */
        Route::resource('kelas', KelasController::class);


        /*
        |--------------------------------------------------------------------------
        | MATA PELAJARAN
        |--------------------------------------------------------------------------
        */
        Route::resource('mapel', MapelController::class);


        /*
        |--------------------------------------------------------------------------
        | PENGATURAN ADMIN
        |--------------------------------------------------------------------------
        */
        Route::resource('setting', SettingAdminController::class);

        Route::post('/settings/toggle-wa', [SettingAdminController::class, 'toggleWa'])
            ->name('settings.toggle-wa');

        Route::post('/settings/toggle-converter', [SettingAdminController::class, 'toggleConverter'])
            ->name('settings.toggle-converter');


        /*
        |--------------------------------------------------------------------------
        | SESI
        |--------------------------------------------------------------------------
        */
        Route::resource('sesi', SesiController::class);


        /*
        |--------------------------------------------------------------------------
        | SISWA
        |--------------------------------------------------------------------------
        */
        Route::resource('students', SiswaController::class);

        Route::get('/student/approval', [SiswaApprovalController::class, 'approval'])
            ->name('student.approval');

        Route::post('/student/{id}/approve', [SiswaApprovalController::class, 'approve'])
            ->name('student.approve');

        Route::post('/student/{id}/reject', [SiswaApprovalController::class, 'reject'])
            ->name('student.reject');

        Route::post('/siswa/update-status', [SiswaController::class, 'updateStatus'])
            ->middleware(['role:Admin|SuperAdmin'])
            ->name('siswa.update-status');

        Route::get('/siswa/approval/log-rejected/ajax', [SiswaApprovalController::class, 'ajaxRejected'])
            ->name('siswa.log.rejected.ajax');

        Route::delete('/siswa/log-rejected/delete-all', [SiswaApprovalController::class, 'deleteAllRejectedLogs'])
            ->name('siswa.log.rejected.deleteAll');


        /*
        |--------------------------------------------------------------------------
        | GURU - PENGELOLAAN ADMIN
        |--------------------------------------------------------------------------
        */
        Route::delete('/guru/log-rejected/delete-all', [GuruApprovalController::class, 'deleteAllRejectedLogs'])
            ->name('guru.log.rejected.deleteAll');

        Route::post('/guru/update-status', [GuruController::class, 'updateStatus'])
            ->middleware(['role:Admin|SuperAdmin'])
            ->name('guru.update-status');

        Route::get('/guru/approval', [GuruApprovalController::class, 'approval'])
            ->name('guru.approval');

        Route::post('/guru/{id}/approve', [GuruApprovalController::class, 'approve'])
            ->name('guru.approve');

        Route::post('/guru/{id}/reject', [GuruApprovalController::class, 'reject'])
            ->name('guru.reject');

        Route::get('/guru/approval/log-rejected/ajax', [GuruApprovalController::class, 'ajaxRejected'])
            ->name('guru.log.rejected.ajax');

        Route::resource('guru', GuruController::class);


        /*
        |--------------------------------------------------------------------------
        | JADWAL
        |--------------------------------------------------------------------------
        */
        Route::get('/jadwal/{id}/assignsiswa', [JadwalController::class, 'assignSiswaForm'])
            ->name('jadwal.assignsiswa');

        Route::post('/jadwal/{id}/assignsiswa', [JadwalController::class, 'assignSiswaStore'])
            ->name('jadwal.assignsiswa.store');

        Route::delete('/jadwal/{id}/unassign-siswa/{siswaId}', [JadwalController::class, 'unassignSiswa'])
            ->name('jadwal.unassignsiswa');

        Route::delete('/jadwal/{guruId}/delete-siswa', [JadwalController::class, 'deleteSiswaByGuru']);

        Route::resource('jadwal', JadwalController::class);


        /*
        |--------------------------------------------------------------------------
        | MATERI
        |--------------------------------------------------------------------------
        */
        Route::post('/upload-ppt', [MateriController::class, 'uploadPpt'])
            ->name('upload.ppt');

        Route::get('/preview-pdf/{filename}', [MateriController::class, 'previewPdf'])
            ->name('preview.pdf');

        Route::resource('materi', MateriController::class);

        Route::resource('jurnal-mengajar', MateriAjarController::class);


        /*
        |--------------------------------------------------------------------------
        | MENGAJAR
        |--------------------------------------------------------------------------
        */
        Route::get('/jadwal-saya', [MengajarController::class, 'jadwalSaya'])
            ->name('jadwal-saya');
        Route::get('/mengajar/{jadwal}', [MengajarController::class, 'show'])
            ->name('mengajar.show');


        /*
        |--------------------------------------------------------------------------
        | LAPORAN ABSENSI
        |--------------------------------------------------------------------------
        */
        Route::resource('/laporanabsensi', LaporanAbsensiController::class);
        Route::get('/filter-absensi', [LaporanAbsensiController::class, 'filterAbsensi']);
        Route::get('/export-absensi', [LaporanAbsensiController::class, 'exportPdf']);

        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI
        |--------------------------------------------------------------------------
        */

        Route::post('/notifications/read-all', function () {
            $user = auth()->user();
            $user->unreadNotifications()->update([
                'read_at' => now()
            ]);
            return request()->expectsJson()
                ? response()->json([
                    'success' => true,
                    'unread_count' => 0
                ])
                : back()->with(
                    'success',
                    'Semua notifikasi telah ditandai dibaca.'
                );
        })->name('notifications.readAll');


        Route::post('/notifications/read/{id}', function (string $id) {
            $notification = auth()->user()
                ->unreadNotifications()
                ->whereKey($id)
                ->firstOrFail();
            $notification->markAsRead();
            return response()->json([
                'success' => true,
                'id' => $notification->id,
                'unread_count' => auth()->user()
                    ->unreadNotifications()
                    ->count(),
            ]);
        })->name('notifications.read');


        Route::get('/notifications/latest', function () {
            $user = auth()->user();
            return response()->json([
                'html' => view('partial_.notification_items', [
                    'notifications' => $user->unreadNotifications()
                        ->latest()
                        ->limit(10)
                        ->get(),
                ])->render(),
                'unread_count' => $user->unreadNotifications()->count(),
            ]);
        })->name('notifications.latest');


        /*
        |--------------------------------------------------------------------------
        | BACKEND GURU
        |--------------------------------------------------------------------------
        |
        | Contoh:
        | /smb-vpm/Guru/jadwalguru
        |
        */
        Route::prefix('Guru')
            ->middleware(['role:Guru|SuperAdmin'])
            ->group(function () {
                Route::get('/jadwalguru', [JadwalGuruController::class, 'index'])
                    ->name('jadwalguru.index');
                Route::get('/jadwalguru/{bulan}', [JadwalGuruController::class, 'showBulan'])
                    ->name('jadwalguru.bulan');
                Route::get('/jadwalguru/detail/{id}', [JadwalGuruController::class, 'detail'])
                    ->name('jadwalguru.detail');
                Route::get('/jadwalguru/mulai/{id}', [JadwalGuruController::class, 'mulaikelas'])
                    ->name('jadwalguru.start');
                Route::get('/jadwalguru/materi/{id}', [JadwalGuruController::class, 'materi'])
                    ->name('jadwalguru.materi');

                // Progress materi
                Route::get('/progress/{jadwal}', [ProgressMateriController::class, 'form'])
                    ->name('guru.progress.form');

                Route::post('/progress/{jadwal}', [ProgressMateriController::class, 'store'])
                    ->name('jadwalguru.progress.store');

                Route::get('/progress/load/{jadwal}', [ProgressMateriController::class, 'load'])
                    ->name('jadwalguru.progress.load');

                // Absensi guru
                Route::get('/jadwalguru/absen/{id}', [AbsenManualController::class, 'absenView'])
                    ->name('jadwal.absen.view');

                Route::post('/jadwalguru/absen/{id}', [AbsenManualController::class, 'absenStore'])
                    ->name('jadwal.absen.store');
            });

        /*
        |--------------------------------------------------------------------------
        | MANAJEMEN KONTEN WEBSITE CABANG
        |--------------------------------------------------------------------------
        |
        | Contoh:
        | /smb-vpm/konten/banner
        |
        */
        Route::prefix('konten')
            ->group(function () {
                // Banner
                Route::get('/banner/check-order-zero', [BannerController::class, 'checkOrderZero'])
                    ->name('banner.check-order-zero');
                Route::post('/banner/upload-temp', [BannerController::class, 'uploadTemp'])
                    ->name('banner.upload-temp');
                Route::resource('banner', BannerController::class);

                // Activities
                Route::get('/activities/check-order-zero', [ActivitiesController::class, 'checkOrderZero'])
                    ->name('activities.check-order-zero');
                Route::get('/activities/icons', [ActivitiesController::class, 'getIcons'])
                    ->name('activities.icons');
                Route::resource('activities', ActivitiesController::class);

                // Classes
                Route::get('/classes/check-order-zero', [ClassesController::class, 'checkOrderZero'])
                    ->name('classes.check-order-zero');
                Route::post('/classes/upload-temp', [ClassesController::class, 'uploadTemp'])
                    ->name('classes.upload-temp');
                Route::resource('classes', ClassesController::class);

                // About Us
                Route::post('/about-us/toggle', [About_usController::class, 'toggle'])
                    ->name('about-us.toggle');
                Route::get('/about-us', [About_usController::class, 'edit'])
                    ->name('about-us.index');
                Route::post('/about-us/update', [About_usController::class, 'update'])
                    ->name('about-us.update');
                Route::post('/about-us/upload-temp', [About_usController::class, 'uploadTemp'])
                    ->name('about-us.upload-temp');

                // Events
                Route::get('/events/check-order-zero', [EventsController::class, 'checkOrderZero'])
                    ->name('events.check-order-zero');
                Route::post('/events/upload-temp', [EventsController::class, 'uploadTemp'])
                    ->name('events.upload-temp');
                Route::resource('events', EventsController::class);

                // Galleries
                Route::get('/galleries/check-order-zero', [GalleriesController::class, 'checkOrderZero'])
                    ->name('galleries.check-order-zero');
                Route::post('/galleries/upload-temp', [GalleriesController::class, 'uploadTemp'])
                    ->name('galleries.upload-temp');
                Route::resource('galleries', GalleriesController::class);

                // Contact Information
                Route::post('/contact_information/toggle', [ContactInformationController::class, 'toggle'])
                    ->name('contact_info.toggle');
                Route::resource('contact_information', ContactInformationController::class);

                // Generate gradient
                Route::get('/generate-gradient', function () {
                    return response()->json([
                        'gradient' => generateUniqueGradient()
                    ]);
                })->name('generate.gradient');

                // Topbar Footer
                Route::post('/topbarfooter/upload-temp', [TopBarFooterController::class, 'uploadTemp'])
                    ->name('topbarfooter.upload-temp');
                Route::post('/topbarfooter/toggle', [TopBarFooterController::class, 'toggle'])
                    ->name('topbarfooter.toggle');
                Route::resource('topbarfooter', TopBarFooterController::class);
            });


        /*
        |--------------------------------------------------------------------------
        | INTEGRASI FONNTE
        |--------------------------------------------------------------------------
        |
        | Contoh:
        | /smb-vpm/fonnte/devices
        |
        */
        Route::prefix('fonnte')
            ->middleware(['auth.404'])
            ->group(function () {
                Route::get('/devices', [FonteWhatsappController::class, 'index'])
                    ->name('devices.index');
                Route::post('/devices/store', [FonteWhatsappController::class, 'store'])
                    ->name('fonnte.add-device');
                Route::post('/devices/{device}/qr', [FonteWhatsappController::class, 'qr'])
                    ->name('devices.qr');
                Route::get('/devices/{device}/status', [FonteWhatsappController::class, 'status'])
                    ->name('devices.status');
                Route::get('/dashboard/stats', [FonteWhatsappController::class, 'stats'])
                    ->name('dashboard.stats');
                Route::get('/devices/create', [FonteWhatsappController::class, 'create'])
                    ->name('devices.create');
                Route::post('/disconnect-device', [FonteWhatsappController::class, 'disconnect']);
                Route::delete('/devices/{id}', [FonteWhatsappController::class, 'destroy']);
                Route::get('/devices/search', [FonteWhatsappController::class, 'search'])
                    ->name('devices.search');

                // Kontak Fonnte
                Route::get('/fonnte/contacts/create', [FonteWhatsappController::class, 'Contact_create'])
                    ->name('fonnte.contacts.create');
                Route::post('/fonnte/contacts/store', [FonteWhatsappController::class, 'contact_store'])
                    ->name('fonnte.contacts.store');
                Route::post('/fonnte/contacts/import', [FonteWhatsappController::class, 'import_contact_csv'])
                    ->name('fonnte.contacts.import');

                // Kontak siswa
                Route::get('/contacts/students/list', [FonteWhatsappController::class, 'getStudents'])
                    ->name('fonnte.contacts.students.list');
                Route::get('/contacts/students/{id}/detail', [FonteWhatsappController::class, 'getStudentDetail'])
                    ->name('fonnte.contacts.students.detail');
                Route::post('/contacts/import-selected', [FonteWhatsappController::class, 'importSelectedStudents'])
                    ->name('fonnte.contacts.import.selected');
                Route::get('/devices/{id}/contacts', [FonteWhatsappController::class, 'list_contacts'])
                    ->name('devices.list.contacts');

                // Kirim pesan
                Route::get('/message', [FonteWhatsappController::class, 'view_send_message']);
                Route::post('/send/group', [FonteWhatsappController::class, 'sendGroup'])
                    ->name('fonnte.send.group');

                // Grup dan status webhook
                Route::get('/devices/{device}/groups', [FonteWhatsappController::class, 'groups'])
                    ->name('fonnte.devices.groups');
                Route::get('/fonnte/contacts', [FonteWhatsappController::class, 'contacts_list'])
                    ->name('fonnte.devices.contacts');
                Route::get('/devices/{device}/webhook-status', [FonteWhatsappController::class, 'statuswebhook']);
                Route::post('/set-webhook', [FonteWhatsappController::class, 'setWebhook']);
            });
    });
])
    ->middleware(['auth', 'keanggotaan.cabang'])
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | ABSENSI
        |--------------------------------------------------------------------------
        */
        Route::get('/absen', [AbsensiController::class, 'index'])
            ->name('absen.index');

        Route::post('/absen-qr', [AbsensiController::class, 'absenQr'])
            ->name('absen.qr');

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD CABANG
        |--------------------------------------------------------------------------
        */
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard.index');


        /*
        |--------------------------------------------------------------------------
        | KELAS
        |--------------------------------------------------------------------------
        */
        Route::resource('kelas', KelasController::class);


        /*
        |--------------------------------------------------------------------------
        | MATA PELAJARAN
        |--------------------------------------------------------------------------
        */
        Route::resource('mapel', MapelController::class);


        /*
        |--------------------------------------------------------------------------
        | PENGATURAN ADMIN
        |--------------------------------------------------------------------------
        */
        Route::resource('setting', SettingAdminController::class);

        Route::post('/settings/toggle-wa', [SettingAdminController::class, 'toggleWa'])
            ->name('settings.toggle-wa');

        Route::post('/settings/toggle-converter', [SettingAdminController::class, 'toggleConverter'])
            ->name('settings.toggle-converter');


        /*
        |--------------------------------------------------------------------------
        | SESI
        |--------------------------------------------------------------------------
        */
        Route::resource('sesi', SesiController::class);


        /*
        |--------------------------------------------------------------------------
        | SISWA
        |--------------------------------------------------------------------------
        */
        Route::resource('students', SiswaController::class);

        Route::get('/student/approval', [SiswaApprovalController::class, 'approval'])
            ->name('student.approval');

        Route::post('/student/{id}/approve', [SiswaApprovalController::class, 'approve'])
            ->name('student.approve');

        Route::post('/student/{id}/reject', [SiswaApprovalController::class, 'reject'])
            ->name('student.reject');

        Route::post('/siswa/update-status', [SiswaController::class, 'updateStatus'])
            ->middleware(['role:Admin|SuperAdmin'])
            ->name('siswa.update-status');

        Route::get('/siswa/approval/log-rejected/ajax', [SiswaApprovalController::class, 'ajaxRejected'])
            ->name('siswa.log.rejected.ajax');

        Route::delete('/siswa/log-rejected/delete-all', [SiswaApprovalController::class, 'deleteAllRejectedLogs'])
            ->name('siswa.log.rejected.deleteAll');


        /*
        |--------------------------------------------------------------------------
        | GURU - PENGELOLAAN ADMIN
        |--------------------------------------------------------------------------
        */
        Route::delete('/guru/log-rejected/delete-all', [GuruApprovalController::class, 'deleteAllRejectedLogs'])
            ->name('guru.log.rejected.deleteAll');

        Route::post('/guru/update-status', [GuruController::class, 'updateStatus'])
            ->middleware(['role:Admin|SuperAdmin'])
            ->name('guru.update-status');

        Route::get('/guru/approval', [GuruApprovalController::class, 'approval'])
            ->name('guru.approval');

        Route::post('/guru/{id}/approve', [GuruApprovalController::class, 'approve'])
            ->name('guru.approve');

        Route::post('/guru/{id}/reject', [GuruApprovalController::class, 'reject'])
            ->name('guru.reject');

        Route::get('/guru/approval/log-rejected/ajax', [GuruApprovalController::class, 'ajaxRejected'])
            ->name('guru.log.rejected.ajax');

        Route::resource('guru', GuruController::class);


        /*
        |--------------------------------------------------------------------------
        | JADWAL
        |--------------------------------------------------------------------------
        */
        Route::get('/jadwal/{id}/assignsiswa', [JadwalController::class, 'assignSiswaForm'])
            ->name('jadwal.assignsiswa');

        Route::post('/jadwal/{id}/assignsiswa', [JadwalController::class, 'assignSiswaStore'])
            ->name('jadwal.assignsiswa.store');

        Route::delete('/jadwal/{id}/unassign-siswa/{siswaId}', [JadwalController::class, 'unassignSiswa'])
            ->name('jadwal.unassignsiswa');

        Route::delete('/jadwal/{guruId}/delete-siswa', [JadwalController::class, 'deleteSiswaByGuru']);

        Route::resource('jadwal', JadwalController::class);


        /*
        |--------------------------------------------------------------------------
        | MATERI
        |--------------------------------------------------------------------------
        */
        Route::post('/upload-ppt', [MateriController::class, 'uploadPpt'])
            ->name('upload.ppt');

        Route::get('/preview-pdf/{filename}', [MateriController::class, 'previewPdf'])
            ->name('preview.pdf');

        Route::resource('materi', MateriController::class);

        Route::resource('jurnal-mengajar', MateriAjarController::class);


        /*
        |--------------------------------------------------------------------------
        | MENGAJAR
        |--------------------------------------------------------------------------
        */
        Route::get('/jadwal-saya', [MengajarController::class, 'jadwalSaya'])
            ->name('jadwal-saya');
        Route::get('/mengajar/{jadwal}', [MengajarController::class, 'show'])
            ->name('mengajar.show');


        /*
        |--------------------------------------------------------------------------
        | LAPORAN ABSENSI
        |--------------------------------------------------------------------------
        */
        Route::resource('/laporanabsensi', LaporanAbsensiController::class);
        Route::get('/filter-absensi', [LaporanAbsensiController::class, 'filterAbsensi']);
        Route::get('/export-absensi', [LaporanAbsensiController::class, 'exportPdf']);

        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI
        |--------------------------------------------------------------------------
        */

        Route::post('/notifications/read-all', function () {
            $user = auth()->user();
            $user->unreadNotifications()->update([
                'read_at' => now()
            ]);
            return request()->expectsJson()
                ? response()->json([
                    'success' => true,
                    'unread_count' => 0
                ])
                : back()->with(
                    'success',
                    'Semua notifikasi telah ditandai dibaca.'
                );
        })->name('notifications.readAll');


        Route::post('/notifications/read/{id}', function (string $id) {
            $notification = auth()->user()
                ->unreadNotifications()
                ->whereKey($id)
                ->firstOrFail();
            $notification->markAsRead();
            return response()->json([
                'success' => true,
                'id' => $notification->id,
                'unread_count' => auth()->user()
                    ->unreadNotifications()
                    ->count(),
            ]);
        })->name('notifications.read');


        Route::get('/notifications/latest', function () {
            $user = auth()->user();
            return response()->json([
                'html' => view('partial_.notification_items', [
                    'notifications' => $user->unreadNotifications()
                        ->latest()
                        ->limit(10)
                        ->get(),
                ])->render(),
                'unread_count' => $user->unreadNotifications()->count(),
            ]);
        })->name('notifications.latest');


        /*
        |--------------------------------------------------------------------------
        | BACKEND GURU
        |--------------------------------------------------------------------------
        |
        | Contoh:
        | /smb-vpm/Guru/jadwalguru
        |
        */
        Route::prefix('Guru')
            ->middleware(['role:Guru|SuperAdmin'])
            ->group(function () {
                Route::get('/jadwalguru', [JadwalGuruController::class, 'index'])
                    ->name('jadwalguru.index');
                Route::get('/jadwalguru/{bulan}', [JadwalGuruController::class, 'showBulan'])
                    ->name('jadwalguru.bulan');
                Route::get('/jadwalguru/detail/{id}', [JadwalGuruController::class, 'detail'])
                    ->name('jadwalguru.detail');
                Route::get('/jadwalguru/mulai/{id}', [JadwalGuruController::class, 'mulaikelas'])
                    ->name('jadwalguru.start');
                Route::get('/jadwalguru/materi/{id}', [JadwalGuruController::class, 'materi'])
                    ->name('jadwalguru.materi');

                // Progress materi
                Route::get('/progress/{jadwal}', [ProgressMateriController::class, 'form'])
                    ->name('guru.progress.form');

                Route::post('/progress/{jadwal}', [ProgressMateriController::class, 'store'])
                    ->name('jadwalguru.progress.store');

                Route::get('/progress/load/{jadwal}', [ProgressMateriController::class, 'load'])
                    ->name('jadwalguru.progress.load');

                // Absensi guru
                Route::get('/jadwalguru/absen/{id}', [AbsenManualController::class, 'absenView'])
                    ->name('jadwal.absen.view');

                Route::post('/jadwalguru/absen/{id}', [AbsenManualController::class, 'absenStore'])
                    ->name('jadwal.absen.store');
            });

        /*
        |--------------------------------------------------------------------------
        | MANAJEMEN KONTEN WEBSITE CABANG
        |--------------------------------------------------------------------------
        |
        | Contoh:
        | /smb-vpm/konten/banner
        |
        */
        Route::prefix('konten')
            ->group(function () {
                // Banner
                Route::get('/banner/check-order-zero', [BannerController::class, 'checkOrderZero'])
                    ->name('banner.check-order-zero');
                Route::post('/banner/upload-temp', [BannerController::class, 'uploadTemp'])
                    ->name('banner.upload-temp');
                Route::resource('banner', BannerController::class);

                // Activities
                Route::get('/activities/check-order-zero', [ActivitiesController::class, 'checkOrderZero'])
                    ->name('activities.check-order-zero');
                Route::get('/activities/icons', [ActivitiesController::class, 'getIcons'])
                    ->name('activities.icons');
                Route::resource('activities', ActivitiesController::class);

                // Classes
                Route::get('/classes/check-order-zero', [ClassesController::class, 'checkOrderZero'])
                    ->name('classes.check-order-zero');
                Route::post('/classes/upload-temp', [ClassesController::class, 'uploadTemp'])
                    ->name('classes.upload-temp');
                Route::resource('classes', ClassesController::class);

                // About Us
                Route::post('/about-us/toggle', [About_usController::class, 'toggle'])
                    ->name('about-us.toggle');
                Route::get('/about-us', [About_usController::class, 'edit'])
                    ->name('about-us.index');
                Route::post('/about-us/update', [About_usController::class, 'update'])
                    ->name('about-us.update');
                Route::post('/about-us/upload-temp', [About_usController::class, 'uploadTemp'])
                    ->name('about-us.upload-temp');

                // Events
                Route::get('/events/check-order-zero', [EventsController::class, 'checkOrderZero'])
                    ->name('events.check-order-zero');
                Route::post('/events/upload-temp', [EventsController::class, 'uploadTemp'])
                    ->name('events.upload-temp');
                Route::resource('events', EventsController::class);

                // Galleries
                Route::get('/galleries/check-order-zero', [GalleriesController::class, 'checkOrderZero'])
                    ->name('galleries.check-order-zero');
                Route::post('/galleries/upload-temp', [GalleriesController::class, 'uploadTemp'])
                    ->name('galleries.upload-temp');
                Route::resource('galleries', GalleriesController::class);

                // Contact Information
                Route::post('/contact_information/toggle', [ContactInformationController::class, 'toggle'])
                    ->name('contact_info.toggle');
                Route::resource('contact_information', ContactInformationController::class);

                // Generate gradient
                Route::get('/generate-gradient', function () {
                    return response()->json([
                        'gradient' => generateUniqueGradient()
                    ]);
                })->name('generate.gradient');

                // Topbar Footer
                Route::post('/topbarfooter/upload-temp', [TopBarFooterController::class, 'uploadTemp'])
                    ->name('topbarfooter.upload-temp');
                Route::post('/topbarfooter/toggle', [TopBarFooterController::class, 'toggle'])
                    ->name('topbarfooter.toggle');
                Route::resource('topbarfooter', TopBarFooterController::class);
            });


        /*
        |--------------------------------------------------------------------------
        | INTEGRASI FONNTE
        |--------------------------------------------------------------------------
        |
        | Contoh:
        | /smb-vpm/fonnte/devices
        |
        */
        Route::prefix('fonnte')
            ->middleware(['auth.404'])
            ->group(function () {
                Route::get('/devices', [FonteWhatsappController::class, 'index'])
                    ->name('devices.index');
                Route::post('/devices/store', [FonteWhatsappController::class, 'store'])
                    ->name('fonnte.add-device');
                Route::post('/devices/{device}/qr', [FonteWhatsappController::class, 'qr'])
                    ->name('devices.qr');
                Route::get('/devices/{device}/status', [FonteWhatsappController::class, 'status'])
                    ->name('devices.status');
                Route::get('/dashboard/stats', [FonteWhatsappController::class, 'stats'])
                    ->name('dashboard.stats');
                Route::get('/devices/create', [FonteWhatsappController::class, 'create'])
                    ->name('devices.create');
                Route::post('/disconnect-device', [FonteWhatsappController::class, 'disconnect']);
                Route::delete('/devices/{id}', [FonteWhatsappController::class, 'destroy']);
                Route::get('/devices/search', [FonteWhatsappController::class, 'search'])
                    ->name('devices.search');

                // Kontak Fonnte
                Route::get('/fonnte/contacts/create', [FonteWhatsappController::class, 'Contact_create'])
                    ->name('fonnte.contacts.create');
                Route::post('/fonnte/contacts/store', [FonteWhatsappController::class, 'contact_store'])
                    ->name('fonnte.contacts.store');
                Route::post('/fonnte/contacts/import', [FonteWhatsappController::class, 'import_contact_csv'])
                    ->name('fonnte.contacts.import');

                // Kontak siswa
                Route::get('/contacts/students/list', [FonteWhatsappController::class, 'getStudents'])
                    ->name('fonnte.contacts.students.list');
                Route::get('/contacts/students/{id}/detail', [FonteWhatsappController::class, 'getStudentDetail'])
                    ->name('fonnte.contacts.students.detail');
                Route::post('/contacts/import-selected', [FonteWhatsappController::class, 'importSelectedStudents'])
                    ->name('fonnte.contacts.import.selected');
                Route::get('/devices/{id}/contacts', [FonteWhatsappController::class, 'list_contacts'])
                    ->name('devices.list.contacts');

                // Kirim pesan
                Route::get('/message', [FonteWhatsappController::class, 'view_send_message']);
                Route::post('/send/group', [FonteWhatsappController::class, 'sendGroup'])
                    ->name('fonnte.send.group');

                // Grup dan status webhook
                Route::get('/devices/{device}/groups', [FonteWhatsappController::class, 'groups'])
                    ->name('fonnte.devices.groups');
                Route::get('/fonnte/contacts', [FonteWhatsappController::class, 'contacts_list'])
                    ->name('fonnte.devices.contacts');
                Route::get('/devices/{device}/webhook-status', [FonteWhatsappController::class, 'statuswebhook']);
                Route::post('/set-webhook', [FonteWhatsappController::class, 'setWebhook']);
            });
    });
])
    ->middleware(['auth', 'keanggotaan.cabang'])
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | ABSENSI
        |--------------------------------------------------------------------------
        */
        Route::get('/absen', [AbsensiController::class, 'index'])
            ->name('absen.index');

        Route::post('/absen-qr', [AbsensiController::class, 'absenQr'])
            ->name('absen.qr');

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD CABANG
        |--------------------------------------------------------------------------
        */
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard.index');


        /*
        |--------------------------------------------------------------------------
        | KELAS
        |--------------------------------------------------------------------------
        */
        Route::resource('kelas', KelasController::class);


        /*
        |--------------------------------------------------------------------------
        | MATA PELAJARAN
        |--------------------------------------------------------------------------
        */
        Route::resource('mapel', MapelController::class);


        /*
        |--------------------------------------------------------------------------
        | PENGATURAN ADMIN
        |--------------------------------------------------------------------------
        */
        Route::resource('setting', SettingAdminController::class);

        Route::post('/settings/toggle-wa', [SettingAdminController::class, 'toggleWa'])
            ->name('settings.toggle-wa');

        Route::post('/settings/toggle-converter', [SettingAdminController::class, 'toggleConverter'])
            ->name('settings.toggle-converter');


        /*
        |--------------------------------------------------------------------------
        | SESI
        |--------------------------------------------------------------------------
        */
        Route::resource('sesi', SesiController::class);


        /*
        |--------------------------------------------------------------------------
        | SISWA
        |--------------------------------------------------------------------------
        */
        Route::resource('students', SiswaController::class);

        Route::get('/student/approval', [SiswaApprovalController::class, 'approval'])
            ->name('student.approval');

        Route::post('/student/{id}/approve', [SiswaApprovalController::class, 'approve'])
            ->name('student.approve');

        Route::post('/student/{id}/reject', [SiswaApprovalController::class, 'reject'])
            ->name('student.reject');

        Route::post('/siswa/update-status', [SiswaController::class, 'updateStatus'])
            ->middleware(['role:Admin|SuperAdmin'])
            ->name('siswa.update-status');

        Route::get('/siswa/approval/log-rejected/ajax', [SiswaApprovalController::class, 'ajaxRejected'])
            ->name('siswa.log.rejected.ajax');

        Route::delete('/siswa/log-rejected/delete-all', [SiswaApprovalController::class, 'deleteAllRejectedLogs'])
            ->name('siswa.log.rejected.deleteAll');


        /*
        |--------------------------------------------------------------------------
        | GURU - PENGELOLAAN ADMIN
        |--------------------------------------------------------------------------
        */
        Route::delete('/guru/log-rejected/delete-all', [GuruApprovalController::class, 'deleteAllRejectedLogs'])
            ->name('guru.log.rejected.deleteAll');

        Route::post('/guru/update-status', [GuruController::class, 'updateStatus'])
            ->middleware(['role:Admin|SuperAdmin'])
            ->name('guru.update-status');

        Route::get('/guru/approval', [GuruApprovalController::class, 'approval'])
            ->name('guru.approval');

        Route::post('/guru/{id}/approve', [GuruApprovalController::class, 'approve'])
            ->name('guru.approve');

        Route::post('/guru/{id}/reject', [GuruApprovalController::class, 'reject'])
            ->name('guru.reject');

        Route::get('/guru/approval/log-rejected/ajax', [GuruApprovalController::class, 'ajaxRejected'])
            ->name('guru.log.rejected.ajax');

        Route::resource('guru', GuruController::class);


        /*
        |--------------------------------------------------------------------------
        | JADWAL
        |--------------------------------------------------------------------------
        */
        Route::get('/jadwal/{id}/assignsiswa', [JadwalController::class, 'assignSiswaForm'])
            ->name('jadwal.assignsiswa');

        Route::post('/jadwal/{id}/assignsiswa', [JadwalController::class, 'assignSiswaStore'])
            ->name('jadwal.assignsiswa.store');

        Route::delete('/jadwal/{id}/unassign-siswa/{siswaId}', [JadwalController::class, 'unassignSiswa'])
            ->name('jadwal.unassignsiswa');

        Route::delete('/jadwal/{guruId}/delete-siswa', [JadwalController::class, 'deleteSiswaByGuru']);

        Route::resource('jadwal', JadwalController::class);


        /*
        |--------------------------------------------------------------------------
        | MATERI
        |--------------------------------------------------------------------------
        */
        Route::post('/upload-ppt', [MateriController::class, 'uploadPpt'])
            ->name('upload.ppt');

        Route::get('/preview-pdf/{filename}', [MateriController::class, 'previewPdf'])
            ->name('preview.pdf');

        Route::resource('materi', MateriController::class);

        Route::resource('jurnal-mengajar', MateriAjarController::class);


        /*
        |--------------------------------------------------------------------------
        | MENGAJAR
        |--------------------------------------------------------------------------
        */
        Route::get('/jadwal-saya', [MengajarController::class, 'jadwalSaya'])
            ->name('jadwal-saya');
        Route::get('/mengajar/{jadwal}', [MengajarController::class, 'show'])
            ->name('mengajar.show');


        /*
        |--------------------------------------------------------------------------
        | LAPORAN ABSENSI
        |--------------------------------------------------------------------------
        */
        Route::resource('/laporanabsensi', LaporanAbsensiController::class);
        Route::get('/filter-absensi', [LaporanAbsensiController::class, 'filterAbsensi']);
        Route::get('/export-absensi', [LaporanAbsensiController::class, 'exportPdf']);

        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI
        |--------------------------------------------------------------------------
        */

        Route::post('/notifications/read-all', function () {
            $user = auth()->user();
            $user->unreadNotifications()->update([
                'read_at' => now()
            ]);
            return request()->expectsJson()
                ? response()->json([
                    'success' => true,
                    'unread_count' => 0
                ])
                : back()->with(
                    'success',
                    'Semua notifikasi telah ditandai dibaca.'
                );
        })->name('notifications.readAll');


        Route::post('/notifications/read/{id}', function (string $id) {
            $notification = auth()->user()
                ->unreadNotifications()
                ->whereKey($id)
                ->firstOrFail();
            $notification->markAsRead();
            return response()->json([
                'success' => true,
                'id' => $notification->id,
                'unread_count' => auth()->user()
                    ->unreadNotifications()
                    ->count(),
            ]);
        })->name('notifications.read');


        Route::get('/notifications/latest', function () {
            $user = auth()->user();
            return response()->json([
                'html' => view('partial_.notification_items', [
                    'notifications' => $user->unreadNotifications()
                        ->latest()
                        ->limit(10)
                        ->get(),
                ])->render(),
                'unread_count' => $user->unreadNotifications()->count(),
            ]);
        })->name('notifications.latest');


        /*
        |--------------------------------------------------------------------------
        | BACKEND GURU
        |--------------------------------------------------------------------------
        |
        | Contoh:
        | /smb-vpm/Guru/jadwalguru
        |
        */
        Route::prefix('Guru')
            ->middleware(['role:Guru|SuperAdmin'])
            ->group(function () {
                Route::get('/jadwalguru', [JadwalGuruController::class, 'index'])
                    ->name('jadwalguru.index');
                Route::get('/jadwalguru/{bulan}', [JadwalGuruController::class, 'showBulan'])
                    ->name('jadwalguru.bulan');
                Route::get('/jadwalguru/detail/{id}', [JadwalGuruController::class, 'detail'])
                    ->name('jadwalguru.detail');
                Route::get('/jadwalguru/mulai/{id}', [JadwalGuruController::class, 'mulaikelas'])
                    ->name('jadwalguru.start');
                Route::get('/jadwalguru/materi/{id}', [JadwalGuruController::class, 'materi'])
                    ->name('jadwalguru.materi');

                // Progress materi
                Route::get('/progress/{jadwal}', [ProgressMateriController::class, 'form'])
                    ->name('guru.progress.form');

                Route::post('/progress/{jadwal}', [ProgressMateriController::class, 'store'])
                    ->name('jadwalguru.progress.store');

                Route::get('/progress/load/{jadwal}', [ProgressMateriController::class, 'load'])
                    ->name('jadwalguru.progress.load');

                // Absensi guru
                Route::get('/jadwalguru/absen/{id}', [AbsenManualController::class, 'absenView'])
                    ->name('jadwal.absen.view');

                Route::post('/jadwalguru/absen/{id}', [AbsenManualController::class, 'absenStore'])
                    ->name('jadwal.absen.store');
            });

        /*
        |--------------------------------------------------------------------------
        | MANAJEMEN KONTEN WEBSITE CABANG
        |--------------------------------------------------------------------------
        |
        | Contoh:
        | /smb-vpm/konten/banner
        |
        */
        Route::prefix('konten')
            ->group(function () {
                // Banner
                Route::get('/banner/check-order-zero', [BannerController::class, 'checkOrderZero'])
                    ->name('banner.check-order-zero');
                Route::post('/banner/upload-temp', [BannerController::class, 'uploadTemp'])
                    ->name('banner.upload-temp');
                Route::resource('banner', BannerController::class);

                // Activities
                Route::get('/activities/check-order-zero', [ActivitiesController::class, 'checkOrderZero'])
                    ->name('activities.check-order-zero');
                Route::get('/activities/icons', [ActivitiesController::class, 'getIcons'])
                    ->name('activities.icons');
                Route::resource('activities', ActivitiesController::class);

                // Classes
                Route::get('/classes/check-order-zero', [ClassesController::class, 'checkOrderZero'])
                    ->name('classes.check-order-zero');
                Route::post('/classes/upload-temp', [ClassesController::class, 'uploadTemp'])
                    ->name('classes.upload-temp');
                Route::resource('classes', ClassesController::class);

                // About Us
                Route::post('/about-us/toggle', [About_usController::class, 'toggle'])
                    ->name('about-us.toggle');
                Route::get('/about-us', [About_usController::class, 'edit'])
                    ->name('about-us.index');
                Route::post('/about-us/update', [About_usController::class, 'update'])
                    ->name('about-us.update');
                Route::post('/about-us/upload-temp', [About_usController::class, 'uploadTemp'])
                    ->name('about-us.upload-temp');

                // Events
                Route::get('/events/check-order-zero', [EventsController::class, 'checkOrderZero'])
                    ->name('events.check-order-zero');
                Route::post('/events/upload-temp', [EventsController::class, 'uploadTemp'])
                    ->name('events.upload-temp');
                Route::resource('events', EventsController::class);

                // Galleries
                Route::get('/galleries/check-order-zero', [GalleriesController::class, 'checkOrderZero'])
                    ->name('galleries.check-order-zero');
                Route::post('/galleries/upload-temp', [GalleriesController::class, 'uploadTemp'])
                    ->name('galleries.upload-temp');
                Route::resource('galleries', GalleriesController::class);

                // Contact Information
                Route::post('/contact_information/toggle', [ContactInformationController::class, 'toggle'])
                    ->name('contact_info.toggle');
                Route::resource('contact_information', ContactInformationController::class);

                // Generate gradient
                Route::get('/generate-gradient', function () {
                    return response()->json([
                        'gradient' => generateUniqueGradient()
                    ]);
                })->name('generate.gradient');

                // Topbar Footer
                Route::post('/topbarfooter/upload-temp', [TopBarFooterController::class, 'uploadTemp'])
                    ->name('topbarfooter.upload-temp');
                Route::post('/topbarfooter/toggle', [TopBarFooterController::class, 'toggle'])
                    ->name('topbarfooter.toggle');
                Route::resource('topbarfooter', TopBarFooterController::class);
            });


        /*
        |--------------------------------------------------------------------------
        | INTEGRASI FONNTE
        |--------------------------------------------------------------------------
        |
        | Contoh:
        | /smb-vpm/fonnte/devices
        |
        */
        Route::prefix('fonnte')
            ->middleware(['auth.404'])
            ->group(function () {
                Route::get('/devices', [FonteWhatsappController::class, 'index'])
                    ->name('devices.index');
                Route::post('/devices/store', [FonteWhatsappController::class, 'store'])
                    ->name('fonnte.add-device');
                Route::post('/devices/{device}/qr', [FonteWhatsappController::class, 'qr'])
                    ->name('devices.qr');
                Route::get('/devices/{device}/status', [FonteWhatsappController::class, 'status'])
                    ->name('devices.status');
                Route::get('/dashboard/stats', [FonteWhatsappController::class, 'stats'])
                    ->name('dashboard.stats');
                Route::get('/devices/create', [FonteWhatsappController::class, 'create'])
                    ->name('devices.create');
                Route::post('/disconnect-device', [FonteWhatsappController::class, 'disconnect']);
                Route::delete('/devices/{id}', [FonteWhatsappController::class, 'destroy']);
                Route::get('/devices/search', [FonteWhatsappController::class, 'search'])
                    ->name('devices.search');

                // Kontak Fonnte
                Route::get('/fonnte/contacts/create', [FonteWhatsappController::class, 'Contact_create'])
                    ->name('fonnte.contacts.create');
                Route::post('/fonnte/contacts/store', [FonteWhatsappController::class, 'contact_store'])
                    ->name('fonnte.contacts.store');
                Route::post('/fonnte/contacts/import', [FonteWhatsappController::class, 'import_contact_csv'])
                    ->name('fonnte.contacts.import');

                // Kontak siswa
                Route::get('/contacts/students/list', [FonteWhatsappController::class, 'getStudents'])
                    ->name('fonnte.contacts.students.list');
                Route::get('/contacts/students/{id}/detail', [FonteWhatsappController::class, 'getStudentDetail'])
                    ->name('fonnte.contacts.students.detail');
                Route::post('/contacts/import-selected', [FonteWhatsappController::class, 'importSelectedStudents'])
                    ->name('fonnte.contacts.import.selected');
                Route::get('/devices/{id}/contacts', [FonteWhatsappController::class, 'list_contacts'])
                    ->name('devices.list.contacts');

                // Kirim pesan
                Route::get('/message', [FonteWhatsappController::class, 'view_send_message']);
                Route::post('/send/group', [FonteWhatsappController::class, 'sendGroup'])
                    ->name('fonnte.send.group');

                // Grup dan status webhook
                Route::get('/devices/{device}/groups', [FonteWhatsappController::class, 'groups'])
                    ->name('fonnte.devices.groups');
                Route::get('/fonnte/contacts', [FonteWhatsappController::class, 'contacts_list'])
                    ->name('fonnte.devices.contacts');
                Route::get('/devices/{device}/webhook-status', [FonteWhatsappController::class, 'statuswebhook']);
                Route::post('/set-webhook', [FonteWhatsappController::class, 'setWebhook']);
            });
    });
