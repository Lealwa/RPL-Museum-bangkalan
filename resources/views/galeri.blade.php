<!DOCTYPE html>
<html lang="id">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap">
  <title>Museum Cakraningrat</title>
  <link rel="stylesheet" href="css/galeri.css">
  <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body class="page-gallery">

<div class="container">
    @include('partials.navbar')
</div>


<br><br>
<h1 class="hhh">GALERI MUSEUM CAKRANINGRAT</h1>
<br><br><br>


<div class="container2">
    <!-- Kotak kiri memanjang ke bawah -->
    <div class="box long-box">
        <img class="image" src="img/a.png" alt="Gambar 6">
        <p>Aat Musik Tuk Tuk</p>
    </div>
    <!-- Kotak kanan atas -->
    <div class="box">
        <img class="image" src="img/b.png" alt="Gambar 1">
        <p>Judang</p>
    </div>
    <!-- Kotak kanan bawah -->
    <div class="box">
        <img class="image" src="img/c.png" alt="Gambar 2">
        <p>Gamelan Ratna Dumilah</p>
    </div>
    <!-- Kotak bawah kiri -->
    <div class="box">
        <img class="image" src="img/d.png" alt="Gambar 3">
        <p>Kreasi Tanah Liat</p>
    </div>
    <!-- Kotak bawah kanan -->
    <div class="box">
        <img class="image" src="img/e.png" alt="Gambar 4">
        <p>Alat Musik Gesek & Petik</p>
    </div>
    <!-- Kotak kiri bawah -->
    <div class="box">
        <img class="image" src="img/f.png" alt="Gambar 5">
        <p>Kelbung (penyaring air) dari tanah liat</p>
    </div>
    <!-- Kotak kanan panjang -->
    <div class="box long-box">
        <img class="image" src="img/h.png" alt="Gambar 6">
        <p>Peralatan Lumpang Dari Batu</p>
    </div>
    <!-- Kotak kanan bawah -->
    <div class="box">
        <img class="image" src="img/g.png" alt="Gambar 7">
        <p>Meriam Peluru Lontar</p>
    </div>
    <!-- Kotak bawah 1 -->
    <div class="box">
        <img class="image" src="img/i.png" alt="Gambar 8">
        <p>Barang Pecah Belah (Keramik)</p>
    </div>
    <!-- Kotak bawah 2 -->
    <div class="box">
        <img class="image" src="img/j.png" alt="Gambar 9">
        <p>Foto Para Raja Bangkalan</p>
    </div>
    <!-- Kotak bawah 3 -->
    <div class="box">
        <img class="image" src="img/k.png" alt="Gambar 10">
        <p>PIR (Alat Transportasi Umum)</p>
    </div>
    <!-- Kotak bawah 4 -->
    <div class="box">
        <img class="image" src="img/l.png" alt="Gambar 11">
        <p>Alat Musik Tradisional</p>
    </div>
</div>

<br><br><br><br><br><br><br><br><br>
@include('partials.footer')
</div>
</body>
</html>
