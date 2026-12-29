<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Page Tidak Ditemukan</title>
    <meta name="robots" content="noindex,nofollow">
    <style>
        body {
            font-family: system-ui, sans-serif;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .box {
            text-align: center;
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,.08);
        }
        h1 {
            font-size: 28px;
            margin-bottom: 12px;
        }
        p {
            color: #64748b;
            margin-bottom: 20px;
        }
        a {
            display: inline-block;
            padding: 10px 18px;
            background: #2563eb;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="box">
        <h1>Page tidak ditemukan</h1>
        <p>Silakan login untuk mengakses halaman ini.</p>

        <a href="{{ route('login') }}">Login</a>
    </div>
</body>
</html>
