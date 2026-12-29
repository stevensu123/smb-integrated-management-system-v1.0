<!DOCTYPE html>
<html>
<head>
    <title>Preview Laporan</title>
    <style>
        body {
            margin: 0;
            font-family: sans-serif;
        }

        .toolbar {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            background: #2c3e50;
            color: white;
        }

        .toolbar button, .toolbar a {
            background: #3498db;
            border: none;
            padding: 6px 12px;
            color: white;
            cursor: pointer;
            border-radius: 4px;
            text-decoration: none;
        }

        .toolbar button:hover {
            background: #2980b9;
        }

        iframe {
            width: 100%;
            height: calc(100vh - 50px);
            border: none;
        }
    </style>
</head>
<body>

<div class="toolbar">
    <!-- BACK -->
    <a href="{{ url('/laporan-absensi') }}">← Kembali</a>

    <!-- PRINT -->
    <button onclick="printPDF()">🖨 Print</button>

    <!-- DOWNLOAD -->
    <a id="downloadBtn" download="laporan.pdf">⬇ Download</a>

    <!-- ZOOM -->
    <button onclick="zoomIn()">🔍 +</button>
    <button onclick="zoomOut()">🔍 -</button>
</div>

<iframe id="pdfFrame"></iframe>

<script>
    const pdfData = "data:application/pdf;base64,{{ $pdf }}";
    const frame = document.getElementById("pdfFrame");
    const downloadBtn = document.getElementById("downloadBtn");

    let zoom = 1;

    frame.src = pdfData;
    downloadBtn.href = pdfData;

    function printPDF() {
        const win = window.open(pdfData);
        win.print();
    }

    function zoomIn() {
        zoom += 0.2;
        frame.style.transform = `scale(${zoom})`;
        frame.style.transformOrigin = "0 0";
    }

    function zoomOut() {
        zoom -= 0.2;
        frame.style.transform = `scale(${zoom})`;
        frame.style.transformOrigin = "0 0";
    }
</script>

</body>
</html>