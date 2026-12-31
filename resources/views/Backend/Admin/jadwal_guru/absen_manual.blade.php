<!DOCTYPE html>
<html>

<head>
    <title>Absensi Manual Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f0f4f9;
        }

        .title-box {
            background: #0057b7;
            color: white;
            padding: 18px;
            border-radius: 8px;
            box-shadow: 0px 3px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
        }

        .table thead {
            background: #e9f5ff;
        }

        .table tbody tr:hover {
            background: #f8fbff;
        }

        .btn-submit {
            font-size: 18px;
            padding: 12px 35px;
            border-radius: 8px;
        }

        .radio-mark {
            transform: scale(1.3);
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div class="container py-5">

        <div class="title-box text-center">
            <h3 class="fw-bold mb-1">ABSENSI MANUAL SISWA</h3>
            <span>{{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d F Y') }} —
                <strong>Sesi {{ $jadwal->sesi->nama }}</strong>
            </span>
        </div>

        <form action="{{ route('jadwal.absen.store', ['slug' => request()->route('slug'), 'id' => $jadwal->id]) }}" method="POST">
            @csrf

            <table class="table table-bordered rounded bg-white shadow-sm">
                <thead class="fw-bold">
                    <tr>
                        <th class="text-center" width="60">No</th>
                        <th>Nama Siswa</th>
                        <th class="text-center" width="160">Hadir</th>
                        <th class="text-center" width="160">Tidak Hadir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswa as $i => $s)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td class="fw-semibold">{{ $s->nama }}</td>
                            <td class="text-center">
                                <input class="radio-mark" type="radio" name="status[{{ $s->id }}]"
                                    value="Hadir" @if (isset($absen[$s->id]) && $absen[$s->id]->status == 'Hadir') checked @endif required>
                            </td>
                            <td class="text-center">
                                <input class="radio-mark" type="radio" name="status[{{ $s->id }}]"
                                    value="Tidak Hadir" @if (isset($absen[$s->id]) && $absen[$s->id]->status == 'Tidak Hadir') checked @endif required>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-danger py-3 fs-5">
                                ❗ Belum ada siswa yang di-assign ke jadwal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

           @if (count($siswa) > 0)
    <div class="text-center mt-4 d-flex justify-content-center gap-2">

        <button type="submit" class="btn btn-success btn-lg shadow">
            💾 Simpan Absensi
        </button>

      <a href="{{ route('jadwalguru.start', ['slug' => request()->route('slug'), 'id' => $jadwal->id]) }}" class="btn btn-secondary btn-lg shadow">
    ⬅️ Kembali
</a>

    </div>
@endif

        </form>
    </div>

</body>

</html>
