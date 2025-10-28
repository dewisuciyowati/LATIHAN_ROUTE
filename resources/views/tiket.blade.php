<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Wisata - {{ $tempat }}</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #74ebd5, #ACB6E5);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.2);
            padding: 40px;
            width: 350px;
            text-align: center;
            transition: 0.3s;
        }
        .card:hover {
            transform: scale(1.03);
        }
        h2 {
            color: #2b5876;
            font-size: 26px;
            margin-bottom: 15px;
        }
        .tempat {
            font-size: 22px;
            color: #333;
            margin: 10px 0;
        }
        .harga {
            font-size: 20px;
            color: #008000;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .btn {
            text-decoration: none;
            background: #2b5876;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn:hover {
            background: #4e4376;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Informasi Tiket Wisata</h2>
        <p class="tempat">Tempat Wisata: <strong>{{ $tempat }}</strong></p>
        <p class="harga">Harga Tiket: Rp {{ number_format($harga, 0, ',', '.') }}</p>
        <a href="/" class="btn">Kembali ke Beranda</a>
    </div>
</body>
</html>
