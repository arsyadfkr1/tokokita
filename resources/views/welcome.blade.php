<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang</title>
</head>
<body>
    <h1>Selamat Datang di Mata Kuliah Pemrograman Web 2 Materi Laravel</h1><br />
    <a href="{{ url('/link_produk') }}">Lihat Produk</a>

    <p>{{ $var_produk[0]['Nama']}} - Rp. {{ number_format($var_produk[0]['Harga'], 0, ',', '.') }}</p>
    
</html>