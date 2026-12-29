<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login WhatsApp</title>
</head>
<body>

<h2>Scan QR WhatsApp</h2>

<img src="{{ $device->qr }}" width="300">

<p id="status">Status: {{ $device->status }}</p>

<script>
    setInterval(() => {
        fetch('/wablas/status/{{ $device->id }}')
            .then(r => r.json())
            .then(r => {
                document.getElementById('status').innerText =
                    'Status: ' + r.status;

                if (r.status === 'connected') {
                    alert('✅ WhatsApp Berhasil Terhubung');
                }
            });
    }, 4000);
</script>

</body>
</html>
