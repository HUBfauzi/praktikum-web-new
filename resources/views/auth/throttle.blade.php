<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Terlalu Banyak Percobaan</title>
</head>

<body>
    <h1>Terlalu banyak percobaan login</h1>
    <p>Silakan tunggu {{ $seconds }} detik sebelum mencoba lagi.</p>
    <p><a href="{{ route('login') }}">Kembali ke halaman login</a></p>
</body>

</html>
