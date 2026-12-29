<!DOCTYPE html>
<html>
<head>
    <title>Scan QR WhatsApp</title>
    <style>
        .card {
            width: 400px;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-family: Arial;
        }
        .btn {
            display: inline-block;
            padding: 10px 15px;
            background: #25D366;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 15px;
        }
        .status-ok { color: green; font-weight: bold; }
        .status-no { color: red; font-weight: bold; }
    </style>
</head>
<body>

<div class="card">
    <h3>Koneksi WhatsApp</h3>

    {{-- STATUS --}}
    @if(isset($info['status']) && $info['status'] === true)
        <p>Status:
            <span class="status-ok">CONNECTED ✅</span>
        </p>
        <p>WhatsApp sudah terhubung.</p>
    @else
        <p>Status:
            <span class="status-no">DISCONNECTED ❌</span>
        </p>

        <p>
            Klik tombol di bawah untuk menampilkan QR Code:
        </p>

        {{-- LINK WAJIB KE WABLAS --}}
        <a href="https://sby.wablas.com/api/device/scan?token={{ env('WABLAS_DEVICE_TOKEN') }}"
          
           class="btn">
            🔳 Scan QR Code
        </a>

        <ol style="margin-top:15px">
            <li>Tab baru akan terbuka</li>
            <li>QR Code muncul</li>
            <li>Buka WhatsApp</li>
            <li>Perangkat Tertaut → Scan QR</li>
            <li>Kembali & refresh halaman ini</li>
        </ol>
    @endif
</div>

<button onclick="openQr()">Generate QR</button>

<script>
// token diambil dari Laravel, bukan langsung dari JS
const WABLAS_TOKEN = @json(env('WABLAS_DEVICE_TOKEN'));

function openQr() {
    if (!WABLAS_TOKEN) {
        alert('Token Wablas belum diset');
        return;
    }

    window.open(
        `https://sby.wablas.com/api/device/scan?token=${WABLAS_TOKEN}`,
        'wablas_qr',
        'width=420,height=520'
    );
}
</script>
</body>
</html>
