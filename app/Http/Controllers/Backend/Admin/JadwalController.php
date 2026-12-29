<?php

namespace App\Http\Controllers\Backend\Admin;

use Carbon\Carbon;
use App\Models\Guru;
use App\Models\Sesi;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Siswa;
use App\Models\Materis;
use App\Models\JadwalGuru;
use Illuminate\Http\Request;
use App\Models\ProgressMateri;
use App\Events\JadwalGuruChanged;
use App\DataTables\JadwalDataTable;
use App\Http\Controllers\Controller;

class JadwalController extends Controller
{
    public function index(JadwalDataTable $dataTable)
    {
        $siswas = Siswa::all();
        return $dataTable->render('Backend.Admin.jadwal.index', compact('siswas'));
    }


    public function create(Request $request)
    {
        return view('Backend.Admin.jadwal.add', [
            'gurus' => Guru::where('aktivasi_status', 'active')->get(),
            'kelas' => Kelas::all(),
            'mapels' => mapel::all(),
            'sesis' => Sesi::all(),
            'materis' => Materis::all(),
            'guruKelasMap' => Guru::with('kelasMengajar')->get()->mapWithKeys(function ($guru) {
                return [$guru->id => $guru->kelasMengajar->map(function ($kelas) {
                    return [
                        'id' => $kelas->id,
                        'nama_kelas' => $kelas->nama_kelas
                    ];
                })];
            }),
            'guruMapelMap' => Guru::with('mapel')->get()->mapWithKeys(function ($guru) {
                return [
                    $guru->id => $guru->mapel ? [
                        [
                            'id' => $guru->mapel->id,
                            'nama_mapel' => $guru->mapel->nama_mapel
                        ]
                    ] : []
                ];
            }),

        ]);
    }

    public function edit(JadwalGuru $jadwal)
    {
        $guru = Guru::with('mapel')->findOrFail($jadwal->guru_id);

        return view('Backend.Admin.jadwal.edit', [
            'jadwalguru' => $jadwal, // kirim untuk breadcrumbs
            'jadwal' => $guru,           // guru untuk form
            'gurus' => Guru::where('aktivasi_status', 'active')->get(),
            'kelas' => Kelas::all(),
            'mapels' => Mapel::all(),
            'sesis' => Sesi::all(),
            'mapelDariGuru' => $guru->mapel,
            'materis' => Materis::with('mapel')->latest()->get(), // 🔥 penting untuk modal materi
            'guruKelasMap' => Guru::with('kelasMengajar')->get()->mapWithKeys(function ($guru) {
                return [$guru->id => $guru->kelasMengajar->map(function ($kelas) {
                    return [
                        'id' => $kelas->id,
                        'nama_kelas' => $kelas->nama_kelas
                    ];
                })];
            }),
        ]);
    }

    public function update(Request $request, JadwalGuru $jadwalguru)
    {
        // Validasi
        $validated = $request->validate([
            'guru_id' => 'required|exists:gurus,id',
            'kelas_id' => 'required|exists:kelas,id',
            'materi_id' => 'nullable|exists:materis,id', // tambahkan
            'minggu_ke' => 'required|integer|min:1|max:5',
            'sesi_id' => 'required|exists:sesis,id',
        ]);

        // Ambil mapel_id dari guru yang dipilih
        $guru = Guru::findOrFail($request->guru_id);

        // Update data jadwal
        $jadwalguru->update([
            'guru_id'   => $request->guru_id,
            'kelas_id'  => $request->kelas_id,
            'materi_id' => $request->materi_id,
            'mapel_id'  => $guru->mapel_id, // otomatis ikut guru
            'minggu_ke' => $request->minggu_ke,
            'sesi_id'   => $request->sesi_id,
        ]);

        return redirect()
            ->route('jadwal.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    // app/Http/Controllers/JadwalGuruController.php
    public function show($id)
    {
        $jadwal = JadwalGuru::with([
            'guru:id,nama',
            'kelas:id,nama_kelas',
            'mapel:id,nama_mapel',
            'sesi:id,nama,jam_mulai,jam_selesai',
            'siswa:id,nama',
            'materi:id,judul,deskripsi,file_path,thumbnail'
        ])->findOrFail($id);


        $progressTimeline = ProgressMateri::where('jadwal_guru_id', $id)
            ->orderBy('tanggal', 'asc')
            ->get(['tanggal', 'bab_terakhir', 'note']);

        return response()->json([
            'guru' => optional($jadwal->guru)->nama ?? '-',
            'kelas' => optional($jadwal->kelas)->nama_kelas ?? '-',
            'mapel' => optional($jadwal->mapel)->nama_mapel ?? '-',
            'sesi' => optional($jadwal->sesi)->nama ?? '-',
            'tanggal' => $jadwal->tanggal ? Carbon::parse($jadwal->tanggal)->translatedFormat('d F Y') : '-',
            'jam_mulai' => optional($jadwal->sesi)->jam_mulai ?? '-',
            'jam_selesai' => optional($jadwal->sesi)->jam_selesai ?? '-',
            'jumlah_siswa' => $jadwal->siswa->count(),
            'siswas' => $jadwal->siswa->pluck('nama'),

            'materi' => $jadwal->materi ? [
                'id' => $jadwal->materi->id,
                'judul' => $jadwal->materi->judul,
                'deskripsi' => $jadwal->materi->deskripsi,
                'file_url' => $jadwal->materi->file_path ? asset($jadwal->materi->file_path) : null,
                'thumbnail' => $jadwal->materi->thumbnail ? asset($jadwal->materi->thumbnail) : asset('Admin_Dashboard/img/cover.jpg'),
            ] : null,

            'progress_timeline' => $progressTimeline->map(function ($item) {
                return [
                    'tanggal' => Carbon::parse($item->tanggal)->translatedFormat('d F Y'),
                    'bab_terakhir' => $item->bab_terakhir,
                    'note' => $item->note,
                ];
            }),

        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'guru_id'   => 'required|exists:gurus,id',
            'kelas_id'  => 'required|exists:kelas,id',
            'mapel_id'  => 'required|exists:mapels,id',
            'materi_id' => 'required|exists:materis,id', // validasi relasi materi
            'minggu_ke' => 'required|integer|min:1|max:5',
            'sesi_id'   => 'required|exists:sesis,id',
            'tanggal'   => 'required|date',
        ]);

        $tanggal = Carbon::parse($request->tanggal);
 $guru = Guru::findOrFail($request->guru_id);
        // Pastikan hanya boleh hari Minggu
        if ($tanggal->dayOfWeek !== 0) {
            return back()->withErrors([
                'tanggal' => 'Tanggal yang dipilih harus hari Minggu.'
            ])->withInput();
        }

            $mapelId = $guru->mapel_id;
        $jadwalguru =   JadwalGuru::create([
            'guru_id'   => $request->guru_id,
            'kelas_id'  => $request->kelas_id,
            'mapel_id'  => $request->mapel_id,
            'materi_id' => $request->materi_id, // simpan relasi materi
            'minggu_ke' => $request->minggu_ke,
            'sesi_id'   => $request->sesi_id,
            'tanggal'   => $tanggal->toDateString(),
        ]);

        event(new JadwalGuruChanged('insert', $jadwalguru));

        return redirect()->route('jadwal.index')->with('success', 'Jadwal Guru berhasil dibuat.');
    }

    public function destroy(string $id)
    {
        $jadwal = JadwalGuru::with([
            'guru:id,nama',
            'kelas:id,nama_kelas',
            'mapel:id,nama_mapel',
            'sesi:id,nama',
        ])->findOrFail($id);

        // ✅ SNAPSHOT DATA (SEBELUM DELETE)
        $payload = [
            'id'       => $jadwal->id,
            'guru'     => $jadwal->guru->nama ?? '-',
            'kelas'    => $jadwal->kelas->nama_kelas ?? '-',
            'mapel'    => $jadwal->mapel->nama_mapel ?? '-',
            'sesi'     => ucwords(str_replace('_', ' ', $jadwal->sesi->nama ?? '-')),
            'tanggal'  => $jadwal->tanggal
                ? \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d F Y')
                : '-',
        ];

        $jadwal->delete(); // ✅ BARU DELETE

        // Broadcast satu kali setelah penghapusan berhasil.
        event(new JadwalGuruChanged('delete', $jadwal));
        return response()->json([
            'status' => 'success',
            'message' => "Jadwal mengajar {$jadwal->guru->nama} untuk kelas {$jadwal->kelas->nama} dan mapel {$jadwal->mapel->nama} berhasil dihapus.",
            'flasher' => [
                'type' => 'success',
                'position' => 'bottom-right',
                'message' => "Jadwal <strong>{$jadwal->guru->nama}</strong> - <strong>{$jadwal->kelas->nama}</strong> - <strong>{$jadwal->mapel->nama}</strong> berhasil dihapus.",
            ],
            'nama' => "{$jadwal->guru->nama} - {$jadwal->kelas->nama} - {$jadwal->mapel->nama}",
        ]);
    }

    public function deleteSiswaByGuru($guruId)
    {
        $jadwals = JadwalGuru::where('guru_id', $guruId)->get();
        if ($jadwals->isEmpty()) {
            return response()->json(['message' => 'Tidak ada jadwal untuk guru ini'], 404);
        }

        foreach ($jadwals as $jadwal) {
            $jadwal->siswa()->detach();
        }

        return response()->json(['message' => 'Semua siswa di jadwal ini berhasil dihapus']);
    }


    public function assignSiswaForm($id)
    {
        $jadwal = JadwalGuru::with(['guru', 'kelas', 'mapel', 'sesi', 'siswa'])->findOrFail($id);

        $siswaAvailable = Siswa::where('kelas_id', $jadwal->kelas_id)
            ->where('aktivasi_status', 'active')
            ->whereDoesntHave('jadwalSiswa', function ($query) use ($jadwal) {
                $query->where('jadwal_guru_id', $jadwal->id);
            })
            ->get(['id', 'nama']);

        return view('Backend.Admin.jadwal.assign_siswa', compact('jadwal', 'siswaAvailable'));
    }

    public function assignSiswaStore(Request $request, $id)
    {
        $jadwal = JadwalGuru::findOrFail($id);

        // Ambil array siswa_ids dari request
        $siswaIds = $request->input('siswa_ids', []); // default ke [] jika kosong

        $jadwal->siswa()->sync($siswaIds);

        return redirect()->route('jadwal.index')->with('success', 'Siswa berhasil diassign.');
    }

    public function unassignSiswa($jadwalId, $siswaId)
    {
        $jadwal = JadwalGuru::findOrFail($jadwalId);
        $jadwal->siswa()->detach($siswaId); // hanya unassign siswa tertentu


        return response()->json(['message' => 'Siswa berhasil di-unassign']);
    }
}
