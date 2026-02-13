<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 | Lost in Space</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0D1C8C 0%, #071A5A 55%, #0B102A 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #fff;
            overflow: hidden;
        }
        .container {
            text-align: center;
            padding: 2rem;
            max-width: 600px;
            animation: fadeIn 1.5s ease-out;
        }
        h1 {
            font-size: 8rem;
            font-weight: 900;
            letter-spacing: 0.1em;
            background: linear-gradient(90deg, #ff8a00, #e52e71);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
        }
        h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
            letter-spacing: 0.05em;
        }
        p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            color: #d0d0ff;
        }
        a.back {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: #e52e71;
            color: #fff;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: background 0.3s ease;
        }
        a.back:hover {
            background: #ff8a00;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="relative flex items-center justify-center bg-gradient-to-br from-blue-900 via-blue-800 to-gray-900 text-white mkp-on-dark">
    <div class="container">
        <h1>404</h1>
        <h2>Halaman Tidak Ditemukan</h2>
        <p>Oops! Sepertinya halaman yang Anda cari tidak ditemukan.</p>
        <a href="<?php echo home_url(); ?>" class="back">Kembali</a>
    </div>
</body>
</html>