<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMB Vihara Putra Maitrey - Mulai Kelas</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #e6f3ff 0%, #ffffff 100%);
            padding: 25px;
        }

        .card {
            border-radius: 12px;
            background: #ffffffc9;
            backdrop-filter: blur(4px);
        }

        .judul {
            font-weight: 700;
            letter-spacing: .5px;
        }

        .btn-custom {
            font-size: 20px;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-success:hover {
            background-color: #0c8b4b !important;
        }

        .btn-warning:hover {
            background-color: #d69e00 !important;
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <h3 class="mb-4 text-center judul">SMB Vihara Putra Maitrey</h3>

        <div class="row">

            <!-- KIRI: Detail Jadwal + Note -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm p-3 mb-3">
                    <h5 class="fw-bold">📌 Detail Jadwal</h5>
                    <p class="mt-2">
                        <strong>Mata Pelajaran:</strong> {{ $jadwal->mapel->nama_mapel }} <br>
                        <strong>Kelas:</strong> {{ $jadwal->kelas->nama_kelas }} <br>
                        <strong>Tanggal:</strong>
                        {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d F Y') }} <br>
                        <strong>Minggu ke:</strong> {{ $jadwal->minggu_ke }}
                    </p>
                </div>

                <div class="card shadow-sm p-3">
                    <h5 class="fw-bold">📝 Catatan</h5>
                    <p class="mt-2 text-secondary fst-italic">
                        Tekan <strong>"Mulai Mengajar"</strong> untuk membuka materi dan mencatat progress pembelajaran.
                    </p>
                </div>
                <div class="card shadow-sm p-3 mt-3" id="timelineCard" style="display:none;">
                    <h5 class="fw-bold">📚 Timeline Progress Materi</h5>
                    <ul class="timeline mt-3" id="timelineList"></ul>
                </div>
            </div>

            <!-- KANAN: Button, PDF, Progress -->
            <div class="col-md-8">

                <!-- Button Aksi -->
                <div id="aksiCard" class="card shadow-sm p-3 mb-3 text-center">
                    <h5 class="fw-bold mb-3">⚙️ Aksi</h5>
                    <button id="mulaiMengajar" class="btn btn-success w-100 mb-3 btn-custom">
                        🚀 Mulai Mengajar
                    </button>
                    <a href="{{ route('jadwal.absen.view', ['slug' => request()->route('slug'), 'id' => $jadwal->id]) }}" target="_blank"
                        class="btn btn-warning w-100 btn-custom">
                        🧾 Absen Siswa
                    </a>
                </div>

                <!-- PDF -->
                <div id="pdfContainer" class="card shadow-sm p-3 mb-3" style="display:none;">
                    <h5 class="fw-bold mb-2">📄 Materi PDF</h5>
                    <iframe id="pdfIframe" src="" width="100%" height="720px"></iframe>
                    <button id="selesaiMengajar" class="btn btn-primary mt-3 btn-custom w-100">
                        ✔ Selesai Mengajar
                    </button>
                </div>

                <!-- Input Progress -->
                <div id="progressContainer" class="card shadow-sm p-3" style="display:none;">
                    <h5 class="fw-bold mb-3">🧠 Input Progress Mengajar</h5>

                    <form method="POST" action="{{ route('jadwalguru.progress.store', ['slug' => request()->route('slug'), 'jadwal' => $jadwal->id]) }}">
                        @csrf
                        <div class="mb-3">
                            <label>Bab Terakhir</label>
                            <input type="text" name="bab_terakhir" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Catatan</label>
                            <textarea name="note" class="form-control" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100 btn-custom">
                            💾 Simpan Progress
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script>
        document.getElementById('mulaiMengajar').addEventListener('click', () => {
            // Ambil path pdf materi yang dikirim dari Laravel
            const materiPDF = "{{ asset('storage/' . $jadwal->materi->file_path) }}";

            // Masukkan URL PDF ke iframe
            document.getElementById('pdfIframe').src = materiPDF;

            // Tampilkan PDF + sembunyikan tombol aksi
            document.getElementById('pdfContainer').style.display = 'block';
            document.getElementById('mulaiMengajar').style.display = 'none';
        });
    </script>

    <script>
        document.getElementById('mulaiMengajar').addEventListener('click', () => {
            document.getElementById('pdfContainer').style.display = 'block';
            document.getElementById('aksiCard').style.display = 'none';
        });

        document.getElementById('selesaiMengajar').addEventListener('click', () => {
            document.getElementById('progressContainer').style.display = 'block';
            document.getElementById('pdfContainer').style.display = 'none';
        });
    </script>

    <script>
function loadTimeline() {
    fetch("{{ route('jadwalguru.progress.load', ['slug' => request()->route('slug'), 'jadwal' => $jadwal->id]) }}")
        .then(res => res.json())
        .then(data => {
            let list = document.getElementById("timelineList");
            list.innerHTML = "";

            if (data.length > 0) {
                document.getElementById("timelineCard").style.display = "block";
            }

            data.forEach(item => {
                list.innerHTML += `
                    <li>
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <strong>${item.bab_terakhir}</strong><br>
                            <span class="text-secondary">${item.tanggal}</span>
                            ${item.note ? `<p class="mt-1 fst-italic">${item.note}</p>` : ""}
                        </div>
                    </li>
                `;
            });
        });
}

// Load saat halaman dibuka
loadTimeline();

// Load ulang otomatis setelah submit form
document.querySelector("form").addEventListener("submit", () => {
    setTimeout(() => {
        loadTimeline();
    }, 800);
});
</script>


</body>

</html>
