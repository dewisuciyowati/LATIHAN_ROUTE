<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #89f7fe, #66a6ff);
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        .card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.15);
            padding: 30px 40px;
            margin-top: 100px;
            text-align: center;
            max-width: 400px;
            width: 90%;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-6px);
        }

        h2 {
            color: #2b5876;
            margin-bottom: 10px;
        }

        p {
            font-size: 1.1rem;
        }

        .nama {
            color: #4e4376;
            font-weight: 600;
        }

        .footer {
            margin-top: auto;
            padding: 15px;
            text-align: center;
            color: white;
            font-size: 0.9rem;
            opacity: 0.8;
        }
    </style>
</head>
<body>

    <div class="card">
        <h2>Profil Mahasiswa</h2>
        <p>Halo, ini profil milik <span class="nama">{{ $nama }}</span> 🎓</p>
        <p>NIM: <b>{{ $nim ?? 'Tidak diketahui' }}</b></p>
        <p>Program Studi: <b>{{ $prodi ?? 'Belum diatur' }}</b></p>
    </div>

    <div class="footer">
        © {{ date('Y') }} Data Mahasiswa 
    </div>

</body>
</html>
