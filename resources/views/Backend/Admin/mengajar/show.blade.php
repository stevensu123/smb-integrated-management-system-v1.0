<!DOCTYPE html>
<html>
<head>
    <title>Mode Mengajar</title>
    <style>
        body {
            margin: 0;
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
        }
        .header {
            padding: 20px;
            background: #2c3e50;
            color: white;
        }
        .content {
            padding: 20px;
        }
        .pdf-viewer {
            width: 100%;
            height: 90vh;
            border: none;
        }
        .btn {
            padding: 10px 20px;
            background: #3498db;
            border: none;
            color: white;
            cursor: pointer;
            font-size: 16px;
        }
        .btn:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>Mode Mengajar - {{ $jadwal->mapel->nama_mapel }}</h2>
    <p>Kelas: {{ $jadwal->kelas->nama_kelas }} | Guru: {{ $jadwal->guru->nama }} | Minggu ke-{{ $jadwal->minggu_ke }}</p>
</div>

<div class="content" id="teaching-content">
    <button class="btn" onclick="startTeaching()">Mulai Mengajar</button>
</div>

<script>
function startTeaching() {
    document.getElementById('teaching-content').innerHTML = `
        <iframe src="{{ asset('storage/' . $materi->file_path) }}" class="pdf-viewer"></iframe>
    `;
}
</script>

</body>
</html>
