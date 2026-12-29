<?php // routes/breadcrumbs.php

// Note: Laravel will automatically resolve `Breadcrumbs::` without
// this import. This is nice for IDE syntax and refactoring.
use Diglactic\Breadcrumbs\Breadcrumbs;

// This import is also not required, and you could replace `BreadcrumbTrail $trail`
//  with `$trail`. This is nice for IDE type checking and completion.
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

Breadcrumbs::for('dashboard', function (BreadcrumbTrail $trail) {
    $trail->push('Dashboard', route('dashboard.index'));
});

Breadcrumbs::for('siswa', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard');
    $trail->push('Data Siswa', route('students.index'));
});

Breadcrumbs::for('approval.siswa', function (BreadcrumbTrail $trail) {
    $trail->parent('siswa'); // atau 'dashboard' jika tidak lewat data siswa
    $trail->push('Approval Siswa', route('student.approval'));
});

Breadcrumbs::for('tambah_siswa', function ($trail) {
    $trail->parent('siswa');
    $trail->push('Tambah Siswa', route('students.create'));
});

Breadcrumbs::for('edit_siswa', function ($trail, $siswa) {
    $trail->parent('siswa');
    $trail->push('Edit Siswa', route('students.edit', $siswa->id));
});

// breadcrumbs guru
Breadcrumbs::for('guru', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard');
    $trail->push('Data Guru', route('guru.index'));
});

Breadcrumbs::for('tambah_guru', function ($trail) {
    $trail->parent('guru');
    $trail->push('Tambah Guru', route('guru.create'));
});

Breadcrumbs::for('edit_guru', function ($trail, $guru) {
    $trail->parent('guru');
    $trail->push('Edit GUru', route('guru.edit', $guru->id));
});

Breadcrumbs::for('approval.guru', function (BreadcrumbTrail $trail) {
    $trail->parent('guru'); // atau 'dashboard' jika tidak lewat data siswa
    $trail->push('Approval Guru', route('guru.approval'));
});
// end breadcrumbs guru

// breadcrumbs kelas
Breadcrumbs::for('kelas', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard');
    $trail->push('Data Kelas', route('kelas.index'));
});


// breadcrumbs sesi
Breadcrumbs::for('sesi', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard');
    $trail->push('Data Sesi', route('sesi.index'));
});

Breadcrumbs::for('jadwal', function (BreadcrumbTrail $trail) {
    $trail->parent('dashboard');
    $trail->push('Data Jadwal ', route('jadwal.index'));
});

Breadcrumbs::for('tambah_jadwal', function ($trail) {
    $trail->parent('jadwal');
    $trail->push('Tambah Jadwal ', route('jadwal.create'));
});

Breadcrumbs::for('edit_jadwal', function ($trail, $jadwalguru) {
    $trail->parent('jadwal');
    $trail->push('Edit jadwal ', route('jadwal.edit', $jadwalguru->id));
});

Breadcrumbs::for('assign_siswa', function ($trail, $jadwal) {
    $trail->parent('jadwal');

    $label = 'Assign Siswa untuk ' 
        . $jadwal->guru->nama 
        . ' (' . $jadwal->kelas->nama_kelas 
        . ' - ' . $jadwal->mapel->nama_mapel . ')';

    $trail->push($label, route('jadwal.assignsiswa', $jadwal->id));
});

