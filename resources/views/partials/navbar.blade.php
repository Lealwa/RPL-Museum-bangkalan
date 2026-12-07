<nav class="navigation" aria-label="Navigasi utama">
    <a class="brand-link" href="/home" aria-label="Museum Cakraningrat - Beranda">
        <img class="logo1" src="{{ asset('img/Icon Logo.png') }}" alt="">
    </a>
    <div class="nav-links">
        <a class="home-link" href="/home">Beranda</a>
        <a href="/sejarah">Sejarah</a>
        <a href="/galeri">Galeri</a>
        <a href="/event">Event</a>
        <a href="/tiket">Tiket</a>
        <a href="/fasilitas">Fasilitas</a>
        @if(isset($user) && $user)
            <a href="/akun">Akun</a>
        @endif
    </div>
    @if(!isset($user) || !$user)
        <a class="y-button" href="/login">Masuk</a>
    @endif
</nav>
