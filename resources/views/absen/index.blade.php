<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absen QR</title>
 
<body>
    <h1>Absen Siswa dengan QR Code d1</h1>
    <div id="reader" style="width: 300px;"></div>
    <div id="result"></div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

</head>
    <script>
let isScanning = true; // Tambahkan flag untuk kontrol scanning

function onScanSuccess(qrMessage) {
    if (!isScanning) return; // Jika scanning sudah selesai, hentikan fungsi

    console.log(`Code scanned = ${qrMessage}`);
    isScanning = false; // Set flag ke false setelah sukses membaca QR code
    $('#result').html('<p>Memproses absensi...</p>'); // Tampilkan pesan loading

    $.ajax({
        url: "https://lynx-strong-absolutely.ngrok-free.app/absen-qr",
        type: "POST",
        headers: {
            'X-CSRF-TOKEN': "{{ csrf_token() }}"
        },
        data: {
            qr_data: qrMessage
        },
        success: function(response) {
            $('#result').html(`<p>Absensi berhasil! Selamat datang, ${response.name} (NIS: ${response.nis})</p>`);
        },
        error: function(xhr) {
            console.error(xhr);
            $('#result').html('<p>Terjadi kesalahan: ' + xhr.statusText + '</p>');
        },
        complete: function() {
            // Biarkan scanner aktif kembali setelah beberapa detik (opsional)
            setTimeout(() => {
                isScanning = true;
            }, 3000); // Aktifkan kembali scanning setelah 3 detik
        }
    });
}

function onScanFailure(error) {
    // Jangan tampilkan error terus-menerus, hanya log di konsol
    console.warn(`Error while scanning = ${error}`);
    if (isScanning) {
        $('#result').html('<p>Menunggu QR Code...</p>'); // Tampilkan pesan default saat scanning aktif
    }
}

let html5QrcodeScanner = new Html5QrcodeScanner(
    "reader", 
    { 
        fps: 10, 
        qrbox: { width: 300, height: 300 }, 
        aspectRatio: 1.0, 
        disableFlip: false 
    }
);
html5QrcodeScanner.render(onScanSuccess, onScanFailure);

    </script>
</body>
</html>
