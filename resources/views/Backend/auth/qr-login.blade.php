<!DOCTYPE html>
<html>
<head>
    <title>Login QR</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

<div style="width:350px;margin:auto;text-align:center">

    <h3>Login QR Code</h3>

    {!! Quar::size(240)->generate(route('qr.scan', $token)) !!}

    <hr>

    <input id="phone" placeholder="08xxxxxxxxxx">
    <button onclick="kirimOtp()">Kirim OTP</button>

    <hr>

    <input id="otp" placeholder="OTP">
    <button onclick="verifikasi()">Login</button>

</div>

<script>
function kirimOtp() {
    fetch('{{ route("qr.scan", $token) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            phone: document.getElementById('phone').value
        })
    })
    .then(r => r.text())
    .then(alert);
}

function verifikasi() {
    fetch('{{ route("qr.verify") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            token: '{{ $token }}',
            otp: document.getElementById('otp').value
        })
    })
    .then(r => r.json())
    .then(r => {
        if (r.success) location.href = r.redirect;
        else alert(r.message);
    });
}
</script>

</body>
</html>
